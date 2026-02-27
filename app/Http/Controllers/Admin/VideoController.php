<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\WebsiteSetting;

class VideoController extends Controller
{
    /**
     * Display the video gallery admin page
     */
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $videos = Video::latest()->get();
        $pageInfo = Video::getPageSettings();
        
        return view('admin.video-gallery', compact('settings', 'videos', 'pageInfo'));
    }

    /**
     * Update video page info
     */
    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'nullable|string|max:255',
            'page_title' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500'
        ]);

        $pageInfo = Video::first();
        if (!$pageInfo) {
            $pageInfo = new Video();
        }

        $pageInfo->fill($request->all());
        $pageInfo->save();

        return response()->json([
            'success' => true,
            'message' => 'Video page info updated successfully!'
        ]);
    }

    /**
     * Store a new video
     */
    public function store(Request $request)
    {
        $request->validate([
            'video_link_view' => 'required|url',
            'h3title' => 'required|string|max:255',
            'ptitle' => 'nullable|string|max:255'
        ]);

        $video = Video::create([
            'video_link_view' => $request->video_link_view,
            'h3title' => $request->h3title,
            'ptitle' => $request->ptitle,
            'viewcount' => 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Video created successfully!',
            'video' => $video
        ]);
    }

    /**
     * Update an existing video
     */
    public function update(Request $request, Video $video)
    {
        $request->validate([
            'video_link_view' => 'required|url',
            'h3title' => 'required|string|max:255',
            'ptitle' => 'nullable|string|max:255'
        ]);

        $video->update([
            'video_link_view' => $request->video_link_view,
            'h3title' => $request->h3title,
            'ptitle' => $request->ptitle
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Video updated successfully!',
            'video' => $video
        ]);
    }

    /**
     * Delete a video
     */
    public function destroy(Video $video)
    {
        $video->delete();

        return response()->json([
            'success' => true,
            'message' => 'Video deleted successfully!'
        ]);
    }
}
