<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    /**
     * Display the image gallery admin page.
     */
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $images = Image::latest()->get();
        $pageInfo = Image::getPageSettings();
        return view('admin.image-gallery', compact('settings', 'images', 'pageInfo'));
    }

    /**
     * Store a new image.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'h3title' => 'required|string|max:255',
            'ptitle' => 'nullable|string'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        }

        $image = Image::create([
            'image' => $imagePath,
            'h3title' => $request->h3title,
            'ptitle' => $request->ptitle
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Image created successfully!',
            'image' => $image
        ]);
    }

    /**
     * Update an existing image.
     */
    public function update(Request $request, Image $image)
    {
        $request->validate([
            'h3title' => 'required|string|max:255',
            'ptitle' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'h3title' => $request->h3title,
            'ptitle' => $request->ptitle
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            if ($image->image) {
                Storage::disk('public')->delete($image->image);
            }
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $image->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Image updated successfully!',
            'image' => $image
        ]);
    }

    /**
     * Delete an image.
     */
    public function destroy(Image $image)
    {
        if ($image->image) {
            Storage::disk('public')->delete($image->image);
        }
        
        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully!'
        ]);
    }

    /**
     * Update page information.
     */
    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'nullable|string|max:255',
            'page_title' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500'
        ]);

        $pageInfo = Image::first();
        if (!$pageInfo) {
            $pageInfo = new Image();
        }

        $pageInfo->fill($request->all());
        $pageInfo->save();

        return response()->json([
            'success' => true,
            'message' => 'Image page info updated successfully!'
        ]);
    }
}
