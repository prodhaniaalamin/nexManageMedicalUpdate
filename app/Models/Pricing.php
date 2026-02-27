<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    protected $fillable = [
        'h3_title',
        'p_title',
        'monthly_price',
        'yearly_price',
        'offer_percentage',
        'description_list',
        'is_most_popular',
        'category',
        'page_header',
        'page_title',
        'seo_title',
        'seo_meta_description'
    ];

    protected $casts = [
        'description_list' => 'array',
        'is_most_popular' => 'boolean',
        'monthly_price' => 'decimal:2',
        'yearly_price' => 'decimal:2'
    ];
}
