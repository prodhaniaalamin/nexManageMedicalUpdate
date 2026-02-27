<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    protected $fillable = [
        'header_title',
        'header_description',
        'seo_title',
        'seo_meta_description',
        'description',
        'email',
        'phone',
        'working_hour',
        'location',
    ];

    /**
     * Get contact settings (singleton pattern)
     */
    public static function getSettings()
    {
        $settings = self::first();
        
        if (!$settings) {
            // Create default settings if none exist
            $settings = self::create([
                'header_title' => 'Contact Us',
                'header_description' => 'Get in touch with us for any inquiries or support.',
                'seo_title' => 'Contact Us - Your Website',
                'seo_meta_description' => 'Contact us for any inquiries, support, or business opportunities.',
                'description' => 'We would love to hear from you. Send us a message and we will respond as soon as possible.',
                'email' => 'contact@example.com',
                'phone' => '+1 234 567 8900',
                'working_hour' => 'Mon - Fri: 9:00 AM - 6:00 PM',
                'location' => '123 Main Street, City, Country'
            ]);
        }
        
        return $settings;
    }

    /**
     * Update or create contact settings
     */
    public static function updateSettings(array $data)
    {
        $settings = self::first();
        
        if ($settings) {
            $settings->update($data);
        } else {
            $settings = self::create($data);
        }
        
        return $settings;
    }
}
