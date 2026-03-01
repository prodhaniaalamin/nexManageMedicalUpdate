@extends('layouts.website')

@section('title', isset($settings) && $settings->seo_title ? $settings->seo_title : 'NexManage - Business Management Solutions')
@section('description', isset($settings) && $settings->seo_meta_description ? $settings->seo_meta_description : 'NexManage - Modern business management platform providing comprehensive solutions for business operations.')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
    $allHomepageSections = \App\Models\HomepageSection::getOrderedSections();
    $sectionVisibility = $allHomepageSections->pluck('is_active', 'name')->toArray();
@endphp
@if(session('success'))
    <div class="container" style="padding-top: 12px;">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

<!-- Start hero slider Section -->
@if(($sectionVisibility['hero'] ?? true) && $activeSlider)
    @if($activeSlider->type === 'static')
        {{-- Static Slider --}}
        <section class="hero hero-static" style="
            background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#3b82f6' }} 0%, {{ $colorSettings->secondary_color ?? '#06b6d4' }} 100%);
            @if($activeSlider->image_path)
                background-color: rgba(0, 0, 0, 0.6);
                background-image: url('{{ asset('storage/' . $activeSlider->image_path) }}');
                background-blend-mode: darken;
            @endif
            
          
            background-size: cover; 
            background-position: center;
            background-blend-mode: overlay;
        ">
            <div class="hero-content">
                <h1>{{ $activeSlider->title }}</h1>
                <p>{{ $activeSlider->description }}</p>
                <div class="cta-buttons">
                    @if($activeSlider->button_text_1 && $activeSlider->button_url_1)
                        <a href="{{ $activeSlider->button_url_1 }}" class="btn btn-primary">{{ $activeSlider->button_text_1 }}</a>
                    @endif
                    @if($activeSlider->button_text_2 && $activeSlider->button_url_2)
                        <a href="{{ $activeSlider->button_url_2 }}" class="btn btn-secondary">{{ $activeSlider->button_text_2 }}</a>
                    @endif
                    <button type="button" class="btn btn-hero-appointment" data-bs-toggle="modal" data-bs-target="#appointmentModalGlobal">
                        <i class="fas fa-calendar-check me-1"></i> Book Appointment
                    </button>
                </div>
            </div>
        </section>
    @elseif($activeSlider->type === 'video')
        {{-- Video Slider --}}
        <section class="hero hero-video">
            <div class="video-background">
                @if($activeSlider->video_path)
                    <video autoplay muted loop playsinline>
                        <source src="{{ asset('storage/' . $activeSlider->video_path) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @endif
                <div class="video-overlay" style="
                    background-color:#000; opacity:0.6; background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#3b82f6' }}80 0%, {{ $colorSettings->secondary_color ?? '#06b6d4' }}100 100%);

                "></div>
            </div>
            <div class="hero-content">
                <h1>{{ $activeSlider->title }}</h1>
                <p>{{ $activeSlider->description }}</p>
                <div class="cta-buttons">
                    @if($activeSlider->button_text_1 && $activeSlider->button_url_1)
                        <a href="{{ $activeSlider->button_url_1 }}" class="btn btn-primary">{{ $activeSlider->button_text_1 }}</a>
                    @endif
                    @if($activeSlider->button_text_2 && $activeSlider->button_url_2)
                        <a href="{{ $activeSlider->button_url_2 }}" class="btn btn-secondary">{{ $activeSlider->button_text_2 }}</a>
                    @endif
                    <button type="button" class="btn btn-hero-appointment" data-bs-toggle="modal" data-bs-target="#appointmentModalGlobal">
                        <i class="fas fa-calendar-check me-1"></i> Book Appointment
                    </button>
                </div>
            </div>
        </section>
