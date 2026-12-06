<?php

namespace App\Services\Payment;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

use App\Models\User\Order;
use App\Models\User\Tariff;
use App\Models\User\User;
use App\Models\User\Company;
use App\Models\Banner\Banner;
use App\Services\Payment\TinkoffService;

class OrderService
{
    public function __construct(private readonly TinkoffService $tinkoff) {}

    public function createBalanceOrder(User $user, int $amount, string $method)
    {
        if ($amount <= 0) throw ValidationException::withMessages([
            'amount' => 'Некорректная сумма платежа.',
        ]);

        $order = $this->createOrder($user, null, $amount, $method);

        return $this->initializePayment($order);
    }

    public function createTariffOrder(User $user, Tariff $tariff, string $method)
    {
        $order = $this->createOrder($user, $tariff, (int) $tariff->price * 30, $method);

        return $this->initializePayment($order);
    }

    public function createVerificationOrder(User $user, Company $company)
    {
        if ((int) $company->user_id !== (int) $user->id) abort(403);

        $order = $this->createOrder($user, $company, 10, 'invoice');

        return $this->initializePayment($order);
    }

    public function createOrder(User $user, Tariff|Company|Banner|null $orderable, int $amount, string $method, ?int $months = null): Order
    {
        if ($amount <= 0) throw ValidationException::withMessages([
            'amount' => 'Некорректная сумма платежа.',
        ]);

        $this->validateMethod($method);

        if ($method === 'invoice' && !$user->company) throw ValidationException::withMessages([
            'method' => 'Для оплаты по счёту необходимо иметь компанию.',
        ]);

        if ($orderable instanceof Company && (int) $orderable->user_id !== (int) $user->id) abort(403);
        if ($orderable instanceof Banner && (int) $orderable->user_id !== (int) $user->id) abort(403);

        return DB::transaction(function () use ($user, $orderable, $amount, $method, $months) {
            $order = new Order([
                'user_id' => $user->id,
                'amount' => $amount,
                'method' => $method,
                'status' => 'INIT',
                'months' => $months,
            ]);

            if ($orderable) $order->orderable()->associate($orderable);

            $order->save();

            return $order;
        });
    }

    private function validateMethod(string $method): void
    {
        if (!in_array($method, ['card', 'qr', 'invoice'], true)) throw ValidationException::withMessages([
            'method' => 'Неподдерживаемый способ оплаты.',
        ]);
    }

    public function initializePayment(Order $order)
    {
        $order->loadMissing(['user.company', 'orderable',]);

        $description = $this->getDescription($order);

        try {
            if ($order->method === 'invoice') {
                $response = $this->tinkoff->sendInvoice($order, $description);
                if (empty($response->invoiceId)) throw new RuntimeException('В ответе банка отсутствует invoiceId.');

                $invoiceUrl = $response->pdfUrl ?? null;
                if (!$invoiceUrl) throw new RuntimeException('В ответе банка отсутствует ссылка на счёт.');

                $order->update([
                    'invoice_id' => $response->invoiceId,
                    'invoice_url' => $invoiceUrl,
                    'status' => 'PENDING',
                ]);

                return redirect()->away($invoiceUrl);
            }

            $result = $this->tinkoff->init($order->id, (int) $order->amount * 100, $order->user->email, $description);

            $response = $result['res'] ?? null;
            if (!$response) throw new RuntimeException('Пустой ответ от платёжного сервиса.');

            if (!($response->Success ?? false)) {
                $order->update(['status' => $response->Message ?? 'INIT_ERROR']);

                Log::error('Tinkoff payment initialization failed', [
                    'order_id' => $order->id,
                    'response' => $response,
                ]);

                return back()->withErrors(['forbidden' => __(
                    'Payment service error. Please try again in a couple of minutes'
                )]);
            }

            if (empty($result['token'])) throw new RuntimeException('В ответе платёжного сервиса отсутствует токен.');

            $order->update([
                'token' => $result['token'],
                'status' => $response->Status ?? 'NEW',
            ]);

            if ($order->method === 'card') {
                if (empty($response->PaymentURL)) throw new RuntimeException('В ответе банка отсутствует PaymentURL.');

                return redirect()->away($response->PaymentURL);
            }

            if ($order->method === 'qr') {
                if (empty($response->PaymentId)) throw new RuntimeException('В ответе банка отсутствует PaymentId.');

                $qr = $this->tinkoff->getQr($response->PaymentId);

                if (empty($qr->Data)) throw new RuntimeException('Банк не вернул ссылку для оплаты по QR.');

                return redirect()->away($qr->Data);
            }

            throw new RuntimeException('Неизвестный способ оплаты.');
        } catch (Throwable $e) {
            Log::error('Order payment initialization error', [
                'order_id' => $order->id,
                'message' => $e->getMessage(),
            ]);

            $order->update(['status' => 'INIT_ERROR']);

            return back()->withErrors(['forbidden' => __(
                'Payment service error. Please try again in a couple of minutes'
            )]);
        }
    }

    private function getDescription(Order $order): string
    {
        $order->loadMissing('orderable');

        return match (true) {
            $order->orderable instanceof Company => 'Верификация компании',
            $order->orderable instanceof Tariff => 'Оплата тарифа ' . $order->orderable->name,
            $order->orderable instanceof Banner => 'Оплата рекламного размещения',
            default => 'Пополнение баланса личного кабинета',
        };
    }

