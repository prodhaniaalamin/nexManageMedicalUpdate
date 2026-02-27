<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSliderController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $staticSlider = HeroSlider::where('type', 'static')->first();
        $videoSlider = HeroSlider::where('type', 'video')->first();
        
        return view('admin.hero-slider', compact('settings', 'staticSlider', 'videoSlider'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:static,video',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text_1' => 'nullable|string|max:255',
            'button_text_2' => 'nullable|string|max:255',
            'button_url_1' => 'nullable|url',
            'button_url_2' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv|max:10240'
        ]);

        $data = $request->only([
            'type', 'title', 'description', 'button_text_1', 'button_text_2',
            'button_url_1', 'button_url_2'
        ]);

        // Handle file uploads
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('hero-sliders/images', 'public');
            $data['image_path'] = $imagePath;
        }

        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('hero-sliders/videos', 'public');
            $data['video_path'] = $videoPath;
        }

        $slider = HeroSlider::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Slider created successfully!',
            'slider' => $slider
        ]);
    }

    public function update(Request $request, HeroSlider $heroSlider)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text_1' => 'nullable|string|max:255',
            'button_text_2' => 'nullable|string|max:255',
            'button_url_1' => 'nullable|url',
            'button_url_2' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv|max:10240'
        ]);

        $data = $request->only([
            'title', 'description', 'button_text_1', 'button_text_2',
            'button_url_1', 'button_url_2'
        ]);

        // Handle file uploads
        if ($request->hasFile('image')) {
            // Delete old image
            if ($heroSlider->image_path) {
                Storage::disk('public')->delete($heroSlider->image_path);
            }
            $imagePath = $request->file('image')->store('hero-sliders/images', 'public');
            $data['image_path'] = $imagePath;
        }

        if ($request->hasFile('video')) {
            // Delete old video
            if ($heroSlider->video_path) {
                Storage::disk('public')->delete($heroSlider->video_path);
            }
            $videoPath = $request->file('video')->store('hero-sliders/videos', 'public');
            $data['video_path'] = $videoPath;
        }

        $heroSlider->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Slider updated successfully!',
            'slider' => $heroSlider
        ]);
    }

    public function destroy(HeroSlider $heroSlider)
    {
        // Delete associated files
        if ($heroSlider->image_path) {
            Storage::disk('public')->delete($heroSlider->image_path);
        }
        if ($heroSlider->video_path) {
            Storage::disk('public')->delete($heroSlider->video_path);
        }

        $heroSlider->delete();

        return response()->json([
            'success' => true,
            'message' => 'Slider deleted successfully!'
        ]);
    }

    public function toggleStatus(Request $request, HeroSlider $heroSlider)
    {
        $isActive = $request->boolean('is_active');
        
        if ($isActive) {
            // Deactivate all other sliders when activating this one
            HeroSlider::where('id', '!=', $heroSlider->id)->update(['is_active' => false]);
        }
        
        $heroSlider->update(['is_active' => $isActive]);

        return response()->json([
            'success' => true,
            'message' => $isActive ? 'Slider activated successfully!' : 'Slider deactivated successfully!'
        ]);
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'sliders' => 'required|array',
            'sliders.*.id' => 'required|exists:hero_sliders,id',
            'sliders.*.order_index' => 'required|integer'
        ]);

        foreach ($request->sliders as $sliderData) {
            HeroSlider::where('id', $sliderData['id'])
                     ->update(['order_index' => $sliderData['order_index']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Slider order updated successfully!'
        ]);
    }

    // API endpoint for frontend to get active slider data
    public function getActiveSlider()
    {
        $activeSlider = HeroSlider::where('is_active', true)->first();
        
        if (!$activeSlider) {
            return response()->json([
                'success' => false,
                'message' => 'No active slider found'
            ]);
        }

        return response()->json([
            'success' => true,
            'slider' => $activeSlider
        ]);
    }
}
