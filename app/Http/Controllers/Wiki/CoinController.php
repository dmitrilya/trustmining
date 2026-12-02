<?php

namespace App\Http\Controllers\Wiki;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Request;

use App\Http\Traits\AdTrait;
use App\Models\Ad\AdCategory;
use App\Models\Morph\View as ViewModel;
use App\Models\Database\Coin;

class CoinController extends Controller
{
    use AdTrait;

    public function index(): View
    {
        $coins = Coin::withCount('views')->orderByDesc('views_count')->get();

        return view('wiki.coins.index', [
            'coins' => $coins,
            'data' => Cache::get('home_page_data'),
        ]);
    }

    public function show(Coin $coin): View
    {
        if ($coin->profit) {
            $groupCoins = $coin->algorithm->coins()->where('merged_group', $coin->merged_group)->select('id', 'abbreviation', 'name', 'profit')->get();
            $profit = [
                'p' => $groupCoins->sum(fn($coin) => $coin->profit * $coin->rate),
                'c' => $groupCoins->map(fn($coin) => ['a' => $coin->abbreviation, 'n' => $coin->name, 'p' => $coin->profit])->toArray()
            ];
        }

        $rate24hAgo = $coin->coinRates()->where('created_at', '<=', now()->subDay())->orderBy('created_at', 'desc')->value('rate');
        $rate_change = $rate24hAgo > 0 ? round((($coin->rate - $rate24hAgo) / $rate24hAgo) * 100, 2) : 0;

        $measurement = $coin->algorithm?->measurement;
        $hashrate = $coin->networkHashrates()->latest()->first('hashrate')?->hashrate;
        if ($hashrate) {
            $measurements = ['', 'k', 'M', 'G', 'T', 'P', 'E', 'Z'];
            $am = in_array(strtolower($measurement), ['h', 'sol', 'g', 'c', 'k']) ? 0 :
                array_search(substr($measurement, 0, 1), $measurements);
            $hashrate = $hashrate / pow(1000, $am);
        }

        if ($coin->algorithm) {
            $ads = Cache::remember(
                'algorithm_ads_' . $coin->algorithm->slug,
                now()->endOfDay(),
                fn() => $this->getAds(AdCategory::where('name', 'miners')->value('id'))->whereIn('asic_models.id', ViewModel::where('viewable_type', 'asic-model')->select('viewable_id', DB::raw('count(*) as views_count'))
                    ->groupBy('viewable_id')->orderBy('views_count', 'desc')->limit(30)->pluck('viewable_id'))
                    ->join('algorithms', 'algorithms.id', '=', 'asic_models.algorithm_id')->where('algorithms.slug', $coin->algorithm->slug)
                    ->orderByDesc('ads.ordering_id')->limit(14)->get()
            );
        }

        return view('wiki.coins.show', [
            'coin' => $coin,
            'profit' => $profit ?? null,
            'rate_change' => $rate_change,
            'hashrate' => $hashrate ?? null,
            'algorithm' => $coin->algorithm?->name,
            'measurement' => $measurement,
            'difficultyData' => $coin->difficultyData(),
            'rub' => Coin::where('abbreviation', 'RUB')->select('id')->first()?->rate ?? 1,
            'ads' => $ads ?? [],
            'data' => Cache::get('home_page_data'),
        ]);
    }

    public function widjet(Request $request, Coin $coin): View
    {
        $locale = $request->input('lang', 'ru');

        if (!in_array($locale, array_keys(config('app.supported_locales')))) $locale = 'en';

        app()->setLocale($locale);

        $blocks = explode(',', $request->blocks);

        $rate = $coin->rate;
        $rate24hAgo = $coin->coinRates()->where('created_at', '<=', now()->subDay())->orderBy('created_at', 'desc')->value('rate');
        $rate_change = $rate24hAgo > 0 ? round((($rate - $rate24hAgo) / $rate24hAgo) * 100, 2) : 0;

        $measurement = $coin->algorithm?->measurement;
        if (in_array('hashrate', $blocks)) {
            $hashrate = $coin->networkHashrates()->latest()->first('hashrate')?->hashrate;
            if ($hashrate) {
                $measurements = ['', 'k', 'M', 'G', 'T', 'P', 'E', 'Z'];
                $am = in_array(strtolower($measurement), ['h', 'sol', 'g', 'c', 'k']) ? 0 :
                    array_search(substr($measurement, 0, 1), $measurements);
                $hashrate = $hashrate / pow(1000, $am);
            }
        }

        return view('wiki.coins.widjet', [
            'coin' => $coin,
            'rate' => $rate,
            'rate_change' => $rate_change,
            'hashrate' => $hashrate ?? null,
            'algorithm' => $coin->algorithm?->name,
            'measurement' => $measurement,
            'difficultyData' => in_array('difficulty', $blocks) || in_array('difficulty-prediction', $blocks) ? $coin->difficultyData() : null,
            'blocks' => $blocks,
            'theme' => $request->theme,
            'parentUrl' => $request->parent_url,
        ]);
    }
}
