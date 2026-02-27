<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Models\HeroSlider;
use App\Models\ContactMessage;
use App\Models\Quote;

use App\Models\PortfolioItem;
use App\Models\Blog;
use App\Models\Video;
use App\Models\Image;
use App\Models\Testimonial;
use App\Models\CaseStudy;
use App\Models\Pricing;
use App\Models\Product;
use Illuminate\Support\Facades\Artisan;
use App\Models\Doctor;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stats = [
            'hero_sliders' => HeroSlider::count(),
            'doctors' => Doctor::count(),
            'contact_messages' => ContactMessage::count(),
            'quotes' => Quote::count(),
            'appointments' => Appointment::count(),

            'portfolio_items' => PortfolioItem::count(),
            'blogs' => Blog::count(),
            'videos' => Video::count(),
            'images' => Image::count(),
            'testimonials' => Testimonial::count(),
            'case_studies' => CaseStudy::count(),
            'pricing_plans' => Pricing::count(),
            'products' => Product::count(),
            'total_users' => User::count(),
            'active_users' => User::whereNotNull('email_verified_at')->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_users_this_month' => User::whereMonth('created_at', now()->month)->count(),
        ];

        $settings = WebsiteSetting::getSettings();

        return view('admin.dashboard', compact('stats', 'settings'));
    }

    public function websiteSettings()
    {
        return view('admin.website-settings');
    }
    
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            return response()->json([
                'success' => true,
                'message' => 'Cache cleared successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error clearing cache: ' . $e->getMessage()
            ]);
        }
    }
    
    public function clearRoute()
    {
        try {
            Artisan::call('route:clear');
            return response()->json([
                'success' => true,
                'message' => 'Route cache cleared successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error clearing route cache: ' . $e->getMessage()
            ]);
        }
    }
    

    public function clearView()
    {
        try {
            Artisan::call('view:clear');
            return response()->json([
                'success' => true,
                'message' => 'View cache cleared successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error clearing view cache: ' . $e->getMessage()
            ]);
        }
    }
}
