<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'artisan_id', 'total_amount', 'status', 
        'payment_status', 'fulfillment_method', 'shipping_address',
        'tracking_number', 'paid_at'
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function artisan()
    {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    public function products() {
        return $this->belongsToMany(Product::class, 'order_items')
                    ->withPivot('quantity', 'price'); // Use 'price', not 'price_at_order'
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    protected static function booted()
    {
        static::updated(function ($order) {
            if ($order->isDirty('status')) {
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'from_status' => $order->getOriginal('status'),
                    //'to_status' => $order->status,
                    'status' => $order->status,
                    'changed_by' => auth()->id() ?? null
                ]);
            }
        });
    }

    
}