<?php

namespace App\Models\Morph;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Click extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'clickable_id',
        'clickable_type',
        'ip',
        'count',
        'created_at'
    ];

    public function clickable()
    {
        return $this->morphTo();
    }
}
