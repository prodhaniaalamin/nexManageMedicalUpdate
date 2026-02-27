@extends('admin.layouts.app')

@section('title', 'Hero Settings')
@section('page-title', 'Hero Settings')

@section('content')
<div class="container-fluid">
    <!-- Success Message -->
    <div id="success-message" class="alert alert-success alert-dismissible fade" role="alert" style="display: none;">
        <span id="success-text"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <div class="settings-nav">
        <!-- Tab Navigation -->
        <div class="nav nav-pills mb-4" id="hero-slider-tabs" role="tablist">
            <button class="nav-link active" id="static-tab" data-bs-toggle="pill" data-bs-target="#static" type="button" role="tab">
                <i class="fas fa-image me-2"></i>Static Slider
            </button>
            <button class="nav-link" id="video-tab" data-bs-toggle="pill" data-bs-target="#video" type="button" role="tab">
                <i class="fas fa-video me-2"></i>Video Slider
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="hero-slider-content">
            <!-- Static Slider Tab -->
            <div class="tab-pane fade show active" id="static" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-image me-2 text-primary"></i>Static Slider Settings
                            </h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="static-toggle" 
                                       {{ $staticSlider && $staticSlider->is_active ? 'checked' : '' }}
                                       data-slider-id="{{ $staticSlider ? $staticSlider->id : '' }}"
                                       data-type="static">
                                <label class="form-check-label" for="static-toggle">
                                    <strong>Active</strong>
                                </label>
                            </div>
                        </div>

                        <form id="static-form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="type" value="static">
                            <input type="hidden" name="slider_id" value="{{ $staticSlider ? $staticSlider->id : '' }}">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Image Upload</label>
                                        <div class="upload-area" onclick="document.getElementById('static-image').click()">
                                            <div class="upload-content">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <p>Click to upload image</p>
                                                <small>Supports: JPG, PNG, GIF (Max: 2MB)</small>
                                            </div>
                                        </div>
                                        <input type="file" id="static-image" name="image" accept="image/*" style="display: none;">
                                        @if($staticSlider && $staticSlider->image_path)
                                            <div class="current-image mt-3">
                                                <img src="{{ asset('storage/' . $staticSlider->image_path) }}" alt="Current Image" class="img-thumbnail" style="max-height: 200px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title (H1)</label>
                                        <input type="text" class="form-control" name="title" 
                                               value="{{ $staticSlider ? $staticSlider->title : '' }}" 
                                               placeholder="Enter slider title">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="3" 
                                                  placeholder="Enter slider description">{{ $staticSlider ? $staticSlider->description : '' }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Button Text 1</label>
                                        <input type="text" class="form-control" name="button_text_1" 
                                               value="{{ $staticSlider ? $staticSlider->button_text_1 : '' }}" 
                                               placeholder="Button 1 text">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Button URL 1</label>
                                        <input type="url" class="form-control" name="button_url_1" 
                                               value="{{ $staticSlider ? $staticSlider->button_url_1 : '' }}" 
                                               placeholder="https://example.com">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Button Text 2</label>
                                        <input type="text" class="form-control" name="button_text_2" 
                                               value="{{ $staticSlider ? $staticSlider->button_text_2 : '' }}" 
                                               placeholder="Button 2 text">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Button URL 2</label>
                                        <input type="url" class="form-control" name="button_url_2" 
                                               value="{{ $staticSlider ? $staticSlider->button_url_2 : '' }}" 
                                               placeholder="https://example.com">
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Static Slider
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>



            <!-- Video Slider Tab -->
            <div class="tab-pane fade" id="video" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-video me-2 text-primary"></i>Video Slider Settings
                            </h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="video-toggle" 
                                       {{ $videoSlider && $videoSlider->is_active ? 'checked' : '' }}
                                       data-slider-id="{{ $videoSlider ? $videoSlider->id : '' }}"
                                       data-type="video">
                                <label class="form-check-label" for="video-toggle">
                                    <strong>Active</strong>
                                </label>
                            </div>
                        </div>

                        <form id="video-form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="type" value="video">
                            <input type="hidden" name="slider_id" value="{{ $videoSlider ? $videoSlider->id : '' }}">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Video Upload</label>
                                        <div class="upload-area" onclick="document.getElementById('video-file').click()">
                                            <div class="upload-content">
                                                <i class="fas fa-video"></i>
                                                <p>Click to upload video</p>
                                                <small>Supports: MP4, AVI, MOV, WMV (Max: 10MB)</small>
                                            </div>
                                        </div>
                                        <input type="file" id="video-file" name="video" accept="video/*" style="display: none;">
                                        @if($videoSlider && $videoSlider->video_path)
                                            <div class="current-video mt-3">
                                                <video controls style="max-height: 200px; width: 100%;">
                                                    <source src="{{ asset('storage/' . $videoSlider->video_path) }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title (H1)</label>
                                        <input type="text" class="form-control" name="title" 
                                               value="{{ $videoSlider ? $videoSlider->title : '' }}" 
                                               placeholder="Enter slider title">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="3" 
                                                  placeholder="Enter slider description">{{ $videoSlider ? $videoSlider->description : '' }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Button Text 1</label>
                                        <input type="text" class="form-control" name="button_text_1" 
                                               value="{{ $videoSlider ? $videoSlider->button_text_1 : '' }}" 
                                               placeholder="Button 1 text">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Button URL 1</label>
                                        <input type="url" class="form-control" name="button_url_1" 
                                               value="{{ $videoSlider ? $videoSlider->button_url_1 : '' }}" 
                                               placeholder="https://example.com">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Button Text 2</label>
                                        <input type="text" class="form-control" name="button_text_2" 
                                               value="{{ $videoSlider ? $videoSlider->button_text_2 : '' }}" 
                                               placeholder="Button 2 text">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Button URL 2</label>
                                        <input type="url" class="form-control" name="button_url_2" 
                                               value="{{ $videoSlider ? $videoSlider->button_url_2 : '' }}" 
                                               placeholder="https://example.com">
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Video Slider
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<style>
.settings-nav {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.nav-pills .nav-link {
    background: transparent;
    color: #64748b;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    margin-right: 0.5rem;
    transition: all 0.3s ease;
    font-weight: 500;
}

.nav-pills .nav-link:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #475569;
}

.nav-pills .nav-link.active {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 8px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f8fafc;
}

.upload-area:hover {
    border-color: var(--primary-color);
    background: #f1f5f9;
}

.upload-content i {
    font-size: 2rem;
    color: #94a3b8;
    margin-bottom: 0.5rem;
}

.upload-content p {
    margin: 0.5rem 0;
    color: #475569;
    font-weight: 500;
}

.upload-content small {
    color: #64748b;
}



.current-image img,
.current-video video {
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-primary {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background: var(--primary-color);
    border-color: var(--primary-dark);
}

@media (max-width: 768px) {
    .nav-pills .nav-link {
        margin-bottom: 0.5rem;
        margin-right: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle slider status
    document.querySelectorAll('[id$="-toggle"]').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const sliderId = this.dataset.sliderId;
            const type = this.dataset.type;
            const isActive = this.checked;

            if (!sliderId && isActive) {
                showMessage('Please save the slider first before activating it.', 'error');
                this.checked = false;
                return;
            }

            fetch(`/admin/hero-slider/${sliderId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ is_active: isActive })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    // Uncheck other toggles if this one is activated
                    if (isActive) {
                        document.querySelectorAll('[id$="-toggle"]').forEach(otherToggle => {
                            if (otherToggle !== this) {
                                otherToggle.checked = false;
                            }
                        });
                    }
                } else {
                    showMessage('Error updating slider status', 'error');
                    this.checked = !isActive;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Error updating slider status', 'error');
                this.checked = !isActive;
            });
        });
    });

    // Static form submission
    document.getElementById('static-form').addEventListener('submit', function(e) {
        e.preventDefault();
        submitSliderForm(this, 'static');
    });

    // Video form submission
    document.getElementById('video-form').addEventListener('submit', function(e) {
        e.preventDefault();
        submitSliderForm(this, 'video');
    });



    function submitSliderForm(form, type) {
        const formData = new FormData(form);
        const sliderId = form.querySelector('[name="slider_id"]').value;
        const isEdit = sliderId !== '';

        const url = isEdit ? `/admin/hero-slider/${sliderId}` : '/admin/hero-slider';
        const method = isEdit ? 'PUT' : 'POST';

        if (isEdit) {
            formData.append('_method', 'PUT');
        }

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                // Update slider ID for future edits
                if (!isEdit && data.slider) {
                    form.querySelector('[name="slider_id"]').value = data.slider.id;
                    document.getElementById(`${type}-toggle`).dataset.sliderId = data.slider.id;
                }
            } else {
                showMessage('Error saving slider', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Error saving slider', 'error');
        });
    }

    function showMessage(message, type) {
        const alertDiv = document.getElementById('success-message');
        const textSpan = document.getElementById('success-text');
        
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        textSpan.textContent = message;
        alertDiv.style.display = 'block';

        setTimeout(() => {
            alertDiv.style.display = 'none';
        }, 5000);
    }
});
</script>
@endsection