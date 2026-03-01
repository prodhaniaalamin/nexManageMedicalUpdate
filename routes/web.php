<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\AboutMeController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SectionMenuController;
use App\Http\Controllers\Admin\InsuranceController;
use App\Http\Controllers\PolicyController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index']);
Route::get('/aboutme', [HomeController::class, 'aboutme']);
Route::get('/aboutus', [HomeController::class, 'aboutus']);
Route::get('/portfolio', [HomeController::class, 'portfolio']);
Route::get('/portfolio/details/{id}', [HomeController::class, 'portfolioDetails'])->name('portfolio.details');
Route::get('/doctors', [HomeController::class, 'doctors'])->name('doctors');
Route::get('/doctors/details/{id}', [HomeController::class, 'doctorDetails'])->name('doctors.details');
Route::post('/appointments', [\App\Http\Controllers\AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/service', [HomeController::class, 'service']);
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/blog/details/{id}', [HomeController::class, 'blogDetails'])->name('blog.details');
Route::post('/blog/{id}/comment', [BlogController::class, 'storeComment'])->name('blog.comment.store');
Route::get('/contact', [HomeController::class, 'contact']);
Route::post('/contact/submit', [ContactController::class, 'submitContact'])->name('contact.submit');

// Legal Pages Routes
Route::get('/terms', [PolicyController::class, 'terms'])->name('terms');
Route::get('/privacy', [PolicyController::class, 'privacy'])->name('privacy');
Route::get('/cookie', [PolicyController::class, 'cookie'])->name('cookie');
Route::get('/legal', [PolicyController::class, 'legal'])->name('legal');

// API Routes for frontend
Route::get('/api/hero-slider/active', [HeroSliderController::class, 'getActiveSlider'])->name('api.hero-slider.active');



// Simple test route to verify routing works
Route::post('/simple-test', function() {
    \Log::info('Simple test route hit!');
    file_put_contents(storage_path('app/simple_test.txt'), 'Simple test route works at: ' . now());
    return response()->json(['status' => 'success', 'message' => 'Simple test works']);
});

// Pages Routes
Route::get('/video', [HomeController::class, 'video']);
Route::post('/video/{video}/increment-view', [HomeController::class, 'incrementVideoView']);
Route::get('/gallery', [HomeController::class, 'gallery']);
Route::get('/testimonial', [HomeController::class, 'testimonial'])->name('testimonial');
Route::post('/testimonial/submit', [App\Http\Controllers\HomeController::class, 'storeTestimonial'])->name('testimonial.submit');

// Quote Routes
Route::post('/quotes', [App\Http\Controllers\Admin\QuoteController::class, 'store'])->name('quotes.store');
Route::get('/case-study', [HomeController::class, 'caseStudy'])->name('case-study');
Route::get('/case-study/detail/{id}', [HomeController::class, 'caseStudyDetail'])->name('case-study.detail');
Route::get('/pricing', [HomeController::class, 'pricing']);
Route::get('/product', [HomeController::class, 'product'])->name('product');
Route::get('/product/{id}', [HomeController::class, 'productDetail'])->name('product.detail');
Route::get('/insurance', [HomeController::class, 'insurance'])->name('insurance');

// User Dashboard (Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'check.user.status'])->name('dashboard');

Route::middleware(['auth', 'check.user.status'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin root redirect to login
    Route::get('/', function () {
        return redirect()->route('admin.login');
    });
    
    // Authentication Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard Routes (Protected)
    Route::middleware(['auth', 'check.user.status'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/website-settings', [WebsiteSettingController::class, 'index'])->name('website-settings');
        Route::post('/website-settings', [WebsiteSettingController::class, 'update'])->name('website-settings.update');
        Route::post('/website-settings/colors', [WebsiteSettingController::class, 'updateColors'])->name('website-settings.colors');
        Route::post('/website-settings/layout', [WebsiteSettingController::class, 'updateLayout'])->name('website-settings.layout');

        
        // Hero Slider routes
    Route::get('/hero-slider', [HeroSliderController::class, 'index'])->name('hero-slider');
    Route::post('/hero-slider', [HeroSliderController::class, 'store'])->name('hero-slider.store');
    Route::put('/hero-slider/{heroSlider}', [HeroSliderController::class, 'update'])->name('hero-slider.update');
    Route::delete('/hero-slider/{heroSlider}', [HeroSliderController::class, 'destroy'])->name('hero-slider.destroy');
    Route::post('/hero-slider/{heroSlider}/toggle', [HeroSliderController::class, 'toggleStatus'])->name('hero-slider.toggle');
    Route::post('/hero-slider/update-order', [HeroSliderController::class, 'updateOrder'])->name('hero-slider.update-order');
    
        // About Us routes
        Route::get('/aboutus', [AboutUsController::class, 'index'])->name('aboutus');
        Route::post('/aboutus/info', [AboutUsController::class, 'updateAboutUsInfo'])->name('aboutus.info');
        Route::post('/aboutus/company', [AboutUsController::class, 'updateAboutCompany'])->name('aboutus.company');
        
        // About Cards routes
        Route::post('/aboutus/cards', [AboutUsController::class, 'storeAboutCard'])->name('aboutus.cards.store');
        Route::put('/aboutus/cards/{id}', [AboutUsController::class, 'updateAboutCard'])->name('aboutus.cards.update');
        Route::delete('/aboutus/cards/{id}', [AboutUsController::class, 'deleteAboutCard'])->name('aboutus.cards.delete');
        Route::get('/aboutus/cards/{id}/delete', [AboutUsController::class, 'deleteAboutCard'])->name('aboutus.cards.delete.get');
        
        // Achievements routes
        Route::post('/aboutus/achievements/settings', [AboutUsController::class, 'updateAchievementSettings'])->name('aboutus.achievements.settings');
        Route::post('/aboutus/achievements', [AboutUsController::class, 'storeAchievement'])->name('aboutus.achievements.store');
        Route::put('/aboutus/achievements/{id}', [AboutUsController::class, 'updateAchievement'])->name('aboutus.achievements.update');
        Route::delete('/aboutus/achievements/{id}', [AboutUsController::class, 'deleteAchievement'])->name('aboutus.achievements.delete');
        Route::get('/aboutus/achievements/{id}/delete', [AboutUsController::class, 'deleteAchievement'])->name('aboutus.achievements.delete.get');
        
        // Teams routes
        Route::post('/aboutus/teams/settings', [AboutUsController::class, 'updateTeamSettings'])->name('aboutus.teams.settings');
        Route::post('/aboutus/teams', [AboutUsController::class, 'storeTeam'])->name('aboutus.teams.store');
        Route::put('/aboutus/teams/{id}', [AboutUsController::class, 'updateTeam'])->name('aboutus.teams.update');
        Route::delete('/aboutus/teams/{id}', [AboutUsController::class, 'deleteTeam'])->name('aboutus.teams.delete');
        Route::get('/aboutus/teams/{id}/delete', [AboutUsController::class, 'deleteTeam'])->name('aboutus.teams.delete.get');
        
        // Our Journey routes
        Route::post('/aboutus/journeys/settings', [AboutUsController::class, 'updateJourneySettings'])->name('aboutus.journeys.settings');
        Route::post('/aboutus/journeys', [AboutUsController::class, 'storeJourney'])->name('aboutus.journeys.store');
        Route::put('/aboutus/journeys/{id}', [AboutUsController::class, 'updateJourney'])->name('aboutus.journeys.update');
        Route::delete('/aboutus/journeys/{id}', [AboutUsController::class, 'deleteJourney'])->name('aboutus.journeys.delete');
        Route::get('/aboutus/journeys/{id}/delete', [AboutUsController::class, 'deleteJourney'])->name('aboutus.journeys.delete.get');
    
        // About Me routes
        Route::get('/aboutme', [AboutMeController::class, 'index'])->name('aboutme');
        Route::post('/aboutme/info', [AboutMeController::class, 'updateAboutMeInfo'])->name('aboutme.info');
        Route::post('/aboutme/aboutme', [AboutMeController::class, 'updateAboutMe'])->name('aboutme.aboutme');
        
        // Education routes
        Route::post('/aboutme/education/settings', [AboutMeController::class, 'updateEducationSettings'])->name('aboutme.education.settings');
        Route::post('/aboutme/education', [AboutMeController::class, 'storeEducation'])->name('aboutme.education.store');
        Route::put('/aboutme/education/{id}', [AboutMeController::class, 'updateEducation'])->name('aboutme.education.update');
        Route::get('/aboutme/education/{id}/delete', [AboutMeController::class, 'deleteEducation'])->name('aboutme.education.delete');
        
        // Experience routes
        Route::post('/aboutme/experience/settings', [AboutMeController::class, 'updateExperienceSettings'])->name('aboutme.experience.settings');
        Route::post('/aboutme/experience', [AboutMeController::class, 'storeExperience'])->name('aboutme.experience.store');
        Route::put('/aboutme/experience/{id}', [AboutMeController::class, 'updateExperience'])->name('aboutme.experience.update');
        Route::get('/aboutme/experience/{id}/delete', [AboutMeController::class, 'deleteExperience'])->name('aboutme.experience.delete');
        
        // Skills routes
        Route::post('/aboutme/skills/settings', [AboutMeController::class, 'updateSkillSettings'])->name('aboutme.skills.settings');
        Route::post('/aboutme/skills', [AboutMeController::class, 'storeSkill'])->name('aboutme.skills.store');
        Route::put('/aboutme/skills/{id}', [AboutMeController::class, 'updateSkill'])->name('aboutme.skills.update');
        Route::get('/aboutme/skills/{id}/delete', [AboutMeController::class, 'deleteSkill'])->name('aboutme.skills.delete');
        
        // Awards routes
        Route::post('/aboutme/awards/settings', [AboutMeController::class, 'updateAwardsSettings'])->name('aboutme.awards.settings');
        Route::post('/aboutme/awards', [AboutMeController::class, 'storeAward'])->name('aboutme.awards.store');
        Route::put('/aboutme/awards/{id}', [AboutMeController::class, 'updateAward'])->name('aboutme.awards.update');
        Route::get('/aboutme/awards/{id}/delete', [AboutMeController::class, 'deleteAward'])->name('aboutme.awards.delete');
    
        // Contact routes
        Route::get('/contact', [ContactController::class, 'index'])->name('contact');
        Route::post('/contact/page-info', [ContactController::class, 'updatePageInfo'])->name('contact.page-info');
        Route::post('/contact/contact-us', [ContactController::class, 'updateContactUs'])->name('contact.contact-us');
        Route::post('/contact/message/{message}/read', [ContactController::class, 'markAsRead'])->name('contact.message.read');
        Route::post('/contact/message/{message}/unread', [ContactController::class, 'markAsUnread'])->name('contact.message.unread');
        Route::delete('/contact/message/{message}', [ContactController::class, 'deleteMessage'])->name('contact.message.delete');
        Route::get('/contact/message/{message}/view', [ContactController::class, 'viewMessage'])->name('contact.message.view');
        
        // Announcement Popup routes
       Route::get('/announcement-popup', [\App\Http\Controllers\Admin\AnnouncementPopupController::class, 'index'])
    ->name('announcement-popup.index');
        Route::post('/announcement-popup', [\App\Http\Controllers\Admin\AnnouncementPopupController::class, 'store'])->name('announcement-popup.store');
        Route::put('/announcement-popup/{popup}', [\App\Http\Controllers\Admin\AnnouncementPopupController::class, 'update'])->name('announcement-popup.update');
        Route::delete('/announcement-popup/{popup}', [\App\Http\Controllers\Admin\AnnouncementPopupController::class, 'destroy'])->name('announcement-popup.destroy');
        
        // Clients routes
        Route::get('/clients', [\App\Http\Controllers\Admin\ClientController::class, 'index'])->name('clients.index');
        Route::post('/clients/title', [\App\Http\Controllers\Admin\ClientController::class, 'storeTitle'])->name('clients.title.store');
        Route::post('/clients/title/update', [\App\Http\Controllers\Admin\ClientController::class, 'updateTitle'])->name('clients.title.update');
        Route::post('/clients/image', [\App\Http\Controllers\Admin\ClientController::class, 'storeImage'])->name('clients.image.store');
        Route::put('/clients/{client}', [\App\Http\Controllers\Admin\ClientController::class, 'update'])->name('clients.update');
        Route::delete('/clients/{client}', [\App\Http\Controllers\Admin\ClientController::class, 'destroy'])->name('clients.destroy');
        
        // Services routes
        Route::get('/services', [ServiceController::class, 'index'])->name('services');
        Route::post('/services/page-info', [ServiceController::class, 'updatePageInfo'])->name('services.page-info');
        Route::post('/services/services-section', [ServiceController::class, 'updateServicesSection'])->name('services.services-section');
        Route::post('/services/services', [ServiceController::class, 'storeService'])->name('services.services.store');
        Route::put('/services/services/{id}', [ServiceController::class, 'updateService'])->name('services.services.update');
        Route::get('/services/services/{id}/delete', [ServiceController::class, 'deleteService'])->name('services.services.delete');
        Route::post('/services/process-section', [ServiceController::class, 'updateProcessSection'])->name('services.process-section');
        Route::post('/services/process', [ServiceController::class, 'storeProcess'])->name('services.process.store');
        Route::put('/services/process/{id}', [ServiceController::class, 'updateProcess'])->name('services.process.update');
        Route::get('/services/process/{id}/delete', [ServiceController::class, 'deleteProcess'])->name('services.process.delete');
        
        // Portfolio routes
        Route::get('/portfolio', [\App\Http\Controllers\Admin\PortfolioController::class, 'index'])->name('portfolio');
        Route::post('/portfolio/page-info', [\App\Http\Controllers\Admin\PortfolioController::class, 'updatePageInfo'])->name('portfolio.page-info');
        
        // Portfolio Category routes
        Route::post('/portfolio/category', [\App\Http\Controllers\Admin\PortfolioController::class, 'storeCategory'])->name('portfolio.category.store');
        Route::put('/portfolio/category/{id}', [\App\Http\Controllers\Admin\PortfolioController::class, 'updateCategory'])->name('portfolio.category.update');
        Route::delete('/portfolio/category/{id}', [\App\Http\Controllers\Admin\PortfolioController::class, 'deleteCategory'])->name('portfolio.category.delete');
        
        // Portfolio Item routes
        Route::post('/portfolio', [\App\Http\Controllers\Admin\PortfolioController::class, 'store'])->name('portfolio.store');
        Route::put('/portfolio/{id}', [\App\Http\Controllers\Admin\PortfolioController::class, 'update'])->name('portfolio.update');
        Route::delete('/portfolio/{id}', [\App\Http\Controllers\Admin\PortfolioController::class, 'delete'])->name('portfolio.delete');

        // Doctors routes
        Route::get('/doctors', [\App\Http\Controllers\Admin\DoctorsController::class, 'index'])->name('doctors');
        Route::post('/doctors/page-info', [\App\Http\Controllers\Admin\DoctorsController::class, 'updatePageInfo'])->name('doctors.page-info');
        Route::post('/doctors/department', [\App\Http\Controllers\Admin\DoctorsController::class, 'storeDepartment'])->name('doctors.department.store');
        Route::put('/doctors/department/{id}', [\App\Http\Controllers\Admin\DoctorsController::class, 'updateDepartment'])->name('doctors.department.update');
        Route::delete('/doctors/department/{id}', [\App\Http\Controllers\Admin\DoctorsController::class, 'deleteDepartment'])->name('doctors.department.delete');
        Route::post('/doctors', [\App\Http\Controllers\Admin\DoctorsController::class, 'storeDoctor'])->name('doctors.store');
        Route::put('/doctors/{id}', [\App\Http\Controllers\Admin\DoctorsController::class, 'updateDoctor'])->name('doctors.update');
        Route::delete('/doctors/{id}', [\App\Http\Controllers\Admin\DoctorsController::class, 'deleteDoctor'])->name('doctors.delete');
        Route::post('/doctors/{id}/toggle-status', [\App\Http\Controllers\Admin\DoctorsController::class, 'toggleStatus'])->name('doctors.toggle-status');
        Route::get('/doctors/{id}/edit', [\App\Http\Controllers\Admin\DoctorsController::class, 'edit'])->name('doctors.edit');
        
        // Appointments (Admin)
        Route::get('/appointments', [\App\Http\Controllers\Admin\AppointmentController::class, 'index'])->name('appointments.index');
        Route::post('/appointments/{appointment}/read', [\App\Http\Controllers\Admin\AppointmentController::class, 'markAsRead'])->name('appointments.read');
        Route::post('/appointments/{appointment}/unread', [\App\Http\Controllers\Admin\AppointmentController::class, 'markAsUnread'])->name('appointments.unread');
        Route::delete('/appointments/{appointment}', [\App\Http\Controllers\Admin\AppointmentController::class, 'destroy'])->name('appointments.delete');
        
        // Blog routes
        Route::resource('blog', BlogController::class);
        Route::post('/blog/page-info', [BlogController::class, 'pageInfo'])->name('blog.page-info');
        Route::post('/blog/category/store', [BlogController::class, 'storeCategory'])->name('blog.category.store');
        Route::put('/blog/category/{categoryName}', [BlogController::class, 'updateCategory'])->name('blog.category.update');
        Route::delete('/blog/category/{categoryName}', [BlogController::class, 'deleteCategory'])->name('blog.category.delete');
        Route::post('/blog/{blog}/toggle-status', [BlogController::class, 'toggleStatus'])->name('blog.toggle-status');
        Route::get('/blog/categories/list', [BlogController::class, 'getCategories'])->name('blog.categories.list');
        
        // Blog Category Management routes
        Route::resource('blog-categories', \App\Http\Controllers\Admin\BlogCategoryController::class);
        Route::post('/blog-categories/{blogCategory}/toggle-status', [\App\Http\Controllers\Admin\BlogCategoryController::class, 'toggleStatus'])->name('blog-categories.toggle-status');
        Route::post('/blog-categories/update-order', [\App\Http\Controllers\Admin\BlogCategoryController::class, 'updateOrder'])->name('blog-categories.update-order');
        Route::post('/blog-categories/bulk-delete', [\App\Http\Controllers\Admin\BlogCategoryController::class, 'bulkDelete'])->name('blog-categories.bulk-delete');
        Route::post('/blog-categories/bulk-update-status', [\App\Http\Controllers\Admin\BlogCategoryController::class, 'bulkUpdateStatus'])->name('blog-categories.bulk-update-status');
        Route::get('/blog-categories/api/categories', [\App\Http\Controllers\Admin\BlogCategoryController::class, 'getCategories'])->name('blog-categories.api.categories');
        
        // Blog Comment routes
        Route::get('/blog/comments/list', [BlogController::class, 'getComments'])->name('blog.comments.list');
        Route::delete('/blog/comments/{id}', [BlogController::class, 'deleteComment'])->name('blog.comments.delete');
        
        // Video Gallery routes
        Route::get('/video-gallery', [VideoController::class, 'index'])->name('video-gallery');
        Route::post('/video-gallery/page-info', [VideoController::class, 'updatePageInfo'])->name('video-gallery.page-info');
        Route::post('/video-gallery/videos', [VideoController::class, 'store'])->name('video-gallery.store');
        Route::put('/video-gallery/videos/{video}', [VideoController::class, 'update'])->name('video-gallery.update');
        Route::delete('/video-gallery/videos/{video}', [VideoController::class, 'destroy'])->name('video-gallery.destroy');
        
        // Image Gallery routes
        Route::get('/image-gallery', [\App\Http\Controllers\Admin\ImageController::class, 'index'])->name('image-gallery');
        Route::post('/image-gallery/page-info', [\App\Http\Controllers\Admin\ImageController::class, 'updatePageInfo'])->name('image-gallery.page-info');
        Route::post('/image-gallery/images', [\App\Http\Controllers\Admin\ImageController::class, 'store'])->name('image-gallery.store');
        Route::put('/image-gallery/images/{image}', [\App\Http\Controllers\Admin\ImageController::class, 'update'])->name('image-gallery.update');
        Route::delete('/image-gallery/images/{image}', [\App\Http\Controllers\Admin\ImageController::class, 'destroy'])->name('image-gallery.destroy');
        
        // Insurance routes
        Route::get('/insurance', [InsuranceController::class, 'index'])->name('insurance');
        Route::post('/insurance/page-info', [InsuranceController::class, 'updatePageInfo'])->name('insurance.page-info');
        Route::post('/insurance/items', [InsuranceController::class, 'store'])->name('insurance.store');
        Route::put('/insurance/items/{insurance}', [InsuranceController::class, 'update'])->name('insurance.update');
        Route::delete('/insurance/items/{insurance}', [InsuranceController::class, 'destroy'])->name('insurance.destroy');
        
        // Testimonial routes
        Route::get('/testimonial', [\App\Http\Controllers\Admin\TestimonialController::class, 'index'])->name('testimonial');
        Route::post('/testimonial/page-info', [\App\Http\Controllers\Admin\TestimonialController::class, 'updatePageInfo'])->name('testimonial.update-page-info');
        Route::get('/testimonial/{id}/approve', [\App\Http\Controllers\Admin\TestimonialController::class, 'approve'])->name('testimonial.approve');
        Route::get('/testimonial/{id}/reject', [\App\Http\Controllers\Admin\TestimonialController::class, 'reject'])->name('testimonial.reject');
        Route::delete('/testimonial/{id}', [\App\Http\Controllers\Admin\TestimonialController::class, 'destroy'])->name('testimonial.destroy');
        
        // Case Study routes
        Route::get('/case-study', [CaseStudyController::class, 'index'])->name('case-studies');
        Route::post('/case-study/page-info', [CaseStudyController::class, 'updatePageInfo'])->name('case-studies.page-info');
        Route::post('/case-study', [CaseStudyController::class, 'store'])->name('case-studies.store');
        Route::get('/case-study/{id}/edit', [CaseStudyController::class, 'edit'])->name('case-studies.edit');
        Route::put('/case-study/{id}', [CaseStudyController::class, 'update'])->name('case-studies.update');
        Route::delete('/case-study/{id}', [CaseStudyController::class, 'destroy'])->name('case-studies.destroy');
        
        // Pricing routes
        Route::get('/pricing', [\App\Http\Controllers\Admin\PricingController::class, 'index'])->name('pricing');
        Route::put('/pricing/page-info', [\App\Http\Controllers\Admin\PricingController::class, 'updatePageInfo'])->name('pricing.page-info.update');
        Route::post('/pricing', [\App\Http\Controllers\Admin\PricingController::class, 'store'])->name('pricing.store');
        Route::get('/pricing/{id}/edit', [\App\Http\Controllers\Admin\PricingController::class, 'edit'])->name('pricing.edit');
        Route::put('/pricing/{id}', [\App\Http\Controllers\Admin\PricingController::class, 'update'])->name('pricing.update');
        Route::delete('/pricing/{id}', [\App\Http\Controllers\Admin\PricingController::class, 'destroy'])->name('pricing.destroy');
        
        // Product routes
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::put('/products/page-info', [ProductController::class, 'updatePageInfo'])->name('products.page-info');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/products/categories', [ProductController::class, 'getCategories'])->name('products.categories');
        Route::post('/products/categories', [ProductController::class, 'storeCategory'])->name('products.categories.store');
        Route::put('/products/categories/{id}', [ProductController::class, 'updateCategory'])->name('products.categories.update');
        Route::delete('/products/categories/{id}', [ProductController::class, 'deleteCategory'])->name('products.categories.delete');
        
        // Site Policies routes
        Route::resource('site-policies', \App\Http\Controllers\Admin\SitePolicyController::class);
        
        // Quote routes
        Route::get('/quotes', [\App\Http\Controllers\Admin\QuoteController::class, 'index'])->name('quotes.index');
        Route::get('/quotes/{quote}', [\App\Http\Controllers\Admin\QuoteController::class, 'show'])->name('quotes.show');
        Route::get('/quotes/{quote}/edit', [\App\Http\Controllers\Admin\QuoteController::class, 'edit'])->name('quotes.edit');
        Route::put('/quotes/{quote}', [\App\Http\Controllers\Admin\QuoteController::class, 'update'])->name('quotes.update');
        Route::delete('/quotes/{quote}', [\App\Http\Controllers\Admin\QuoteController::class, 'destroy'])->name('quotes.destroy');
        Route::get('/quotes/{quote}/download', [\App\Http\Controllers\Admin\QuoteController::class, 'downloadFile'])->name('quotes.download');
        
        // Clear & Optimize routes
        Route::post('/clear-cache', [DashboardController::class, 'clearCache'])->name('clear-cache');
        Route::post('/clear-route', [DashboardController::class, 'clearRoute'])->name('clear-route');
        Route::post('/clear-view', [DashboardController::class, 'clearView'])->name('clear-view');
        
        // User Management routes
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::post('users/{id}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
        
        // Section & Menu Customize routes
        Route::get('/section-menu-customize', [SectionMenuController::class, 'index'])->name('section-menu-customize');
        Route::post('/section-menu-customize/section-status', [SectionMenuController::class, 'updateSectionStatus'])->name('section-menu-customize.section-status');
        Route::post('/section-menu-customize/section-order', [SectionMenuController::class, 'updateSectionOrder'])->name('section-menu-customize.section-order');
        Route::post('/section-menu-customize/menu-status', [SectionMenuController::class, 'updateMenuStatus'])->name('section-menu-customize.menu-status');
        Route::post('/section-menu-customize/menu-order', [SectionMenuController::class, 'updateMenuOrder'])->name('section-menu-customize.menu-order');
        Route::post('/section-menu-customize/initialize', [SectionMenuController::class, 'initializeDefaultData'])->name('section-menu-customize.initialize');
    });
});

// Popup session tracking
Route::post('/mark-popup-shown', function (Request $request) {
    $popupId = $request->input('popup_id');
    if ($popupId) {
        session(['popup_shown_' . $popupId => true]);
    }
    return response()->json(['success' => true]);
})->name('mark-popup-shown');

// Debug route (temporary)
Route::get('/debug-settings', function () {
    $settings = App\Models\WebsiteSetting::first();
    return response()->json([
        'settings_exists' => $settings ? true : false,
        'logo' => $settings ? $settings->logo : null,
        'favicon' => $settings ? $settings->favicon : null,
        'all_data' => $settings ? $settings->toArray() : null
    ]);
});

require __DIR__.'/auth.php';
