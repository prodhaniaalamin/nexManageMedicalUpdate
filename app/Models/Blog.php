<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use App\Models\Comment;

class Blog extends Model
{
    protected $fillable = [
        'page_header',
        'page_title',
        'seo_title',
        'seo_meta_description',
        'category_id',
        'image',
        'date',
        'user',
        'comment',
        'h3title',
        'h1title',
        'description',
        'slug',
        'is_published'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Auto generate slug from title
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->h1title);
            }
        });
        
        static::updating(function ($blog) {
            if ($blog->isDirty('h1title') && empty($blog->slug)) {
                $blog->slug = Str::slug($blog->h1title);
            }
        });
    }

    // Get short description for thumbnail
    public function getShortDescriptionAttribute()
    {
        return Str::limit(strip_tags($this->description), 150);
    }

    // Get formatted date
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }

    // Scope for published blogs
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    // Relationship with BlogCategory
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    // Scope for category
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Scope for category by slug
    public function scopeByCategorySlug($query, $slug)
    {
        return $query->whereHas('category', function($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    // Relationship with Comments
    public function comments()
    {
        return $this->hasMany(Comment::class)->approved()->orderBy('created_at', 'desc');
    }

    // Get all comments (including unapproved)
    public function allComments()
    {
        return $this->hasMany(Comment::class)->orderBy('created_at', 'desc');
    }

    // Get comments count
    public function getCommentsCountAttribute()
    {
        return $this->comments()->count();
    }
}
