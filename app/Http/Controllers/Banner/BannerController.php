<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

use App\Http\Requests\Banner\ExtendBannerRequest;
use App\Http\Requests\Banner\StoreBannerRequest;

use App\Services\BannerService;
use App\Services\CalculatorService;
use App\Services\MetricsService;

use App\Models\Banner\Banner;
use App\Models\Database\Coin;
use App\Models\Insight\Channel;
use App\Models\Insight\Content\Article;
use App\Models\Insight\Content\Post;
use App\Models\Insight\Content\Video;

class BannerController extends Controller
{
    public function index()
    {
        return view('banner.index', [
            'templates' => config('banner.templates'),
            'screens' => config('banner.screens'),
        ]);
    }

    public function preview(string $template)
    {
        abort_unless(array_key_exists($template, config('banner.templates')), 404);

        $data = ['preview' => true];

        switch ($template) {
            case 'calculator':
                $data = array_merge($data, (new CalculatorService())->getCalculatorData(null, null));
                break;
            case 'home':
                $data = array_merge($data, Cache::get('home_page_data'));
                $data['articles'] = Article::published()->orderByDesc('published_at')->limit(9)->get();
                break;
            case 'insight':
                $now = now();
                $threeMonthsAgo = now()->subMonths(3);

                $data = array_merge($data, [
                    'topChannels' => Channel::orderByDesc('active_subscribers_count')->limit(10)->get(),
                    'newArticles' => Article::published($now)->orderByDesc('published_at')->paginate(4),
                    'popularArticles' => Article::published($now)
                        ->withCount(['views as recent_views_count' => fn($q) => $q->where('created_at', '>=', $threeMonthsAgo)])
                        ->orderByDesc('recent_views_count')->paginate(4),
                    'newPosts' => Post::published($now)->orderByDesc('published_at')->paginate(4),
                    'popularPosts' => Post::published($now)
                        ->withCount(['views as recent_views_count' => fn($q) => $q->where('created_at', '>=', $threeMonthsAgo)])
                        ->orderByDesc('recent_views_count')->paginate(4),
                    'newVideos' => Video::published($now)->orderByDesc('published_at')->paginate(4),
                    'popularVideos' => Video::published($now)
                        ->withCount(['views as recent_views_count' => fn($q) => $q->where('created_at', '>=', $threeMonthsAgo)])
                        ->orderByDesc('recent_views_count')->paginate(4)
                ]);
                break;
            case 'metrics':
                $data = array_merge($data, (new MetricsService())->getdifficultyData(Coin::where('name', 'bitcoin')->first()));
                break;
        }

        return view("banner.templates.{$template}", $data);
    }

    public function store(StoreBannerRequest $request, BannerService $banners)
    {
        return $banners->create($request->user(), $request->validated());
    }

    public function extend(ExtendBannerRequest $request, Banner $banner, BannerService $banners)
    {
        $data = $request->validated();

        return $banners->extend($request->user(), $banner, (int) $data['months'], $data['method']);
    }
}
