<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CaseStudyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $caseStudies = CaseStudy::latest()->get();
        
        // Get page info from first case study record or default
        $pageInfo = CaseStudy::whereNotNull('page_header')->first();
        if (!$pageInfo) {
            $pageInfo = [
                'page_header' => 'Our Case Studies',
                'page_title' => 'Success Stories & Projects',
                'seo_title' => 'Case Studies - Success Stories & Projects',
                'seo_meta_description' => 'Explore our successful projects and case studies showcasing our expertise and achievements.'
            ];
        }
        
        return view('admin.case-study', compact('settings', 'caseStudies', 'pageInfo'));
    }

    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'required|string|max:255',
            'page_title' => 'required|string|max:255',
            'seo_title' => 'required|string|max:255',
            'seo_meta_description' => 'required|string|max:500',
        ]);
        
        // Check if page info already exists
        $caseStudy = CaseStudy::whereNotNull('page_header')->first();
        
        if ($caseStudy) {
            // Update existing record
            $caseStudy->update([
                'page_header' => $request->page_header,
                'page_title' => $request->page_title,
                'seo_title' => $request->seo_title,
                'seo_meta_description' => $request->seo_meta_description,
            ]);
        } else {
            // Create new record for page info
            CaseStudy::create([
                'page_header' => $request->page_header,
                'page_title' => $request->page_title,
                'seo_title' => $request->seo_title,
                'seo_meta_description' => $request->seo_meta_description,
                'category' => 'page-info',
                'h3title' => 'Page Info',
                'description' => 'Page information record',
                'image' => 'default.jpg'
            ]);
        }
        
        return redirect()->route('admin.case-studies')->with('success', 'Page information updated successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string|max:255',
            'h3title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = $request->only(['category', 'h3title', 'description']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('case-studies', 'public');
        }

        CaseStudy::create($data);

        return redirect()->route('admin.case-studies')->with('success', 'Case study created successfully!');
    }

    public function edit($id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        return response()->json($caseStudy);
    }

    public function update(Request $request, $id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string|max:255',
            'h3title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = $request->only(['category', 'h3title', 'description']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($caseStudy->image && Storage::disk('public')->exists($caseStudy->image)) {
                Storage::disk('public')->delete($caseStudy->image);
            }
            $data['image'] = $request->file('image')->store('case-studies', 'public');
        }

        $caseStudy->update($data);

        return redirect()->route('admin.case-studies')->with('success', 'Case study updated successfully!');
    }

    public function destroy($id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        
        // Delete image
        if ($caseStudy->image && Storage::disk('public')->exists($caseStudy->image)) {
            Storage::disk('public')->delete($caseStudy->image);
        }
        
        $caseStudy->delete();
        
        return redirect()->route('admin.case-studies')->with('success', 'Case study deleted successfully!');
    }
}