@elseif($sectionVisibility['hero'] ?? true)
    {{-- Default Hero Section (if no active slider) --}}
    <section class="hero hero-default" style="
        background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#3b82f6' }} 0%, {{ $colorSettings->secondary_color ?? '#06b6d4' }} 100%);
        background-image: 
            linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
            url('https://images.unsplash.com/photo-1655841439659-0afc60676b70?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'); 
        background-size: cover; 
        background-position: center;
        background-blend-mode: overlay;
    ">
        <div class="hero-content">
            <h1>Hey This is Creative Developer & Designer</h1>
            <p>I create beautiful, functional, and innovative digital experiences that help businesses grow and succeed in the digital age.</p>
            <div class="cta-buttons">
                <a href="/portfolio" class="btn btn-primary">View My Work</a>
                <a href="/contact" class="btn btn-secondary">Get In Touch</a>
                <button type="button" class="btn btn-hero-appointment" data-bs-toggle="modal" data-bs-target="#appointmentModalGlobal">
                    <i class="fas fa-calendar-check me-1"></i> Book Appointment
                </button>
            </div>
        </div>
    </section>
@endif
<!-- end hero slider Section -->

<!-- start who we are -->
@if($sectionVisibility['about'] ?? true)
<div class="container" style="padding-top: 50px;">
    <div class="about-content">
        <div class="about-text">
            <h2>{{ $aboutUs['company_title'] ?? 'Who We Are' }}</h2>
            <div>{!! $aboutUs['company_description'] ?? 'NexManage is a leading technology company specializing in comprehensive business management solutions. Founded in 2015, we have been at the forefront of digital transformation, helping businesses streamline their operations and achieve sustainable growth.' !!}</div>
            
        </div>
        <div class="about-image">
            <img src="{{ asset('storage/' . $aboutUs['company_image']) }}" alt="Our Company">
        </div>
    </div>
</div>
@endif
<!-- end who we are -->

<!-- Clients Section -->
@if(($sectionVisibility['clients'] ?? true) && $clientImages && $clientImages->count() > 0)
<section class="clients-section" style="padding: 80px 0; background-color: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-size: 2.5rem; font-weight: 700; color: #333; margin-bottom: 1rem; text-align: center;">{{ $clientsTitle ? $clientsTitle->title : 'Our Trusted Clients' }}</h2>
            <!-- <p style="font-size: 1.1rem; color: #666; max-width: 600px; margin: 0 auto;">We are proud to work with amazing clients from around the world</p> -->
        </div>
        
        <div class="clients-gallery" id="clientsGallery" style="overflow: hidden; padding: 20px 0; cursor: grab;">
            <div class="clients-container" id="clientsContainer" style="display: flex; gap: 30px; min-width: max-content; padding: 0 20px; transition: transform 0.3s ease;">
                @foreach($clientImages as $client)
                    <div class="client-item" style="
                        flex-shrink: 0;
                        width: 200px;
                        height: 120px;
                        background: white;
                        border-radius: 15px;
                        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        padding: 20px;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        cursor: pointer;
                        user-select: none;
                    " onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.1)'">
                        <img src="{{ asset('storage/' . $client->image) }}" alt="Client Image" style="
                            max-width: 100%;
                            max-height: 100%;
                            object-fit: contain;
                            filter: grayscale(100%);
                            transition: filter 0.3s ease;
                        " onmouseover="this.style.filter='grayscale(0%)'" onmouseout="this.style.filter='grayscale(100%)'">
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
<!-- End Clients Section -->


<div class="modal right fade appointment-modal" id="appointmentModalGlobal" tabindex="-1" aria-labelledby="appointmentModalGlobalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="appointmentModalGlobalLabel">
                    <i class="fas fa-calendar-check me-2"></i>
                    Book an Appointment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('appointments.store') }}" class="appointment-form">
                @csrf
                <div class="modal-body">
                    <div class="appointment-form-wrapper">
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Doctor</label>
                                <select name="doctor_id" class="form-select form-control" required>
                                    @if(!empty($appointmentDoctors))
                                        @foreach($appointmentDoctors as $doc)
                                            <option value="{{ $doc['id'] }}">{{ $doc['name'] }}</option>
                                        @endforeach
                                    @else
                                        <option value="" disabled selected>Select a doctor</option>
                                    @endif
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name" placeholder="Your name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Mobile</label>
                                        <input type="text" class="form-control" name="mobile" placeholder="01XXXXXXXXX" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Date & Time</label>
                                <input type="datetime-local" class="form-control" name="appointment_at" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message (optional)</label>
                                <textarea class="form-control" name="message" rows="3" placeholder="Short note (optional)"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i>
                        Book Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
