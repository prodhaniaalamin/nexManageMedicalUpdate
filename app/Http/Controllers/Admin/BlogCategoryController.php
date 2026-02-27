<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the blog categories.
     */
    public function index(): View
    {
        $categories = BlogCategory::withCount('blogs')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        
        return view('admin.blog-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new blog category.
     */
    public function create(): View
    {
        return view('admin.blog-categories.create');
    }

    /**
     * Store a newly created blog category in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:blog_categories,name'
        ]);

        // Auto-generate sort_order
        $sortOrder = BlogCategory::max('sort_order') + 1;

        $category = BlogCategory::create([
            'name' => $request->name,
            'description' => null,
            'color' => '#3B82F6',
            'sort_order' => $sortOrder,
            'is_active' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Blog category created successfully!',
            'category' => $category->load('blogs')
        ]);
    }

    /**
     * Display the specified blog category.
     */
    public function show(BlogCategory $blogCategory): View
    {
        $blogCategory->load(['blogs' => function($query) {
            $query->latest()->take(10);
        }]);
        
        return view('admin.blog-categories.show', compact('blogCategory'));
    }

    /**
     * Show the form for editing the specified blog category.
     */
    public function edit(BlogCategory $blogCategory): View
    {
        return view('admin.blog-categories.edit', compact('blogCategory'));
    }

    /**
     * Update the specified blog category in storage.
     */
    public function update(Request $request, BlogCategory $blogCategory): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:blog_categories,name,' . $blogCategory->id
        ]);

        $blogCategory->update([
            'name' => $request->name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Blog category updated successfully!',
            'category' => $blogCategory->fresh()->load('blogs')
        ]);
    }

    /**
     * Remove the specified blog category from storage.
     */
    public function destroy(BlogCategory $blogCategory): JsonResponse
    {
        // Check if category has blogs
        if ($blogCategory->blogs()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category that has blogs. Please move or delete the blogs first.'
            ], 422);
        }

        $blogCategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog category deleted successfully!'
        ]);
    }

    /**
     * Toggle category status.
     */
    public function toggleStatus(BlogCategory $blogCategory): JsonResponse
    {
        $blogCategory->update([
            'is_active' => !$blogCategory->is_active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category status updated successfully!',
            'is_active' => $blogCategory->is_active
        ]);
    }

    /**
     * Update categories order.
     */
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'categories' => 'required|array',
            'categories.*.id' => 'required|exists:blog_categories,id',
            'categories.*.sort_order' => 'required|integer|min:0'
        ]);

        foreach ($request->categories as $categoryData) {
            BlogCategory::where('id', $categoryData['id'])
                ->update(['sort_order' => $categoryData['sort_order']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Categories order updated successfully!'
        ]);
    }

    /**
     * Get categories for API/AJAX requests.
     */
    public function getCategories(): JsonResponse
    {
        $categories = BlogCategory::active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'color']);

        return response()->json([
            'success' => true,
            'categories' => $categories
        ]);
    }

    /**
     * Bulk delete categories.
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:blog_categories,id'
        ]);

        $categoriesWithBlogs = BlogCategory::whereIn('id', $request->category_ids)
            ->has('blogs')
            ->pluck('name')
            ->toArray();

        if (!empty($categoriesWithBlogs)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete categories that have blogs: ' . implode(', ', $categoriesWithBlogs)
            ], 422);
        }

        BlogCategory::whereIn('id', $request->category_ids)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Selected categories deleted successfully!'
        ]);
    }

    /**
     * Bulk update status.
     */
    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:blog_categories,id',
            'is_active' => 'required|boolean'
        ]);

        BlogCategory::whereIn('id', $request->category_ids)
            ->update(['is_active' => $request->is_active]);

        $status = $request->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'success' => true,
            'message' => "Selected categories {$status} successfully!"
        ]);
    }
}