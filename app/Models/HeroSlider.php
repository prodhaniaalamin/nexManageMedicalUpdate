<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlider extends Model
{
    protected $fillable = [
        'type',
        'is_active',
        'title',
        'description',
        'button_text_1',
        'button_text_2',
        'button_url_1',
        'button_url_2',
        'image_path',
        'video_path',
        'order_index'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order_index' => 'integer'
    ];

    // Get active slider by type
    public static function getActiveSlider($type = null)
    {
        $query = self::where('is_active', true);
        
        if ($type) {
            $query->where('type', $type);
        }
        
        return $query->orderBy('order_index')->get();
    }



    // Deactivate all sliders of other types when activating one
    public function activateSlider()
    {
        // Deactivate all other types
        self::where('type', '!=', $this->type)->update(['is_active' => false]);
        
        // Activate this slider
        $this->update(['is_active' => true]);
    }
}
