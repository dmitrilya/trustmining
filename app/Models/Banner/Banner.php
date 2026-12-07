<?php

namespace App\Models\Banner;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['banner_group_id', 'user_id', 'name', 'url', 'starts_at', 'ends_at'];
    protected $dates = ['starts_at', 'ends_at'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User\User::class);
    }

    public function bannerGroup()
    {
        return $this->belongsTo(\App\Models\Banner\BannerGroup::class);
    }

    public function orders()
    {
        return $this->morphMany(\App\Models\User\Order::class, 'orderable');
    }

    public function images()
    {
        return $this->hasMany(\App\Models\Banner\BannerImage::class);
    }

    public function views()
    {
        return $this->morphMany(\App\Models\Morph\View::class, 'viewable');
    }

    public function clicks()
    {
        return $this->morphMany(\App\Models\Morph\Click::class, 'clickable');
    }
}
