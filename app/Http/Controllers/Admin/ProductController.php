<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $products = Product::with('productCategory')->latest()->get();
        $categories = ProductCategory::all();
        $pageInfo = Product::first(); // Get page info from first product
        return view('admin.products', compact('settings', 'products', 'categories', 'pageInfo'));
    }

    public function edit(Product $product)
    {
        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_category_id' => 'required|exists:product_categories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'h3title' => 'required|string|max:255',
            'ptitle' => 'required|string|max:255',
            'small_thumb_image.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'h1title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'service_detail' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255'
        ]);

        $data = $request->only([
            'product_category_id', 'h3title', 'ptitle', 'h1title', 
            'price', 'service_detail', 'phone', 'email'
        ]);

        // Handle main image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle multiple small thumb images
        $smallThumbImages = [];
        if ($request->hasFile('small_thumb_image')) {
            foreach ($request->file('small_thumb_image') as $file) {
                $smallThumbImages[] = $file->store('products/thumbs', 'public');
            }
        }
        $data['small_thumb_image'] = $smallThumbImages;

        Product::create($data);

        return redirect()->back()->with('success', 'Product created successfully!');
    }

    public function update(Request $request, Product $product)
    {
        try {
            $request->validate([
                'product_category_id' => 'required|exists:product_categories,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'h3title' => 'required|string|max:255',
                'ptitle' => 'required|string|max:255',
                'small_thumb_image.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
                'h1title' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'service_detail' => 'required|string',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255'
            ]);

            $data = $request->only([
                'product_category_id', 'h3title', 'ptitle', 'h1title', 
                'price', 'service_detail', 'phone', 'email'
            ]);

            // Handle main image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            // Handle multiple small thumb images
            if ($request->hasFile('small_thumb_image')) {
                 // Delete old images
                 if ($product->small_thumb_image) {
                     $oldImages = is_array($product->small_thumb_image) ? $product->small_thumb_image : json_decode($product->small_thumb_image, true);
                     if (is_array($oldImages)) {
                         foreach ($oldImages as $oldImage) {
                             Storage::disk('public')->delete($oldImage);
                         }
                     }
                 }
                
                $smallThumbImages = [];
                foreach ($request->file('small_thumb_image') as $file) {
                    $smallThumbImages[] = $file->store('products/thumbs', 'public');
                }
                $data['small_thumb_image'] = $smallThumbImages;
            }

            $product->update($data);

            return response()->json(['success' => true, 'message' => 'Product updated successfully!']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Product update error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update product: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Product $product)
    {
        try {
            // Delete images
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            if ($product->small_thumb_image) {
                $images = is_array($product->small_thumb_image) ? $product->small_thumb_image : json_decode($product->small_thumb_image, true);
                if (is_array($images)) {
                    foreach ($images as $image) {
                        Storage::disk('public')->delete($image);
                    }
                }
            }

            $product->delete();

            return response()->json(['success' => true, 'message' => 'Product deleted successfully!']);
        } catch (\Exception $e) {
            \Log::error('Product deletion error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete product: ' . $e->getMessage()], 500);
        }
    }

    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'nullable|string|max:255',
            'page_title' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string'
        ]);

        // Get the first product or create a new one for page info
        $product = Product::first();
        if (!$product) {
            $product = new Product();
            // Set required fields with default values
            $product->product_category_id = 1; // Default category
            $product->image = 'default.jpg';
            $product->h3title = 'Default Title';
            $product->ptitle = 'Default P Title';
            $product->small_thumb_image = json_encode([]);
            $product->h1title = 'Default H1 Title';
            $product->price = 0;
            $product->service_detail = 'Default service detail';
        }
        
        // Update page info fields
        $product->page_header = $request->page_header;
        $product->page_title = $request->page_title;
        $product->seo_title = $request->seo_title;
        $product->seo_meta_description = $request->seo_meta_description;
        $product->save();

        return redirect()->back()->with('success', 'Page info updated successfully!');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        // Check if category already exists
        $existingCategory = ProductCategory::where('name', $request->category_name)->first();
        if ($existingCategory) {
            return response()->json(['success' => false, 'message' => 'Category already exists']);
        }

        // Create product category
        ProductCategory::create([
            'name' => $request->category_name,
            'slug' => Str::slug($request->category_name),
            'description' => 'Product category: ' . $request->category_name,
        ]);

        return response()->json(['success' => true, 'message' => 'Product category created successfully']);
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $category = ProductCategory::findOrFail($id);
        
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json(['success' => true, 'message' => 'Product category updated successfully!']);
    }

    public function deleteCategory($id)
    {
        $category = ProductCategory::findOrFail($id);
        
        // Delete the category (products will be handled by cascade delete if needed)
        $category->delete();

        return response()->json(['success' => true, 'message' => 'Product category deleted successfully!']);
    }

    public function getCategories()
    {
        $categories = ProductCategory::select('id', 'name')->get();
        return response()->json($categories);
    }
}
