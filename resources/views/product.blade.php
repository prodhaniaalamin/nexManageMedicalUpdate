@extends('layouts.website')

@section('title', $pageInfo->seo_title ?? 'Products - NexManage')
@section('description', $pageInfo->seo_meta_description ?? 'Explore our wide range of products and services.')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header portfolio-header" style="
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
            <h1>{{ $pageInfo->page_header ?? 'Our Products' }}</h1>
            <p>{{ $pageInfo->page_title ?? 'Discover our innovative solutions and services' }}</p>
    </div>
</div>

<div class="container">
    <div class="portfolio-filter">
        <button class="filter-btn active" data-filter="all">All</button>
        @foreach($categories as $category)
            <button class="filter-btn" data-filter="{{ strtolower(str_replace(' ', '-', $category->name)) }}">{{ $category->name }}</button>
        @endforeach
    </div>

    <div class="portfolio-grid">
        @forelse($products as $product)
            <div class="portfolio-item" data-category="{{ strtolower(str_replace(' ', '-', $product->category->name ?? 'other')) }}">
                <div class="portfolio-image">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="{{ $product->name }}">
                    @endif
                    <div class="portfolio-overlay">
                        <a href="{{ route('product.detail', $product->id) }}" title="View Product"><i class="fas fa-eye"></i></a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <h3>{{ $product->h3title }}</h3>
                    <p>{{ $product->ptitle }}</p>
                    @if($product->price)
                        <div class="product-price">
                            <span class="price">${{ number_format($product->price, 2) }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>No products found.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection