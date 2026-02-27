<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'name',
        'url',
        'is_active',
        'sort_order',
        'parent_id'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Get menu items ordered by sort_order
    public static function getOrderedMenuItems()
    {
        return self::orderBy('sort_order')->get();
    }

    // Get active menu items only
    public static function getActiveMenuItems()
    {
        return self::where('is_active', true)->orderBy('sort_order')->get();
    }

    // Relationship: Parent menu item
    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    // Relationship: Child menu items
    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->where('is_active', true)->orderBy('sort_order');
    }

    // Get hierarchical menu structure
    public static function getHierarchicalMenuItems()
    {
        return self::where('is_active', true)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->get();
    }
}
