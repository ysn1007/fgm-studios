<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_email', 
        'newsletter_opt_in', 
        'download_token', 
        'status', 
        'total_cents', 
        'stripe_checkout_session_id', 
        'stripe_event_id', 
        'paid_at', 
    ];

    public function casts(): array 
    {
        return [
            'newsletter_opt_in' => 'boolean',
            'total_cents' => 'integer',
            'paid_at' => 'datetime',
        ];
    } 

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }


}