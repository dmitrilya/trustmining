<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'orderable_type',
        'orderable_id',
        'amount',
        'method_id',
        'months',
        'status',
        'paid_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'token',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'method_id' => \App\Enums\PaymentMethod::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User\User::class);
    }

    public function orderable()
    {
        return $this->morphTo();
    }
}
