@extends('layouts.website')

@section('title', $pageInfo->page_title ?? 'Video Gallery')
@section('meta_description', $pageInfo->seo_meta_description ?? 'Watch our latest video gallery')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="video-header" style="
    background: linear-gradient(135deg, {{ $pageInfo->primary_color ?? '#667eea' }} 0%, {{ $pageInfo->secondary_color ?? '#764ba2' }} 100%);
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
        <h1>{{ $pageInfo->page_header ?? 'Video Gallery' }}</h1>
        <p>{{ $pageInfo->page_title ?? 'Watch our latest creative works and tutorials' }}</p>
    </div>
</div>

<div class="video-section">
    <div class="container">
        @if($videos->count() > 0)
            <div class="video-grid">
                @foreach($videos as $video)
                    @php
                        // Extract YouTube video ID from URL
                        $videoId = '';
                        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->video_link_view, $matches)) {
                            $videoId = $matches[1];
                        }
                        $thumbnailUrl = $videoId ? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg" : 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
                    @endphp
                    <div class="video-card">
                        <div class="video-thumbnail">
                            <img src="{{ $thumbnailUrl }}" alt="{{ $video->h3title }}">
                            <div class="play-button" onclick="openVideo('{{ $video->video_link_view }}')"
                                 data-video-id="{{ $video->id }}">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="video-content">
                            <h3>{{ $video->h3title }}</h3>
                            <p>{{ $video->ptitle ?? 'No description available' }}</p>
                            <div class="video-meta">
                                <span><i class="fas fa-eye"></i> {{ number_format($video->viewcount) }} views</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-video fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">No videos available</h3>
                <p class="text-muted">Videos will appear here once they are added.</p>
            </div>
        @endif
    </div>
</div>

<script>
function openVideo(videoUrl) {
    // Open video in new tab/window
    window.open(videoUrl, '_blank');
    
    // You can also implement a modal or embedded player here
    // For now, we'll just open the YouTube link
}

// Function to increment view count when video is clicked
function incrementViewCount(videoId) {
    fetch(`/video/${videoId}/increment-view`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    }).catch(error => console.log('Error incrementing view count:', error));
}

// Add click event to play buttons to increment view count
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.play-button').forEach(button => {
        button.addEventListener('click', function() {
            const videoId = this.getAttribute('data-video-id');
            if (videoId) {
                incrementViewCount(videoId);
            }
        });
    });
});
</script>

@endsection