.appointment-modal .modal-dialog{position:fixed;margin:0;right:0;width:460px;height:100%;top:0;transform:translateX(100%);transition:transform .35s ease}
.appointment-modal.show .modal-dialog,.appointment-modal.fade.show .modal-dialog{transform:translateX(0)}
.appointment-modal .modal-content{height:100%;border:none;border-radius:0;box-shadow:0 20px 60px rgba(0,0,0,.25)}
.appointment-modal .modal-header{background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));color:#fff;border:none;padding:22px 26px}
.appointment-modal .modal-title{font-weight:700;letter-spacing:.2px}
.appointment-form{display:flex;flex-direction:column;height:100%}
.appointment-modal .modal-body{flex:1;overflow:auto;padding:24px;background:#f6f8fb}
.appointment-form-wrapper{background:#fff;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.08);border:1px solid #e9eef5}
.appointment-form .form-label{font-weight:600;color:#374151;margin-bottom:8px}
.appointment-form .form-control,.appointment-form .form-select{padding:14px 16px;border:2px solid #e5e7eb;border-radius:12px;background:#fafafa;transition:all .25s ease}
.appointment-form .form-control:focus,.appointment-form .form-select:focus{border-color:var(--primary-color);background:#fff;box-shadow:0 0 0 4px rgba(59,130,246,.12);transform:translateY(-1px)}
.appointment-modal .modal-footer{border:none;padding:16px 24px;background:#fff;box-shadow:0 -6px 20px rgba(0,0,0,.05)}
.appointment-modal .btn-primary{background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));border:none;border-radius:12px;padding:12px 22px;font-weight:600}
.appointment-modal .btn-primary:hover{box-shadow:0 8px 22px rgba(59,130,246,.35);transform:translateY(-1px)}
.appointment-modal .btn-secondary{border:2px solid #e2e8f0;color:#475569;border-radius:12px;padding:12px 18px;background:#f8fafc}
.appointment-modal .btn-secondary:hover{background:#e2e8f0}
@media (max-width:576px){.appointment-modal .modal-dialog{width:100%}}
</style>

<!-- Start Services Section -->
@if(($sectionVisibility['services'] ?? true) && isset($services['services_data']) && is_array($services['services_data']) && count($services['services_data']) > 0)
    <section class="services-section">
        <div class="container">
            <div class="section-header">
                <h2 style="font-size: 2.5rem; font-weight: 700; color: #333; margin-bottom: 1rem; text-align: center;">{{ $services['services_heading'] ?? 'What We Offer' }}</h2>
                <p>{{ $services['services_head_title'] ?? 'Comprehensive services to help you achieve your goals' }}</p>
            </div>
            
            <div class="services-grid">
                @foreach($services['services_data'] as $service)
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="{{ $service['icon'] ?? 'fas fa-cog' }}"></i>
                        </div>
                        <h3>{{ $service['title'] ?? 'Service Title' }}</h3>
                        <p>{{ $service['description'] ?? 'Service description goes here.' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
<!-- end Services Section -->

@if(($sectionVisibility['doctors'] ?? true) && isset($homeDoctors) && is_array($homeDoctors) && count($homeDoctors) > 0)
    <section class="doctors-section" style="padding: 80px 0; background-color: #ffffff;">
        <div class="container">
            <div class="section-header">
                <h2>{{ $doctorsHeading ?? 'Our Doctors' }}</h2>
                @if(!empty($doctorsTitle))
                    <p>{{ $doctorsTitle }}</p>
                @endif
            </div>
            <div class="portfolio-grid">
                @foreach($homeDoctors as $d)
                <div class="portfolio-item">
                    <div class="portfolio-image">
                        <img src="{{ $d['photo'] }}" alt="{{ $d['name'] }}">
                        <div class="portfolio-overlay">
                            <a href="{{ route('doctors.details', $d['id']) }}" title="View Profile">
                                <i class="fas fa-user-md"></i>
                            </a>
                            <h2 class="portfolio-title">{{ $d['name'] }}</h2>
                            @if(!empty($d['duty_time']))
                            <p class="portfolio-subtitle" style="margin:6px 0 0;font-size:14px;opacity:0.9;">
                                {{ $d['duty_time'] }}
                            </p>
                            @endif
                        </div>
                    </div>
                    <div class="portfolio-content" style="display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <div style="font-weight:600;">{{ $d['designation'] }}</div>
                            <div class="text-muted" style="font-size:13px;">{{ $d['department'] }}</div>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <a href="{{ route('doctors.details', $d['id']) }}" class="btn btn-sm btn-outline-primary">Profile</a>
                            <button type="button"
                                    class="btn btn-sm btn-primary home-book-appointment-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#appointmentModalGlobal"
                                    data-doc-id="{{ $d['id'] }}">
                                Book
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center" style="margin-top:24px;">
                <a href="{{ route('doctors') }}" class="btn btn-outline-primary">
                    <i class="fas fa-users-medical me-1"></i> View All Doctors
                </a>
            </div>
        </div>
    </section>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.home-book-appointment-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const docId = this.getAttribute('data-doc-id');
                const select = document.querySelector('#appointmentModalGlobal select[name="doctor_id"]');
                if (select && docId) {
                    select.value = docId;
                }
            });
        });
    });
    </script>
@endif


@if(($sectionVisibility['insurance'] ?? true) && isset($insuranceItems) && count($insuranceItems) > 0)
    <section class="insurance-section" style="padding: 80px 0; background-color: #ffffff;">
        <div class="container">
            <div class="section-header">
                <h2>{{ $insurancePageInfo->page_header ?? 'Health Insurance' }}</h2>
                @if(!empty($insurancePageInfo->page_title))
                    <p>{{ $insurancePageInfo->page_title }}</p>
                @endif
            </div>
            <div class="gallery-grid">
                @foreach($insuranceItems as $item)
                <div class="gallery-item">
                    <img src="{{ $item->logo ? asset('storage/' . $item->logo) : 'https://via.placeholder.com/320x180?text=Insurance' }}" alt="{{ $item->title }}">
                    <div class="gallery-overlay">
                        <div class="gallery-content">
                            <h3>{{ $item->title }}</h3>
                            <a href="{{ $item->link }}" class="view-btn" style="display:inline-block;width:auto;height:auto;padding:8px 14px;border-radius:6px;line-height:1.2;font-weight:600;white-space:nowrap" target="_blank">Check Eligibility</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<!-- Start achievements Section -->
@if($sectionVisibility['achievements'] ?? true)
<div class="company-stats-section" style="
    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                @if(isset($aboutUs['achievement_image']) && $aboutUs['achievement_image'])
                    url('{{ asset('storage/' . $aboutUs['achievement_image']) }}');
                @else
                    url('https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
                @endif
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: #fff;
    padding: 4rem 0;
">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color:rgb(255, 255, 255);">
            {{ $aboutUs['achievement_heading'] ?? 'Our Achievements' }}
        </h2>
        <div class="stats-grid">
            @if(isset($aboutUs['achievements']) && is_array($aboutUs['achievements']) && count($aboutUs['achievements']) > 0)
                @foreach($aboutUs['achievements'] as $achievement)
                    <div class="stat-card">
                        <div class="stat-number">{{ $achievement['number'] ?? '0' }}</div>
                        <div class="stat-label">{{ $achievement['title'] ?? 'Achievement' }}</div>
                    </div>
                @endforeach
            @else
                <!-- Default achievement if no achievements are set -->
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endif
<!-- end achievements Section -->


<!-- Start Portfolio Section -->
@if($sectionVisibility['portfolio'] ?? true)
<div class="container" style="padding-top: 100px;">
    
      <div class="container" style="text-align: center; padding-top: 0px; padding-bottom: 50px;">
        <h1 style="font-size:2.5rem;">{{ $portfolio['page_header'] ?? 'My Portfolio' }}</h1>
        <p>{{ $portfolio['page_description'] ?? 'Explore my latest projects and creative work' }}</p>
    </div>

    @if(count($categories) > 0)
    <div class="portfolio-filter">
        <button class="filter-btn active" data-filter="all">All</button>
        @foreach($categories as $category)
            <button class="filter-btn" data-filter="{{ $category['id'] }}">{{ $category['name'] }}</button>
        @endforeach
    </div>
    @endif

    <div class="portfolio-grid">
        @forelse($portfolioItems as $item)
        <div class="portfolio-item" data-category="{{ $item['category_id'] ?? 'all' }}">
            <div class="portfolio-image">
                <img src="{{ $item['thumbnail_img'] ? asset('storage/' . $item['thumbnail_img']) : 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80' }}" alt="{{ $item['h2_heading'] }}">
                <div class="portfolio-overlay">
                    <a href="{{ route('portfolio.details', $item['id']) }}" title="View Project">
                        @if($item['icon'])
                            <i class="{{ $item['icon'] }}"></i>
                        @else
                            <i class="fas fa-eye"></i>
                        @endif
                    </a>
                    <h2 class="portfolio-title">{{ $item['h2_heading'] }}</h2>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p>No portfolio items found. Please add some items from the admin panel.</p>
        </div>
        @endforelse
    </div>
</div>
@endif
<!-- End Portfolio Section -->

<!-- Start Team Section -->
@if($sectionVisibility['team'] ?? true)
<div class="team-section">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #1e293b;">
            {{ $aboutUs['team_heading'] ?? 'Our Leadership Team' }}
        </h2>
        <div class="team-grid">
            @if(isset($aboutUs['teams']) && is_array($aboutUs['teams']) && count($aboutUs['teams']) > 0)
                @foreach($aboutUs['teams'] as $team)
                    <div class="team-member">
                        <div class="member-image">
                            <img src="{{ asset('storage/' . $team['image']) }}" alt="{{ $team['name'] ?? 'Team Member' }}">
                        </div>
                        <div class="member-info">
                            <h3>{{ $team['name'] ?? 'Team Member' }}</h3>
                            <p class="member-title">{{ $team['post'] ?? 'Position' }}</p>
                            <p class="member-bio">{{ $team['description'] ?? 'Team member description' }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Default team member if no teams are set -->
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80" alt="CEO">
                    </div>
                    <div class="member-info">
                        <h3>John Anderson</h3>
                        <p class="member-title">Chief Executive Officer</p>
                        <p class="member-bio">With over 20 years of experience in technology and business strategy, John leads NexManage's vision and growth initiatives.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endif
<!-- End Team Section -->



<!-- Start Testimonial Section -->
@if($sectionVisibility['testimonial'] ?? true)
<div class="testimonial-form-section">
    <div class="container">
        <div class="form-wrapper">
            <h2>Share Your Experience</h2>
            <p>We'd love to hear about your experience working with us</p>
            
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form class="testimonial-form" id="testimonialForm" action="{{ route('testimonial.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label for="post">Position/Title</label>
                        <input type="text" id="post" name="post" placeholder="Your job title or position" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="message">Your Testimonial</label>
                    <textarea id="message" name="message" rows="5" placeholder="Share your experience with us..." required></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="image">Profile Image</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="image" name="image" accept="image/*">
                            <label for="image" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Choose Image</span>
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="rating">Rating</label>
                        <div class="rating-input">
                            <input type="radio" id="star5" name="rating" value="5">
                            <label for="star5" class="star"><i class="fas fa-star"></i></label>
                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4" class="star"><i class="fas fa-star"></i></label>
                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3" class="star"><i class="fas fa-star"></i></label>
                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2" class="star"><i class="fas fa-star"></i></label>
                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1" class="star"><i class="fas fa-star"></i></label>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i>
                        Submit Testimonial
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="testimonials-section">
    <div class="container">
        <div class="testimonials-grid">
            @forelse($testimonials as $testimonial)
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p>"{{ $testimonial->message }}"</p>
                    </div>
                    <div class="testimonial-author">
                        @if($testimonial->image)
                            <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}">
                        @else
                            <img src="https://via.placeholder.com/100x100/cccccc/666666?text={{ substr($testimonial->name, 0, 1) }}" alt="{{ $testimonial->name }}">
                        @endif
                        <div class="author-info">
                            <h4>{{ $testimonial->name }}</h4>
                            <span>{{ $testimonial->post }}</span>
                        </div>
                    </div>
                    <div class="rating">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $testimonial->rating)
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                </div>
            @empty
                <div class="no-testimonials">
                    <p>No testimonials available yet. Be the first to share your experience!</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endif

<!-- End Testimonials Section -->


<!-- Start Pricing Section -->
@if($sectionVisibility['pricing'] ?? true)
<div class="pricing-section">
    <div class="container">
        <div class="container" style="text-align: center; padding-top: 0px; padding-bottom: 50px;">
        <h1 style="font-size:2.5rem;">{{ $pricingPageInfo->page_header ?? 'Pricing Plans' }}</h1>
        <p>{{ $pricingPageInfo->page_title ?? 'Choose the perfect plan for your business needs' }}</p>
    </div>
        <div class="pricing-toggle">
            <span class="toggle-label">Monthly</span>
            <label class="toggle-switch">
                <input type="checkbox" id="home-pricing-toggle">
                <span class="slider"></span>
            </label>
            <span class="toggle-label">Yearly Save</span>
        </div>

        <div class="pricing-grid">
            @forelse($pricings as $pricing)
                <div class="pricing-card {{ $pricing->is_most_popular ? 'popular' : '' }}">
                    @if($pricing->is_most_popular)
                        <div class="popular-badge">Most Popular</div>
                    @endif
                    <div class="pricing-header-card">
                        <h3>{{ $pricing->h3_title }}</h3>
                        <p>{{ $pricing->p_title }}</p>
                    </div>
                    <div class="pricing-price">
                        <span class="currency">{{ $settings->currency_symbol ?? '$' }}</span>
                        <span class="amount monthly-price">{{ number_format($pricing->monthly_price, 0) }}</span>
                        @if($pricing->yearly_price)
                            <span class="amount yearly-price" style="display: none;">{{ number_format($pricing->yearly_price / 12, 0) }}</span>
                        @endif
                        <span class="period monthly-period">/month</span>
                        <span class="period yearly-period" style="display: none;">/month</span>
                        @if($pricing->offer_percentage)
                            <div class="discount-badge">{{ $pricing->offer_percentage }}% OFF</div>
                        @endif
                    </div>
                    <div class="pricing-features">
                        <ul>
                            @if(!empty($pricing->description_list) && is_array($pricing->description_list))
                                @foreach($pricing->description_list as $description)
                                    @if(!empty(trim($description)))
                                        <li><i class="fas fa-check"></i> {{ trim($description) }}</li>
                                    @endif
                                @endforeach
                            @else
                                <li><i class="fas fa-info-circle"></i> No features listed</li>
                            @endif
                        </ul>
                    </div>
                    <a href="#" class="pricing-btn">Get Started</a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No pricing plans available</h5>
                    <p class="text-muted">Please check back later for our pricing options.</p>
                </div>
            @endforelse
        </div>

        
    </div>
</div>
@endif
<!-- End Pricing Section -->


<!-- Start Blog Section -->
@if($sectionVisibility['blog'] ?? true)
<div class="container">
    <div class="container" style="text-align: center; padding-top: 0px; padding-bottom: 50px;">
        <h1 style="font-size:2.5rem;">{{ $blogPageInfo->page_header ?? 'My Blog' }}</h1>
        <p>{{ $blogPageInfo->page_title ?? 'Thoughts, tutorials, and insights about web development and design' }}</p>
    </div>
    <div class="blog-filter" style="text-align: center; margin-bottom: 30px;">
        <button class="filter-btn active" data-filter="all">All</button>
        @if(isset($blogCategories) && $blogCategories->count() > 0)
            @foreach($blogCategories as $category)
                <button class="filter-btn" data-filter="{{ Str::slug($category->name) }}">{{ $category->name }}</button>
            @endforeach
        @endif
    </div>

    <div class="blog-grid">
        @if(isset($blogs) && $blogs->count() > 0)
            @foreach($blogs as $blog)
                <article class="blog-card" data-category="{{ Str::slug($blog->category->name ?? '') }}">
                    <div class="blog-image">
                        @if($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->h3title }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="{{ $blog->h3title }}">
                        @endif
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> {{ $blog->date ? \Carbon\Carbon::parse($blog->date)->format('M d, Y') : 'N/A' }}</span>
                            <span><i class="fas fa-user"></i> {{ $blog->user ?? 'Admin' }}</span>
                            <span><i class="fas fa-comments"></i> {{ $blog->comments_count ?? 0 }} Comments</span>
                        </div>
                        <h3>{{ $blog->h3title }}</h3>
                        <p>{{ Str::limit(strip_tags($blog->description), 150) }}</p>
                        
                        <a href="{{ route('blog.details', $blog->id) }}" class="read-more">Read More →</a>
                    </div>
                </article>
            @endforeach
        @else
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-blog fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No blog posts available</h4>
                    <p class="text-muted">Check back later for new content!</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endif
<!-- End Blog Section -->








<style>
/* Hero Section Styles */
.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.hero-content {
    text-align: center;
    color: white;
    z-index: 2;
    max-width: 800px;
    padding: 0 2rem;
}

.hero-content h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.hero-content p {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    line-height: 1.6;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.cta-buttons .btn {
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    text-decoration: none;
    border-radius: 50px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.btn-primary {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border-color: rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.btn-primary:hover {
    background: white;
    color: var(--primary-color);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.btn-secondary {
    background: transparent;
    color: white;
    border-color: white;
}

.btn-secondary:hover {
    background: white;
    color: var(--primary-color);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}



/* Video Slider Styles */
.hero-video {
    min-height: 100vh;
    padding: 0;
}

.video-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}

.video-background video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.video-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 2.5rem;
    }
    
    .hero-content p {
        font-size: 1.1rem;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .cta-buttons .btn {
        width: 100%;
        max-width: 300px;
    }
}

@media (max-width: 480px) {
    .hero-content h1 {
        font-size: 2rem;
    }
    
    .hero-content {
        padding: 0 1rem;
    }
}

/* Animation Effects */
.hero-content {
    animation: fadeInUp 1s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


</style>

<!-- Announcement Popup -->
@if($activePopup)
<div id="announcementPopup" class="announcement-popup-overlay">
    <div class="announcement-popup-content" style="background-image: url('{{ asset('storage/' . $activePopup->image) }}');">
        <div class="popup-overlay">
            <button class="popup-close" onclick="closePopup()">&times;</button>
            <div class="popup-text">
                <h1>{{ $activePopup->h1title }}</h1>
                <p>{{ $activePopup->ptitle }}</p>
                <button class="popup-btn" onclick="closePopup()">{{ $activePopup->btntext }}</button>
            </div>
        </div>
    </div>
</div>

<style>
.announcement-popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    animation: fadeIn 0.3s ease-in-out;
}

.announcement-popup-content {
    position: relative;
    width: 90%;
    max-width: 600px;
    height: 400px;
    background-size: cover;
    background-position: center;
    border-radius: 15px;
    overflow: hidden;
    animation: slideIn 0.5s ease-out;
}

.popup-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 2rem;
}

.popup-close {
    position: absolute;
    top: 15px;
    right: 20px;
    background: none;
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    z-index: 10;
    transition: transform 0.2s ease;
}

.popup-close:hover {
    transform: scale(1.1);
}

.popup-text h1 {
    color: white;
    font-size: 2.5rem;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
}

.popup-text p {
    color: white;
    font-size: 1.2rem;
    margin-bottom: 2rem;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
    line-height: 1.6;
}

.popup-btn {
    background: linear-gradient(135deg, var(--primary-color) 100%, var(--accent-color) 100%);
    color: white;
    border: none;
    padding: 12px 30px;
    font-size: 1.1rem;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.popup-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: scale(0.8) translateY(-50px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

@media (max-width: 768px) {
    .announcement-popup-content {
        width: 95%;
        height: 350px;
    }
    
    .popup-text h1 {
        font-size: 2rem;
    }
    
    .popup-text p {
        font-size: 1rem;
    }
    
    .popup-overlay {
        padding: 1.5rem;
    }
}
</style>

<script>
function closePopup() {
    const popup = document.getElementById('announcementPopup');
    if (popup) {
        popup.style.animation = 'fadeOut 0.3s ease-in-out';
        setTimeout(() => {
            popup.remove();
        }, 300);
    }
}

// Add fadeOut animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
`;
document.head.appendChild(style);
</script>
@endif

<script>
// Client gallery drag functionality
document.addEventListener('DOMContentLoaded', function() {
    const gallery = document.getElementById('clientsGallery');
    const container = document.getElementById('clientsContainer');
    
    if (gallery && container) {
        let isDown = false;
        let startX;
        let scrollLeft;
        let currentTranslate = 0;
        
        gallery.addEventListener('mousedown', (e) => {
            isDown = true;
            gallery.style.cursor = 'grabbing';
            startX = e.pageX - gallery.offsetLeft;
            scrollLeft = currentTranslate;
            e.preventDefault();
        });
        
        gallery.addEventListener('mouseleave', () => {
            isDown = false;
            gallery.style.cursor = 'grab';
        });
        
        gallery.addEventListener('mouseup', () => {
            isDown = false;
            gallery.style.cursor = 'grab';
        });
        
        gallery.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - gallery.offsetLeft;
            const walk = (x - startX) * 2; // Scroll speed multiplier
            currentTranslate = scrollLeft + walk;
            
            // Get container and gallery widths
            const containerWidth = container.scrollWidth;
            const galleryWidth = gallery.clientWidth;
            const maxTranslate = 0;
            const minTranslate = -(containerWidth - galleryWidth);
            
            // Limit translation
            if (currentTranslate > maxTranslate) currentTranslate = maxTranslate;
            if (currentTranslate < minTranslate) currentTranslate = minTranslate;
            
            container.style.transform = `translateX(${currentTranslate}px)`;
        });
        
        // Touch events for mobile
        gallery.addEventListener('touchstart', (e) => {
            isDown = true;
            startX = e.touches[0].pageX - gallery.offsetLeft;
            scrollLeft = currentTranslate;
        });
        
        gallery.addEventListener('touchend', () => {
            isDown = false;
        });
        
        gallery.addEventListener('touchmove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.touches[0].pageX - gallery.offsetLeft;
            const walk = (x - startX) * 2;
            currentTranslate = scrollLeft + walk;
            
            const containerWidth = container.scrollWidth;
            const galleryWidth = gallery.clientWidth;
            const maxTranslate = 0;
            const minTranslate = -(containerWidth - galleryWidth);
            
            if (currentTranslate > maxTranslate) currentTranslate = maxTranslate;
            if (currentTranslate < minTranslate) currentTranslate = minTranslate;
            
            container.style.transform = `translateX(${currentTranslate}px)`;
        });
    }
});

// Blog Category Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const blogCards = document.querySelectorAll('.blog-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            blogCards.forEach(card => {
                if (filterValue === 'all') {
                    card.style.display = 'block';
                } else {
                    const cardCategory = card.getAttribute('data-category');
                    if (cardCategory === filterValue) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
        });
    });
});
</script>
@endif

@endsection
