<?php

namespace App\Models\Banner;

use Illuminate\Database\Eloquent\Model;

class BannerGroupFormat extends Model
{
    public function bannerGroup()
    {
        return $this->belongsTo(\App\Models\Banner\BannerGroup::class);
    }
}
