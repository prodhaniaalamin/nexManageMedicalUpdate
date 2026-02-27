<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        return view('admin.website-settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,ico|max:1024',
            'error_404_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'preloader_image' => 'nullable|file|mimes:jpeg,png,jpg,gif,mp4,webm|max:5120',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'social_media_platforms.*' => 'nullable|string',
            'social_media_urls.*' => 'nullable|url',
            'footer_about' => 'nullable|string',
            'footer_address' => 'nullable|string',
            'footer_phone' => 'nullable|string|max:20',
            'footer_email' => 'nullable|email|max:255',
            'footer_copyright' => 'nullable|string',
            'map_embed_code' => 'nullable|string',
            'cookie_consent_enabled' => 'boolean',
            'cookie_consent_message' => 'nullable|string',
            'cookie_consent_button_text' => 'nullable|string|max:50',
            'google_analytics_id' => 'nullable|string',
            'google_tag_manager_id' => 'nullable|string',
            'google_recaptcha_site_key' => 'nullable|string',
            'google_recaptcha_secret_key' => 'nullable|string',
            'facebook_pixel' => 'nullable|string',
            'tiktok_pixel' => 'nullable|string',
            'tawk_chat_code' => 'nullable|string',
            'tawk_chat_enable' => 'boolean',
            'preloader_enabled' => 'boolean',
            'layout_direction' => 'nullable|in:ltr,rtl',
            'theme_color' => 'nullable|string|max:7',
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'light_color' => 'nullable|string|max:7',
            'dark_color' => 'nullable|string|max:7',
            'accent_color' => 'nullable|string|max:7',
            'currency_symbol' => 'nullable|string|max:5',
        ]);

        $data = $request->except(['_token', '_method', 'social_media_platforms', 'social_media_urls']);
        
        // Handle file uploads
        $fileFields = ['logo', 'favicon', 'error_404_image', 'banner_image', 'preloader_image'];
        
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if exists
                $settings = WebsiteSetting::getSettings();
                if ($settings && $settings->$field && Storage::disk('public')->exists($settings->$field)) {
                    Storage::disk('public')->delete($settings->$field);
                }
                
                // Store new file
                $data[$field] = $request->file($field)->store('website-settings', 'public');
            }
        }

        // Handle boolean fields
        $data['cookie_consent_enabled'] = $request->has('cookie_consent_enabled');
        $data['tawk_chat_enable'] = $request->has('tawk_chat_enable');
        $data['preloader_enabled'] = $request->has('preloader_enabled');

        // Handle social media links
        $socialLinks = [];
        if ($request->has('social_media_platforms') && $request->has('social_media_urls')) {
            $platforms = $request->social_media_platforms;
            $urls = $request->social_media_urls;
            
            for ($i = 0; $i < count($platforms); $i++) {
                if (isset($platforms[$i]) && $platforms[$i] !== '' && !empty($urls[$i])) {
                    $platformName = '';
                    if (is_numeric($platforms[$i])) {
                        $socialPlatforms = [
                            'Facebook', 'Twitter', 'Instagram', 'LinkedIn', 'YouTube', 
                            'TikTok', 'WhatsApp', 'Telegram', 'Pinterest', 'Snapchat'
                        ];
                        $platformName = $socialPlatforms[$platforms[$i]] ?? '';
                    } else {
                        $platformName = $platforms[$i];
                    }
                    
                    if ($platformName) {
                        $socialLinks[$platformName] = $urls[$i];
                    }
                }
            }
        }
        $data['social_media_links'] = $socialLinks;

        WebsiteSetting::updateSettings($data);

        return redirect()->back()->with('success', 'Website settings updated successfully!');
    }

    public function updateColors(Request $request)
    {
        $request->validate([
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'light_color' => 'nullable|string|max:7',
            'dark_color' => 'nullable|string|max:7',
            'accent_color' => 'nullable|string|max:7',
        ]);

        $colorData = $request->only([
            'primary_color',
            'secondary_color', 
            'light_color',
            'dark_color',
            'accent_color'
        ]);

        WebsiteSetting::updateSettings($colorData);

        return response()->json([
            'success' => true,
            'message' => 'Color settings updated successfully!'
        ]);
    }

    public function updateLayout(Request $request)
    {
        $request->validate([
            'max_width' => 'nullable|integer|min:50|max:100',
            'container_type' => 'nullable|in:fluid,fixed,boxed',
            'content_padding' => 'nullable|integer|min:0|max:100',
            'section_spacing' => 'nullable|integer|min:20|max:200',
        ]);

        $layoutData = $request->only([
            'max_width',
            'container_type',
            'content_padding',
            'section_spacing'
        ]);

        // Set default values if not provided
        $layoutData['max_width'] = $layoutData['max_width'] ?? 100;
        $layoutData['container_type'] = $layoutData['container_type'] ?? 'fluid';
        $layoutData['content_padding'] = $layoutData['content_padding'] ?? 20;
        $layoutData['section_spacing'] = $layoutData['section_spacing'] ?? 60;

        WebsiteSetting::updateSettings($layoutData);

        return response()->json([
            'success' => true,
            'message' => 'Layout settings updated successfully!'
        ]);
    }


}
