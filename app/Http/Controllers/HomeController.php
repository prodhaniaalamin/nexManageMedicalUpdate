<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Models\DoctorsSetting;
use App\Models\DoctorDepartment;
use App\Models\Doctor;
use App\Models\ContactSetting;
use App\Models\HeroSlider;
use App\Models\ContactMessage;
use App\Models\AboutUs;
use App\Models\AboutMe;
use App\Models\PortfolioSetting;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\Testimonial;
use App\Models\CaseStudy;
use App\Models\ProductCategory;
use App\Models\AnnouncementPopup;
use App\Models\Client;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        
        // Get active hero slider
        $activeSlider = HeroSlider::where('is_active', true)->first();
        
        // Get active announcement popup
        $activePopup = AnnouncementPopup::where('is_active', true)->first();
        
        // Get clients title (first record with title)
        $clientsTitle = Client::whereNotNull('title')->first();
        
        // Get client images (records with images only)
        $clientImages = Client::whereNotNull('image')->orderBy('created_at', 'desc')->get();
        
        // Get about us data
        $aboutUs = AboutUs::first();
        
        // Get services data
        $services = \App\Models\Service::getServiceData();
        
        // Get portfolio data
        $portfolio = PortfolioSetting::getSettings();
        $portfolioItems = PortfolioItem::with('category')->active()->ordered()->get();
        $categories = PortfolioCategory::active()->get();
        
        // Get approved testimonials
        $testimonials = Testimonial::where('status', 'approved')
                                  ->where('name', '!=', 'Page Settings')
                                  ->latest()
                                  ->get();
        
        // Get pricing data
        $pricings = \App\Models\Pricing::where('category', 'pricing')
                                      ->orderBy('is_most_popular', 'desc')
                                      ->orderBy('created_at', 'asc')
                                      ->get();
        
        // Get page info for pricing section
        $pricingPageInfo = \App\Models\Pricing::where('category', 'page-info')->first();
        
        // Get published blog posts
        $blogs = \App\Models\Blog::where('h1title', '!=', null)
                                ->where('h3title', '!=', null)
                                ->whereNotNull('description')
                                ->withCount('comments')
                                ->latest()
                                ->get();
        
        // Get blog categories
        $blogCategories = \App\Models\BlogCategory::active()
                                                  ->orderBy('sort_order')
                                                  ->orderBy('name')
                                                  ->get(['id', 'name', 'slug']);
        
        // Get page info for blog section
        $blogPageInfo = \App\Models\Blog::whereNotNull('page_header')->first();
        
        // Appointment: doctors list for homepage modal
        $appointmentDoctors = [];
        try {
            $appointmentDoctors = Doctor::active()->ordered()->get(['id', 'name'])->map(function ($d) {
                return ['id' => $d->id, 'name' => $d->name];
            })->all();
        } catch (\Throwable $e) {
            $appointmentDoctors = [];
        }
        
        // Doctors section for homepage
        $homeDoctors = [];
        $doctorsHeading = null;
        $doctorsTitle = null;
        try {
            $pageDoctors = DoctorsSetting::getSettings();
            $doctorsHeading = $pageDoctors->section_heading ?: 'Our Doctors';
            $doctorsTitle = $pageDoctors->section_title ?: 'Meet our experienced and compassionate medical team';
            $homeDoctors = Doctor::with('department')->active()->ordered()->take(4)->get()->map(function ($d) {
                return [
                    'id' => $d->id,
                    'name' => $d->name,
                    'designation' => $d->designation,
                    'duty_time' => $d->duty_time,
                    'department' => $d->department?->name ?? 'General',
                    'photo' => $d->photo_url,
                ];
            })->all();
        } catch (\Throwable $e) {
            $homeDoctors = [];
        }
        
        $insurancePageInfo = \App\Models\Insurance::getPageSettings();
        $insuranceItems = \App\Models\Insurance::latest()->get(['logo', 'title', 'link']);
        
        return view('home', compact('settings', 'activeSlider', 'activePopup', 'clientsTitle', 'clientImages', 'aboutUs', 'services', 'portfolio', 'portfolioItems', 'categories', 'testimonials', 'pricings', 'blogs', 'blogCategories', 'pricingPageInfo', 'blogPageInfo', 'appointmentDoctors', 'homeDoctors', 'doctorsHeading', 'doctorsTitle', 'insurancePageInfo', 'insuranceItems'));
    }

    /**
     * Display the aboutme page.
     *
     * @return \Illuminate\View\View
     */
    public function aboutme()
    {
        $settings = WebsiteSetting::getSettings();
        $aboutMe = AboutMe::getSettings();
        return view('aboutme', compact('settings', 'aboutMe'));
    }

    /**
     * Display the aboutus page.
     *
     * @return \Illuminate\View\View
     */
    public function aboutus()
    {
        $settings = WebsiteSetting::getSettings();
        $aboutUs = AboutUs::getSettings();
        return view('aboutus', compact('settings', 'aboutUs'));
    }

    /**
     * Display the portfolio page.
     *
     * @return \Illuminate\View\View
     */
    public function portfolio()
    {
        $settings = WebsiteSetting::getSettings();
        $portfolio = PortfolioSetting::getSettings();
        $portfolioItems = PortfolioItem::with('category')->active()->ordered()->get();
        $categories = PortfolioCategory::active()->get();
        
        return view('portfolio', compact('settings', 'portfolio', 'portfolioItems', 'categories'));
    }

    /**
     * Display the portfolio details page.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function portfolioDetails($id)
    {
        $settings = WebsiteSetting::getSettings();
        
        // Find portfolio item by ID
        $portfolioItem = PortfolioItem::with('category')->active()->find($id);
        
        if ($portfolioItem) {
            $project = [
                'title' => $portfolioItem->h2_heading,
                'image' => $portfolioItem->thumbnail_url,
                'date' => $portfolioItem->formatted_date,
                'client' => $portfolioItem->client,
                'website' => $portfolioItem->website,
                'location' => $portfolioItem->location,
                'description' => $portfolioItem->description
            ];
        } else {
            // Fallback to default if not found
            $project = [
                'title' => 'Project Not Found',
                'image' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'date' => 'N/A',
                'client' => 'N/A',
                'website' => '#',
                'location' => 'N/A',
                'description' => 'The requested portfolio item was not found.'
            ];
        }
        
        return view('portfolio-details', compact('settings', 'project', 'id'));
    }

    protected function getMockDoctors()
    {
        $departments = [
            'Cardiology',
            'Neurology',
            'Orthopedics',
            'Pediatrics',
            'Dermatology'
        ];
        $doctors = [
            [
                'id' => 1,
                'name' => 'Dr. Ayesha Rahman',
                'designation' => 'Senior Cardiologist',
                'department' => 'Cardiology',
                'photo' => 'https://images.unsplash.com/photo-1550831107-1553da8c8464?q=80&w=1200&auto=format&fit=crop',
                'short_description' => 'Expert in interventional cardiology with 15+ years experience.',
                'social' => [
                    'facebook' => '#',
                    'twitter' => '#',
                    'linkedin' => '#'
                ]
            ],
            [
                'id' => 2,
                'name' => 'Dr. Karim Hasan',
                'designation' => 'Consultant Neurologist',
                'department' => 'Neurology',
                'photo' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=1200&auto=format&fit=crop',
                'short_description' => 'Specializes in movement disorders and stroke management.',
                'social' => [
                    'facebook' => '#',
                    'twitter' => '#',
                    'linkedin' => '#'
                ]
            ],
            [
                'id' => 3,
                'name' => 'Dr. Nabila Chowdhury',
                'designation' => 'Orthopedic Surgeon',
                'department' => 'Orthopedics',
                'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=1200&auto=format&fit=crop',
                'short_description' => 'Knee and hip replacement specialist.',
                'social' => [
                    'facebook' => '#',
                    'twitter' => '#',
                    'linkedin' => '#'
                ]
            ],
            [
                'id' => 4,
                'name' => 'Dr. Rafiul Islam',
                'designation' => 'Pediatrician',
                'department' => 'Pediatrics',
                'photo' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=1200&auto=format&fit=crop',
                'short_description' => 'Child health and vaccination expert.',
                'social' => [
                    'facebook' => '#',
                    'twitter' => '#',
                    'linkedin' => '#'
                ]
            ],
            [
                'id' => 5,
                'name' => 'Dr. Samira Akter',
                'designation' => 'Dermatologist',
                'department' => 'Dermatology',
                'photo' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?q=80&w=1200&auto=format&fit=crop',
                'short_description' => 'Treats skin and hair disorders with modern therapies.',
                'social' => [
                    'facebook' => '#',
                    'twitter' => '#',
                    'linkedin' => '#'
                ]
            ],
            [
                'id' => 6,
                'name' => 'Dr. Mehedi Hasan',
                'designation' => 'Interventional Cardiologist',
                'department' => 'Cardiology',
                'photo' => 'https://images.unsplash.com/photo-1527613426441-4da17471b66d?q=80&w=1200&auto=format&fit=crop',
                'short_description' => 'Coronary angioplasty and stenting specialist.',
                'social' => [
                    'facebook' => '#',
                    'twitter' => '#',
                    'linkedin' => '#'
                ]
            ]
        ];
        return compact('departments', 'doctors');
    }

    public function doctors()
    {
        $settings = WebsiteSetting::getSettings();
        try {
            $page = DoctorsSetting::getSettings();
            $departments = DoctorDepartment::active()->orderBy('name')->pluck('name')->all();
            $doctors = Doctor::with('department')->active()->ordered()->get()->map(function ($d) {
                return [
                    'id' => $d->id,
                    'name' => $d->name,
                    'designation' => $d->designation,
                    'duty_time' => $d->duty_time,
                    'department' => $d->department?->name ?? 'General',
                    'photo' => $d->photo_url,
                    'short_description' => Str::limit($d->description ?? '', 120),
                    'social' => $d->social_links ?? []
                ];
            })->all();
            return view('doctors', [
                'settings' => $settings,
                'page' => $page,
                'departments' => $departments,
                'doctors' => $doctors
            ]);
        } catch (\Throwable $e) {
            $data = $this->getMockDoctors();
            $page = [
                'page_header' => 'Our Doctors',
                'page_description' => 'Meet our experienced and compassionate medical team',
                'seo_title' => 'Doctors - NexManage',
                'seo_meta_description' => 'Find specialists by department and explore doctor profiles.'
            ];
            return view('doctors', [
                'settings' => $settings,
                'page' => $page,
                'departments' => $data['departments'],
                'doctors' => $data['doctors']
            ]);
        }
    }

    public function doctorDetails($id)
    {
        $settings = WebsiteSetting::getSettings();
        try {
            $d = Doctor::with('department')->active()->findOrFail((int)$id);
            $all = Doctor::active()->ordered()->get(['id', 'name'])->map(function ($x) {
                return ['id' => $x->id, 'name' => $x->name];
            })->all();
            $doctor = [
                'id' => $d->id,
                'name' => $d->name,
                'designation' => $d->designation,
                'department' => $d->department?->name ?? 'General',
                'photo' => $d->photo_url,
                'short_description' => Str::limit($d->description ?? '', 160),
                'social' => $d->social_links ?? []
            ];
            $related = Doctor::with('department')
                ->active()
                ->where('department_id', $d->department_id)
                ->where('id', '!=', $d->id)
                ->ordered()
                ->get()
                ->map(function ($r) {
                    return [
                        'id' => $r->id,
                        'name' => $r->name,
                        'designation' => $r->designation,
                        'department' => $r->department?->name ?? 'General',
                        'photo' => $r->photo_url,
                        'short_description' => Str::limit($r->description ?? '', 120),
                        'social' => $r->social_links ?? []
                    ];
                })->all();
            return view('doctor-details', [
                'settings' => $settings,
                'allDoctors' => $all,
                'doctor' => $doctor,
                'relatedDoctors' => $related
            ]);
        } catch (\Throwable $e) {
            $data = $this->getMockDoctors();
            $doctor = collect($data['doctors'])->firstWhere('id', (int)$id);
            if (!$doctor) {
                abort(404);
            }
            $all = collect($data['doctors'])->map(fn($x) => ['id' => $x['id'], 'name' => $x['name']])->all();
            $related = collect($data['doctors'])
                ->where('department', $doctor['department'])
                ->where('id', '!=', $doctor['id'])
                ->values()
                ->all();
            return view('doctor-details', [
                'settings' => $settings,
                'allDoctors' => $all,
                'doctor' => $doctor,
                'relatedDoctors' => $related
            ]);
        }
    }


    /**
     * Display the blog page.
     *
     * @return \Illuminate\View\View
     */
    public function blog()
    {
        $settings = WebsiteSetting::getSettings();
        
        // Get published blog posts
        $blogs = \App\Models\Blog::where('h1title', '!=', null)
                                ->where('h3title', '!=', null)
                                ->whereNotNull('description')
                                ->withCount('comments')
                                ->latest()
                                ->get();
        
        // Get categories
        $categories = \App\Models\BlogCategory::active()
                                              ->orderBy('sort_order')
                                              ->orderBy('name')
                                              ->get(['id', 'name', 'slug']);
        
        // Get page info
        $pageInfo = \App\Models\Blog::whereNotNull('page_header')->first();
        
        return view('blog', compact('settings', 'blogs', 'categories', 'pageInfo'));
    }

    /**
     * Display the blog detail page.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function blogDetails($id)
    {
        $settings = WebsiteSetting::getSettings();
        
        // Get the specific blog post
        $blog = \App\Models\Blog::where('id', $id)
                               ->where('h1title', '!=', null)
                               ->where('h3title', '!=', null)
                               ->whereNotNull('description')
                               ->withCount('comments')
                               ->firstOrFail();
        
        // Get related blog posts from the same category
        $relatedBlogs = \App\Models\Blog::where('category_id', $blog->category_id)
                                       ->where('id', '!=', $blog->id)
                                       ->where('h1title', '!=', null)
                                       ->where('h3title', '!=', null)
                                       ->whereNotNull('description')
                                       ->latest()
                                       ->take(5)
                                       ->get();
        
        // Get previous blog post
        $previousBlog = \App\Models\Blog::where('id', '<', $blog->id)
                                       ->where('h1title', '!=', null)
                                       ->where('h3title', '!=', null)
                                       ->whereNotNull('description')
                                       ->orderBy('id', 'desc')
                                       ->first();
        
        // Get next blog post
        $nextBlog = \App\Models\Blog::where('id', '>', $blog->id)
                                   ->where('h1title', '!=', null)
                                   ->where('h3title', '!=', null)
                                   ->whereNotNull('description')
                                   ->orderBy('id', 'asc')
                                   ->first();
        
        // Get approved comments for this blog
        $comments = $blog->comments;
        
        return view('blog-details', compact('settings', 'blog', 'relatedBlogs', 'previousBlog', 'nextBlog', 'comments'));
    }

    /**
     * Display the service page.
     *
     * @return \Illuminate\View\View
     */
    public function service()
    {
        $settings = WebsiteSetting::getSettings();
        $services = \App\Models\Service::getServiceData();
        return view('service', compact('settings', 'services'));
    }

    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        $settings = WebsiteSetting::getSettings();
        $contactSettings = ContactSetting::getSettings();
        return view('contact', compact('settings', 'contactSettings'));
    }



    /**
     * Display the video page.
     *
     * @return \Illuminate\View\View
     */
    public function video()
    {
        $settings = WebsiteSetting::getSettings();
        $videos = \App\Models\Video::latest()->get();
        $pageInfo = \App\Models\Video::getPageSettings();
        return view('video', compact('settings', 'videos', 'pageInfo'));
    }

    /**
     * Increment video view count.
     *
     * @param \App\Models\Video $video
     * @return \Illuminate\Http\JsonResponse
     */
    public function incrementVideoView(\App\Models\Video $video)
    {
        $video->increment('viewcount');
        
        return response()->json([
            'success' => true,
            'viewcount' => $video->viewcount
        ]);
    }

    /**
     * Display the gallery page.
     *
     * @return \Illuminate\View\View
     */
    public function gallery()
    {
        $settings = WebsiteSetting::getSettings();
        $images = \App\Models\Image::latest()->get();
        $pageInfo = \App\Models\Image::getPageSettings();
        return view('gallery', compact('settings', 'images', 'pageInfo'));
    }

    /**
     * Display the testimonial page.
     *
     * @return \Illuminate\View\View
     */
    public function testimonial()
    {
        $settings = WebsiteSetting::getSettings();
        $pageInfo = \App\Models\Testimonial::getPageSettings();
        $testimonials = \App\Models\Testimonial::where('status', 'approved')
                                              ->where('name', '!=', 'Page Settings')
                                              ->latest()
                                              ->get();
        return view('testimonial', compact('settings', 'pageInfo', 'testimonials'));
    }

    /**
     * Display the case study page.
     *
     * @return \Illuminate\View\View
     */
    public function caseStudy()
    {
        $settings = WebsiteSetting::getSettings();
        $caseStudies = CaseStudy::where('category', '!=', 'page-info')->latest()->get();
        $pageInfo = CaseStudy::where('category', 'page-info')->first();
        
        return view('case-study', compact('settings', 'caseStudies', 'pageInfo'));
    }

    /**
     * Display the case study detail page.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function caseStudyDetail($id)
    {
        $settings = WebsiteSetting::getSettings();
        $caseStudy = CaseStudy::where('category', '!=', 'page-info')->findOrFail($id);
        
        return view('case-study-detail', compact('settings', 'caseStudy'));
    }

    /**
     * Display the pricing page.
     *
     * @return \Illuminate\View\View
     */
    public function pricing()
    {
        $settings = WebsiteSetting::getSettings();
        
        // Get page info for pricing page
        $pageInfo = \App\Models\Pricing::where('category', 'page-info')->first();
        
        // Get all pricing plans
        $pricings = \App\Models\Pricing::where('category', 'pricing')
                                      ->orderBy('is_most_popular', 'desc')
                                      ->orderBy('created_at', 'asc')
                                      ->get();
        
        return view('pricing', compact('settings', 'pageInfo', 'pricings'));
    }

    /**
     * Display the product catalog page.
     *
     * @return \Illuminate\View\View
     */
    public function product()
    {
        $settings = WebsiteSetting::getSettings();
        
        // Fetch products from database with their categories
        $products = \App\Models\Product::with('category')->get();
        
        // Get all categories from database
        $categories = \App\Models\ProductCategory::all();
        
        // Get page info from the first product (used for page settings)
        $pageInfo = \App\Models\Product::first();
        
        return view('product', compact('settings', 'products', 'categories', 'pageInfo'));
    }

    /**
     * Display the product detail page.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function productDetail($id)
    {
        $settings = WebsiteSetting::getSettings();
        
        // Fetch product from database with category relationship
        $product = \App\Models\Product::with('category')->find($id);
        
        if (!$product) {
            abort(404);
        }
        
        // Fetch related products from the same category (excluding current product)
        $relatedProducts = \App\Models\Product::where('product_category_id', $product->product_category_id)
                                                ->where('id', '!=', $product->id)
                                                ->limit(6)
                                                ->get();
        
        // Fetch all product categories
        $categories = \App\Models\ProductCategory::all();
        
        return view('product-detail', compact('settings', 'product', 'relatedProducts', 'categories'));
    }

    public function insurance()
    {
        $settings = WebsiteSetting::getSettings();
        $pageInfo = \App\Models\Insurance::getPageSettings();
        $items = \App\Models\Insurance::latest()->get();
        return view('insurance', compact('settings', 'pageInfo', 'items'));
    }

    /**
     * Store a new testimonial from frontend.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeTestimonial(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'post' => 'required|string|max:255',
            'message' => 'required|string|max:350',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['name', 'post', 'message', 'rating']);
        $data['status'] = 'pending';

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('testimonials', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        Testimonial::create($data);

        return redirect()->route('testimonial')->with('success', 'Thank you for your testimonial! It will be reviewed and published soon.');
    }
}
