<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnouncementPopup extends Model
{
    protected $fillable = [
        'image',
        'h1title',
        'ptitle',
        'btntext',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public static function getActivePopup()
    {
        return self::where('is_active', true)->first();
    }

    public static function hasActivePopup()
    {
        return self::where('is_active', true)->exists();
    }
}
