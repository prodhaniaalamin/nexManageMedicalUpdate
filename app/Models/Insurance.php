<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insurance extends Model
{
    protected $fillable = [
        'logo',
        'title',
        'link',
        'page_header',
        'page_title',
        'seo_title',
        'seo_meta_description'
    ];

    public static function getPageSettings()
    {
        return static::first() ?: new static();
    }
}
