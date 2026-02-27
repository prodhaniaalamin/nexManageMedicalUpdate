@extends('admin.layouts.app')

@section('title', 'Image Gallery Settings')
@section('page-title', 'Image Gallery Management')

@push('styles')
<style>
    .image-thumbnail {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        border-radius: 8px;
    }
    
    .image-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .image-thumbnail .overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    
    .image-thumbnail:hover .overlay {
        opacity: 1;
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

    <div class="settings-nav">
        <!-- Tab Navigation -->
        <div class="nav nav-pills mb-4" id="image-gallery-tabs" role="tablist">
            <button class="nav-link active" id="page-info-tab" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Image Page Info
            </button>
            <button class="nav-link" id="create-image-tab" data-bs-toggle="pill" data-bs-target="#create-image" type="button" role="tab">
                <i class="fas fa-plus me-2"></i>Create Image
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="image-gallery-content">
            <!-- Image Page Info Tab -->
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Image Page Information
                        </h5>

                        <form id="page-info-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="page_header" class="form-label">Page Header</label>
                                        <input type="text" class="form-control" id="page_header" name="page_header" 
                                               value="{{ $pageInfo->page_header ?? '' }}" placeholder="Image Gallery">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="page_title" class="form-label">Page Title</label>
                                        <input type="text" class="form-control" id="page_title" name="page_title" 
                                               value="{{ $pageInfo->page_title ?? '' }}" placeholder="View our latest creative works">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="seo_title" class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" id="seo_title" name="seo_title" 
                                               value="{{ $pageInfo->seo_title ?? '' }}" placeholder="Image Gallery - Your Site">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="seo_meta_description" class="form-label">SEO Meta Description</label>
                                        <textarea class="form-control" id="seo_meta_description" name="seo_meta_description" 
                                                  rows="3" placeholder="View our latest images and portfolio">{{ $pageInfo->seo_meta_description ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Page Info
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Create Image Tab -->
            <div class="tab-pane fade" id="create-image" role="tabpanel">
                <div class="row">
                    <!-- Create Image Form -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <i class="fas fa-plus me-2 text-success"></i>Add New Image
                                </h5>

                                <form id="create-image-form" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Image File <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" id="image" name="image" 
                                               accept="image/*" required>
                                        <div class="form-text">Upload JPG, PNG, GIF files (max 2MB)</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="h3title" class="form-label">Image Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="h3title" name="h3title" 
                                               placeholder="Enter image title" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ptitle" class="form-label">Image Description</label>
                                        <textarea class="form-control" id="ptitle" name="ptitle" rows="3" 
                                                  placeholder="Enter image description"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-plus me-2"></i>Add Image
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Images List -->
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <i class="fas fa-images me-2 text-primary"></i>Images List
                                </h5>

                                <div id="images-container">
                                    @if($images->count() > 0)
                                        <div class="row" id="images-grid">
                                            @foreach($images as $image)
                                                <div class="col-md-6 mb-4" data-image-id="{{ $image->id }}">
                                                    <div class="card h-100">
                                                        <div class="image-thumbnail">
                                                            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->h3title }}">
                                                            <div class="overlay">
                                                                <i class="fas fa-eye fa-2x"></i>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <h6 class="card-title">{{ $image->h3title }}</h6>
                                            @if($image->ptitle)
                                                <p class="card-text text-muted small">{{ Str::limit($image->ptitle, 100) }}</p>
                                            @endif
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small class="text-muted">
                                                                    <i class="fas fa-calendar me-1"></i>{{ $image->created_at->format('M d, Y') }}
                                                                </small>
                                                                <div class="btn-group btn-group-sm">
                                                                    <button class="btn btn-outline-primary edit-image" data-image='@json($image)'>
                                                                        <i class="fas fa-edit"></i>
                                                                    </button>
                                                                    <button class="btn btn-outline-danger delete-image" data-id="{{ $image->id }}">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <i class="fas fa-images fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No images found</h5>
                                            <p class="text-muted">Start by adding your first image using the form on the left.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Image Modal -->
<div class="modal fade" id="editImageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="edit-image-form" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_image_id" name="image_id">
                    <div class="mb-3">
                        <label for="edit_image" class="form-label">Image File</label>
                        <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                        <div class="form-text">Leave empty to keep current image</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_h3title" class="form-label">Image Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_h3title" name="h3title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_ptitle" class="form-label">Image Description</label>
                        <textarea class="form-control" id="edit_ptitle" name="ptitle" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Image</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Page Info Form Submit
    $('#page-info-form').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("admin.image-gallery.page-info") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                }
            },
            error: function(xhr) {
                showAlert('danger', 'Error updating page info');
            }
        });
    });

    // Create Image Form Submit
    $('#create-image-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        
        $.ajax({
            url: '{{ route("admin.image-gallery.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#create-image-form')[0].reset();
                    location.reload(); // Reload to show new image
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMessage = Object.values(errors).flat().join('\n');
                    showAlert('danger', errorMessage);
                } else {
                    showAlert('danger', 'Error creating image');
                }
            }
        });
    });

    // Edit Image
    $(document).on('click', '.edit-image', function() {
        const image = $(this).data('image');
        
        $('#edit_image_id').val(image.id);
        $('#edit_h3title').val(image.h3title);
        $('#edit_ptitle').val(image.ptitle);
        
        $('#editImageModal').modal('show');
    });

    // Update Image Form Submit
    $('#edit-image-form').on('submit', function(e) {
        e.preventDefault();
        
        const imageId = $('#edit_image_id').val();
        var formData = new FormData(this);
        
        $.ajax({
            url: `{{ url('/admin/image-gallery/images') }}/${imageId}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#editImageModal').modal('hide');
                    location.reload(); // Reload to show updated image
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMessage = Object.values(errors).flat().join('\n');
                    showAlert('danger', errorMessage);
                } else {
                    showAlert('danger', 'Error updating image');
                }
            }
        });
    });

    // Delete Image
    $(document).on('click', '.delete-image', function() {
        const imageId = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this image?')) {
            $.ajax({
                url: `{{ url('/admin/image-gallery/images') }}/${imageId}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message);
                        $(`[data-image-id="${imageId}"]`).fadeOut(300, function() {
                            $(this).remove();
                            
                            // Check if no images left
                            if ($('#images-grid .col-md-6').length === 0) {
                                $('#images-container').html(`
                                    <div class="text-center py-5">
                                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No images found</h5>
                                        <p class="text-muted">Start by adding your first image using the form on the left.</p>
                                    </div>
                                `);
                            }
                        });
                    }
                },
                error: function(xhr) {
                    showAlert('danger', 'Error deleting image');
                }
            });
        }
    });

    // Show Alert Function
    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('.container-fluid').prepend(alertHtml);
        
        // Auto dismiss after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }
});
</script>
@endpush