<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Non-destructive seeding: create if missing, do not delete existing rows
        $create = function(array $data) {
            MenuItem::firstOrCreate(
                ['name' => $data['name'], 'url' => $data['url']],
                [
                    'parent_id' => $data['parent_id'] ?? null,
                    'sort_order' => $data['sort_order'] ?? 1,
                    'is_active' => $data['is_active'] ?? true,
                ]
            );
        };
        
        // Create main menu items based on project's structure
        $create([
            'name' => 'Home',
            'url' => '/',
            'parent_id' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $create([
            'name' => 'About Us',
            'url' => '/aboutus',
            'parent_id' => null,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $create([
            'name' => 'About Me',
            'url' => '/aboutme',
            'parent_id' => null,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Portfolio',
            'url' => '/portfolio',
            'parent_id' => null,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Doctors',
            'url' => '/doctors',
            'parent_id' => null,
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Services',
            'url' => '/service',
            'parent_id' => null,
            'sort_order' => 6,
            'is_active' => true,
        ]);

        // Create Pages dropdown menu
        $pagesMenu = MenuItem::firstOrCreate(
            ['name' => 'Pages', 'url' => '#'],
            [
                'parent_id' => null,
                'sort_order' => 7,
                'is_active' => true,
            ]
        );

        // Create child menu items for Pages dropdown
        $create([
            'name' => 'Blog',
            'url' => '/blog',
            'parent_id' => $pagesMenu->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Video',
            'url' => '/video',
            'parent_id' => $pagesMenu->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Image Gallery',
            'url' => '/gallery',
            'parent_id' => $pagesMenu->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Testimonial',
            'url' => '/testimonial',
            'parent_id' => $pagesMenu->id,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Case Study',
            'url' => '/case-study',
            'parent_id' => $pagesMenu->id,
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Pricing',
            'url' => '/pricing',
            'parent_id' => $pagesMenu->id,
            'sort_order' => 6,
            'is_active' => true,
        ]);

        $create([
            'name' => 'Product',
            'url' => '/product',
            'parent_id' => $pagesMenu->id,
            'sort_order' => 7,
            'is_active' => true,
        ]);

        // Add Contact menu
        $create([
            'name' => 'Contact',
            'url' => '/contact',
            'parent_id' => null,
            'sort_order' => 8,
            'is_active' => true,
        ]);
    }
}
