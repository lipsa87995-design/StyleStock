<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code',
        'product_name',
        'slug',
        'category_id',
        'brand_name',
        'supplier_id',
        'cost_price',
        'selling_price',
        'discount_price',
        'description',
        'image',
        'additional_images',
        'season',
        'is_trending',
        'is_featured',
        'views_count',
        'status',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'additional_images' => 'array',
        'is_trending' => 'boolean',
        'is_featured' => 'boolean',
        'status' => 'integer',
        'views_count' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->product_name . '-' . rand(100, 999));
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'product_id');
    }

    public function getTotalStockAttribute()
    {
        return $this->variants->sum('quantity');
    }

    public function getActivePriceAttribute()
    {
        return ($this->discount_price && $this->discount_price > 0 && $this->discount_price < $this->selling_price)
            ? $this->discount_price
            : $this->selling_price;
    }

    public function getHasDiscountAttribute()
    {
        return $this->discount_price && $this->discount_price > 0 && $this->discount_price < $this->selling_price;
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->has_discount && $this->selling_price > 0) {
            return round((($this->selling_price - $this->discount_price) / $this->selling_price) * 100);
        }
        return 0;
    }

    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path('uploads/products/' . $this->image))) {
            return asset('uploads/products/' . $this->image);
        }
        if ($this->image && (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://'))) {
            return $this->image;
        }
        return 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=600&q=80';
    }
}
