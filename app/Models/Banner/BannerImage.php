<?php

namespace App\Models\Banner;

use Illuminate\Database\Eloquent\Model;

class BannerImage extends Model
{
    public function banner()
    {
        return $this->belongsTo(\App\Models\Banner\Banner::class);
    }
}
