@extends('layouts.website')

@section('title', 'Portfolio Details - NexManage')
@section('description', 'Detailed view of my project work and specifications.')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header portfolio-details-header" style="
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
        <h1>Project Details</h1>
        <p>Comprehensive overview of the project</p>
    </div>
</div>

<div class="container">
    <div class="portfolio-details-content">
        <div class="row">
            <!-- Project Image -->
            <div class="col-lg-8">
                <div class="project-image">
                    <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="img-fluid">
                </div>
                
                <!-- Project Description -->
                <div class="project-description">
                    <h2>{{ $project['title'] }}</h2>
                    <div>{!! $project['description'] !!}</div>
                    
                    <p>The platform incorporates cutting-edge technologies and follows best practices in web development to ensure optimal performance, security, and user experience. Key features include real-time inventory management, advanced search and filtering capabilities, customer reviews and ratings, and comprehensive admin dashboard for store management.</p>
                    
                    <p>The design emphasizes clean aesthetics, intuitive navigation, and mobile-first responsive design principles to ensure accessibility across all devices and screen sizes.</p>
                </div>
            </div>
            
            <!-- Project Info Card -->
            <div class="col-lg-4">
                <div class="project-info-card">
                    <h3>Project Information</h3>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Date</h4>
                            <p>{{ $project['date'] }}</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="info-content">
                            <h4>Client</h4>
                            <p>{{ $project['client'] }}</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="info-content">
                            <h4>Website</h4>
                            <p><a href="https://{{ $project['website'] }}" target="_blank">{{ $project['website'] }}</a></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Location</h4>
                            <p>{{ $project['location'] }}</p>
                        </div>
                    </div>
                    
                    <div class="project-actions">
                        <a href="https://{{ $project['website'] }}" class="btn btn-primary" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Visit Website
                        </a>
                        <a href="/portfolio" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Back to Portfolio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection