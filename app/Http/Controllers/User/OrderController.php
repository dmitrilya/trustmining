<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;

use App\Services\Payment\OrderService;
use App\Enums\PaymentMethod;

class OrderController extends Controller
{
    public function create()
    {
        return view('order.create', [
            'user' => Auth::user(),
            'payments' => PaymentMethod::cases(),
        ]);
    }

    public function store(StoreOrderRequest $request, OrderService $orderService)
    {
        return $orderService->createBalanceOrder($request->user(), (int) $request->amount, PaymentMethod::from((int) $request->method_id));
    }

    public function webhook(Request $request, OrderService $orderService)
    {
        $orderService->handleAcquiringWebhook($request->all());

        return response('OK');
    }

    public function invoiceWebhook(Request $request, OrderService $orderService)
    {
        $secret = config('services.tinkoff.invoice_webhook_token');

        if (!$secret || !hash_equals($secret, (string) $request->token)) return response('Forbidden', 403);

        if (!$request->filled('invoiceId')) return response('Bad Request', 400);

        $orderService->handleInvoiceWebhook((string) $request->invoiceId);

        return response('OK');
    }
}
