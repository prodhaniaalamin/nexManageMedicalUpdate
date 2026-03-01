<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insurance;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InsuranceController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $items = Insurance::latest()->get();
        $pageInfo = Insurance::getPageSettings();
        return view('admin.insurance', compact('settings', 'items', 'pageInfo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'title' => 'required|string|max:255',
            'link' => 'required|url|max:255'
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('insurances', 'public');
        }

        $item = Insurance::create([
            'logo' => $logoPath,
            'title' => $request->title,
            'link' => $request->link
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Insurance created successfully!',
            'item' => $item
        ]);
    }

    public function update(Request $request, Insurance $insurance)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'required|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4096'
        ]);

        $data = [
            'title' => $request->title,
            'link' => $request->link
        ];

        if ($request->hasFile('logo')) {
            if ($insurance->logo) {
                Storage::disk('public')->delete($insurance->logo);
            }
            $data['logo'] = $request->file('logo')->store('insurances', 'public');
        }

        $insurance->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Insurance updated successfully!',
            'item' => $insurance
        ]);
    }

    public function destroy(Insurance $insurance)
    {
        if ($insurance->logo) {
            Storage::disk('public')->delete($insurance->logo);
        }
        $insurance->delete();

        return response()->json([
            'success' => true,
            'message' => 'Insurance deleted successfully!'
        ]);
    }

    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'nullable|string|max:255',
            'page_title' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500'
        ]);

        $pageInfo = Insurance::first() ?? new Insurance();
        $pageInfo->fill($request->only(['page_header','page_title','seo_title','seo_meta_description']));
        $pageInfo->save();

        return response()->json([
            'success' => true,
            'message' => 'Insurance page info updated successfully!'
        ]);
    }
}
