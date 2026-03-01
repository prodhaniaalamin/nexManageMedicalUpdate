<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomepageSection;
use App\Models\MenuItem;
use App\Models\WebsiteSetting;

class SectionMenuController extends Controller
{
    public function index()
    {
        // Ensure Doctors section exists by default
        HomepageSection::firstOrCreate(
            ['name' => 'doctors'],
            ['display_name' => 'Doctors Section', 'is_active' => true, 'sort_order' => 5]
        );
        HomepageSection::firstOrCreate(
            ['name' => 'insurance'],
            ['display_name' => 'Insurance Section', 'is_active' => true, 'sort_order' => 6]
        );
        $pagesMenu = MenuItem::firstOrCreate(
            ['name' => 'Pages', 'url' => '#'],
            ['parent_id' => null, 'sort_order' => 7, 'is_active' => true]
        );
        $nextOrder = ((int) MenuItem::where('parent_id', $pagesMenu->id)->max('sort_order')) + 1;
        MenuItem::firstOrCreate(
            ['name' => 'Insurance', 'url' => '/insurance'],
            ['parent_id' => $pagesMenu->id, 'sort_order' => max($nextOrder, 1), 'is_active' => true]
        );
        $sections = HomepageSection::getOrderedSections();
        $menuItems = MenuItem::with('parent', 'children')->orderBy('sort_order')->get();
        $settings = WebsiteSetting::first();
        
        return view('admin.section-menu-customize', compact('sections', 'menuItems', 'settings'));
    }

    // Homepage Sections Methods
    public function updateSectionStatus(Request $request)
    {
        try {
            $request->validate([
                'section_id' => 'required|exists:homepage_sections,id',
                'is_active' => 'required|in:0,1,true,false'
            ]);

            $section = HomepageSection::findOrFail($request->section_id);
            $section->update(['is_active' => $request->is_active]);

            return response()->json([
                'success' => true,
                'message' => 'Section status updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update section status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateSectionOrder(Request $request)
    {
        try {
            $request->validate([
                'sections' => 'required|array',
                'sections.*.id' => 'required|exists:homepage_sections,id',
                'sections.*.sort_order' => 'required|integer'
            ]);

            foreach ($request->sections as $sectionData) {
                HomepageSection::where('id', $sectionData['id'])
                    ->update(['sort_order' => $sectionData['sort_order']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Section order updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update section order: ' . $e->getMessage()
            ], 500);
        }
    }

    // Menu Items Methods
    public function updateMenuStatus(Request $request)
    {
        try {
            $request->validate([
                'menu_id' => 'required|exists:menu_items,id',
                'is_active' => 'required|in:0,1,true,false'
            ]);

            $menuItem = MenuItem::findOrFail($request->menu_id);
            $menuItem->update(['is_active' => $request->is_active]);

            return response()->json([
                'success' => true,
                'message' => 'Menu item status updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update menu status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateMenuOrder(Request $request)
    {
        try {
            $request->validate([
                'menu_items' => 'required|array',
                'menu_items.*.id' => 'required|exists:menu_items,id',
                'menu_items.*.sort_order' => 'required|integer'
            ]);

            foreach ($request->menu_items as $menuData) {
                MenuItem::where('id', $menuData['id'])
                    ->update(['sort_order' => $menuData['sort_order']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Menu order updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update menu order: ' . $e->getMessage()
            ], 500);
        }
    }

    // Initialize default data
    public function initializeDefaultData()
    {
        // Create default homepage sections if not exist
        $defaultSections = [
            ['name' => 'hero', 'display_name' => 'Hero/Slider Section', 'sort_order' => 1],
            ['name' => 'about', 'display_name' => 'Who We Are Section', 'sort_order' => 2],
            ['name' => 'clients', 'display_name' => 'Clients Section', 'sort_order' => 3],
            ['name' => 'services', 'display_name' => 'Services Section', 'sort_order' => 4],
            ['name' => 'doctors', 'display_name' => 'Doctors Section', 'sort_order' => 5],
            ['name' => 'achievements', 'display_name' => 'Achievements Section', 'sort_order' => 5],
            ['name' => 'portfolio', 'display_name' => 'Portfolio Section', 'sort_order' => 6],
            ['name' => 'team', 'display_name' => 'Team Section', 'sort_order' => 7],
            ['name' => 'testimonial', 'display_name' => 'Testimonial Section', 'sort_order' => 8],
            ['name' => 'pricing', 'display_name' => 'Pricing Section', 'sort_order' => 9],
            ['name' => 'blog', 'display_name' => 'Blog Section', 'sort_order' => 10],
        ];

        foreach ($defaultSections as $section) {
            HomepageSection::firstOrCreate(
                ['name' => $section['name']],
                $section
            );
        }

        // Create default menu items if not exist
        $defaultMenuItems = [
            ['name' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['name' => 'About Us', 'url' => '/aboutus', 'sort_order' => 2],
            ['name' => 'About Me', 'url' => '/aboutme', 'sort_order' => 3],
            ['name' => 'Portfolio', 'url' => '/portfolio', 'sort_order' => 4],
            ['name' => 'Doctors', 'url' => '/doctors', 'sort_order' => 5],
            ['name' => 'Services', 'url' => '/service', 'sort_order' => 6],
            ['name' => 'Blog', 'url' => '/blog', 'sort_order' => 7],
            ['name' => 'Contact', 'url' => '/contact', 'sort_order' => 8],
        ];

        foreach ($defaultMenuItems as $menuItem) {
            MenuItem::firstOrCreate(
                ['name' => $menuItem['name']],
                $menuItem
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Default data initialized successfully'
        ]);
    }
}
