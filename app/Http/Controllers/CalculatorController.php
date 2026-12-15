<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\View\View;

use App\Services\CalculatorService;

use App\Models\Database\AsicModel;
use App\Models\Database\AsicVersion;

class CalculatorController extends Controller
{
    public function calculator(Request $request, CalculatorService $calculatorService, ?AsicModel $asicModel = null, ?AsicVersion $asicVersion = null): View
    {
        return view('calculator.index', $calculatorService->getCalculatorData($asicModel, $asicVersion));
    }

    public function calculatorApp(Request $request, CalculatorService $calculatorService, ?AsicModel $asicModel = null, ?AsicVersion $asicVersion = null): View
    {
        return view('calculator.index', $calculatorService->getCalculatorData($asicModel, $asicVersion, false));
    }

    public function calculatorWidjet(Request $request, CalculatorService $calculatorService): View
    {
        $locale = $request->input('lang', 'ru');
        if (!in_array($locale, array_keys(config('app.supported_locales')))) $locale = 'en';
        app()->setLocale($locale);

        $asicModel = $request->model ? AsicModel::where('slug', $request->model)->first() : null;
        $asicVersion = $request->version ? $asicModel?->asicVersions()->where('hashrate', $request->version)->first() : null;
        $data = $calculatorService->getCalculatorData($asicModel, $asicVersion, false);

        return view('calculator.widjet', array_merge($data, [
            'blocks' => explode(',', $request->blocks),
            'tariffs' => json_decode($request->tariffs),
            'theme' => $request->theme,
            'parentUrl' => $request->parent_url
        ]));
    }

    public function calculatorData()
    {
        return response()->json(Cache::get('optimized_calculator_data'), 200);
    }
}
