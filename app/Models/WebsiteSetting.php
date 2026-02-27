<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        // Logo & Favicon
        'logo',
        'favicon',
        
        // 404 Page Photo
        'error_404_image',
        
        // Banner
        'banner_image',
        
        // Home Page Setup (SEO)
        'seo_title',
        'seo_meta_description',
        
        // Top Bar & Social Media
        'email',
        'phone',
        'social_media_links',
        
        // Footer
        'footer_about',
        'footer_address',
        'footer_phone',
        'footer_email',
        'footer_copyright',
        
        // Map
        'map_embed_code',
        
        // Cookie Consent
        'cookie_consent_enabled',
        'cookie_consent_message',
        'cookie_consent_button_text',
        
        // Google Settings
        'google_analytics_id',
        'google_tag_manager_id',
        'google_recaptcha_site_key',
        'google_recaptcha_secret_key',
        
        // FB & TikTok Pixels
        'facebook_pixel',
        'tiktok_pixel',
        
        // Tawk Live Chat
        'tawk_chat_code',
        'tawk_chat_enable',
        
        // Other Settings
        'preloader_enabled',
        'preloader_image',
        'layout_direction',
        'theme_color',
        'currency_symbol',
        
        // Color Scheme
        'primary_color',
        'secondary_color',
        'light_color',
        'dark_color',
        'accent_color',
        
        // Layout Settings
        'max_width',
        'container_type',
        'content_padding',
        'section_spacing',
    ];

    protected $casts = [
        'social_media_links' => 'array',
        'cookie_consent_enabled' => 'boolean',
        'tawk_chat_enable' => 'boolean',
        'preloader_enabled' => 'boolean',
    ];

    // Get the first (and only) settings record
    public static function getSettings()
    {
        return self::first() ?? new self();
    }

    // Update or create settings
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
