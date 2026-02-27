@extends('layouts.website')

@section('title', $services['seo_title'] ?? 'Services')
@section('description', $services['seo_meta_description'] ?? 'Explore our comprehensive business management services and solutions for your enterprise needs.')
@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
    <!-- Page Header -->
    <div class="page-header service-header" style="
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
                <h1>{{ $services['page_header'] ?? 'Our Services' }}</h1>
                <p>{{ $services['page_description'] ?? 'Professional solutions tailored to your needs' }}</p>
        </div>
    </div>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <div class="section-header">
                <h2>{{ $services['services_heading'] ?? 'What We Offer' }}</h2>
                <p>{{ $services['services_head_title'] ?? 'Comprehensive services to help you achieve your goals' }}</p>
            </div>
            
            <div class="services-grid">
                @if(isset($services['services_data']) && is_array($services['services_data']) && count($services['services_data']) > 0)
                    @foreach($services['services_data'] as $service)
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="{{ $service['icon'] ?? 'fas fa-cog' }}"></i>
                            </div>
                            <h3>{{ $service['title'] ?? 'Service Title' }}</h3>
                            <p>{{ $service['description'] ?? 'Service description goes here.' }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <p class="text-muted">No services available at the moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process-section">
        <div class="container">
            <div class="section-header">
                <h2>{{ $services['process_heading'] ?? 'Our Process' }}</h2>
                <p>{{ $services['process_head_title'] ?? 'How we work to deliver exceptional results' }}</p>
            </div>
            
            <div class="process-steps">
                @if(isset($services['process_data']) && is_array($services['process_data']) && count($services['process_data']) > 0)
                    @foreach($services['process_data'] as $index => $process)
                        <div class="process-step">
                            <div class="step-number">
                                <i class="{{ $process['icon'] ?? 'fas fa-cog' }}"></i>
                            </div>
                            <h3>{{ $process['title'] ?? 'Process Step' }}</h3>
                            <p>{{ $process['description'] ?? 'Process description goes here.' }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <p class="text-muted">No process steps available at the moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection