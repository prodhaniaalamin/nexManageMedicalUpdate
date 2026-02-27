<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePolicy extends Model
{
    protected $fillable = [
        'type',
        'seo_title',
        'seo_meta_description',
        'page_header',
        'page_title',
        'description'
    ];

    // Policy types constants
    const TYPE_TERMS_OF_SERVICE = 'terms_of_service';
    const TYPE_PRIVACY_POLICY = 'privacy_policy';
    const TYPE_COOKIE_POLICY = 'cookie_policy';
    const TYPE_LEGAL_DISCLAIMER = 'legal_disclaimer';

    // Get all policy types
    public static function getPolicyTypes()
    {
        return [
            self::TYPE_TERMS_OF_SERVICE => 'Terms of Service',
            self::TYPE_PRIVACY_POLICY => 'Privacy Policy',
            self::TYPE_COOKIE_POLICY => 'Cookie Policy',
            self::TYPE_LEGAL_DISCLAIMER => 'Legal Disclaimer'
        ];
    }

    // Get policy by type
    public static function getByType($type)
    {
        return self::where('type', $type)->first();
    }

    // Get formatted type name
    public function getFormattedTypeAttribute()
    {
        $types = self::getPolicyTypes();
        return $types[$this->type] ?? $this->type;
    }
}
