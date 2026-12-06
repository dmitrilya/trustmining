<?php

namespace App\Models\Banner;

use Illuminate\Database\Eloquent\Model;

class BannerGroup extends Model
{
    public function banners()
    {
        return $this->hasMany(\App\Models\Banner\Banner::class);
    }

    public function bannerGroupFormats()
    {
        return $this->hasMany(\App\Models\Banner\BannerGroupFormat::class);
    }
}
