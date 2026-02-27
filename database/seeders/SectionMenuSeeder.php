<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomepageSection;
use App\Models\MenuItem;

class SectionMenuSeeder extends Seeder
{
    public function run()
    {
        // Create default homepage sections
        $defaultSections = [
            ['name' => 'hero', 'display_name' => 'Hero/Slider Section', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'about', 'display_name' => 'Who We Are Section', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'clients', 'display_name' => 'Clients Section', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'services', 'display_name' => 'Services Section', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'doctors', 'display_name' => 'Doctors Section', 'sort_order' => 5, 'is_active' => true],
            ['name' => 'achievements', 'display_name' => 'Achievements Section', 'sort_order' => 6, 'is_active' => true],
            ['name' => 'portfolio', 'display_name' => 'Portfolio Section', 'sort_order' => 7, 'is_active' => true],
            ['name' => 'team', 'display_name' => 'Team Section', 'sort_order' => 8, 'is_active' => true],
            ['name' => 'testimonial', 'display_name' => 'Testimonial Section', 'sort_order' => 9, 'is_active' => true],
            ['name' => 'pricing', 'display_name' => 'Pricing Section', 'sort_order' => 10, 'is_active' => true],
            ['name' => 'blog', 'display_name' => 'Blog Section', 'sort_order' => 11, 'is_active' => true],
        ];

        foreach ($defaultSections as $section) {
            HomepageSection::firstOrCreate(
                ['name' => $section['name']],
                $section
            );
        }

        // Create default menu items
        $defaultMenuItems = [
            ['name' => 'Home', 'url' => '/', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'About Us', 'url' => '/aboutus', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'About Me', 'url' => '/aboutme', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'Portfolio', 'url' => '/portfolio', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'Doctors', 'url' => '/doctors', 'sort_order' => 5, 'is_active' => true],
            ['name' => 'Services', 'url' => '/service', 'sort_order' => 6, 'is_active' => true],
            ['name' => 'Blog', 'url' => '/blog', 'sort_order' => 7, 'is_active' => true],
            ['name' => 'Contact', 'url' => '/contact', 'sort_order' => 8, 'is_active' => true],
        ];

        foreach ($defaultMenuItems as $menuItem) {
            MenuItem::firstOrCreate(
                ['name' => $menuItem['name']],
                $menuItem
            );
        }
    }
}
