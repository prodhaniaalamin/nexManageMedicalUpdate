<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pricing;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PricingController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $pageInfo = Pricing::where('category', 'page-info')->first();
        $pricings = Pricing::where('category', 'pricing')->orderBy('created_at', 'desc')->get();
        
        return view('admin.pricing', compact('settings', 'pageInfo', 'pricings'));
    }

    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'required|string',
            'page_title' => 'required|string',
            'seo_title' => 'required|string',
            'seo_meta_description' => 'required|string'
        ]);

        $pageInfo = Pricing::where('category', 'page-info')->first();
        
        if ($pageInfo) {
            $pageInfo->update([
                'page_header' => $request->page_header,
                'page_title' => $request->page_title,
                'seo_title' => $request->seo_title,
                'seo_meta_description' => $request->seo_meta_description
            ]);
        } else {
            Pricing::create([
                'category' => 'page-info',
                'h3_title' => 'Page Info',
                'monthly_price' => 0,
                'page_header' => $request->page_header,
                'page_title' => $request->page_title,
                'seo_title' => $request->seo_title,
                'seo_meta_description' => $request->seo_meta_description
            ]);
        }

        return redirect()->back()->with('success', 'Page info updated successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'h3_title' => 'required|string|max:255',
            'p_title' => 'nullable|string|max:255',
            'monthly_price' => 'required|numeric|min:0',
            'offer_percentage' => 'nullable|integer|min:0|max:100',
            'descriptions' => 'nullable|array',
            'descriptions.*' => 'nullable|string',
            'is_most_popular' => 'nullable|boolean'
        ]);

        // If this pricing is set as most popular, remove most popular from others
        if ($request->is_most_popular) {
            Pricing::where('category', 'pricing')->update(['is_most_popular' => false]);
        }

        // Filter out empty descriptions
        $descriptions = array_filter($request->descriptions ?? [], function($desc) {
            return !empty(trim($desc));
        });

        // Calculate yearly price with discount
        $monthlyPrice = $request->monthly_price;
        $offerPercentage = $request->offer_percentage ?? 0;
        
        // Yearly price should be (monthly * 12) - discount
        $yearlyPriceBeforeDiscount = $monthlyPrice * 12;
        $yearlyPrice = $yearlyPriceBeforeDiscount - ($yearlyPriceBeforeDiscount * $offerPercentage / 100);

        Pricing::create([
            'category' => 'pricing',
            'h3_title' => $request->h3_title,
            'p_title' => $request->p_title,
            'monthly_price' => $request->monthly_price,
            'yearly_price' => $yearlyPrice,
            'offer_percentage' => $request->offer_percentage,
            'description_list' => array_values($descriptions),
            'is_most_popular' => $request->is_most_popular ?? false
        ]);

        return redirect()->back()->with('success', 'Pricing created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'h3_title' => 'required|string|max:255',
            'p_title' => 'nullable|string|max:255',
            'monthly_price' => 'required|numeric|min:0',
            'offer_percentage' => 'nullable|integer|min:0|max:100',
            'descriptions' => 'nullable|array',
            'descriptions.*' => 'nullable|string',
            'is_most_popular' => 'nullable|boolean'
        ]);

        $pricing = Pricing::findOrFail($id);

        // Handle "Most Popular" toggle - only one can be most popular
        if ($request->has('is_most_popular') && $request->is_most_popular) {
            // Remove most popular from all other pricing plans
            Pricing::where('category', 'pricing')->where('id', '!=', $id)->update(['is_most_popular' => false]);
        }

        // Filter out empty descriptions
        $descriptions = array_filter($request->descriptions ?? [], function($desc) {
            return !empty(trim($desc));
        });

        // Calculate yearly price with discount
        $monthlyPrice = $request->monthly_price;
        $offerPercentage = $request->offer_percentage ?? 0;
        
        // Yearly price should be (monthly * 12) - discount
        $yearlyPriceBeforeDiscount = $monthlyPrice * 12;
        $yearlyPrice = $yearlyPriceBeforeDiscount - ($yearlyPriceBeforeDiscount * $offerPercentage / 100);

        $pricing->update([
            'h3_title' => $request->h3_title,
            'p_title' => $request->p_title,
            'monthly_price' => $request->monthly_price,
            'yearly_price' => $yearlyPrice,
            'offer_percentage' => $request->offer_percentage,
            'description_list' => array_values($descriptions),
            'is_most_popular' => $request->is_most_popular ?? false
        ]);

        return redirect()->back()->with('success', 'Pricing updated successfully!');
    }

    public function edit($id)
    {
        try {
            $pricing = Pricing::findOrFail($id);
            return response()->json($pricing);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Pricing not found'], 404);
        }
    }
    
    public function destroy($id)
    {
        $pricing = Pricing::findOrFail($id);
        $pricing->delete();

        return redirect()->back()->with('success', 'Pricing deleted successfully!');
    }
}
