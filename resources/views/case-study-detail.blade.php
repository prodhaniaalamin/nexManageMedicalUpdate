@extends('layouts.website')

@section('title', $caseStudy->seo_title ?? $caseStudy->h3title)
@section('meta_description', $caseStudy->seo_meta_description ?? strip_tags(Str::limit($caseStudy->description, 160)))

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp

<div class="page-header case-study-header" style="
    background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#667eea' }} 0%, {{ $colorSettings->secondary_color ?? '#764ba2' }} 100%);
    @if(isset($settings) && $settings->banner_image)
        background-image: 
            linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
            url('{{ asset('storage/' . $settings->banner_image) }}');
        background-size: cover;
        background-position: center;
        background-blend-mode: overlay;
    @endif
">
    <div class="container">
        <h1>{{ $caseStudy->category ?? 'Case Study Details' }}</h1>
        <p>{{ $caseStudy->h3title ?? 'Detailed insights into our successful projects and solutions' }}</p>
    </div>
</div>

<div class="container case-study-details-container">
    <div class="row">
        <!-- Main Case Study Content - 9 Columns -->
        <div class="col-lg-9 col-md-8">
            <article class="case-study-detail-article">
                <!-- Case Study Image -->
                <div class="case-study-detail-image">
                    @if($caseStudy->image)
                        <img src="{{ asset('storage/' . $caseStudy->image) }}" alt="{{ $caseStudy->h3title }}" class="img-fluid">
                    @endif
                </div>

                <!-- Case Study Meta -->
                <div class="case-study-detail-meta">
                    <span><i class="fas fa-calendar"></i> {{ $caseStudy->created_at->format('F d, Y') }}</span>
                    @if($caseStudy->category)
                        <span><i class="fas fa-tag"></i> {{ $caseStudy->category }}</span>
                    @endif
                </div>

                <!-- Case Study Title -->
                <h1 class="case-study-detail-title">{{ $caseStudy->h3title }}</h1>

                <!-- Case Study Content -->
                <div class="case-study-detail-content">
                    {!! $caseStudy->description !!}
                </div>

                <!-- Case Study Navigation -->
                <div class="case-study-navigation">
                    @php
                        $previousCaseStudy = \App\Models\CaseStudy::where('category', '!=', 'page-info')
                            ->where('id', '<', $caseStudy->id)
                            ->orderBy('id', 'desc')
                            ->first();
                        $nextCaseStudy = \App\Models\CaseStudy::where('category', '!=', 'page-info')
                            ->where('id', '>', $caseStudy->id)
                            ->orderBy('id', 'asc')
                            ->first();
                    @endphp
                    @if($previousCaseStudy)
                        <div class="nav-item prev">
                            <a href="{{ route('case-study.detail', $previousCaseStudy->id) }}" class="nav-link">
                                <i class="fas fa-arrow-left"></i>
                                <div class="nav-content">
                                    <span class="nav-label">Previous Case Study</span>
                                    <span class="nav-title">{{ Str::limit($previousCaseStudy->h3title, 40) }}</span>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="nav-item prev">
                            <span class="nav-link disabled">
                                <i class="fas fa-arrow-left"></i>
                                <div class="nav-content">
                                    <span class="nav-label">No Previous Case Study</span>
                                </div>
                            </span>
                        </div>
                    @endif
                    
                    @if($nextCaseStudy)
                        <div class="nav-item next">
                            <a href="{{ route('case-study.detail', $nextCaseStudy->id) }}" class="nav-link">
                                <div class="nav-content">
                                    <span class="nav-label">Next Case Study</span>
                                    <span class="nav-title">{{ Str::limit($nextCaseStudy->h3title, 40) }}</span>
                                </div>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    @else
                        <div class="nav-item next">
                            <span class="nav-link disabled">
                                <div class="nav-content">
                                    <span class="nav-label">No Next Case Study</span>
                                </div>
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    @endif
                </div>
            </article>
        </div>

        <!-- Sidebar - 3 Columns -->
        <div class="col-lg-3 col-md-4">
            <aside class="case-study-sidebar">
                <!-- Recent Case Studies and Categories Side by Side -->
                <div class="sidebar-widgets-row">
                    <!-- Recent Case Studies -->
                    <div class="sidebar-widget sidebar-widget-half">
                        <h4 class="widget-title">Related Case Studies</h4>
                        <div class="recent-posts">
                            @php
                                $relatedCaseStudies = \App\Models\CaseStudy::where('category', '!=', 'page-info')
                                    ->where('id', '!=', $caseStudy->id)
                                    ->where('category', $caseStudy->category)
                                    ->latest()
                                    ->limit(3)
                                    ->get();
                                
                                // If no related case studies in same category, get random ones
                                if($relatedCaseStudies->count() < 3) {
                                    $additionalCaseStudies = \App\Models\CaseStudy::where('category', '!=', 'page-info')
                                        ->where('id', '!=', $caseStudy->id)
                                        ->whereNotIn('id', $relatedCaseStudies->pluck('id'))
                                        ->latest()
                                        ->limit(3 - $relatedCaseStudies->count())
                                        ->get();
                                    
                                    $relatedCaseStudies = $relatedCaseStudies->merge($additionalCaseStudies);
                                }
                            @endphp
                            @if($relatedCaseStudies->count() > 0)
                                @foreach($relatedCaseStudies as $relatedCaseStudy)
                                    <div class="recent-post-item">
                                        <div class="recent-post-image">
                                            @if($relatedCaseStudy->image)
                                                <img src="{{ asset('storage/' . $relatedCaseStudy->image) }}" alt="{{ $relatedCaseStudy->h3title }}">
                                            @else
                                                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="{{ $relatedCaseStudy->h3title }}">
                                            @endif
                                        </div>
                                        <div class="recent-post-content">
                                            <h6><a href="{{ route('case-study.detail', $relatedCaseStudy->id) }}">{{ $relatedCaseStudy->h3title }}</a></h6>
                                            <span class="recent-post-date">{{ $relatedCaseStudy->created_at->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted">No related case studies available.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="sidebar-widget sidebar-widget-half">
                        <h4 class="widget-title">Categories</h4>
                        <ul class="categories-list">
                            @php
                                $categories = \App\Models\CaseStudy::select('category')
                                                             ->distinct()
                                                             ->whereNotNull('category')
                                                             ->where('category', '!=', '')
                                                             ->where('category', '!=', 'page-info')
                                                             ->get();
                            @endphp
                            @if($categories->count() > 0)
                                @foreach($categories as $category)
                                    @php
                                        $count = \App\Models\CaseStudy::where('category', $category->category)
                                                                 ->where('h3title', '!=', null)
                                                                 ->whereNotNull('description')
                                                                 ->count();
                                    @endphp
                                    <li><a href="{{ route('case-study') }}?category={{ urlencode($category->category) }}">{{ $category->category }} <span>({{ $count }})</span></a></li>
                                @endforeach
                            @else
                                <li class="text-muted">No categories available</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
    
</div>





<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary-color, #3b82f6) 0%, var(--secondary-color, #06b6d4) 100%);
        color: white;
        /* padding: 100px 0; */
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.3);
        z-index: 1;
    }
    
    .page-header .container {
        position: relative;
        z-index: 2;
    }
    
    .page-header h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .case-study-meta {
        display: flex;
        gap: 2rem;
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }
    
    .case-study-meta span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255,255,255,0.9);
    }
    
    .case-study-meta i {
        color: #ffd700;
    }
    
    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0;
    }
    
    .breadcrumb-item {
        color: rgba(255,255,255,0.8);
    }
    
    .breadcrumb-item.active {
        color: white;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255,255,255,0.6);
    }
    
    .breadcrumb a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
    }
    
    .breadcrumb a:hover {
        color: white;
    }
    
    .case-study-detail-article {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 3rem;
        /* margin-top: -50px; */
        position: relative;
        z-index: 3;
    }
    
    .case-study-detail-image {
        margin-bottom: 2rem;
    }
    
    .case-study-detail-image img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .case-study-detail-meta {
        display: flex;
        gap: 2rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .case-study-detail-meta span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #666;
        font-size: 0.9rem;
    }
    
    .case-study-detail-meta i {
        color: var(--primary-color, #3b82f6);
    }
    
    .case-study-detail-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 2rem;
        line-height: 1.2;
    }
    
    .case-study-detail-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        margin-bottom: 3rem;
    }
    
    .case-study-detail-content h1,
    .case-study-detail-content h2,
    .case-study-detail-content h3,
    .case-study-detail-content h4,
    .case-study-detail-content h5,
    .case-study-detail-content h6 {
        color: #2c3e50;
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }
    
    .case-study-detail-content p {
        margin-bottom: 1.5rem;
        text-align: justify;
    }
    
    .case-study-detail-content img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 1.5rem 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .case-study-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem 0;
        border-top: 1px solid #e9ecef;
        border-bottom: 1px solid #e9ecef;
        margin-bottom: 2rem;
    }
    
    .case-study-navigation .nav-item {
        flex: 1;
        max-width: 45%;
    }
    
    .case-study-navigation .nav-item.next {
        text-align: right;
    }
    
    .case-study-navigation .nav-link {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-radius: 10px;
        background: #f8f9fa;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    
    .case-study-navigation .nav-link:hover {
        background: var(--primary-color, #3b82f6);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }
    
    .case-study-navigation .nav-link.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }
    
    .case-study-navigation .nav-content {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .case-study-navigation .nav-label {
        font-size: 0.8rem;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .case-study-navigation .nav-title {
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .case-study-sidebar {
        padding-left: 2rem;
    }
    
    .sidebar-widgets-row {
        display: flex;
        flex-direction: row;
        gap: 2rem;
        margin-top: 40px;
        margin-bottom: 40px;
    }
    
    .sidebar-widget-half {
        flex: 0 0 48%;
        max-width: 48%;
    }
    
    @media (max-width: 768px) {
        .sidebar-widgets-row {
            flex-direction: column;
        }
        
        .sidebar-widget-half {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
    
    .sidebar-widget {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
    }
    
    .sidebar-widget .widget-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--primary-color, #3b82f6);
    }
    
    .recent-post-item {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .recent-post-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .recent-post-image {
        flex-shrink: 0;
        width: 60px;
        height: 60px;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .recent-post-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .recent-post-content h6 {
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }
    
    .recent-post-content h6 a {
        color: #333;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .recent-post-content h6 a:hover {
        color: var(--primary-color, #3b82f6);
    }
    
    .recent-post-date {
        font-size: 0.8rem;
        color: #666;
    }
    
    .categories-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .categories-list li {
        margin-bottom: 0.5rem;
    }
    
    .categories-list li a {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        color: #333;
        text-decoration: none;
        border-bottom: 1px solid #f0f0f0;
        transition: color 0.3s ease;
    }
    
    .categories-list li a:hover {
        color: var(--primary-color, #3b82f6);
    }
    
    .categories-list li a span {
        background: #f8f9fa;
        color: #666;
        padding: 0.2rem 0.5rem;
        border-radius: 12px;
        font-size: 0.8rem;
    }
    
    .related-case-studies .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .related-case-studies .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 60px 0;
        }
        
        .page-header h1 {
            font-size: 2rem;
        }
        
        .case-study-meta {
            flex-direction: column;
            gap: 1rem;
        }
        
        .case-study-detail-article {
            padding: 2rem 1.5rem;
            margin-top: -30px;
        }
        
        .case-study-detail-title {
            font-size: 2rem;
        }
        
        .case-study-detail-meta {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .case-study-navigation {
            flex-direction: column;
            gap: 1rem;
        }
        
        .case-study-navigation .nav-item {
            max-width: 100%;
        }
        
        .case-study-navigation .nav-item.next {
            text-align: left;
        }
        
        .case-study-sidebar {
            padding-left: 0;
            margin-top: 2rem;
        }
    }
</style>
@endsection