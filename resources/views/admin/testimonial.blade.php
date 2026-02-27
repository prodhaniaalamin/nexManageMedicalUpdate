@extends('admin.layouts.app')

@section('title', 'Testimonial Management')
@section('page-title', 'Testimonial Management')

@push('styles')
<style>
    .testimonial-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        background: white;
    }
    
    .testimonial-image {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .rating-stars {
        color: #fbbf24;
    }
    
    .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
    }
    
    .status-pending {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .status-approved {
        background-color: #d1fae5;
        color: #065f46;
    }
    
    .status-rejected {
        background-color: #fee2e2;
        color: #991b1b;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="settings-nav">
        <!-- Tab Navigation -->
        <div class="nav nav-pills mb-4" id="testimonial-tabs" role="tablist">
            <button class="nav-link active" id="page-info-tab" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Testimonial Page Info
            </button>
            <button class="nav-link" id="testimonial-list-tab" data-bs-toggle="pill" data-bs-target="#testimonial-list" type="button" role="tab">
                <i class="fas fa-list me-2"></i>Testimonial List
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="testimonial-content">
            <!-- Testimonial Page Info Tab -->
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Testimonial Page Information
                        </h5>

                        <form action="{{ route('admin.testimonial.update-page-info') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="page_header" class="form-label">Page Header</label>
                                        <input type="text" class="form-control" id="page_header" name="page_header" 
                                               value="{{ $pageInfo->page_header ?? '' }}" placeholder="Our Testimonials">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="page_title" class="form-label">Page Title</label>
                                        <input type="text" class="form-control" id="page_title" name="page_title" 
                                               value="{{ $pageInfo->page_title ?? '' }}" placeholder="What our clients say about us">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="seo_title" class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" id="seo_title" name="seo_title" 
                                               value="{{ $pageInfo->seo_title ?? '' }}" placeholder="Testimonials - Your Site">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="seo_meta_description" class="form-label">SEO Meta Description</label>
                                        <textarea class="form-control" id="seo_meta_description" name="seo_meta_description" rows="3" 
                                                  placeholder="Read what our satisfied clients have to say about our services.">{{ $pageInfo->seo_meta_description ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Page Information
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Testimonial List Tab -->
            <div class="tab-pane fade" id="testimonial-list" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-list me-2 text-primary"></i>Testimonial List
                            <span class="badge bg-secondary ms-2">{{ $testimonials->count() }} Total</span>
                        </h5>

                        @if($testimonials->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Post</th>
                                            <th>Message</th>
                                            <th>Rating</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($testimonials as $testimonial)
                                            <tr>
                                                <td>
                                                    @if($testimonial->image)
                                                        <img src="{{ asset('storage/' . $testimonial->image) }}" 
                                                             alt="{{ $testimonial->name }}" class="testimonial-image">
                                                    @else
                                                        <div class="testimonial-image bg-light d-flex align-items-center justify-content-center">
                                                            <i class="fas fa-user text-muted"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong>{{ $testimonial->name }}</strong>
                                                </td>
                                                <td>{{ $testimonial->post }}</td>
                                                <td>
                                                    <div style="max-width: 200px;">
                                                        {{ Str::limit($testimonial->message, 100) }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="rating-stars">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $testimonial->rating)
                                                                <i class="fas fa-star"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="status-badge status-{{ $testimonial->status }}">
                                                        {{ ucfirst($testimonial->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ $testimonial->created_at->format('M d, Y') }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        @if($testimonial->status === 'pending')
                                                            <a href="{{ route('admin.testimonial.approve', $testimonial->id) }}" 
                                                               class="btn btn-success btn-sm" 
                                                               onclick="return confirm('Are you sure you want to approve this testimonial?')">
                                                                <i class="fas fa-check"></i>
                                                            </a>
                                                            <a href="{{ route('admin.testimonial.reject', $testimonial->id) }}" 
                                                               class="btn btn-warning btn-sm" 
                                                               onclick="return confirm('Are you sure you want to reject this testimonial?')">
                                                                <i class="fas fa-times"></i>
                                                            </a>
                                                        @elseif($testimonial->status === 'approved')
                                                            <a href="{{ route('admin.testimonial.reject', $testimonial->id) }}" 
                                                               class="btn btn-warning btn-sm" 
                                                               onclick="return confirm('Are you sure you want to reject this testimonial?')">
                                                                <i class="fas fa-times"></i>
                                                            </a>
                                                        @elseif($testimonial->status === 'rejected')
                                                            <a href="{{ route('admin.testimonial.approve', $testimonial->id) }}" 
                                                               class="btn btn-success btn-sm" 
                                                               onclick="return confirm('Are you sure you want to approve this testimonial?')">
                                                                <i class="fas fa-check"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <form action="{{ route('admin.testimonial.destroy', $testimonial->id) }}" 
                                                              method="POST" class="d-inline" 
                                                              onsubmit="return confirm('Are you sure you want to delete this testimonial? This action cannot be undone.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-star fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No testimonials found</h5>
                                <p class="text-muted">Testimonials submitted from the frontend will appear here.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
</script>
@endpush