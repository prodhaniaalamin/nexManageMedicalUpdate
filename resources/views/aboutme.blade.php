@extends('layouts.website')

@section('title', $aboutMe['seo_title'] ?? 'About Me')
@section('description', $aboutMe['seo_meta_description'] ?? 'Learn more about NexManage and our mission to provide comprehensive business management solutions.')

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
    <div class="container" style="position: relative; z-index: 3;">
        <h1>{{ $aboutMe['page_header'] ?? 'About Me' }}</h1>
        <p>{{ $aboutMe['page_description'] ?? 'Get to know me better and understand my journey in the world of development' }}</p>
    </div>
</div>

<div class="container">
    <div class="about-content">
        <div class="about-text">
            <h2>{{ $aboutMe['head_title'] ?? 'Who I Am' }}</h2>
            <div>{!! $aboutMe['description'] ?? 'I am a passionate full-stack developer with over 5 years of experience in creating digital solutions that make a difference. My journey in technology started when I built my first website, and since then, I\'ve been constantly learning and evolving.' !!}</div>

        </div>
        <div class="about-image">
            @if($aboutMe['image'])
                <img src="{{ asset('storage/' . $aboutMe['image']) }}" alt="{{ $aboutMe['image'] ?? 'About Me' }}">
            @endif

        </div>
    </div>
</div>

<div class="education-section">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #1e293b;">{{ $aboutMe['education_heading'] ?? 'Education' }}</h2>
        <div class="timeline">
            @if(isset($aboutMe['educations']) && is_array($aboutMe['educations']) && count($aboutMe['educations']) > 0)
                @foreach($aboutMe['educations'] as $education)
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h3>{{ $education['title'] ?? '' }}</h3>
                            <h4>{{ $education['titlep'] ?? '' }}</h4>
                            <p class="timeline-date">{{ $education['year'] ?? '' }}</p>
                            <p>{{ $education['description'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h3>No Education Data</h3>
                        <p>Please add education information from the admin panel.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="experience-section">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #1e293b;">{{ $aboutMe['experience_heading'] ?? 'Experience' }}</h2>
        <div class="timeline">
            @if(isset($aboutMe['experiences']) && is_array($aboutMe['experiences']) && count($aboutMe['experiences']) > 0)
                @foreach($aboutMe['experiences'] as $experience)
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <h3>{{ $experience['title'] ?? '' }}</h3>
                            <h4>{{ $experience['titlep'] ?? '' }}</h4>
                            <p class="timeline-date">{{ $experience['year'] ?? '' }}</p>
                            <p>{{ $experience['description'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h3>No Experience Data</h3>
                        <p>Please add experience information from the admin panel.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="skills-section">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #1e293b;">{{ $aboutMe['skill_heading'] ?? 'My Skills' }}</h2>
        <div class="skills-grid">
            @if(isset($aboutMe['skills']) && is_array($aboutMe['skills']) && count($aboutMe['skills']) > 0)
                @foreach($aboutMe['skills'] as $skill)
                    <div class="skill-card">
                        <div class="skill-icon">
                            <i class="{{ $skill['icon'] ?? 'fas fa-code' }}"></i>
                        </div>
                        <h3>{{ $skill['title'] ?? '' }}</h3>
                        <p>{{ $skill['description'] ?? '' }}</p>
                        <div class="skill-progress" style="background: #e5e7eb; height: 8px; border-radius: 4px; position: relative; margin-top: 10px;">
                            <div class="progress-bar" style="width: {{ $skill['progressbar'] ?? 0 }}%; background: linear-gradient(135deg, var(--primary-color) 100%, var(--accent-color) 100%); height: 8px; border-radius: 4px; position: relative;">
                                <span class="progress-text" style="position: absolute; top: -25px; right: 0; font-size: 12px; font-weight: bold; color: #333;">{{ $skill['progressbar'] ?? 0 }}%</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="skill-card">
                    <div class="skill-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>No Skills Data</h3>
                    <p>Please add skills information from the admin panel.</p>
                    <div class="skill-progress">
                        <div class="progress-bar" data-progress="0">
                            <span class="progress-text">0%</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="awards-section">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #1e293b;">{{ $aboutMe['awards_heading'] ?? 'Awards' }}</h2>
        <div class="awards-grid">
            @if(isset($aboutMe['awards']) && is_array($aboutMe['awards']) && count($aboutMe['awards']) > 0)
                @foreach($aboutMe['awards'] as $award)
                    <div class="award-card">
                        <div class="award-icon">
                            <i class="{{ $award['icon'] ?? 'fas fa-trophy' }}"></i>
                        </div>
                        <div class="award-content">
                            <h3>{{ $award['title'] ?? '' }}</h3>
                            <h4>{{ $award['titlep'] ?? '' }}</h4>
                            <p class="award-date">{{ $award['year'] ?? '' }}</p>
                            <p>{{ $award['description'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="award-card">
                    <div class="award-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="award-content">
                        <h3>No Awards Data</h3>
                        <h4>Please add awards information from the admin panel.</h4>
                        <p class="award-date">-</p>
                        <p>No awards information available.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection