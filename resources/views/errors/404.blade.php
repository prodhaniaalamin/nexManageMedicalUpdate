@extends('layouts.website')

@section('title', '404 - Page Not Found')

@section('content')
<div class="error-page-container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 15rem;">
    <div class="error-content">
        @php
            $settings = \App\Models\WebsiteSetting::getSettings();
        @endphp
        
        @if($settings && $settings->error_404_image)
            <div class="error-image mb-4">
                <img src="{{ asset('storage/' . $settings->error_404_image) }}" 
                     alt="404 Error" 
                     style="max-width: 400px; width: 100%; height: auto; border-radius: 10px;">
            </div>
        @else
            <div class="error-icon mb-4">
                <i class="fas fa-exclamation-triangle" style="font-size: 6rem; color: #dc3545;"></i>
            </div>
        @endif
        
        <h1 class="error-title" style="font-size: 4rem; font-weight: bold; color: #dc3545; margin-bottom: 1rem;">404</h1>
        <h2 class="error-subtitle" style="font-size: 2rem; margin-bottom: 1rem; color: #6c757d;">Page Not Found</h2>
        <p class="error-message" style="font-size: 1.2rem; margin-bottom: 2rem; color: #6c757d;">
            Sorry, the page you are looking for could not be found.
        </p>
        
        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn btn-primary btn-lg me-3">
                <i class="fas fa-home me-2"></i> Go Home
            </a>
            <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg">
                <i class="fas fa-arrow-left me-2"></i> Go Back
            </a>
        </div>
    </div>
</div>
@endsection