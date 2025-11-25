<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'slug',
        'description',
        'short_description',
        'category_id',
        'product_type',
        'regular_price',
        'sale_price',
        'stock_quantity',
        'manage_stock',
        'stock_status',
        'is_active',
        'image',
        'gallery_images',
        'weight',
        'length',
        'width',
        'height',
    ];

    protected $casts = [
        'regular_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'manage_stock' => 'boolean',
        'stock_status' => 'boolean',
        'is_active' => 'boolean',
        'gallery_images' => 'array',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes');
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function deletionRequest()
    {
        return $this->hasOne(ProductDeletionRequest::class)->latestOfMany();
    }

    public function deletionRequests()
    {
        return $this->hasMany(ProductDeletionRequest::class);
    }

    public function hasPendingDeletionRequest()
    {
        return $this->deletionRequests()->where('status', 'pending')->exists();
    }

    public function getPriceAttribute()
    {
        return $this->sale_price ?? $this->regular_price;
    }
}
