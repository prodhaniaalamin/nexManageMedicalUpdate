<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'post',
        'message',
        'image',
        'rating',
        'status',
        'page_header',
        'page_title',
        'seo_title',
        'seo_meta_description'
    ];

    public static function getPageSettings()
    {
        $settings = self::select('page_header', 'page_title', 'seo_title', 'seo_meta_description')
                       ->whereNotNull('page_header')
                       ->first();
        
        return $settings ?: (object) [
            'page_header' => 'Our Testimonials',
            'page_title' => 'What our clients say about us',
            'seo_title' => 'Testimonials',
            'seo_meta_description' => 'Read what our satisfied clients have to say about our services.'
        ];
    }

    public static function updatePageSettings($data)
    {
        $existing = self::whereNotNull('page_header')->first();
        
        if ($existing) {
            $existing->update($data);
            return $existing;
        } else {
            return self::create($data + [
                'name' => 'Page Settings',
                'post' => 'Admin',
                'message' => 'Page settings record',
                'status' => 'approved'
            ]);
        }
    }
}
