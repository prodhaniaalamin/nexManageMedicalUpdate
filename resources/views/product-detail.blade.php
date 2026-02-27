@extends('layouts.website')

@section('title', $product->h3title ?? 'Product Detail - NexManage')
@section('description', $product->ptitle ?? 'Product description')

@section('content')
<div class="page-header portfolio-header">
    @if(isset($settings) && $settings->banner_image)
        <img src="{{ asset('storage/' . $settings->banner_image) }}" alt="Product Banner" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; z-index: -1;">
    @endif
    <div class="container">
        <h1>{{ $product->h3title ?? 'Product Detail' }}</h1>
        <p>{{ $product->ptitle ?? 'Product description' }}</p>
    </div>
</div>

<!-- Product Detail Section -->
<div class="container" style="padding: 4rem 0;">
    <div class="row">
        <!-- Main Product Content - 9 Columns -->
        <div class="col-lg-9 col-md-8">
            <div class="row">
                <div class="col-lg-6">
            <!-- Main Product Image -->
            <div class="product-image-gallery">
                <div class="main-image" style="margin-bottom: 1rem;">
                    @if($product->image)
                        <img id="mainProductImage" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->h3title }}" style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    @else
                        <img id="mainProductImage" src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="{{ $product->h3title }}" style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    @endif
                </div>
                
                <!-- Thumbnail Images -->
                <div class="thumbnail-images" style="display: flex; gap: 1rem; justify-content: center;">
                    <div class="thumbnail" style="cursor: pointer;">
                        <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 1" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 2px solid #ddd; transition: border-color 0.3s;" onclick="changeMainImage(this.src.replace('w=200', 'w=800'))">
                    </div>
                    <div class="thumbnail" style="cursor: pointer;">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 2" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 2px solid #ddd; transition: border-color 0.3s;" onclick="changeMainImage(this.src.replace('w=200', 'w=800'))">
                    </div>
                    <div class="thumbnail" style="cursor: pointer;">
                        <img src="https://images.unsplash.com/photo-1559028006-448665bd7c7f?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 3" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 2px solid #ddd; transition: border-color 0.3s;" onclick="changeMainImage(this.src.replace('w=200', 'w=800'))">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <!-- Product Information -->
            <div class="product-info" style="padding-left: 2rem;">
                <h1 style="font-size: 2.5rem; font-weight: 700; color: #2c3e50; margin-bottom: 1rem;">{{ $product->h3title ?? 'Product Name' }}</h1>
                
                @if($product->price)
                <div class="price" style="font-size: 2rem; font-weight: 600; color: #e74c3c; margin-bottom: 1.5rem;">
                    ${{ number_format($product->price, 2) }}
                </div>
                @endif
                
                <!-- Long Detail -->
                <div class="product-description" style="margin-bottom: 2rem;">
                    <h3 style="color: #34495e; margin-bottom: 1rem;">Service Details</h3>
                    <p style="line-height: 1.8; color: #555; margin-bottom: 1rem;">
                        {{ $product->service_detail ?? 'Service details not available' }}
                    </p>
                    @if($product->category)
                    <p style="margin-bottom: 1rem;"><strong>Category:</strong> {{ $product->category->name }}</p>
                    @endif
                </div>
                
                <!-- Contact Information -->
                <div class="contact-info" style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h4 style="color: #2c3e50; margin-bottom: 1rem; display: flex; align-items: center;">
                        <i class="fas fa-phone" style="margin-right: 0.5rem; color: #3498db;"></i>
                        Contact
                    </h4>
                    @if(isset($settings['phone']) && $settings['phone'])
                    <div style="margin-bottom: 0.8rem;">
                        <strong style="color: #34495e;">Phone:</strong>
                        <a href="tel:{{ $settings['phone'] }}" style="color: #3498db; text-decoration: none; margin-left: 0.5rem;">
                            {{ $settings['phone'] }}
                        </a>
                    </div>
                    @endif
                    @if(isset($settings['email']) && $settings['email'])
                    <div style="margin-bottom: 0.8rem;">
                        <strong style="color: #34495e;">Email:</strong>
                        <a href="mailto:{{ $settings['email'] }}" style="color: #3498db; text-decoration: none; margin-left: 0.5rem;">
                            {{ $settings['email'] }}
                        </a>
                    </div>
                    @endif
                   
                </div>
                
               
            </div>
        </div>
            </div>
        </div>
        
        <!-- Sidebar - 3 Columns -->
        <div class="col-lg-3 col-md-4">
            <aside class="product-sidebar">
                <!-- Related Products and Categories Side by Side -->
                <div class="sidebar-widgets-row">
                    <!-- Related Products -->
                    <div class="sidebar-widget sidebar-widget-half">
                        <h4 class="widget-title">Related Products</h4>
                        <div class="recent-posts">
                            @if(isset($relatedProducts) && $relatedProducts->count() > 0)
                                @foreach($relatedProducts as $relatedProduct)
                                    <div class="recent-post-item">
                                        <div class="recent-post-image">
                                            @if($relatedProduct->image)
                                                <img src="{{ asset('storage/' . $relatedProduct->image) }}" alt="{{ $relatedProduct->h3title }}">
                                            @else
                                                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="{{ $relatedProduct->h3title }}">
                                            @endif
                                        </div>
                                        <div class="recent-post-content">
                                            <h6><a href="{{ route('product.detail', $relatedProduct->id) }}">{{ $relatedProduct->h3title }}</a></h6>
                                            <span class="recent-post-date">{{ $relatedProduct->ptitle }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted">No related products available.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="sidebar-widget sidebar-widget-half">
                        <h4 class="widget-title">Categories</h4>
                        <ul class="categories-list">
                            @if(isset($categories) && $categories->count() > 0)
                                @foreach($categories as $category)
                                    @php
                                        $count = \App\Models\Product::where('product_category_id', $category->id)
                                                                      ->where('h3title', '!=', null)
                                                                      ->whereNotNull('ptitle')
                                                                      ->count();
                                    @endphp
                                    <li><a href="{{ route('product') }}?category={{ urlencode($category->name) }}">{{ $category->name }} <span>({{ $count }})</span></a></li>
                                @endforeach
                            @else
                                <li class="text-muted">No categories available.</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
   
</div>

        
   
</div>




@endsection

<script>
function changeMainImage(newSrc) {
    document.getElementById('mainProductImage').src = newSrc;
    
    // Update thumbnail borders
    const thumbnails = document.querySelectorAll('.thumbnail img');
    thumbnails.forEach(thumb => {
        thumb.style.borderColor = '#ddd';
    });
    
    // Highlight selected thumbnail
    event.target.style.borderColor = '#3498db';
}

// Add hover effects for thumbnails
document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.thumbnail img');
    
    thumbnails.forEach(thumb => {
        thumb.addEventListener('mouseenter', function() {
            if (this.style.borderColor !== 'rgb(52, 152, 219)') {
                this.style.borderColor = '#bdc3c7';
            }
        });
        
        thumb.addEventListener('mouseleave', function() {
            if (this.style.borderColor !== 'rgb(52, 152, 219)') {
                this.style.borderColor = '#ddd';
            }
        });
    });
    
    // Set first thumbnail as active by default
    if (thumbnails.length > 0) {
        thumbnails[0].style.borderColor = '#3498db';
    }
});
</script>

<style>
/* Product Sidebar Styles */
.product-sidebar {
    position: sticky;
    top: 20px;
    height: fit-content;
}

.sidebar-widget {
    background: white;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border: 1px solid #f0f0f0;
    padding: 25px;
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

/* Recent Products */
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
    padding: 8px 0;
}

/* Responsive design for sidebar widgets */
@media (max-width: 768px) {
    .sidebar-widgets-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .product-sidebar {
        position: static;
        margin-top: 30px;
    }
}

@media (max-width: 992px) {
    .product-sidebar {
        position: static;
        margin-top: 30px;
    }
}
</style>