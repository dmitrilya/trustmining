<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Http\Traits\Metrics\NetworkTrait;
use App\Http\Traits\Metrics\CoinTrait;
use App\Http\Traits\AdTrait;

use App\Models\Ad\AdCategory;
use App\Models\Database\Coin;
use App\Models\Morph\View;
use App\Models\User\NotificationType;

class MetricsController extends Controller
{
    use NetworkTrait, CoinTrait, AdTrait;

    public function index()
    {
        return view('metrics.index', [
            'data' => Cache::get('home_page_data'),
            'difficultyCoins' => Coin::has('networkDifficulties')->select(['name', 'abbreviation'])->get(),
            'hashrateCoins' => Coin::has('networkHashrates')->select(['name', 'abbreviation'])->get(),
            'rateCoins' => Coin::has('coinRates')->select(['name', 'abbreviation'])->get()
        ]);
    }

    public function network()
    {
        return view('metrics.network.index', [
            'data' => Cache::get('home_page_data'),
            'difficultyCoins' => Coin::has('networkDifficulties')->select(['name', 'abbreviation'])->get(),
            'hashrateCoins' => Coin::has('networkHashrates')->select(['name', 'abbreviation'])->get()
        ]);
    }

    public function coin()
    {
        return view('metrics.coin.index', [
            'data' => Cache::get('home_page_data'),
            'rateCoins' => Coin::has('coinRates')->select(['name', 'abbreviation'])->get()
        ]);
    }

    public function hashrate(Request $request, Coin $coin)
    {
        $latestHashrate = $coin->networkHashrates()->latest()->first('hashrate');

        if (!$latestHashrate) return back();

        $ads = Cache::remember(
            'algorithm_ads_' . $coin->algorithm->slug,
            now()->endOfDay(),
            fn() => $this->getAds(AdCategory::where('name', 'miners')->value('id'))->whereIn('asic_models.id', View::where('viewable_type', 'asic-model')->select('viewable_id', DB::raw('count(*) as views_count'))
                ->groupBy('viewable_id')->orderBy('views_count', 'desc')->limit(30)->pluck('viewable_id'))
                ->join('algorithms', 'algorithms.id', '=', 'asic_models.algorithm_id')->where('algorithms.slug', $coin->algorithm->slug)
                ->orderByDesc('ads.ordering_id')->limit(14)->get()
        );

        return view('metrics.network.hashrate.index', [
            'coin' => $coin,
            'hashrate' => $latestHashrate->hashrate,
            'ads' => $ads
        ]);
    }

    public function coinRate(Request $request, Coin $coin)
    {
        $latestRate = $coin->rate;
        $algo = $coin->algorithm->slug ?? 'sha-256';

        $ads = Cache::remember(
            'algorithm_ads_' . $algo,
            now()->endOfDay(),
            fn() => $this->getAds(AdCategory::where('name', 'miners')->value('id'))->whereIn('asic_models.id', View::where('viewable_type', 'asic-model')->select('viewable_id', DB::raw('count(*) as views_count'))
                ->groupBy('viewable_id')->orderBy('views_count', 'desc')->limit(30)->pluck('viewable_id'))
                ->join('algorithms', 'algorithms.id', '=', 'asic_models.algorithm_id')->where('algorithms.slug', $algo)
                ->orderByDesc('ads.ordering_id')->limit(14)->get()
        );

        return view('metrics.coin.rate.index', [
            'coin' => $coin,
            'converterCoins' => Coin::select(['id', 'name', 'abbreviation'])->get()->sortBy(fn($c) => match (strtolower($c->abbreviation)) {
                'usdt'  => 1,
                'rub'   => 2,
                'btc'   => 3,
                default => 4 . '_' . $c->name,
            })->values()->append('rate')->makeHidden(['latestRate']),
            'rate' => $latestRate,
            'ads' => $ads
        ]);
    }

    public function coinRates(Request $request): JsonResponse
    {
        $coinNames = $request->coins;
        if (empty($coinNames) || !is_array($coinNames)) return response()->json(['success' => false], 404);

        $coinsModels = Coin::whereIn('abbreviation', $coinNames)->get(['id', 'name', 'slug', 'abbreviation']);
        if (!$coinsModels->count()) return response()->json(['success' => false], 404);

        $threeMonthsAgo = now()->subMonths(3)->startOfDay();
        $responseCoins = [];

        foreach ($coinsModels as $coin) {
            $historyData = $coin->coinRates()->where('created_at', '>=', $threeMonthsAgo)->select([
                DB::raw("DATE(created_at) as date"),
                DB::raw("AVG(rate) as avg_rate")
            ])->groupBy(DB::raw("DATE(created_at)"))->orderBy('date', 'asc')->pluck('avg_rate')->toArray();

            $rateYesterday = $coin->coinRates()->where('created_at', '<=', now()->subDay())
                ->orderBy('created_at', 'desc')->value('rate');

            $changePercent = 0.00;

            if ($rateYesterday && (float)$rateYesterday > 0)
                $changePercent = (($coin->rate - (float)$rateYesterday) / (float)$rateYesterday) * 100;

            if (empty($historyData)) $historyData = [$coin->rate];

            $responseCoins[$coin->abbreviation] = [
                'name' => $coin->name,
                'slug' => $coin->slug,
                'rate' => $coin->rate,
                'change' => round($changePercent, 2),
                'history' => $historyData
            ];
        }

        return response()->json(['success' => true, 'coins' => $responseCoins]);
    }

