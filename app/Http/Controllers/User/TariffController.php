<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\User\Tariff;
use App\Services\Payment\OrderService;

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
        return view('tariff.show', ['tariff' => $tariff]);
    }

    public function pay(Request $request, Tariff $tariff, OrderService $orders)
    {
        $user = $request->user();

        if ($user->tariff) return back()->withErrors(['forbidden' => __('You already have an active tariff')]);

        return $orders->createTariffOrder($user, $tariff, $request->method);
    }
}
