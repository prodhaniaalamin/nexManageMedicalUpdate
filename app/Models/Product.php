<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductCategory;

class Product extends Model
{
    protected $fillable = [
        'page_header',
        'page_title',
        'seo_title',
        'seo_meta_description',
        'product_category_id',
        'image',
        'h3title',
        'ptitle',
        'small_thumb_image',
        'h1title',
        'price',
        'service_detail',
        'phone',
        'email'
    ];

    protected $casts = [
        'small_thumb_image' => 'array',
        'price' => 'decimal:2'
    ];

    /**
     * Get the product category that owns the product.
     */
    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    /**
     * Alias for productCategory relationship.
     */
    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
}
