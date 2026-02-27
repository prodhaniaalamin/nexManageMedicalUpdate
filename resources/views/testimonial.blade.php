@extends('layouts.website')

@section('title', $pageInfo['seo_title'] ?? 'Client Testimonials')
@section('meta_description', $pageInfo['seo_meta_description'] ?? 'Read what our clients have to say about their experience with us')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="testimonial-header" style="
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
        <h1>{{ $pageInfo['page_header'] ?? 'Client Testimonials' }}</h1>
        <p>{{ $pageInfo['page_title'] ?? 'What our clients say about our work' }}</p>
    </div>
</div>

<!-- Testimonial Form Section -->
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

@endsection