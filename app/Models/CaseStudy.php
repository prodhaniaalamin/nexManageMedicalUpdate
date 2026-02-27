<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    protected $fillable = [
        'image',
        'category',
        'h3title',
        'description',
        'page_header',
        'page_title',
        'seo_title',
        'seo_meta_description'
    ];
}
