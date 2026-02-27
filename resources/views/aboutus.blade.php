@extends('layouts.website')

@section('title', $aboutUs['seo_title'] ?? 'About Us')
@section('description', $aboutUs['seo_meta_description'] ?? 'Learn more about NexManage and our mission to provide comprehensive business management solutions.')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header about-header" style="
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
        <h1>{{ $aboutUs['page_header'] ?? 'About Us' }}</h1>
        <p>{{ $aboutUs['page_description'] ?? 'Learn more about NexManage and our mission to provide comprehensive business management solutions.' }}</p>
    </div>
</div>

<div class="container">
    <div class="about-content">
        <div class="about-text">
            <h2>{{ $aboutUs['company_title'] ?? 'Who We Are' }}</h2>
            <div>{!! $aboutUs['company_description'] ?? 'NexManage is a leading technology company specializing in comprehensive business management solutions. Founded in 2015, we have been at the forefront of digital transformation, helping businesses streamline their operations and achieve sustainable growth.' !!}</div>
            
        </div>
        <div class="about-image">
            <img src="{{ asset('storage/' . $aboutUs['company_image']) }}" alt="Our Company">
        </div>
    </div>
</div>

<div class="mission-vision-section">
    <div class="container">
        <div class="mission-vision-grid">
            @if(isset($aboutUs['about_cards']) && is_array($aboutUs['about_cards']))
                @foreach($aboutUs['about_cards'] as $card)
                    <div class="mission-card">
                        <div class="card-icon">
                            <i class="{{ $card['icon'] ?? 'fas fa-bullseye' }}"></i>
                        </div>
                        <h3>{{ $card['heading'] ?? 'Card Title' }}</h3>
                        <p>{{ $card['description'] ?? 'Card description' }}</p>
                    </div>
                @endforeach
            @else
                <!-- Default card if no about cards are set -->
                <div class="mission-card">
                    <div class="card-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To empower businesses with innovative technology solutions that simplify complex processes, enhance productivity, and drive sustainable growth in an ever-evolving digital landscape.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="company-stats-section" style="
    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                @if(isset($aboutUs['achievement_image']) && $aboutUs['achievement_image'])
                    url('{{ asset('storage/' . $aboutUs['achievement_image']) }}');
                @else
                    url('https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
                @endif
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: #fff;
    padding: 4rem 0;
">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color:rgb(255, 255, 255);">
            {{ $aboutUs['achievement_heading'] ?? 'Our Achievements' }}
        </h2>
        <div class="stats-grid">
            @if(isset($aboutUs['achievements']) && is_array($aboutUs['achievements']) && count($aboutUs['achievements']) > 0)
                @foreach($aboutUs['achievements'] as $achievement)
                    <div class="stat-card">
                        <div class="stat-number">{{ $achievement['number'] ?? '0' }}</div>
                        <div class="stat-label">{{ $achievement['title'] ?? 'Achievement' }}</div>
                    </div>
                @endforeach
            @else
                <!-- Default achievement if no achievements are set -->
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="team-section">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #1e293b;">
            {{ $aboutUs['team_heading'] ?? 'Our Leadership Team' }}
        </h2>
        <div class="team-grid">
            @if(isset($aboutUs['teams']) && is_array($aboutUs['teams']) && count($aboutUs['teams']) > 0)
                @foreach($aboutUs['teams'] as $team)
                    <div class="team-member">
                        <div class="member-image">
                            <img src="{{ asset('storage/' . $team['image']) }}" alt="{{ $team['name'] ?? 'Team Member' }}">
                        </div>
                        <div class="member-info">
                            <h3>{{ $team['name'] ?? 'Team Member' }}</h3>
                            <p class="member-title">{{ $team['post'] ?? 'Position' }}</p>
                            <p class="member-bio">{{ $team['description'] ?? 'Team member description' }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Default team member if no teams are set -->
                <div class="team-member">
                    <div class="member-image">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80" alt="CEO">
                    </div>
                    <div class="member-info">
                        <h3>John Anderson</h3>
                        <p class="member-title">Chief Executive Officer</p>
                        <p class="member-bio">With over 20 years of experience in technology and business strategy, John leads NexManage's vision and growth initiatives.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="company-history-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">{{ $aboutUs['journey_heading'] ?? 'Our Journey' }}</h2>
            <p class="section-description">{{ $aboutUs['journeysubhed_description'] ?? 'From humble beginnings to global recognition - discover the milestones that shaped our success story' }}</p>
        </div>
        
        <div class="journey-timeline">
            @if(isset($aboutUs['journeys']) && is_array($aboutUs['journeys']) && count($aboutUs['journeys']) > 0)
                @foreach($aboutUs['journeys'] as $journey)
                    <div class="journey-card">
                        <div class="journey-year">{{ $journey['year'] ?? '2020' }}</div>
                        <div class="journey-icon">
                            <i class="{{ $journey['icon'] ?? 'fas fa-calendar' }}"></i>
                        </div>
                        <h3>{{ $journey['title1'] ?? 'Journey Title' }}</h3>
                        <h4>{{ $journey['title2'] ?? 'Journey Subtitle' }}</h4>
                        <p>{{ $journey['journey_description'] ?? 'Journey description goes here.' }}</p>
                    </div>
                @endforeach
            @else
                <!-- Default journey card if no journeys are set -->
                <div class="journey-card">
                    <div class="journey-year">2017</div>
                    <div class="journey-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>First Major Client</h3>
                    <h4>Enterprise Partnership</h4>
                    <p>Secured our first Fortune 500 client, marking a significant milestone in our growth journey.</p>
                </div>
            @endif
        </div>


    </div>
</div>
@endsection