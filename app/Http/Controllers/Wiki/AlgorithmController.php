<?php

namespace App\Http\Controllers\Wiki;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

use App\Http\Traits\AdTrait;
use App\Models\Ad\AdCategory;
use App\Models\Morph\View as ViewModel;
use App\Models\Database\Algorithm;
use App\Models\Database\Coin;

class AlgorithmController extends Controller
{
    use AdTrait;

    public function index(): View
    {
        $algorithms = Algorithm::with(['coins:id,algorithm_id,name,abbreviation'])->withCount('views')->orderByDesc('views_count')->get();

        return view('wiki.algorithms.index', [
            'algorithms' => $algorithms,
            'data' => Cache::get('home_page_data'),
        ]);
    }

    public function show(Algorithm $algorithm): View
    {
        $algorithm['coin_stat'] = collect(Cache::get('optimized_calculator_data')['a'][$algorithm->id]['p'])->pluck('c')->flatten(1)->where('p', '>', 0);
        $algorithm['max_profit'] = $algorithm->coins->groupBy('merged_group')->map(
            fn($mergedGroup) => [
                'p' => $mergedGroup->sum(fn($coin) => $coin->profit * $coin->rate),
                'c' => $mergedGroup->map(fn($coin) => ['a' => $coin->abbreviation, 'n' => $coin->name, 'p' => $coin->profit])->toArray(),
            ]
        )->where('p', '>', 0.001)->sortByDesc('p')->values();

        $ads = Cache::remember(
            'algorithm_ads_' . $algorithm->slug,
            now()->endOfDay(),
            fn() => $this->getAds(AdCategory::where('name', 'miners')->value('id'))->whereIn('asic_models.id', ViewModel::where('viewable_type', 'asic-model')->select('viewable_id', DB::raw('count(*) as views_count'))
                ->groupBy('viewable_id')->orderBy('views_count', 'desc')->limit(30)->pluck('viewable_id'))
                ->join('algorithms', 'algorithms.id', '=', 'asic_models.algorithm_id')->where('algorithms.slug', $algorithm->slug)
                ->orderByDesc('ads.ordering_id')->limit(14)->get()
        );

        return view('wiki.algorithms.show', [
            'algorithm' => $algorithm,
            'rub' => Coin::where('abbreviation', 'RUB')->select('id')->first()?->rate ?? 1,
            'ads' => $ads,
            'data' => Cache::get('home_page_data'),
        ]);
    }
}
