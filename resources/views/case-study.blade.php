@extends('layouts.website')

@section('title', $pageInfo->seo_title ?? 'Case Studies')
@section('meta_description', $pageInfo->seo_meta_description ?? 'Detailed insights into our successful projects')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="case-study-header" style="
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
        <h1>{{ $pageInfo->page_header ?? 'Case Studies' }}</h1>
        <p>{{ $pageInfo->page_title ?? 'Detailed insights into our successful projects' }}</p>
    </div>
</div>

<div class="case-studies-section">
    <div class="container">
        @if($caseStudies->count() > 0)
            <div class="case-studies-grid">
                @foreach($caseStudies as $caseStudy)
                    <div class="case-study-card">
                        <div class="case-study-image">
                            @if($caseStudy->image)
                                <img src="{{ asset('storage/' . $caseStudy->image) }}" alt="{{ $caseStudy->h3title }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="{{ $caseStudy->h3title }}">
                            @endif
                        </div>
                        <div class="case-study-content">
                            <div class="case-study-meta">
                                <span class="category">{{ $caseStudy->category }}</span>
                            </div>
                            <h3>{{ $caseStudy->h3title }}</h3>
                            <p>{{ Str::limit(strip_tags($caseStudy->description), 150) }}</p>
                            <a href="{{ route('case-study.detail', $caseStudy->id) }}" class="read-more">Read Full Case Study</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-folder-open fa-4x text-muted mb-4"></i>
                    <h4 class="text-muted">No Case Studies Found</h4>
                    <p class="text-muted">We haven't published any case studies yet. Please check back later.</p>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
.case-study-header {
    /* padding: 120px 0; */
    text-align: center;
    color: white;
}

.case-study-header h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.case-study-header p {
    font-size: 1.2rem;
    opacity: 0.9;
}

.case-studies-section {
    padding: 80px 0;
}

.case-studies-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.case-study-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.case-study-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.case-study-image {
    height: 250px;
    overflow: hidden;
    position: relative;
}

.case-study-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.case-study-card:hover .case-study-image img {
    transform: scale(1.05);
}

.case-study-content {
    padding: 2rem;
}

.case-study-meta {
    margin-bottom: 1rem;
}

.category {
    background: {{ $colorSettings->primary_color ?? '#667eea' }};
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 500;
}

.case-study-content h3 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: #2c3e50;
    line-height: 1.3;
}

.case-study-content p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.read-more {
    display: inline-flex;
    align-items: center;
    color: {{ $colorSettings->primary_color ?? '#667eea' }};
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.read-more:hover {
    color: {{ $colorSettings->secondary_color ?? '#764ba2' }};
}

.read-more::after {
    content: '→';
    margin-left: 0.5rem;
    transition: transform 0.3s ease;
}

.read-more:hover::after {
    transform: translateX(5px);
}

.empty-state {
    max-width: 400px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .case-study-header {
        padding: 80px 0;
    }
    
    .case-study-header h1 {
        font-size: 2.5rem;
    }
    
    .case-studies-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .case-study-content {
        padding: 1.5rem;
    }
}
</style>

@endsection