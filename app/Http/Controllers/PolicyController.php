<?php

namespace App\Http\Controllers;

use App\Models\SitePolicy;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    /**
     * Display the Terms of Service page
     */
    public function terms()
    {
        $policy = SitePolicy::where('type', 'terms_of_service')->first();
        
        if (!$policy) {
            abort(404, 'Terms of Service not found');
        }
        
        return view('terms', compact('policy'));
    }
    
    /**
     * Display the Privacy Policy page
     */
    public function privacy()
    {
        $policy = SitePolicy::where('type', 'privacy_policy')->first();
        
        if (!$policy) {
            abort(404, 'Privacy Policy not found');
        }
        
        return view('privacy', compact('policy'));
    }
    
    /**
     * Display the Cookie Policy page
     */
    public function cookie()
    {
        $policy = SitePolicy::where('type', 'cookie_policy')->first();
        
        if (!$policy) {
            abort(404, 'Cookie Policy not found');
        }
        
        return view('cookie', compact('policy'));
    }
    
    /**
     * Display the Legal Disclaimer page
     */
    public function legal()
    {
        $policy = SitePolicy::where('type', 'legal_disclaimer')->first();
        
        if (!$policy) {
            abort(404, 'Legal Disclaimer not found');
        }
        
        return view('legal', compact('policy'));
    }
}