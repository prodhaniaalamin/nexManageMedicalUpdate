<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorsSetting extends Model
{
    protected $fillable = [
        'page_header',
        'page_description',
        'section_heading',
        'section_title',
        'seo_title',
        'seo_meta_description'
    ];

    public static function getSettings()
    {
        $settings = self::first();
        if (!$settings) {
            $settings = self::create([
                'page_header' => 'Our Doctors',
                'page_description' => 'Meet our experienced and compassionate medical team',
                'section_heading' => 'Find the Right Specialist',
                'section_title' => 'Browse departments and book an appointment with experienced doctors',
                'seo_title' => 'Doctors - NexManage',
                'seo_meta_description' => 'Find specialists by department and explore doctor profiles.'
            ]);
        }
        return $settings;
    }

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
