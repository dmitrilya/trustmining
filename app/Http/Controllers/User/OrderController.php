<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;

use App\Models\User\Order;
use App\Services\Payment\OrderService;

class OrderController extends Controller
{
    public function create()
    {
        return view('order.create', ['user' => Auth::user()]);
    }

    public function store(StoreOrderRequest $request, OrderService $orders)
    {
        return $orders->createBalanceOrder($request->user(), (int) $request->amount, $request->method);
    }

    public function webhook(Request $request, OrderService $orders)
    {
        $orders->handleAcquiringWebhook($request->all());

        return response('OK');
    }

    public function invoiceWebhook(Request $request, OrderService $orders)
    {
        $secret = config('services.tinkoff.invoice_webhook_token');

        if (!$secret || !hash_equals($secret, (string) $request->token)) return response('Forbidden', 403);

        if (!$request->filled('invoiceId')) return response('Bad Request', 400);

        $orders->handleInvoiceWebhook((string) $request->invoiceId);

        return response('OK');
    }
}
