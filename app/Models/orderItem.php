<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'track_id',
        'title_snapshot',    
        'price_cents',        
    ];

    public function casts(): array 
    {
        return [
            'order_id' => 'integer',
            'track_id' => 'integer',
            'price_cents' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }
}

