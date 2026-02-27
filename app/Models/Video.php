<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'video_link_view',
        'h3title',
        'ptitle',
        'viewcount',
        'page_header',
        'page_title',
        'seo_title',
        'seo_meta_description'
    ];

    protected $casts = [
        'viewcount' => 'integer'
    ];

    public static function getPageSettings()
    {
        return self::first() ?? new self();
    }
}
