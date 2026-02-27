<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class SectionController extends Controller
{
    /**
     * Display a listing of the sections.
     */
    public function index(): View
    {
        $sections = HomepageSection::getAllSections();
        return view('admin.sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a new section.
     */
    public function create(): View
    {
        return view('admin.sections.create');
    }

    /**
     * Store a newly created section in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:homepage_sections,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $section = HomepageSection::create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'sort_order' => $request->sort_order,
            'is_active' => $request->boolean('is_active', true)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Section created successfully!',
            'section' => $section
        ]);
    }

    /**
     * Display the specified section.
     */
    public function show(HomepageSection $section): View
    {
        return view('admin.sections.show', compact('section'));
    }

    /**
     * Show the form for editing the specified section.
     */
    public function edit(HomepageSection $section): View
    {
        return view('admin.sections.edit', compact('section'));
    }

    /**
     * Update the specified section in storage.
     */
    public function update(Request $request, HomepageSection $section): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:homepage_sections,name,' . $section->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $section->update([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'sort_order' => $request->sort_order,
            'is_active' => $request->boolean('is_active')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Section updated successfully!',
            'section' => $section->fresh()
        ]);
    }

    /**
     * Remove the specified section from storage.
     */
    public function destroy(HomepageSection $section): JsonResponse
    {
        $section->delete();

        return response()->json([
            'success' => true,
            'message' => 'Section deleted successfully!'
        ]);
    }

    /**
     * Toggle section visibility.
     */
    public function toggleVisibility(HomepageSection $section): JsonResponse
    {
        $section->toggleVisibility();

        return response()->json([
            'success' => true,
            'message' => 'Section visibility updated successfully!',
            'is_active' => $section->is_active
        ]);
    }

    /**
     * Update section order.
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'sections' => 'required|array',
            'sections.*.id' => 'required|exists:homepage_sections,id',
            'sections.*.sort_order' => 'required|integer|min:1'
        ]);

        foreach ($request->sections as $sectionData) {
            HomepageSection::where('id', $sectionData['id'])
                ->update(['sort_order' => $sectionData['sort_order']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Section order updated successfully!'
        ]);
    }

    /**
     * Seed default sections.
     */
    public function seedDefault(): JsonResponse
    {
        HomepageSection::seedDefaultSections();

        return response()->json([
            'success' => true,
            'message' => 'Default sections seeded successfully!'
        ]);
    }

    /**
     * Get sections data for API.
     */
    public function getSections(): JsonResponse
    {
        $sections = HomepageSection::getAllSections();

        return response()->json([
            'success' => true,
            'sections' => $sections
        ]);
    }

    /**
     * Get active sections data for API.
     */
    public function getActiveSections(): JsonResponse
    {
        $sections = HomepageSection::getActiveSections();

        return response()->json([
            'success' => true,
            'sections' => $sections
        ]);
    }
}