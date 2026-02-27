<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioSetting;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $portfolio = PortfolioSetting::getSettings();
        $categories = PortfolioCategory::active()->get();
        $portfolioItems = PortfolioItem::with('category')->active()->ordered()->get();
        
        return view('admin.portfolio', compact('settings', 'portfolio', 'categories', 'portfolioItems'));
    }
    
    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'required|string|max:255',
            'page_description' => 'required|string',
            'seo_title' => 'required|string|max:255',
            'seo_meta_description' => 'required|string|max:500',
        ]);
        
        PortfolioSetting::updateSettings([
            'page_header' => $request->page_header,
            'page_description' => $request->page_description,
            'seo_title' => $request->seo_title,
            'seo_meta_description' => $request->seo_meta_description,
        ]);
        
        return redirect()->back()->with('success', 'Portfolio page info updated successfully!');
    }
    
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:portfolio_categories,name',
            'description' => 'nullable|string',
        ]);
        
        PortfolioCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);
        
        return redirect()->back()->with('success', 'Category created successfully!');
    }
    
    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        
        $category = PortfolioCategory::find($id);
        
        if ($category) {
            $category->update([
                'name' => $request->name,
                'description' => $request->description,
            ]);
            
            return response()->json(['success' => true, 'message' => 'Category updated successfully!']);
        }
        
        return response()->json(['success' => false, 'message' => 'Category not found!'], 404);
    }
    
    public function deleteCategory($id)
    {
        $category = PortfolioCategory::find($id);
        
        if ($category) {
            // Set category_id to null for all portfolio items in this category
            PortfolioItem::where('category_id', $id)->update(['category_id' => null]);
            
            $category->delete();
            
            return response()->json(['success' => true, 'message' => 'Category deleted successfully!']);
        }
        
        return response()->json(['success' => false, 'message' => 'Category not found!'], 404);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'thumbnail_img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'required|string|max:255',
            'h2_heading' => 'required|string|max:255',
            'category_id' => 'nullable|exists:portfolio_categories,id',
            'description' => 'required|string',
            'date' => 'required|date',
            'client' => 'required|string|max:255',
            'website' => 'nullable|url',
            'location' => 'required|string|max:255',
        ]);
        
        // Handle thumbnail upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail_img')) {
            $file = $request->file('thumbnail_img');
            $filename = time() . '_thumbnail_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $thumbnailPath = $file->storeAs('portfolio', $filename, 'public');
        }
        
        // Icon is now a text field (Font Awesome class)
        $iconClass = $request->icon;
        
        PortfolioItem::create([
            'h2_heading' => $request->h2_heading,
            'description' => $request->description,
            'thumbnail_img' => $thumbnailPath,
            'icon' => $iconClass,
            'date' => $request->date,
            'client' => $request->client,
            'website' => $request->website,
            'location' => $request->location,
            'category_id' => $request->category_id,
            'is_active' => true,
            'sort_order' => PortfolioItem::max('sort_order') + 1,
        ]);
        
        return redirect()->back()->with('success', 'Portfolio item created successfully!');
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'thumbnail_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'required|string|max:255',
            'h2_heading' => 'required|string|max:255',
            'category_id' => 'nullable|exists:portfolio_categories,id',
            'description' => 'required|string',
            'date' => 'required|date',
            'client' => 'required|string|max:255',
            'website' => 'nullable|url',
            'location' => 'required|string|max:255',
        ]);
        
        $portfolioItem = PortfolioItem::findOrFail($id);
        
        // Handle thumbnail upload if new file is provided
        if ($request->hasFile('thumbnail_img')) {
            // Delete old file
            if ($portfolioItem->thumbnail_img) {
                Storage::disk('public')->delete($portfolioItem->thumbnail_img);
            }
            
            $file = $request->file('thumbnail_img');
            $filename = time() . '_thumbnail_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $portfolioItem->thumbnail_img = $file->storeAs('portfolio', $filename, 'public');
        }
        
        // Update icon (text field)
        if ($request->filled('icon')) {
            $portfolioItem->icon = $request->icon;
        }
        
        $portfolioItem->update([
            'h2_heading' => $request->h2_heading,
            'description' => $request->description,
            'date' => $request->date,
            'client' => $request->client,
            'website' => $request->website,
            'location' => $request->location,
            'category_id' => $request->category_id,
        ]);
        
        return response()->json(['success' => true, 'message' => 'Portfolio item updated successfully!']);
    }
    
    public function delete($id)
    {
        $portfolioItem = PortfolioItem::findOrFail($id);
        
        // Delete associated files
        if ($portfolioItem->thumbnail_img) {
            Storage::disk('public')->delete($portfolioItem->thumbnail_img);
        }
        
        if ($portfolioItem->icon) {
            Storage::disk('public')->delete($portfolioItem->icon);
        }
        
        $portfolioItem->delete();
        
        return response()->json(['success' => true, 'message' => 'Portfolio item deleted successfully!']);
    }
    

}