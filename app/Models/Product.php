<?php

namespace App\Models;
use App\Models\Review; 

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image_path',
        'artisan_id',
        'category_id'
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }

    public function artisan()
    {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
                    ->withPivot('quantity', 'price'); 
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function user()
    {
        return $this->artisan();
    }

    public function isInWishlist()
    {
        if (!auth()->check()) {
            return false;
        }

        return $this->wishlistItems()
            ->whereHas('wishlist', function($query) {
                $query->where('user_id', auth()->id());
            })
            ->exists();
    }

    public function wishlistItems()
    {
        return $this->hasMany(WishlistItem::class);
    }

    /*public function images()
    {
        return $this->hasMany(ProductImage::class); 
    }*/
}
