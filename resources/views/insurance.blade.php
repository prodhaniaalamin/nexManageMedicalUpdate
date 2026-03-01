@extends('layouts.website')

@section('title', $pageInfo->seo_title ?? 'Health Insurance')
@section('meta_description', $pageInfo->seo_meta_description ?? 'We accept over 25+ health insurance plans')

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
        <h1>{{ $pageInfo->page_header ?? 'HEALTH INSURANCE' }}</h1>
        <p>{{ $pageInfo->page_title ?? 'We accept over 25+ health insurance plans' }}</p>
        
    </div>
    
</div>

<div class="gallery-section">
    <div class="container">
        <div class="gallery-grid">
            @forelse($items as $item)
            <div class="gallery-item">
                <img src="{{ $item->logo ? asset('storage/' . $item->logo) : 'https://via.placeholder.com/320x180?text=Insurance' }}" alt="{{ $item->title }}">
                <div class="gallery-overlay">
                    <div class="gallery-content">
                        <h3>{{ $item->title }}</h3>
                        <a href="{{ $item->link }}" class="view-btn" style="display:inline-block;width:auto;height:auto;padding:8px 14px;border-radius:6px;line-height:1.2;font-weight:600;white-space:nowrap" target="_blank">Check Eligibility</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No insurance items found.</p>
            </div>
            @endforelse
        </div>
    </div>
    <div style="padding-bottom:40px;"></div>
@endsection
