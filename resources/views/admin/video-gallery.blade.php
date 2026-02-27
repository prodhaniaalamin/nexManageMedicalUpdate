@extends('admin.layouts.app')

@section('title', 'Video Gallery Settings')
@section('page-title', 'Video Gallery Management')

@push('styles')
<style>
    .video-thumbnail {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        border-radius: 8px;
    }
    
    .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .video-thumbnail .play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.7);
        color: white;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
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
        <div class="nav nav-pills mb-4" id="video-gallery-tabs" role="tablist">
            <button class="nav-link active" id="page-info-tab" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Video Page Info
            </button>
            <button class="nav-link" id="create-video-tab" data-bs-toggle="pill" data-bs-target="#create-video" type="button" role="tab">
                <i class="fas fa-plus me-2"></i>Create Video
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="video-gallery-content">
            <!-- Video Page Info Tab -->
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Video Page Information
                        </h5>

                        <form id="page-info-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="page_header" class="form-label">Page Header</label>
                                        <input type="text" class="form-control" id="page_header" name="page_header" 
                                               value="{{ $pageInfo->page_header ?? '' }}" placeholder="Video Gallery">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="page_title" class="form-label">Page Title</label>
                                        <input type="text" class="form-control" id="page_title" name="page_title" 
                                               value="{{ $pageInfo->page_title ?? '' }}" placeholder="Watch our latest creative works">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="seo_title" class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" id="seo_title" name="seo_title" 
                                               value="{{ $pageInfo->seo_title ?? '' }}" placeholder="Video Gallery - Your Site">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="seo_meta_description" class="form-label">SEO Meta Description</label>
                                        <textarea class="form-control" id="seo_meta_description" name="seo_meta_description" 
                                                  rows="3" placeholder="Watch our latest videos and tutorials">{{ $pageInfo->seo_meta_description ?? '' }}</textarea>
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

            <!-- Create Video Tab -->
            <div class="tab-pane fade" id="create-video" role="tabpanel">
                <div class="row">
                    <!-- Create Video Form -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <i class="fas fa-plus me-2 text-success"></i>Add New Video
                                </h5>

                                <form id="create-video-form">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="video_link_view" class="form-label">YouTube Video URL <span class="text-danger">*</span></label>
                                        <input type="url" class="form-control" id="video_link_view" name="video_link_view" 
                                               placeholder="https://www.youtube.com/watch?v=..." required>
                                        <div class="form-text">Enter the full YouTube video URL</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="h3title" class="form-label">Video Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="h3title" name="h3title" 
                                               placeholder="Enter video title" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ptitle" class="form-label">Video Description</label>
                                        <textarea class="form-control" id="ptitle" name="ptitle" rows="3" 
                                                  placeholder="Enter video description"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-plus me-2"></i>Add Video
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Videos List -->
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <i class="fas fa-video me-2 text-primary"></i>Videos List
                                </h5>

                                <div id="videos-container">
                                    @if($videos->count() > 0)
                                        <div class="row" id="videos-grid">
                                            @foreach($videos as $video)
                                                <div class="col-md-6 mb-4" data-video-id="{{ $video->id }}">
                                                    <div class="card h-100">
                                                        <div class="video-thumbnail">
                                                            @php
                                                                $videoId = '';
                                                                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->video_link_view, $matches)) {
                                                                    $videoId = $matches[1];
                                                                }
                                                            @endphp
                                                            @if($videoId)
                                                                <img src="https://img.youtube.com/vi/{{ $videoId }}/maxresdefault.jpg" alt="{{ $video->h3title }}">
                                                                <div class="play-overlay">
                                                                    <i class="fas fa-play"></i>
                                                                </div>
                                                            @else
                                                                <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                                                    <i class="fas fa-video fa-3x text-muted"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="card-body">
                                                            <h6 class="card-title">{{ $video->h3title }}</h6>
                                                            @if($video->ptitle)
                                                                <p class="card-text text-muted small">{{ Str::limit($video->ptitle, 100) }}</p>
                                                            @endif
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small class="text-muted">
                                                                    <i class="fas fa-eye me-1"></i>{{ number_format($video->viewcount) }} views
                                                                </small>
                                                                <div class="btn-group btn-group-sm">
                                                                    <button class="btn btn-outline-primary edit-video" data-video='@json($video)'>
                                                                        <i class="fas fa-edit"></i>
                                                                    </button>
                                                                    <button class="btn btn-outline-danger delete-video" data-id="{{ $video->id }}">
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
                                            <i class="fas fa-video fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No videos found</h5>
                                            <p class="text-muted">Start by adding your first video using the form on the left.</p>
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

<!-- Edit Video Modal -->
<div class="modal fade" id="editVideoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="edit-video-form">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_video_id" name="video_id">
                    <div class="mb-3">
                        <label for="edit_video_link_view" class="form-label">YouTube Video URL <span class="text-danger">*</span></label>
                        <input type="url" class="form-control" id="edit_video_link_view" name="video_link_view" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_h3title" class="form-label">Video Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_h3title" name="h3title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_ptitle" class="form-label">Video Description</label>
                        <textarea class="form-control" id="edit_ptitle" name="ptitle" rows="3"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Video</button>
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
            url: '{{ route("admin.video-gallery.page-info") }}',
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

    // Create Video Form Submit
    $('#create-video-form').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("admin.video-gallery.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#create-video-form')[0].reset();
                    location.reload(); // Reload to show new video
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMessage = Object.values(errors).flat().join('\n');
                    showAlert('danger', errorMessage);
                } else {
                    showAlert('danger', 'Error creating video');
                }
            }
        });
    });

    // Edit Video
    $(document).on('click', '.edit-video', function() {
        const video = $(this).data('video');
        
        $('#edit_video_id').val(video.id);
        $('#edit_video_link_view').val(video.video_link_view);
        $('#edit_h3title').val(video.h3title);
        $('#edit_ptitle').val(video.ptitle);

        
        $('#editVideoModal').modal('show');
    });

    // Update Video Form Submit
    $('#edit-video-form').on('submit', function(e) {
        e.preventDefault();
        
        const videoId = $('#edit_video_id').val();
        
        $.ajax({
            url: `/admin/video-gallery/videos/${videoId}`,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#editVideoModal').modal('hide');
                    location.reload(); // Reload to show updated video
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMessage = Object.values(errors).flat().join('\n');
                    showAlert('danger', errorMessage);
                } else {
                    showAlert('danger', 'Error updating video');
                }
            }
        });
    });

    // Delete Video
    $(document).on('click', '.delete-video', function() {
        const videoId = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this video?')) {
            $.ajax({
                url: `/admin/video-gallery/videos/${videoId}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message);
                        $(`[data-video-id="${videoId}"]`).fadeOut(300, function() {
                            $(this).remove();
                            
                            // Check if no videos left
                            if ($('#videos-grid .col-md-6').length === 0) {
                                $('#videos-container').html(`
                                    <div class="text-center py-5">
                                        <i class="fas fa-video fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No videos found</h5>
                                        <p class="text-muted">Start by adding your first video using the form on the left.</p>
                                    </div>
                                `);
                            }
                        });
                    }
                },
                error: function(xhr) {
                    showAlert('danger', 'Error deleting video');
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