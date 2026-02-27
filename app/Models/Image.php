<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'image',
        'h3title',
        'ptitle',
        'page_header',
        'page_title',
        'seo_title',
        'seo_meta_description'
    ];

    /**
     * Get page settings for image gallery
     */
    public static function getPageSettings()
    {
        return static::first() ?: new static();
    }
}
