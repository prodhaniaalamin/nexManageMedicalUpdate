@extends('admin.layouts.app')

@section('title', 'About Us Settings')
@section('page-title', 'About Us Management Settings')

@section('content')
<div class="container-fluid">
    <!-- Success Message -->
    <div id="success-message" class="alert alert-success alert-dismissible fade" role="alert" style="display: none;">
        <span id="success-text"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <div class="settings-nav">
        <!-- Tab Navigation -->
        <div class="nav nav-pills mb-4" id="aboutus-tabs" role="tablist">
            <button class="nav-link active" id="info-tab" data-bs-toggle="pill" data-bs-target="#info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>About Us Info
            </button>
            <button class="nav-link" id="company-tab" data-bs-toggle="pill" data-bs-target="#company" type="button" role="tab">
                <i class="fas fa-building me-2"></i>About Company
            </button>
            <button class="nav-link" id="cards-tab" data-bs-toggle="pill" data-bs-target="#cards" type="button" role="tab">
                <i class="fas fa-th-large me-2"></i>About Cards
            </button>
            <button class="nav-link" id="achievements-tab" data-bs-toggle="pill" data-bs-target="#achievements" type="button" role="tab">
                <i class="fas fa-trophy me-2"></i>Achievements
            </button>
            <button class="nav-link" id="team-tab" data-bs-toggle="pill" data-bs-target="#team" type="button" role="tab">
                <i class="fas fa-users me-2"></i>Team
            </button>
            <button class="nav-link" id="journey-tab" data-bs-toggle="pill" data-bs-target="#journey" type="button" role="tab">
                <i class="fas fa-road me-2"></i>Our Journey
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="aboutus-content">
            <!-- About Us Info Tab -->
            <div class="tab-pane fade show active" id="info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>About Us Page Information
                        </h5>

                        <form action="{{ route('admin.aboutus.info') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Header</label>
                                        <input type="text" class="form-control" name="page_header" 
                                               value="{{ $aboutUs['page_header'] ?? '' }}" 
                                               placeholder="Enter page header">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" 
                                               value="{{ $aboutUs['seo_title'] ?? '' }}" 
                                               placeholder="Enter SEO title">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Page Description</label>
                                <textarea class="form-control" name="page_description" rows="4" 
                                          placeholder="Enter page description">{{ $aboutUs['page_description'] ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">SEO Meta Description</label>
                                <textarea class="form-control" name="seo_meta_description" rows="3" 
                                          placeholder="Enter SEO meta description">{{ $aboutUs['seo_meta_description'] ?? '' }}</textarea>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Info
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- About Company Tab -->
            <div class="tab-pane fade" id="company" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-building me-2 text-primary"></i>About Company Information
                        </h5>

                        <form action="{{ route('admin.aboutus.company') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Company Title</label>
                                        <input type="text" class="form-control" name="company_title" 
                                               value="{{ $aboutUs['company_title'] ?? '' }}" 
                                               placeholder="Enter company title">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Company Image</label>
                                        <div class="upload-area" onclick="document.getElementById('company-image').click()">
                                            <div class="upload-content">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <p>Click to upload image</p>
                                                <small>Supports: JPG, PNG, GIF (Max: 2MB)</small>
                                            </div>
                                        </div>
                                        <input type="file" id="company-image" name="company_image" accept="image/*" style="display: none;">
                                        @if($aboutUs['company_image'] ?? false)
                                            <div class="current-image mt-3">
                                                <img src="{{ asset('storage/' . $aboutUs['company_image']) }}" alt="Company Image" class="img-thumbnail" style="max-height: 200px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Company Description</label>
                                        <textarea id="company_description_editor" name="company_description" 
                                                  placeholder="Enter company description">{{ $aboutUs['company_description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Company Info
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- About Cards Tab -->
            <div class="tab-pane fade" id="cards" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-th-large me-2 text-primary"></i>About Cards
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCardModal">
                                <i class="fas fa-plus me-2"></i>Add New Card
                            </button>
                        </div>

                        <!-- Cards List -->
                        <div class="row">
                            @if($aboutUs['about_cards'] ?? false)
                                @foreach($aboutUs['about_cards'] as $card)
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <i class="{{ $card['icon'] ?? 'fas fa-star' }} fa-2x text-primary"></i>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-card" href="#" data-card='@json($card)'>Edit</a></li>
                                                            <li><a class="dropdown-item text-danger delete-card" href="#" data-id="{{ $card['id'] }}">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $card['heading'] ?? '' }}</h6>
                                                <p class="card-text small">{{ $card['description'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Achievements Tab -->
            <div class="tab-pane fade" id="achievements" role="tabpanel">
                <!-- Achievement Header & Image Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-trophy me-2 text-primary"></i>Achievement Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.aboutus.achievements.settings') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="achievement_heading" 
                                               value="{{ $aboutUs['achievement_heading'] ?? '' }}" 
                                               placeholder="e.g., Our Achievements">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Section Image</label>
                                        <input type="file" class="form-control" name="achievement_image" accept="image/*">
                                        @if($aboutUs['achievement_image'] ?? false)
                                            <small class="text-muted">Current: {{ basename($aboutUs['achievement_image']) }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Achievement Items Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-list me-2 text-primary"></i>Achievement Items
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAchievementModal">
                                <i class="fas fa-plus me-2"></i>Add New Achievement
                            </button>
                        </div>

                        <!-- Achievements List -->
                        <div class="row">
                            @if($aboutUs['achievements'] ?? false)
                                @foreach($aboutUs['achievements'] as $achievement)
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h5 class="text-primary">{{ $achievement['number'] ?? '' }}</h5>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-achievement" href="#" data-achievement='@json($achievement)'>Edit</a></li>
                                                            <li><a class="dropdown-item text-danger delete-achievement" href="#" data-id="{{ $achievement['id'] }}">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $achievement['title'] ?? '' }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Tab -->
            <div class="tab-pane fade" id="team" role="tabpanel">
                <!-- Team Header & Image Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-users me-2 text-primary"></i>Team Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.aboutus.teams.settings') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="team_heading" 
                                               value="{{ $aboutUs['team_heading'] ?? '' }}" 
                                               placeholder="e.g., Our Leadership Team">
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Heading
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Team Members Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-list me-2 text-primary"></i>Team Members
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addTeamModal">
                                <i class="fas fa-plus me-2"></i>Add New Member
                            </button>
                        </div>

                        <!-- Team List -->
                        <div class="row">
                            @if($aboutUs['teams'] ?? false)
                                @foreach($aboutUs['teams'] as $member)
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            @if($member['image'] ?? false)
                                                <img src="{{ asset('storage/' . $member['image']) }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                                            @endif
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div>
                                                        <h6 class="card-title mb-1">{{ $member['name'] ?? '' }}</h6>
                                                        <small class="text-muted">{{ $member['post'] ?? '' }}</small>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-team" href="#" data-team='@json($member)'>Edit</a></li>
                                                            <li><a class="dropdown-item text-danger delete-team" href="#" data-id="{{ $member['id'] }}">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <p class="card-text small">{{ $member['description'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Our Journey Tab -->
            <div class="tab-pane fade" id="journey" role="tabpanel">
                <!-- Journey Header & Description Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-road me-2 text-primary"></i>Journey Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.aboutus.journeys.settings') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="journey_heading" 
                                               value="{{ $aboutUs['journey_heading'] ?? '' }}" 
                                               placeholder="e.g., Our Journey">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Section Description</label>
                                        <textarea class="form-control" name="journeysubhed_description" rows="3" 
                                                  placeholder="Brief description about your journey">{{ $aboutUs['journeysubhed_description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Journey Items Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-list me-2 text-primary"></i>Journey Items
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addJourneyModal">
                                <i class="fas fa-plus me-2"></i>Add New Journey
                            </button>
                        </div>

                        <!-- Journey List -->
                        <div class="row">
                            @if($aboutUs['journeys'] ?? false)
                                @foreach($aboutUs['journeys'] as $journey)
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="{{ $journey['icon'] ?? 'fas fa-calendar' }} fa-2x text-primary me-3"></i>
                                                        <div>
                                                            <h5 class="mb-0">{{ $journey['year'] ?? '' }}</h5>
                                                            <h6 class="text-muted">{{ $journey['title1'] ?? '' }}</h6>
                                                        </div>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-journey" href="#" data-journey='@json($journey)'>Edit</a></li>
                                                            <li><a class="dropdown-item text-danger delete-journey" href="#" data-id="{{ $journey['id'] }}">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $journey['title2'] ?? '' }}</h6>
                                                <p class="card-text small">{{ $journey['journey_description'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals will be added here -->
@include('admin.aboutus.modals')

@endsection

@push('styles')
<style>
    .ck-editor__editable {
        min-height: 200px;
    }
    
    /* Styles for CKEditor content display */
    .ck-content p {
        margin-bottom: 1em;
        line-height: 1.6;
    }
    
    .ck-content br {
        display: block;
        margin: 0.5em 0;
    }
    
    /* Styles for frontend display */
    .about-text div p {
        margin-bottom: 1em;
        line-height: 1.6;
    }
    
    .about-text div br {
        display: block;
        margin: 0.5em 0;
    }
</style>
@endpush

@push('scripts')
<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    // Initialize CKEditor for Company Description
    ClassicEditor
        .create(document.querySelector('#company_description_editor'), {
            toolbar: {
                items: [
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    'underline',
                    '|',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'outdent',
                    'indent',
                    '|',
                    'blockQuote',
                    'insertTable',
                    '|',
                    'link',
                    '|',
                    'undo',
                    'redo'
                ]
            },
            language: 'en',
            table: {
                contentToolbar: [
                    'tableColumn',
                    'tableRow',
                    'mergeTableCells'
                ]
            },
            // Configure enter behavior
            enterMode: 'p', // Use <p> tags for enter
            shiftEnterMode: 'br', // Use <br> for shift+enter
            // Configure paragraph and line height
            htmlSupport: {
                allow: [
                    {
                        name: /.*/,
                        attributes: true,
                        classes: true,
                        styles: true
                    }
                ]
            }
        })
        .then(editor => {
            console.log('CKEditor initialized successfully');
            
            // Handle form submission to ensure CKEditor content is saved
            const form = document.querySelector('form[action*="company"]');
            if (form) {
                form.addEventListener('submit', function(e) {
                    // CKEditor automatically updates the textarea, so no manual intervention needed
                });
            }
        })
        .catch(error => {
            console.error('Error initializing CKEditor:', error);
        });

// JavaScript for handling modals and AJAX requests will be added here
</script>
@endpush