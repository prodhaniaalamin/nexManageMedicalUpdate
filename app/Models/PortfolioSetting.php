<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioSetting extends Model
{
    protected $fillable = [
        'page_header',
        'page_description',
        'seo_title',
        'seo_meta_description'
    ];

    /**
     * Get portfolio settings (singleton pattern)
     */
    public static function getSettings()
    {
        $settings = self::first();
        if (!$settings) {
            $settings = self::create([
                'page_header' => 'My Portfolio',
                'page_description' => 'Explore my latest projects and creative work',
                'seo_title' => 'Portfolio - NexManage',
                'seo_meta_description' => 'Explore my latest projects and creative work in web development and design.'
            ]);
        }
        return $settings;
    }

    /**
     * Update portfolio settings
     */
    public static function updateSettings($data)
    {
        $settings = self::first();
        if (!$settings) {
            return self::create($data);
        }
        $settings->update($data);
        return $settings;
    }
}
