<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_header',
        'page_description',
        'seo_title',
        'seo_meta_description',
        'services_heading',
        'services_head_title',
        'services_data',
        'process_heading',
        'process_head_title',
        'process_data',
    ];

    protected $casts = [
        'services_data' => 'array',
        'process_data' => 'array',
    ];

    public static function getServiceData()
    {
        $service = self::first();
        
        if (!$service) {
            return [
                'page_header' => '',
                'page_description' => '',
                'seo_title' => '',
                'seo_meta_description' => '',
                'services_heading' => '',
                'services_head_title' => '',
                'services_data' => [],
                'process_heading' => '',
                'process_head_title' => '',
                'process_data' => [],
            ];
        }

        return [
            'page_header' => $service->page_header ?? '',
            'page_description' => $service->page_description ?? '',
            'seo_title' => $service->seo_title ?? '',
            'seo_meta_description' => $service->seo_meta_description ?? '',
            'services_heading' => $service->services_heading ?? '',
            'services_head_title' => $service->services_head_title ?? '',
            'services_data' => $service->services_data ?? [],
            'process_heading' => $service->process_heading ?? '',
            'process_head_title' => $service->process_head_title ?? '',
            'process_data' => $service->process_data ?? [],
        ];
    }

    public static function updateServiceData($data)
    {
        $service = self::first();
        
        if (!$service) {
            $service = new self();
        }

        $service->fill($data);
        $service->save();

        return $service;
    }

    public static function seedDefaultData()
    {
        // No default data seeding
        return;
    }
}