<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WebsiteSetting;

class DefaultColorsSeeder extends Seeder
{
    public function run()
    {
        $settings = WebsiteSetting::first();
        
        if (!$settings) {
            $settings = new WebsiteSetting();
        }
        
        // Set default colors if not already set
        if (!$settings->primary_color) {
            $settings->primary_color = '#3b82f6';
        }
        if (!$settings->secondary_color) {
            $settings->secondary_color = '#64748b';
        }
        if (!$settings->light_color) {
            $settings->light_color = '#f8fafc';
        }
        if (!$settings->dark_color) {
            $settings->dark_color = '#1e293b';
        }
        if (!$settings->accent_color) {
            $settings->accent_color = '#f59e0b';
        }
        
        $settings->save();
        
        $this->command->info('Default colors have been set!');
    }
}
