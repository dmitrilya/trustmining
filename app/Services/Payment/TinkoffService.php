<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class TinkoffService
{
    private function acquiringRequest(string $method, string $endpoint, array $params = []): array
    {
        $params['TerminalKey'] = config('services.tinkoff.terminal.key');
        $params['Token'] = $this->token($params);

        $response = Http::timeout(20)
            ->acceptJson()
            ->asJson()
            ->send($method, 'https://securepay.tinkoff.ru/v2/' . $endpoint, [
                'json' => $params,
            ]);

        if (!$response->successful()) {
            throw new RuntimeException('Tinkoff acquiring HTTP error: ' . $response->body());
        }

        $data = $response->object();

        if (!$data) {
            throw new RuntimeException('Invalid Tinkoff acquiring response');
        }

        return [
            'token' => $params['Token'],
            'res' => $data,
        ];
    }

    private function businessRequest(string $method, string $endpoint, ?array $params = null): object
    {
        $request = Http::timeout(20)
            ->acceptJson()
            ->withToken(config('services.tinkoff.key'));

        $url = 'https://business.tbank.ru/openapi/api/v1/' . $endpoint;

        $response = $method === 'GET'
            ? $request->get($url, $params ?? [])
            : $request->send($method, $url, ['json' => $params]);

        if (!$response->successful()) {
            throw new RuntimeException('Tinkoff Business HTTP error: ' . $response->body());
        }

        $data = $response->object();

        if (!$data) {
            throw new RuntimeException('Invalid Tinkoff Business response');
        }

        return $data;
    }

    public function init(int $orderId, int $amount, string $email, string $description): array
    {
        $amountInKopecks = $amount * 100;

        $params = [
            'Amount' => $amountInKopecks,
            'OrderId' => $orderId,
            'Receipt' => [
                'Items' => [
                    [
                        'Name' => mb_substr($description, 0, 128),
                        'Price' => $amountInKopecks,
                        'Quantity' => 1,
                        'Amount' => $amountInKopecks,
                        'PaymentObject' => 'service',
                        'Tax' => 'none',
                    ],
                ],
                'Email' => $email,
                'Taxation' => 'usn_income',
            ],
        ];

        return $this->acquiringRequest('POST', 'Init', $params);
    }

    public function getQr(string|int $paymentId): object
    {
        return $this->acquiringRequest('POST', 'GetQr', [
            'PaymentId' => $paymentId,
        ])['res'];
    }

    public function sendInvoice(object $order, string $description): object
    {
        $company = $order->user->company;

        if (!$company) {
            throw new RuntimeException('User company not found');
        }

        $card = $company->card;

        $params = [
            'invoiceNumber' => (string) $order->id,
            'dueDate' => now()->addDays(10)->format('Y-m-d'),
            'payer' => [
                'name' => $company->name,
                'inn' => $card['inn'],
            ],
            'items' => [[
                'name' => mb_substr($description, 0, 128),
                'price' => $order->amount,
                'unit' => 'шт',
                'vat' => 'None',
                'amount' => 1,
            ]],
            'contacts' => [[
                'email' => $order->user->email,
            ]],
            'customPaymentPurpose' => mb_substr($description, 0, 210),
        ];

        if (($card['type'] ?? null) === 'LEGAL') {
            $params['payer']['kpp'] = $card['kpp'];
        }

        return $this->businessRequest('POST', 'invoice/send', $params);
    }

    public function getInvoice(string $invoiceId): object
    {
        return $this->businessRequest(
            'GET',
            "openapi/invoice/{$invoiceId}/info"
        );
    }

    public function getOperations(string $from, array $inns): array
    {
        $response = $this->businessRequest('GET', 'statement', [
            'accountNumber' => config('services.tinkoff.account_number'),
            'from' => $from,
            'inns' => $inns,
        ]);

        return $response->operations ?? [];
    }

    public function verifyAcquiringToken(array $data, string $token): bool
    {
        $data['Success'] = filter_var(
            $data['Success'] ?? false,
            FILTER_VALIDATE_BOOLEAN
        ) ? 'true' : 'false';

        return hash_equals($this->token($data), $token);
    }

    private function token(array $params): string
    {
        $params['Password'] = config('services.tinkoff.terminal.password');

        ksort($params);

        unset($params['Receipt']);

        return hash('sha256', implode('', array_values($params)));
    }
}
