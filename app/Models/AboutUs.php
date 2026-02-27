<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    use HasFactory;

    protected $table = 'about_us';

    protected $fillable = [
        'page_header',
        'page_description', 
        'seo_title',
        'seo_meta_description',
        'company_title',
        'company_description',
        'company_image',
        'about_cards',
        'achievement_heading',
        'achievement_image',
        'achievements',
        'team_heading',
        'teams',
        'journey_heading',
        'journeysubhed_description',
        'journeys'
    ];

    protected $casts = [
        'about_cards' => 'array',
        'achievements' => 'array',
        'teams' => 'array',
        'journeys' => 'array'
    ];

    public static function getSettings()
    {
        $aboutUs = self::first();
        
        if (!$aboutUs) {
            return [
                'page_header' => '',
                'page_description' => '',
                'seo_title' => '',
                'seo_meta_description' => '',
                'company_title' => '',
                'company_description' => '',
                'company_image' => '',
                'about_cards' => [],
                'achievement_heading' => '',
                'achievement_image' => '',
                'achievements' => [],
                'team_heading' => '',
                'teams' => [],
                'journey_heading' => '',
                'journeysubhed_description' => '',
                'journeys' => []
            ];
        }
        
        return [
            'page_header' => $aboutUs->page_header ?? '',
            'page_description' => $aboutUs->page_description ?? '',
            'seo_title' => $aboutUs->seo_title ?? '',
            'seo_meta_description' => $aboutUs->seo_meta_description ?? '',
            'company_title' => $aboutUs->company_title ?? '',
            'company_description' => $aboutUs->company_description ?? '',
            'company_image' => $aboutUs->company_image ?? '',
            'about_cards' => $aboutUs->about_cards ?? [],
            'achievement_heading' => $aboutUs->achievement_heading ?? '',
            'achievement_image' => $aboutUs->achievement_image ?? '',
            'achievements' => $aboutUs->achievements ?? [],
            'team_heading' => $aboutUs->team_heading ?? '',
            'teams' => $aboutUs->teams ?? [],
            'journey_heading' => $aboutUs->journey_heading ?? '',
            'journeysubhed_description' => $aboutUs->journeysubhed_description ?? '',
            'journeys' => $aboutUs->journeys ?? []
        ];
    }

    public static function updateSettings($data)
    {
        $aboutUs = self::first();
        
        if (!$aboutUs) {
            $aboutUs = new self();
        }
        
        foreach ($data as $key => $value) {
            if (in_array($key, ['about_cards', 'achievements', 'teams', 'journeys'])) {
                $aboutUs->$key = $value; // Will be automatically cast to JSON
            } else {
                $aboutUs->$key = $value;
            }
        }
        
        $aboutUs->save();
        
        return $aboutUs;
    }
}