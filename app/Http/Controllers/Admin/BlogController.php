<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Comment;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $blogPosts = Blog::with('category')->where('h1title', '!=', null)->latest()->get();
        $categories = BlogCategory::withCount('blogs')->ordered()->get()->map(function($cat) {
            return [
                'id' => $cat->id, 
                'name' => $cat->name, 
                'slug' => $cat->slug, 
                'description' => $cat->description,
                'color' => $cat->color,
                'sort_order' => $cat->sort_order,
                'is_active' => $cat->is_active,
                'blogs_count' => $cat->blogs_count,
                'created_at' => $cat->created_at->format('M d, Y')
            ];
        })->toArray();
        
        // Get page info from first blog record or default
        $blog = Blog::whereNotNull('page_header')->first();
        if (!$blog) {
            $blog = [
                'page_header' => 'Our Blog',
                'page_title' => 'Latest News & Updates', 
                'seo_title' => 'Blog - Latest News & Updates',
                'seo_meta_description' => 'Stay updated with our latest news, insights, and updates through our blog.'
            ];
        }
        
        return view('admin.blog', compact('settings', 'blogPosts', 'categories', 'blog'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = BlogCategory::active()->ordered()->get();
        return view('admin.blog.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'h3title' => 'required|string|max:255',
            'h1title' => 'required|string|max:255', 
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:blog_categories,id',
            'user' => 'required|string|max:100',
            'date' => 'required|date',
        ]);

        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blog', 'public');
        }
        
        // Generate unique slug from h1title
        $data['slug'] = $this->generateUniqueSlug($data['h1title']);
        
        // Set default comment count
        $data['comment'] = 0;
        
        // Set as published by default
        $data['is_published'] = true;
        
        Blog::create($data);
        
        return redirect()->route('admin.blog.index')->with('success', 'Blog post created successfully!');
    }
    
    public function pageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'required|string|max:255',
            'page_title' => 'required|string|max:255',
            'seo_title' => 'required|string|max:255',
            'seo_meta_description' => 'required|string|max:500',
        ]);
        
        // Check if page info already exists
        $blog = Blog::whereNotNull('page_header')->first();
        
        if ($blog) {
            // Update existing record
            $blog->update([
                'page_header' => $request->page_header,
                'page_title' => $request->page_title,
                'seo_title' => $request->seo_title,
                'seo_meta_description' => $request->seo_meta_description,
            ]);
        } else {
            // Create new record for page info
            Blog::create([
                'page_header' => $request->page_header,
                'page_title' => $request->page_title,
                'seo_title' => $request->seo_title,
                'seo_meta_description' => $request->seo_meta_description,
                'slug' => 'page-info-' . time(),
            ]);
        }
        
        return redirect()->route('admin.blog.index')->with('success', 'Page information updated successfully!');
    }
    
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:blog_categories,name'
        ]);
        
        // Auto-generate sort_order
        $sortOrder = BlogCategory::max('sort_order') + 1;
        
        BlogCategory::create([
            'name' => $request->name,
            'description' => null,
            'color' => '#3B82F6',
            'sort_order' => $sortOrder,
            'is_active' => true
        ]);
        
        return redirect()->route('admin.blog.index')->with('success', 'Category created successfully!');
    }
    
    public function updateCategory(Request $request, $categoryId)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:blog_categories,name,' . $categoryId
        ]);
        
        $category = BlogCategory::findOrFail($categoryId);
        
        $category->update([
            'name' => $request->name
        ]);
        
        return response()->json(['success' => true, 'message' => 'Category updated successfully!']);
    }
    
    public function deleteCategory($categoryId)
    {
        $category = BlogCategory::findOrFail($categoryId);
        
        // Check if category has blogs
        $blogsCount = $category->blogs()->count();
        
        if ($blogsCount > 0) {
            return response()->json(['success' => false, 'message' => 'Cannot delete category with existing blogs!'], 422);
        }
        
        $category->delete();
        
        return response()->json(['success' => true, 'message' => 'Category deleted successfully!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        $relatedBlogs = Blog::where('category_id', $blog->category_id)
                           ->where('id', '!=', $blog->id)
                           ->where('is_published', true)
                           ->latest()
                           ->take(5)
                           ->get();
                           
        return view('admin.blog.show', compact('blog', 'relatedBlogs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $categories = BlogCategory::active()->ordered()->get();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'h3title' => 'required|string|max:255',
            'h1title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:blog_categories,id',
            'user' => 'required|string|max:100',
            'date' => 'required|date',
        ]);

        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blog', 'public');
        }
        
        // Generate unique slug from h1title if h1title changed
        if ($request->h1title !== $blog->h1title) {
            $data['slug'] = $this->generateUniqueSlug($data['h1title'], $blog->id);
        }
        
        $blog->update($data);
        
        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        // Delete image if exists
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        
        $blog->delete();

        // Check if request is AJAX
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Blog deleted successfully!']);
        }

        return redirect()->route('admin.blog.index')->with('success', 'Blog deleted successfully!');
    }

    /**
     * Toggle blog publication status
     */
    public function toggleStatus(Blog $blog)
    {
        $blog->update(['is_published' => !$blog->is_published]);
        
        $status = $blog->is_published ? 'published' : 'unpublished';
        return redirect()->back()->with('success', "Blog {$status} successfully!");
    }

    /**
     * Get categories for AJAX
     */
    public function getCategories()
    {
        $categories = BlogCategory::active()->ordered()->get(['id', 'name', 'slug']);
        return response()->json($categories);
    }

    /**
     * Generate unique slug
     */
    private function generateUniqueSlug($title, $excludeId = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $query = Blog::where('slug', $slug);
            
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            
            if (!$query->exists()) {
                break;
            }
            
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Store a comment for a blog post
     */
    public function storeComment(Request $request, $blogId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'required|string|max:200'
        ]);

        $blog = Blog::findOrFail($blogId);

        $comment = Comment::create([
            'blog_id' => $blog->id,
            'name' => $request->name,
            'comment' => $request->comment,
            'is_approved' => true // Auto approve for now
        ]);

        // Update comment count in blog
        $blog->increment('comment');

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment posted successfully!',
                'comment' => [
                    'id' => $comment->id,
                    'name' => $comment->name,
                    'comment' => $comment->comment,
                    'formatted_date' => $comment->formatted_date
                ]
            ]);
        }

        return redirect()->back()->with('success', 'Comment posted successfully!');
    }

    /**
     * Get all comments for admin
     */
    public function getComments()
    {
        $comments = Comment::with('blog')->latest()->get();
        return response()->json($comments);
    }

    /**
     * Delete a comment
     */
    public function deleteComment($id)
    {
        $comment = Comment::findOrFail($id);
        $blog = $comment->blog;
        
        $comment->delete();
        
        // Decrement comment count in blog
        if ($blog) {
            $blog->decrement('comment');
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully!'
            ]);
        }

        return redirect()->back()->with('success', 'Comment deleted successfully!');
    }
}
