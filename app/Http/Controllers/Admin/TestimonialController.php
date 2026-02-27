<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class TestimonialController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Admin Panel Methods
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $pageInfo = Testimonial::getPageSettings();
        $testimonials = Testimonial::where('name', '!=', 'Page Settings')
                                 ->orderBy('created_at', 'desc')
                                 ->get();
        
        return view('admin.testimonial', compact('settings', 'pageInfo', 'testimonials'));
    }

    public function updatePageInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page_header' => 'required|string|max:255',
            'page_title' => 'required|string',
            'seo_title' => 'required|string|max:255',
            'seo_meta_description' => 'required|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Testimonial::updatePageSettings($request->only([
            'page_header', 'page_title', 'seo_title', 'seo_meta_description'
        ]));

        return redirect()->route('admin.testimonial')->with('success', 'Page information updated successfully!');
    }

    public function approve($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update(['status' => 'approved']);
        
        return redirect()->route('admin.testimonial')->with('success', 'Testimonial approved successfully!');
    }

    public function reject($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->update(['status' => 'rejected']);
        
        return redirect()->route('admin.testimonial')->with('success', 'Testimonial rejected successfully!');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        
        // Delete image if exists
        if ($testimonial->image && Storage::disk('public')->exists($testimonial->image)) {
            Storage::disk('public')->delete($testimonial->image);
        }
        
        $testimonial->delete();
        
        return redirect()->route('admin.testimonial')->with('success', 'Testimonial deleted successfully!');
    }

    // Frontend Methods
}
