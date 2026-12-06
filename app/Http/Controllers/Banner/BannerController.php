<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Banner\ExtendBannerRequest;
use App\Http\Requests\Banner\StoreBannerRequest;
use App\Models\Banner\Banner;
use App\Services\BannerService;

class BannerController extends Controller
{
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