    public function difficulty(Request $request, Coin $coin)
    {
        $data = $coin->difficultyData();

        if (!$data) return back();

        $ads = Cache::remember(
            'algorithm_ads_' . $coin->algorithm->slug,
            now()->endOfDay(),
            fn() => $this->getAds(AdCategory::where('name', 'miners')->value('id'))->whereIn('asic_models.id', View::where('viewable_type', 'asic-model')->select('viewable_id', DB::raw('count(*) as views_count'))
                ->groupBy('viewable_id')->orderBy('views_count', 'desc')->limit(30)->pluck('viewable_id'))
                ->join('algorithms', 'algorithms.id', '=', 'asic_models.algorithm_id')->where('algorithms.slug', $coin->algorithm->slug)
                ->orderByDesc('ads.ordering_id')->limit(14)->get()
        );

        $prediction = $data['prediction'];

        $modelsData = Cache::get('optimized_calculator_data');
        $algo = collect($modelsData['a'])->first(fn($algo) => strtolower($algo['n']) === 'sha-256');
        $profit = $algo['p'][0]['p'];
        $rub = $modelsData['r'];

        $modelIdsForAlgo = collect($modelsData['m'])->where('a', $algo['i'])->pluck('i');

        $popularIds = View::where('viewable_type', 'asic-model')->whereIn('viewable_id', $modelIdsForAlgo)
            ->select('viewable_id', DB::raw('count(*) as views_count'))->groupBy('viewable_id')->orderBy('views_count', 'desc')->limit(10)->pluck('viewable_id');

        $models = collect($modelsData['m'])->whereIn('i', $popularIds)->map(function ($model) use ($profit, $prediction, $rub) {
            $v = $model['v'][0];
            $c = $v['e'] * $v['h'] / 1000 * 120 * $rub;
            $p = round($profit * $v['h'] * $v['c'] - $c, 2);
            $pp = round($profit / ((100 + $prediction) / 100) * $v['h'] * $v['c'] - $c, 2);

            return [
                'n' => $model['n'] . ' ' . $v['h'] . ' ' . $v['m'] . '/s',
                's' => $model['s'],
                'bs' => $model['bs'],
                'v' => $v['h'],
                'p' => $p . ' USDT',
                'pp' => $pp . ' USDT',
                'c' => ($p ? ($pp > $p ? '+' : '') . round(($pp - $p) / abs($p) * 100, 2) : 0) . '%',
            ];
        })->sortByDesc('p')->values();

        return view('metrics.network.difficulty.index', [
            'coin' => $coin,
            'difficulty' => $data['lastDifficulty'],
            'needBlocksTime' => $data['needBlocksTime'],
            'prediction' => $prediction,
            'ads' => $ads,
            'topModels' => $models
        ]);
    }

    public function difficultyWidjet(Request $request, Coin $coin)
    {
        $locale = $request->input('lang', 'ru');

        if (!in_array($locale, array_keys(config('app.supported_locales')))) $locale = 'en';

        app()->setLocale($locale);

        $data = $coin->difficultyData();

        if (!$data) return back();

        return view('metrics.network.difficulty.widjet', [
            'coin' => $coin,
            'difficulty' => $data['lastDifficulty'],
            'needBlocksTime' => $data['needBlocksTime'],
            'prediction' => $data['prediction'],
            'blocks' => explode(',', $request->blocks),
            'theme' => $request->theme,
            'parentUrl' => $request->parent_url
        ]);
    }

    public function difficultySubscribe(Request $request, Coin $coin)
    {
        $notificationTypeId = NotificationType::where('name', 'Difficulty changing')->value('id');
        $settings = $request->user()->settings;
        $notifications = $settings->notifications;
        $currentCoins = $notifications[$notificationTypeId]['c'];

        if (!in_array($coin->id, $currentCoins)) {
            $currentCoins[] = (int) $coin->id;
            $notifications[$notificationTypeId]['c'] = array_values($currentCoins);

            $settings->notifications = $notifications;
            $settings->save();
        }

        return response()->json([
            'success' => true,
            'message' => __('You have subscribed to difficulty') . ' ' . $coin->abbreviation
        ]);
    }

    public function difficultyUnsubscribe(Request $request, Coin $coin)
    {
        $notificationTypeId = NotificationType::where('name', 'Difficulty changing')->value('id');
        $settings = $request->user()->settings;

        $notifications = $settings->notifications;
        $currentCoins = $notifications[$notificationTypeId]['c'];

        if (($key = array_search($coin->id, $currentCoins)) !== false) {
            unset($currentCoins[$key]);
            $notifications[$notificationTypeId]['c'] = array_values($currentCoins);

            $settings->notifications = $notifications;
            $settings->save();
        }

        return response()->json([
            'success' => true,
            'message' => __('You have unsubscribed to difficulty') . ' ' . $coin->abbreviation
        ]);
    }
}
