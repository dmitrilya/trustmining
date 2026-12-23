<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\Payment\OrderService;
use App\Enums\PaymentMethod;
use App\Models\User\Tariff;

class TariffController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('tariff.index', ['tariffs' => Tariff::all()]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \App\Models\User\Tariff  $tariff
     * @return \Illuminate\Http\Response
     */
    public function show(Tariff $tariff)
    {
        return view('tariff.show', ['tariff' => $tariff, 'payments' => PaymentMethod::cases(),]);
    }

    public function pay(Request $request, Tariff $tariff, OrderService $orderService)
    {
        $user = $request->user();

        if ($user->tariff) return back()->withErrors(['forbidden' => __('You already have an active tariff')]);

        return $orderService->createTariffOrder($user, $tariff, PaymentMethod::from((int) $request->method_id));
    }
}
