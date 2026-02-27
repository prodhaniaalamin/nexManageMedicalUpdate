@extends('layouts.website')

@section('title', 'Blog Details - NexManage')
@section('description', 'Read our latest insights, tutorials, and thoughts about business management and enterprise solutions.')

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
        <h1>{{ $blog->category->name ?? 'Blog Details' }}</h1>
        <p>{{ $blog->h1title ?? 'Insights, tutorials, and thoughts about business management' }}</p>
    </div>
</div>

<div class="container blog-details-container">
    <div class="row">
        <!-- Main Blog Content - 9 Columns -->
        <div class="col-lg-9 col-md-8">
            <article class="blog-detail-article">
                <!-- Blog Image -->
                <div class="blog-detail-image">
                    @if($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->h1title }}" class="img-fluid">
                    @endif
                </div>

                <!-- Blog Meta -->
                <div class="blog-detail-meta">
                    <span><i class="fas fa-calendar"></i> {{ $blog->date ? \Carbon\Carbon::parse($blog->date)->format('F d, Y') : 'N/A' }}</span>
                    <span><i class="fas fa-user"></i> {{ $blog->user ?? 'Admin' }}</span>
                    <span><i class="fas fa-comments"></i> {{ $blog->comments_count ?? 0 }} Comments</span>
                    @if($blog->category)
                        <span><i class="fas fa-tag"></i> {{ $blog->category->name }}</span>
                    @endif
                </div>

                <!-- Blog Title -->
                <h1 class="blog-detail-title">{{ $blog->h1title }}</h1>

                <!-- Blog Content -->
                <div class="blog-detail-content">
                    {!! $blog->description !!}
                </div>

                <!-- Blog Navigation -->
                <div class="blog-navigation">
                    @if(isset($previousBlog) && $previousBlog)
                        <div class="nav-item prev">
                            <a href="{{ route('blog.details', $previousBlog->id) }}" class="nav-link">
                                <i class="fas fa-arrow-left"></i>
                                <div class="nav-content">
                                    <span class="nav-label">Previous Post</span>
                                    <span class="nav-title">{{ Str::limit($previousBlog->h3title, 40) }}</span>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="nav-item prev">
                            <span class="nav-link disabled">
                                <i class="fas fa-arrow-left"></i>
                                <div class="nav-content">
                                    <span class="nav-label">No Previous Post</span>
                                </div>
                            </span>
                        </div>
                    @endif
                    
                    @if(isset($nextBlog) && $nextBlog)
                        <div class="nav-item next">
                            <a href="{{ route('blog.details', $nextBlog->id) }}" class="nav-link">
                                <div class="nav-content">
                                    <span class="nav-label">Next Post</span>
                                    <span class="nav-title">{{ Str::limit($nextBlog->h3title, 40) }}</span>
                                </div>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    @else
                        <div class="nav-item next">
                            <span class="nav-link disabled">
                                <div class="nav-content">
                                    <span class="nav-label">No Next Post</span>
                                </div>
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Comments Section -->
                <div class="comments-section">
                    <h3 class="comments-title">Comments ({{ $blog->comment ?? 0 }})</h3>
                    
                    <!-- Comment Form -->
                    <div class="comment-form-section">
                        <div class="comment-form-header">
                            <h4><i class="fas fa-edit me-2"></i> Leave a Comment</h4>
                            <p class="text-muted">Share your thoughts about this blog post</p>
                        </div>
                        <form id="commentForm" action="{{ route('blog.comment.store', $blog->id) }}" method="POST" class="comment-form">
                            @csrf
                            <div class="form-group">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-1"></i> Your Name *
                                </label>
                                <input type="text" class="form-control form-control-modern" id="name" name="name" placeholder="Enter your full name" required>
                            </div>
                            <div class="form-group">
                                <label for="comment" class="form-label">
                                    <i class="fas fa-comment-dots me-1"></i> Your Comment *
                                </label>
                                <textarea class="form-control form-control-modern" id="comment" name="comment" rows="5" placeholder="Write your comment here..." required></textarea>
                            </div>
                            <div class="form-submit">
                                <button type="submit" class="btn btn-comment-submit" id="submitBtn">
                                    <i class="fas fa-paper-plane me-2"></i> Post Comment
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Comments List -->
                    <div class="comments-list" id="commentsList">
                        @if(isset($comments) && $comments->count() > 0)
                            @foreach($comments as $comment)
                                <div class="comment-item">
                                    <div class="comment-avatar">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <div class="comment-content">
                                        <div class="comment-header">
                                            <h5 class="comment-author">{{ $comment->name }}</h5>
                                            <span class="comment-date">{{ $comment->created_at->format('M d, Y \\a\\t h:i A') }}</span>
                                        </div>
                                        <p class="comment-text">{{ $comment->comment }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="no-comments">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <p>No comments yet. Be the first to comment!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </article>
        </div>

        <!-- Sidebar - 3 Columns -->
        <div class="col-lg-3 col-md-4">
            <aside class="blog-sidebar">
                <!-- Recent Posts and Categories Side by Side -->
                <div class="sidebar-widgets-row">
                    <!-- Recent Posts -->
                    <div class="sidebar-widget sidebar-widget-half">
                        <h4 class="widget-title">Related Posts</h4>
                        <div class="recent-posts">
                            @if(isset($relatedBlogs) && $relatedBlogs->count() > 0)
                                @foreach($relatedBlogs as $relatedBlog)
                                    <div class="recent-post-item">
                                        <div class="recent-post-image">
                                            @if($relatedBlog->image)
                                                <img src="{{ asset('storage/' . $relatedBlog->image) }}" alt="{{ $relatedBlog->h3title }}">
                                            @else
                                                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="{{ $relatedBlog->h3title }}">
                                            @endif
                                        </div>
                                        <div class="recent-post-content">
                                            <h6><a href="{{ route('blog.details', $relatedBlog->id) }}">{{ $relatedBlog->h3title }}</a></h6>
                                            <span class="recent-post-date">{{ $relatedBlog->date ? \Carbon\Carbon::parse($relatedBlog->date)->format('M d, Y') : 'N/A' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted">No related posts available.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="sidebar-widget sidebar-widget-half">
                        <h4 class="widget-title">Categories</h4>
                        <ul class="categories-list">
                            @php
                                $categories = \App\Models\BlogCategory::active()
                                                                     ->orderBy('sort_order')
                                                                     ->orderBy('name')
                                                                     ->get();
                            @endphp
                            @if($categories->count() > 0)
                                @foreach($categories as $category)
                                    @php
                                        $count = \App\Models\Blog::where('category_id', $category->id)
                                                                 ->where('h1title', '!=', null)
                                                                 ->where('h3title', '!=', null)
                                                                 ->whereNotNull('description')
                                                                 ->count();
                                    @endphp
                                    <li><a href="{{ route('blog') }}?category={{ urlencode($category->name) }}">{{ $category->name }} <span>({{ $count }})</span></a></li>
                                @endforeach
                            @else
                                <li class="text-muted">No categories available</li>
                            @endif
                        </ul>
                    </div>
                </div>

               
            </aside>
        </div>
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

/* Blog Details Container */
.blog-details-container {
    padding: 80px 0;
}

/* Blog Detail Article */
.blog-detail-article {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.blog-detail-image {
    position: relative;
    overflow: hidden;
}

.blog-detail-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-detail-image:hover img {
    transform: scale(1.05);
}

/* Blog Meta */
.blog-detail-meta {
    padding: 25px 30px 0;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    color: #666;
    font-size: 14px;
}

.blog-detail-meta span {
    display: flex;
    align-items: center;
    gap: 8px;
}

.blog-detail-meta i {
    color: var(--primary-color, #667eea);
}

/* Blog Title */
.blog-detail-title {
    padding: 20px 30px 0;
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    line-height: 1.3;
    margin-bottom: 0;
}

/* Blog Content */
.blog-detail-content {
    padding: 30px;
    color: #555;
    line-height: 1.8;
    font-size: 16px;
}

.blog-detail-content h3 {
    color: #333;
    font-weight: 600;
    margin: 30px 0 15px;
    font-size: 1.5rem;
}

.blog-detail-content p {
    margin-bottom: 20px;
}

.blog-detail-content ul {
    margin: 20px 0;
    padding-left: 20px;
}

.blog-detail-content li {
    margin-bottom: 8px;
}

.blog-detail-content pre {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid var(--primary-color, #667eea);
    margin: 20px 0;
    overflow-x: auto;
}

.blog-detail-content code {
    background: #f8f9fa;
    padding: 2px 6px;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    color: #e83e8c;
}

.blog-detail-content blockquote {
    background: #f8f9fa;
    border-left: 4px solid var(--primary-color, #667eea);
    padding: 20px;
    margin: 30px 0;
    font-style: italic;
    border-radius: 0 8px 8px 0;
}

/* Blog Navigation */
.blog-navigation {
    display: flex;
    justify-content: space-between;
    padding: 30px;
    border-top: 1px solid #eee;
    gap: 20px;
}

.nav-item {
    flex: 1;
}

.nav-item.next {
    text-align: right;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.nav-link:hover {
    background: var(--primary-color, #667eea);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    text-decoration: none;
}

.nav-link.disabled {
    background: #f8f9fa;
    color: #6c757d;
    cursor: not-allowed;
    opacity: 0.6;
}

.nav-link.disabled:hover {
    background: #f8f9fa;
    color: #6c757d;
    transform: none;
    box-shadow: none;
}

.nav-content {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.nav-label {
    font-size: 12px;
    opacity: 0.7;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.nav-title {
    font-weight: 600;
    font-size: 14px;
}

/* Sidebar Styles */
.blog-sidebar {
    position: sticky;
    top: 20px;
    height: fit-content;
}

.sidebar-widget {
    background: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border: 1px solid #f0f0f0;
}

.widget-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--primary-color, #667eea);
    position: relative;
}

.widget-title::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 50px;
    height: 2px;
    background: var(--secondary-color, #764ba2);
}

/* Recent Posts */
.recent-post-item {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.recent-post-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.recent-post-image {
    flex-shrink: 0;
}

.recent-post-image img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.recent-post-content h6 {
    margin: 0 0 8px;
    font-size: 14px;
    line-height: 1.4;
}

.recent-post-content a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.recent-post-content a:hover {
    color: var(--primary-color, #667eea);
}

.recent-post-date {
    font-size: 12px;
    color: #999;
}

/* Categories */
.categories-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.categories-list li {
    margin-bottom: 12px;
}

.categories-list a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 15px;
    background: #f8f9fa;
    border-radius: 8px;
    text-decoration: none;
    color: #555;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.categories-list a:hover {
    background: var(--primary-color, #667eea);
    color: white;
    border-left-color: var(--secondary-color, #764ba2);
    transform: translateX(5px);
}

.categories-list span {
    background: rgba(255,255,255,0.2);
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
}

/* Tags Cloud */
.tags-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.tag {
    display: inline-block;
    padding: 8px 15px;
    background: #f8f9fa;
    color: #555;
    text-decoration: none;
    border-radius: 20px;
    font-size: 13px;
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.tag:hover {
    background: var(--primary-color, #667eea);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
}

/* Sidebar widgets side by side */
.sidebar-widgets-row {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

.sidebar-widget-half {
    flex: 1;
    min-width: 0;
}

.sidebar-widget-half .widget-title {
    font-size: 16px;
    margin-bottom: 15px;
}

.sidebar-widget-half .recent-post-item {
    margin-bottom: 15px;
}

.sidebar-widget-half .recent-post-content h6 {
    font-size: 13px;
    line-height: 1.3;
}

.sidebar-widget-half .categories-list li {
    font-size: 13px;
    padding: 8px 0;
}

/* Responsive design for sidebar widgets */
@media (max-width: 768px) {
    .sidebar-widgets-row {
        flex-direction: column;
        gap: 15px;
    }
}

/* Responsive Design */
@media (max-width: 992px) {
    .blog-sidebar {
        position: static;
        margin-top: 50px;
    }
    
    .blog-navigation {
        flex-direction: column;
    }
    
    .nav-item.next {
        text-align: left;
    }
}

@media (max-width: 768px) {
    .blog-header {
        padding: 80px 0 60px;
    }
    
    .blog-header h1 {
        font-size: 2.5rem;
    }
    
    .blog-details-container {
        padding: 50px 0;
    }
    
    .blog-detail-title {
        font-size: 2rem;
        padding: 15px 20px 0;
    }
    
    .blog-detail-content {
        padding: 20px;
    }
    
    .blog-detail-meta {
        padding: 20px 20px 0;
        flex-direction: column;
        gap: 10px;
    }
    
    .blog-navigation {
        padding: 20px;
    }
    
    .nav-link {
        padding: 15px;
    }
    
    .sidebar-widget {
        padding: 20px;
    }
}

@media (max-width: 576px) {
    .blog-detail-image img {
        height: 250px;
    }
    
    .recent-post-item {
        flex-direction: column;
        gap: 10px;
    }
    
    .recent-post-image img {
        width: 100%;
        height: 150px;
    }
}

/* Comments Section */
.comments-section {
    margin-top: 50px;
    padding: 40px;
    background: var(--bg-secondary);
    border-radius: 15px;
}

.comments-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 30px;
    border-bottom: 3px solid var(--primary-color);
    padding-bottom: 10px;
}

/* Enhanced Comment Form Styling */
.comment-form-section {
    background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    border: 1px solid var(--border-light);
    position: relative;
    overflow: hidden;
}

.comment-form-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color));
}

.comment-form-header {
    text-align: center;
    margin-bottom: 30px;
}

.comment-form-header h4 {
    color: var(--text-primary);
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 8px;
}

.comment-form-header p {
    font-size: 0.95rem;
    margin-bottom: 0;
}

.comment-form .form-group {
    margin-bottom: 25px;
}

.comment-form .form-label {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.comment-form .form-label i {
    color: var(--primary-color);
}

.form-control-modern {
    border: 2px solid var(--border-light);
    border-radius: 12px;
    padding: 15px 20px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: var(--bg-primary);
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.form-control-modern:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem var(--primary-bg), 0 4px 12px var(--primary-shadow);
    background: var(--bg-primary);
    transform: translateY(-1px);
}

.form-control-modern::placeholder {
    color: #adb5bd;
    font-style: italic;
}

.form-submit {
    text-align: center;
    margin-top: 30px;
}

.btn-comment-submit {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    border: none;
    padding: 15px 40px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    color: var(--text-white);
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px var(--primary-shadow);
    position: relative;
    overflow: hidden;
}

.btn-comment-submit::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-comment-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px var(--primary-shadow);
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
}

.btn-comment-submit:hover::before {
    left: 100%;
}

.btn-comment-submit:active {
    transform: translateY(-1px);
}

.btn-comment-submit:disabled {
    opacity: 0.7;
    transform: none;
    cursor: not-allowed;
}

/* Comments List Styling */
.comments-list {
    margin-top: 30px;
}

.comment-item {
    display: flex;
    gap: 20px;
    padding: 25px;
    background: var(--bg-primary);
    border-radius: 15px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    border-left: 4px solid var(--primary-color);
    transition: all 0.3s ease;
}

.comment-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.12);
}

.comment-avatar {
    flex-shrink: 0;
}

.comment-avatar i {
    font-size: 2.5rem;
    color: var(--primary-color);
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.comment-content {
    flex: 1;
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    flex-wrap: wrap;
    gap: 10px;
}

.comment-author {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
}

.comment-date {
    font-size: 0.85rem;
    color: var(--text-secondary);
    background: var(--bg-secondary);
    padding: 4px 12px;
    border-radius: 15px;
}

.comment-text {
    color: var(--text-secondary);
    line-height: 1.6;
    margin: 0;
    font-size: 0.95rem;
}

.no-comments {
    text-align: center;
    padding: 40px 20px;
    background: var(--bg-primary);
    border-radius: 15px;
    border: 2px dashed var(--border-light);
}

.no-comments p {
    color: var(--text-secondary);
    font-size: 1.1rem;
    margin: 0;
    font-style: italic;
}

/* Responsive Design for Comments */
@media (max-width: 768px) {
    .comments-section {
        padding: 25px 20px;
        margin-top: 30px;
    }
    
    .comment-form-section {
        padding: 25px 20px;
        margin: 20px 0;
    }
    
    .comment-form-header h4 {
        font-size: 1.3rem;
    }
    
    .btn-comment-submit {
        padding: 12px 30px;
        font-size: 0.9rem;
    }
    
    .comment-item {
        padding: 20px 15px;
        gap: 15px;
    }
    
    .comment-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .comment-avatar i {
        font-size: 2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const commentForm = document.getElementById('commentForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Disable submit button
            submitBtn.disabled = true;
            submitBtn.textContent = 'Posting...';
            
            // Get form data
            const formData = new FormData(commentForm);
            
            // Submit via AJAX
            fetch(commentForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Clear form
                    commentForm.reset();
                    
                    // Add new comment to the list
                    const commentsList = document.getElementById('commentsList');
                    const noComments = commentsList.querySelector('.no-comments');
                    
                    if (noComments) {
                        noComments.remove();
                    }
                    
                    const newComment = `
                        <div class="comment-item">
                            <div class="comment-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="comment-content">
                                <div class="comment-header">
                                    <h6 class="comment-author">${data.comment.name}</h6>
                                    <span class="comment-date">${data.comment.formatted_date}</span>
                                </div>
                                <p class="comment-text">${data.comment.comment}</p>
                            </div>
                        </div>
                    `;
                    
                    commentsList.insertAdjacentHTML('afterbegin', newComment);
                    
                    // Show success message
                    alert('Comment posted successfully!');
                } else {
                    alert('Error posting comment. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error posting comment. Please try again.');
            })
            .finally(() => {
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.textContent = 'Post Comment';
            });
        });
    }
});
</script>

@endsection