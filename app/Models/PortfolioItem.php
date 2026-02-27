<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PortfolioItem extends Model
{
    protected $fillable = [
        'h2_heading',
        'description',
        'thumbnail_img',
        'icon',
        'date',
        'client',
        'website',
        'location',
        'category_id',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'date' => 'date',
        'is_active' => 'boolean'
    ];

    /**
     * Get the category for this portfolio item
     */
    public function category()
    {
        return $this->belongsTo(PortfolioCategory::class, 'category_id');
    }

    /**
     * Scope for active portfolio items
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordering by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
    }

    /**
     * Get thumbnail image URL
     */
    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_img && Storage::disk('public')->exists($this->thumbnail_img)) {
            return asset('storage/' . $this->thumbnail_img);
        }
        return 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
    }

    /**
     * Get icon URL
     */
    public function getIconUrlAttribute()
    {
        if ($this->icon && Storage::disk('public')->exists($this->icon)) {
            return asset('storage/' . $this->icon);
        }
        return null;
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute()
    {
        return $this->date ? $this->date->format('F Y') : 'N/A';
    }
}
