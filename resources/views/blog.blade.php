@extends('layouts.website')

@section('title', $pageInfo->seo_title ?? 'Blog - NexManage')
@section('description', $pageInfo->seo_meta_description ?? 'Insights, tutorials, and thoughts about business management and enterprise solutions.')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header blog-header" style="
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
        <h1>{{ $pageInfo->page_header ?? 'My Blog' }}</h1>
        <p>{{ $pageInfo->page_title ?? 'Thoughts, tutorials, and insights about web development and design' }}</p>
    </div>
</div>

<div class="container">
    <div class="blog-filter">
        <button class="filter-btn active" data-filter="all">All</button>
        @if(isset($categories) && $categories->count() > 0)
            @foreach($categories as $category)
                <button class="filter-btn" data-filter="{{ Str::slug($category->name) }}">{{ $category->name }}</button>
            @endforeach
        @endif
    </div>

    <div class="blog-grid">
        @if(isset($blogs) && $blogs->count() > 0)
            @foreach($blogs as $blog)
                <article class="blog-card" data-category="{{ Str::slug($blog->category->name ?? '') }}">
                    <div class="blog-image">
                        @if($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->h3title }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="{{ $blog->h3title }}">
                        @endif
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> {{ $blog->date ? \Carbon\Carbon::parse($blog->date)->format('M d, Y') : 'N/A' }}</span>
                            <span><i class="fas fa-user"></i> {{ $blog->user ?? 'Admin' }}</span>
                            <span><i class="fas fa-comments"></i> {{ $blog->comments_count ?? 0 }} Comments</span>
                        </div>
                        <h3>{{ $blog->h3title }}</h3>
                        <p>{{ Str::limit(strip_tags($blog->description), 150) }}</p>
                        
                        <a href="{{ route('blog.details', $blog->id) }}" class="read-more">Read More →</a>
                    </div>
                </article>
            @endforeach
        @else
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-blog fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No blog posts available</h4>
                    <p class="text-muted">Check back later for new content!</p>
                </div>
            </div>
        @endif
    </div>
</div>
<style>
/* Blog Header Styles */
.blog-header {
    /* padding: 120px 0 80px; */
    color: white;
    text-align: center;
    position: relative;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.blog-header h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.blog-header p {
    font-size: 1.2rem;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

/* Blog Filter Styles */
.blog-filter {
    text-align: center;
    margin-bottom: 50px;
}

.filter-btn {
    background: transparent;
    border: 2px solid var(--primary-color, #667eea);
    color: var(--primary-color, #667eea);
    padding: 12px 25px;
    margin: 0 10px 10px 0;
    border-radius: 30px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 14px;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--primary-color, #667eea);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

/* Blog Grid Styles */
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 80px;
}

.blog-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
}

.blog-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.blog-image {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.blog-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-card:hover .blog-image img {
    transform: scale(1.05);
}

.blog-content {
    padding: 25px;
}

.blog-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
    color: #666;
    font-size: 13px;
}

.blog-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.blog-meta i {
    color: var(--primary-color, #667eea);
}

.blog-content h3 {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 15px;
    color: #333;
    line-height: 1.4;
}

.blog-content p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
}

.read-more {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary-color, #667eea);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.read-more:hover {
    color: var(--secondary-color, #764ba2);
    transform: translateX(5px);
    text-decoration: none;
}

@media (max-width: 768px) {
    .blog-header {
        padding: 80px 0 60px;
    }
    
    .blog-header h1 {
        font-size: 2.5rem;
    }
    
    .blog-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .filter-btn {
        padding: 10px 20px;
        margin: 0 5px 10px 0;
        font-size: 13px;
    }
    
    .blog-content {
        padding: 20px;
    }
    
    .blog-meta {
        flex-direction: column;
        gap: 8px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const blogCards = document.querySelectorAll('.blog-card');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            blogCards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'block';
                } else {
                    const cardCategory = card.getAttribute('data-category');
                    if (cardCategory === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
        });
    });
});
</script>
@endsection