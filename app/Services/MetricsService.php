<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

use App\Http\Traits\AdTrait;
use App\Models\Ad\AdCategory;
use App\Models\Database\Coin;
use App\Models\Morph\View;

class MetricsService
{
    use AdTrait;

    public function getdifficultyData(Coin $coin): ?array
    {
        $data = $coin->difficultyData();

        if (!$data) return null;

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

        return [
            'coin' => $coin,
            'difficulty' => $data['lastDifficulty'],
            'needBlocksTime' => $data['needBlocksTime'],
            'prediction' => $prediction,
            'ads' => $ads,
            'topModels' => $models
        ];
    }
}
