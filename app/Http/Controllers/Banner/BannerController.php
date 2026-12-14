<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Http\Requests\Banner\ExtendBannerRequest;
use App\Http\Requests\Banner\StoreBannerRequest;
use App\Services\BannerService;
use App\Models\Banner\Banner;
use App\Models\Insight\Content\Article;
use App\Services\CalculatorService;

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
                # code...
                break;
            case 'metrics':
                # code...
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
