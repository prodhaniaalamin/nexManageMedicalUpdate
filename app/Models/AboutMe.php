<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutMe extends Model
{
    use HasFactory;

    protected $table = 'about_me';

    protected $fillable = [
        'page_header',
        'page_description', 
        'seo_title',
        'seo_meta_description',
        'head_title',
        'description',
        'image',
        'education_heading',
        'experience_heading',
        'skill_heading',
        'awards_heading',
        'educations',
        'experiences',
        'skills',
        'awards'
    ];

    protected $casts = [
        'educations' => 'array',
        'experiences' => 'array',
        'skills' => 'array',
        'awards' => 'array'
    ];

    public static function getSettings()
    {
        $aboutMe = self::first();
        
        if (!$aboutMe) {
            return [
                'page_header' => '',
                'page_description' => '',
                'seo_title' => '',
                'seo_meta_description' => '',
                'head_title' => '',
                'description' => '',
                'image' => '',
                'education_heading' => '',
                'experience_heading' => '',
                'skill_heading' => '',
                'awards_heading' => '',
                'educations' => [],
                'experiences' => [],
                'skills' => [],
                'awards' => []
            ];
        }
        
        return [
            'page_header' => $aboutMe->page_header ?? '',
            'page_description' => $aboutMe->page_description ?? '',
            'seo_title' => $aboutMe->seo_title ?? '',
            'seo_meta_description' => $aboutMe->seo_meta_description ?? '',
            'head_title' => $aboutMe->head_title ?? '',
            'description' => $aboutMe->description ?? '',
            'image' => $aboutMe->image ?? '',
            'education_heading' => $aboutMe->education_heading ?? '',
            'experience_heading' => $aboutMe->experience_heading ?? '',
            'skill_heading' => $aboutMe->skill_heading ?? '',
            'awards_heading' => $aboutMe->awards_heading ?? '',
            'educations' => $aboutMe->educations ?? [],
            'experiences' => $aboutMe->experiences ?? [],
            'skills' => $aboutMe->skills ?? [],
            'awards' => $aboutMe->awards ?? []
        ];
    }

    public static function updateSettings($data)
    {
        $aboutMe = self::first();
        
        if (!$aboutMe) {
            $aboutMe = new self();
        }
        
        foreach ($data as $key => $value) {
            if (in_array($key, ['educations', 'experiences', 'skills', 'awards'])) {
                $aboutMe->$key = $value; // Will be automatically cast to JSON
            } else {
                $aboutMe->$key = $value;
            }
        }
        
        $aboutMe->save();
        
        return $aboutMe;
    }
}
