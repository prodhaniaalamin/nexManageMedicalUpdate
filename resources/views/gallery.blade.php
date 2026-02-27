@extends('layouts.website')

@section('title', $pageInfo->seo_title ?? 'Image Gallery')
@section('meta_description', $pageInfo->seo_meta_description ?? 'Explore our collection of stunning visuals')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="gallery-header" style="
    background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#f093fb' }} 0%, {{ $colorSettings->secondary_color ?? '#f5576c' }} 100%);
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
        <h1>{{ $pageInfo->page_header ?? 'Image Gallery' }}</h1>
        <p>{{ $pageInfo->page_title ?? 'Explore our collection of stunning visuals' }}</p>
    </div>
</div>

<div class="gallery-section">
    <div class="container">
    

        <div class="gallery-grid">
            @forelse($images as $image)
             <div class="gallery-item">
                 <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->h3title }}">
                 <div class="gallery-overlay">
                     <div class="gallery-content">
                         <h3>{{ $image->h3title }}</h3>
                         <p>{{ $image->ptitle }}</p>
                         <a href="{{ asset('storage/' . $image->image) }}" class="view-btn" target="_blank"><i class="fas fa-eye"></i></a>
                     </div>
                 </div>
             </div>
             @empty
            <div class="col-12 text-center">
                <p>No images found in gallery.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection