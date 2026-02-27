<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePolicy;
use Illuminate\Http\Request;

class SitePolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $policyTypes = SitePolicy::getPolicyTypes();
        $policies = SitePolicy::all();
        
        // Create missing policies
        foreach ($policyTypes as $type => $name) {
            if (!$policies->where('type', $type)->first()) {
                SitePolicy::create(['type' => $type]);
            }
        }
        
        $policies = SitePolicy::all();
        $settings = \App\Models\WebsiteSetting::getSettings();
        return view('admin.site-policy', compact('policies', 'policyTypes', 'settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $policyTypes = SitePolicy::getPolicyTypes();
        return view('admin.site-policies.create', compact('policyTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:terms_of_service,privacy_policy,cookie_policy,legal_disclaimer',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500',
            'page_header' => 'nullable|string|max:255',
            'page_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        SitePolicy::create($validated);

        return redirect()->route('admin.site-policies.index')
                        ->with('success', 'Policy created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SitePolicy $sitePolicy)
    {
        return view('admin.site-policies.show', compact('sitePolicy'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SitePolicy $sitePolicy)
    {
        $policyTypes = SitePolicy::getPolicyTypes();
        return view('admin.site-policies.edit', compact('sitePolicy', 'policyTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SitePolicy $sitePolicy)
    {
        $validated = $request->validate([
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500',
            'page_header' => 'nullable|string|max:255',
            'page_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $sitePolicy->update($validated);

        return redirect()->route('admin.site-policies.index')
                        ->with('success', 'Policy updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SitePolicy $sitePolicy)
    {
        $sitePolicy->delete();

        return redirect()->route('admin.site-policies.index')
                        ->with('success', 'Policy deleted successfully.');
    }
}
