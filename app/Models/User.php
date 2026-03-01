<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_image',
        'status',
        'role_id',
        'permissions',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function isAdmin(): bool
    {
        return ($this->role && strtolower($this->role->name) === 'admin') || $this->id === 1;
    }

    public function hasPermission(string $key): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        $perms = $this->permissions ?? [];
        return in_array($key, $perms, true);
    }

    public static function availablePermissions(): array
    {
        return [
            'dashboard' => 'Dashboard',
            'hero-slider' => 'Hero Slider',
            'about-us' => 'About Us',
            'about-me' => 'About Me',
            'services' => 'Services',
            'portfolio' => 'Portfolio',
            'doctors' => 'Doctors',
            'blog' => 'Blog',
            'video-gallery' => 'Video Gallery',
            'image-gallery' => 'Image Gallery',
            'insurance' => 'Insurance',
            'testimonial' => 'Testimonial',
            'case-study' => 'Case Study',
            'pricing' => 'Pricing',
            'product' => 'Product',
            'contact' => 'Contact',
            'appointments' => 'Appointments',
            'quotes' => 'Quote Requests',
            'announcement-popup' => 'Announcement Popup',
            'clients' => 'Clients',
            'website-settings' => 'Website Settings',
            'section-menu-customize' => 'Section & Menu Customize',
            'clear-optimize' => 'Clear & Optimize',
            'site-policies' => 'Site Policies',
            'users' => 'Users',
            'users.manage' => 'Manage Users',
        ];
    }
}