    public function confirmPayment(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($order->paid_at || $order->status === 'CONFIRMED') return;

            if ($order->status === 'CANCELLED') throw new RuntimeException(
                'Нельзя подтвердить отменённый заказ.'
            );

            $user = User::query()->lockForUpdate()->findOrFail($order->user_id);

            $order->load('orderable');

            $paidAt = now();

            $this->fulfillOrder($order, $user, $paidAt);

            $order->update([
                'status' => 'CONFIRMED',
                'paid_at' => $paidAt,
            ]);
        });
    }

    private function fulfillOrder(Order $order, User $user, Carbon $paidAt): void
    {
        $orderable = $order->orderable;

        if ($orderable instanceof Company) {
            if ((int) $orderable->user_id !== (int) $user->id) throw new RuntimeException(
                'Компания не принадлежит пользователю заказа.'
            );

            $orderable->update(['moderation' => false]);

            return;
        }

        if ($orderable instanceof Tariff) {
            $user->update([
                'tariff_id' => $orderable->id,
                'tariff_from' => $paidAt->toDateString(),
            ]);

            $user->increment('balance', $order->amount);

            return;
        }

        if ($orderable instanceof Banner) {
            if ((int) $orderable->user_id !== (int) $user->id) throw new RuntimeException(
                'Баннер не принадлежит пользователю заказа.'
            );

            $this->fulfillBanner($order);

            return;
        }

        if ($orderable === null) {
            $user->increment('balance', $order->amount);

            return;
        }

        throw new RuntimeException('Неизвестный тип оплачиваемого объекта.');
    }

    private function fulfillBanner(Order $order): void
    {
        $banner = Banner::query()->lockForUpdate()->findOrFail($order->orderable_id);

        if (!$order->months || $order->months < 1) throw new RuntimeException(
            'У заказа баннера некорректный период.'
        );

        $today = today();

        if ($banner->ends_at) {
            $currentEnd = Carbon::parse($banner->ends_at)->startOfDay();

            $start = $currentEnd->gt($today) ? $currentEnd : $today;
        } else {
            $start = Carbon::parse($banner->starts_at)->startOfDay();

            if ($start->lt($today)) throw new RuntimeException(
                'Дата начала размещения уже прошла. ' . 'Необходимо согласовать новую дату начала.'
            );
        }

        $banner->ends_at = $start->copy()->addMonthsNoOverflow((int) $order->months)->toDateString();
        $banner->save();
    }

    public function handleAcquiringWebhook(array $data): void
    {
        $token = $data['Token'] ?? null;
        if (!$token) {
            Log::warning('Tinkoff webhook without token');
            return;
        }

        unset($data['Token']);

        if (!$this->tinkoff->verifyAcquiringToken($data, $token)) {
            Log::warning('Invalid Tinkoff acquiring webhook token');
            return;
        }

        $orderId = $data['OrderId'] ?? null;
        if (!$orderId) {
            Log::warning('Tinkoff webhook without OrderId');
            return;
        }

        $order = Order::query()->find($orderId);
        if (!$order) {
            Log::warning('Tinkoff webhook order not found', ['order_id' => $orderId]);
            return;
        }

        if (($data['Status'] ?? null) !== 'CONFIRMED') return;

        if (!isset($data['Amount']) || (int) $data['Amount'] !== ((int) $order->amount * 100)) {
            Log::error('Tinkoff payment amount mismatch', [
                'order_id' => $order->id,
                'expected' => (int) $order->amount * 100,
                'received' => $data['Amount'] ?? null,
            ]);
            return;
        }

        if (!in_array($order->method, ['card', 'qr'], true)) {
            Log::warning('Unexpected acquiring payment method', [
                'order_id' => $order->id,
                'method' => $order->method,
            ]);
            return;
        }

        $this->confirmPayment($order);
    }

    public function handleInvoiceWebhook(string $invoiceId): void
    {
        $order = Order::query()->where('invoice_id', $invoiceId)->first();

        if (!$order) {
            Log::warning('Invoice webhook: order not found', ['invoice_id' => $invoiceId]);
            return;
        }

        if ($order->paid_at || $order->status === 'CONFIRMED') return;

        if ($order->method !== 'invoice') {
            Log::warning('Invoice webhook for non-invoice order', ['order_id' => $order->id]);
            return;
        }

        $this->verifyInvoicePayment($order);
    }

    private function verifyInvoicePayment(Order $order): bool
    {
        $order->loadMissing('user.company');

        $company = $order->user->company;

        if (!$company) {
            Log::error('Invoice payment: company not found', ['order_id' => $order->id]);
            return false;
        }

        $inn = data_get($company->card, 'inn');

        if (!$inn) {
            Log::error('Invoice payment: company INN not found', ['order_id' => $order->id]);
            return false;
        }

        $operations = $this->tinkoff->getOperations(
            $order->created_at->format('Y-m-d\TH:i:s\Z'),
            [$inn]
        );

        if (empty($operations)) {
            $order->update(['status' => 'INVALID_PAYER']);
            return false;
        }

        $this->confirmPayment($order);

        return true;
    }

    public function checkInvoice(Order $order): void
    {
        if (!$order->invoice_id || $order->paid_at || $order->method !== 'invoice') return;

        $invoice = $this->tinkoff->getInvoice($order->invoice_id);
        if (($invoice->status ?? null) !== 'EXECUTED') return;

        $this->verifyInvoicePayment($order);
    }
}
