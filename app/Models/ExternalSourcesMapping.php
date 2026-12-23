<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

use App\Enums\RatingSource;

class ExternalSourcesMapping extends Model
{
    protected $table = 'external_sources_mapping';

    protected $fillable = [
        'ratable_type',
        'ratable_id',
        'rating_source',
        'external_id',
    ];

    protected $casts = [
        'rating_source' => RatingSource::class,
    ];

    public function ratable(): MorphTo
    {
        return $this->morphTo();
    }

    public function history(): HasMany
    {
        return $this->hasMany(ExternalRating::class, 'mapping_id');
    }

    public function latestRating(): HasOne
    {
        return $this->hasOne(ExternalRating::class, 'mapping_id')->latestOfMany();
    }
}
