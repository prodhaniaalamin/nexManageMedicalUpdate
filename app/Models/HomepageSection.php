<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'is_active',
        'sort_order',
        'description'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    // Scope for active sections
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for ordered sections
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('display_name');
    }

    // Get sections ordered by sort_order
    public static function getOrderedSections()
    {
        return self::ordered()->get();
    }

    // Get active sections only
    public static function getActiveSections()
    {
        return self::active()->ordered()->get();
    }

    // Get only active sections (alias for backward compatibility)
    public static function getActiveOnly()
    {
        return self::getActiveSections();
    }

    // Get all sections with their visibility status
    public static function getAllSections()
    {
        return self::ordered()->get();
    }

    // Toggle section visibility
    public function toggleVisibility()
    {
        $this->is_active = !$this->is_active;
        $this->save();
        return $this;
    }

    // Update section order
    public function updateOrder($newOrder)
    {
        $this->sort_order = $newOrder;
        $this->save();
        return $this;
    }

    // Check if section is active
    public function isActive()
    {
        return $this->is_active;
    }

    // Get section by name
    public static function getByName($name)
    {
        return self::where('name', $name)->first();
    }

    // Check if section with name is active
    public static function isNameActive($name)
    {
        $section = self::getByName($name);
        return $section ? $section->isActive() : false;
    }

    // Seed default sections
    public static function seedDefaultSections()
    {
        $defaultSections = [
            [
                'name' => 'hero',
                'display_name' => 'Hero Section',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'about',
                'display_name' => 'About Section',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'services',
                'display_name' => 'Services Section',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'doctors',
                'display_name' => 'Doctors Section',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'portfolio',
                'display_name' => 'Portfolio Section',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'testimonials',
                'display_name' => 'Testimonials Section',
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'blog',
                'display_name' => 'Blog Section',
                'is_active' => true,
                'sort_order' => 7
            ],
            [
                'name' => 'contact',
                'display_name' => 'Contact Section',
                'is_active' => true,
                'sort_order' => 8
            ]
        ];

        foreach ($defaultSections as $section) {
            self::firstOrCreate(
                ['name' => $section['name']],
                $section
            );
        }
    }
}
