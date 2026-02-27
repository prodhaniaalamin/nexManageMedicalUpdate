@extends('layouts.website')

@section('title', $portfolio['seo_title'] ?? 'Portfolio - NexManage')
@section('description', $portfolio['seo_meta_description'] ?? 'Explore my latest projects and creative work in web development and design.')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header portfolio-header" style="
    background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#3b82f6' }} 0%, {{ $colorSettings->secondary_color ?? '#06b6d4' }} 100%);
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
        <h1>{{ $portfolio['page_header'] ?? 'My Portfolio' }}</h1>
        <p>{{ $portfolio['page_description'] ?? 'Explore my latest projects and creative work' }}</p>
    </div>
</div>

<div class="container">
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
@endsection