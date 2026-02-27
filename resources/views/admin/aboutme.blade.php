@extends('admin.layouts.app')

@section('title', 'About Me Settings')
@section('page-title', 'About Me Settings')

@section('content')
<div class="container-fluid">
    <!-- Success Message -->
    <div id="success-message" class="alert alert-success alert-dismissible fade" role="alert" style="display: none;">
        <span id="success-text"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <div class="settings-nav">
        <!-- Tab Navigation -->
        <div class="nav nav-pills mb-4" id="aboutme-tabs" role="tablist">
            <button class="nav-link active" id="info-tab" data-bs-toggle="pill" data-bs-target="#info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>About Me Info
            </button>
            <button class="nav-link" id="aboutme-tab" data-bs-toggle="pill" data-bs-target="#aboutme" type="button" role="tab">
                <i class="fas fa-user me-2"></i>About Me
            </button>
            <button class="nav-link" id="education-tab" data-bs-toggle="pill" data-bs-target="#education" type="button" role="tab">
                <i class="fas fa-graduation-cap me-2"></i>Education
            </button>
            <button class="nav-link" id="experience-tab" data-bs-toggle="pill" data-bs-target="#experience" type="button" role="tab">
                <i class="fas fa-briefcase me-2"></i>Experience
            </button>
            <button class="nav-link" id="skills-tab" data-bs-toggle="pill" data-bs-target="#skills" type="button" role="tab">
                <i class="fas fa-cogs me-2"></i>My Skill
            </button>
            <button class="nav-link" id="awards-tab" data-bs-toggle="pill" data-bs-target="#awards" type="button" role="tab">
                <i class="fas fa-award me-2"></i>Awards
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="aboutme-content">
            <!-- About Me Info Tab -->
            <div class="tab-pane fade show active" id="info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>About Me Page Information
                        </h5>

                        <form action="{{ route('admin.aboutme.info') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Header</label>
                                        <input type="text" class="form-control" name="page_header" 
                                               value="{{ $aboutMe['page_header'] ?? '' }}" 
                                               placeholder="Enter page header">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" 
                                               value="{{ $aboutMe['seo_title'] ?? '' }}" 
                                               placeholder="Enter SEO title">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Page Description</label>
                                <textarea class="form-control" name="page_description" rows="4" 
                                          placeholder="Enter page description">{{ $aboutMe['page_description'] ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">SEO Meta Description</label>
                                <textarea class="form-control" name="seo_meta_description" rows="3" 
                                          placeholder="Enter SEO meta description">{{ $aboutMe['seo_meta_description'] ?? '' }}</textarea>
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

            <!-- About Me Tab -->
            <div class="tab-pane fade" id="aboutme" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-user me-2 text-primary"></i>About Me Information
                        </h5>

                        <form action="{{ route('admin.aboutme.aboutme') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Head Title</label>
                                        <input type="text" class="form-control" name="head_title" 
                                               value="{{ $aboutMe['head_title'] ?? '' }}" 
                                               placeholder="Enter head title">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Image</label>
                                        <div class="upload-area" onclick="document.getElementById('aboutme-image').click()">
                                            <div class="upload-content">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <p>Click to upload image</p>
                                                <small>Supports: JPG, PNG, GIF (Max: 2MB)</small>
                                            </div>
                                        </div>
                                        <input type="file" id="aboutme-image" name="image" accept="image/*" style="display: none;">
                                        @if($aboutMe['image'] ?? false)
                                            <div class="current-image mt-3">
                                                <img src="{{ asset('storage/' . $aboutMe['image']) }}" alt="About Me Image" class="img-thumbnail" style="max-height: 200px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea id="aboutme_description_editor" name="description" 
                                                  placeholder="Enter description">{{ $aboutMe['description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save About Me Info
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Education Tab -->
            <div class="tab-pane fade" id="education" role="tabpanel">
                <!-- Education Header Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-graduation-cap me-2 text-primary"></i>Education Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.aboutme.education.settings') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="education_heading" 
                                               value="{{ $aboutMe['education_heading'] ?? '' }}" 
                                               placeholder="Enter education section heading">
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

                <!-- Education Items -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-graduation-cap me-2 text-primary"></i>Education Items
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEducationModal">
                                <i class="fas fa-plus me-2"></i>Add New Education
                            </button>
                        </div>

                        <!-- Education List -->
                        <div class="row">
                            @if($aboutMe['educations'] ?? false)
                                @foreach($aboutMe['educations'] as $education)
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <span class="badge bg-primary">{{ $education['year'] ?? '' }}</span>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="editEducation('{{ $education['id'] }}', '{{ addslashes($education['title'] ?? '') }}', '{{ addslashes($education['titlep'] ?? '') }}', '{{ $education['year'] ?? '' }}', '{{ addslashes($education['description'] ?? '') }}')">Edit</a></li>
                                                            <li><a class="dropdown-item text-danger" href="{{ route('admin.aboutme.education.delete', $education['id']) }}" onclick="return confirm('Are you sure you want to delete this education?')">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $education['title'] ?? '' }}</h6>
                                                <p class="card-text text-muted small">{{ $education['titlep'] ?? '' }}</p>
                                                <p class="card-text small">{{ $education['description'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Experience Tab -->
            <div class="tab-pane fade" id="experience" role="tabpanel">
                <!-- Experience Header Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-briefcase me-2 text-primary"></i>Experience Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.aboutme.experience.settings') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="experience_heading" 
                                               value="{{ $aboutMe['experience_heading'] ?? '' }}" 
                                               placeholder="Enter experience section heading">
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

                <!-- Experience Items -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-briefcase me-2 text-primary"></i>Experience Items
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addExperienceModal">
                                <i class="fas fa-plus me-2"></i>Add New Experience
                            </button>
                        </div>

                        <!-- Experience List -->
                        <div class="row">
                            @if($aboutMe['experiences'] ?? false)
                                @foreach($aboutMe['experiences'] as $experience)
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <span class="badge bg-success">{{ $experience['year'] ?? '' }}</span>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="editExperience('{{ $experience['id'] }}', '{{ addslashes($experience['title'] ?? '') }}', '{{ addslashes($experience['titlep'] ?? '') }}', '{{ $experience['year'] ?? '' }}', '{{ addslashes($experience['description'] ?? '') }}')">Edit</a></li>
                                                            <li><a class="dropdown-item text-danger" href="{{ route('admin.aboutme.experience.delete', $experience['id']) }}" onclick="return confirm('Are you sure you want to delete this experience?')">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $experience['title'] ?? '' }}</h6>
                                                <p class="card-text text-muted small">{{ $experience['titlep'] ?? '' }}</p>
                                                <p class="card-text small">{{ $experience['description'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills Tab -->
            <div class="tab-pane fade" id="skills" role="tabpanel">
                <!-- Skills Header Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-cogs me-2 text-primary"></i>Skills Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.aboutme.skills.settings') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="skill_heading" 
                                               value="{{ $aboutMe['skill_heading'] ?? '' }}" 
                                               placeholder="Enter skills section heading">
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

                <!-- Skills Items -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-cogs me-2 text-primary"></i>Skills Items
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addSkillModal">
                                <i class="fas fa-plus me-2"></i>Add New Skill
                            </button>
                        </div>

                        <!-- Skills List -->
                        <div class="row">
                            @if($aboutMe['skills'] ?? false)
                                @foreach($aboutMe['skills'] as $skill)
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <i class="{{ $skill['icon'] ?? 'fas fa-star' }} fa-2x text-primary"></i>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="editSkill('{{ $skill['id'] }}', '{{ addslashes($skill['icon'] ?? '') }}', '{{ addslashes($skill['title'] ?? '') }}', '{{ addslashes($skill['description'] ?? '') }}', '{{ $skill['progressbar'] ?? 0 }}')">Edit</a></li>
                                                            <li><a class="dropdown-item text-danger" href="{{ route('admin.aboutme.skills.delete', $skill['id']) }}" onclick="return confirm('Are you sure you want to delete this skill?')">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $skill['title'] ?? '' }}</h6>
                                                <p class="card-text small">{{ $skill['description'] ?? '' }}</p>
                                                <div class="progress mt-2">
                                                    <div class="progress-bar" role="progressbar" style="width: {{ $skill['progressbar'] ?? 0 }}%" aria-valuenow="{{ $skill['progressbar'] ?? 0 }}" aria-valuemin="0" aria-valuemax="100">
                                                        {{ $skill['progressbar'] ?? 0 }}%
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Awards Tab -->
            <div class="tab-pane fade" id="awards" role="tabpanel">
                <!-- Awards Header Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-award me-2 text-primary"></i>Awards Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.aboutme.awards.settings') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="awards_heading" 
                                               value="{{ $aboutMe['awards_heading'] ?? '' }}" 
                                               placeholder="Enter awards section heading">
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

                <!-- Awards Items -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-award me-2 text-primary"></i>Awards Items
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAwardModal">
                                <i class="fas fa-plus me-2"></i>Add New Award
                            </button>
                        </div>

                        <!-- Awards List -->
                        <div class="row">
                            @if($aboutMe['awards'] ?? false)
                                @foreach($aboutMe['awards'] as $award)
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="{{ $award['icon'] ?? 'fas fa-award' }} fa-2x text-warning me-3"></i>
                                                        <span class="badge bg-warning">{{ $award['year'] ?? '' }}</span>
                                                    </div>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="editAward('{{ $award['id'] }}', '{{ addslashes($award['icon'] ?? '') }}', '{{ addslashes($award['title'] ?? '') }}', '{{ addslashes($award['titlep'] ?? '') }}', '{{ $award['year'] ?? '' }}', '{{ addslashes($award['description'] ?? '') }}')">Edit</a></li>
                                                            <li><a class="dropdown-item text-danger" href="{{ route('admin.aboutme.awards.delete', $award['id']) }}" onclick="return confirm('Are you sure you want to delete this award?')">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $award['title'] ?? '' }}</h6>
                                                <p class="card-text text-muted small">{{ $award['titlep'] ?? '' }}</p>
                                                <p class="card-text small">{{ $award['description'] ?? '' }}</p>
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

<!-- Education Modal -->
<div class="modal fade" id="addEducationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="educationModalTitle">Add New Education</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="educationForm" action="{{ route('admin.aboutme.education.store') }}" method="POST">
                @csrf
                <input type="hidden" id="educationMethod" name="_method" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" id="educationTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title P (Institution/Place)</label>
                        <input type="text" class="form-control" id="educationTitlep" name="titlep" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Year</label>
                        <input type="text" class="form-control" id="educationYear" name="year" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="educationDescription" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="educationSubmitBtn">Save Education</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Experience Modal -->
<div class="modal fade" id="addExperienceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="experienceModalTitle">Add New Experience</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="experienceForm" action="{{ route('admin.aboutme.experience.store') }}" method="POST">
                @csrf
                <input type="hidden" id="experienceMethod" name="_method" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" id="experienceTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title P (Company/Organization)</label>
                        <input type="text" class="form-control" id="experienceTitlep" name="titlep" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Year</label>
                        <input type="text" class="form-control" id="experienceYear" name="year" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="experienceDescription" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="experienceSubmitBtn">Save Experience</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Skill Modal -->
<div class="modal fade" id="addSkillModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="skillModalTitle">Add New Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="skillForm" action="{{ route('admin.aboutme.skills.store') }}" method="POST">
                @csrf
                <input type="hidden" id="skillMethod" name="_method" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Icon (Font Awesome Class)</label>
                        <input type="text" class="form-control" id="skillIcon" name="icon" placeholder="e.g., fas fa-code" required>
                        <small class="text-muted">Enter Font Awesome icon class (e.g., fas fa-code, fab fa-html5)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" id="skillTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="skillDescription" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Progress Bar (%)</label>
                        <input type="number" class="form-control" id="skillProgressbar" name="progressbar" min="0" max="100" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="skillSubmitBtn">Save Skill</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Award Modal -->
<div class="modal fade" id="addAwardModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="awardModalTitle">Add New Award</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="awardForm" action="{{ route('admin.aboutme.awards.store') }}" method="POST">
                @csrf
                <input type="hidden" id="awardMethod" name="_method" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Icon (Font Awesome Class)</label>
                        <input type="text" class="form-control" id="awardIcon" name="icon" placeholder="e.g., fas fa-trophy" required>
                        <small class="text-muted">Enter Font Awesome icon class (e.g., fas fa-trophy, fas fa-medal)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" id="awardTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title P (Organization/Institution)</label>
                        <input type="text" class="form-control" id="awardTitlep" name="titlep" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Year</label>
                        <input type="text" class="form-control" id="awardYear" name="year" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="awardDescription" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="awardSubmitBtn">Save Award</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Education Functions
function editEducation(id, title, titlep, year, description) {
    document.getElementById('educationModalTitle').textContent = 'Edit Education';
    document.getElementById('educationForm').action = '{{ route("admin.aboutme.education.update", ":id") }}'.replace(':id', id);
    document.getElementById('educationMethod').value = 'PUT';
    document.getElementById('educationTitle').value = title;
    document.getElementById('educationTitlep').value = titlep;
    document.getElementById('educationYear').value = year;
    document.getElementById('educationDescription').value = description;
    document.getElementById('educationSubmitBtn').textContent = 'Update Education';
    
    new bootstrap.Modal(document.getElementById('addEducationModal')).show();
}

// Reset education modal when adding new
document.querySelector('[data-bs-target="#addEducationModal"]').addEventListener('click', function() {
    document.getElementById('educationModalTitle').textContent = 'Add New Education';
    document.getElementById('educationForm').action = '{{ route("admin.aboutme.education.store") }}';
    document.getElementById('educationMethod').value = '';
    document.getElementById('educationForm').reset();
    document.getElementById('educationSubmitBtn').textContent = 'Save Education';
});

// Experience Functions
function editExperience(id, title, titlep, year, description) {
    document.getElementById('experienceModalTitle').textContent = 'Edit Experience';
    document.getElementById('experienceForm').action = '{{ route("admin.aboutme.experience.update", ":id") }}'.replace(':id', id);
    document.getElementById('experienceMethod').value = 'PUT';
    document.getElementById('experienceTitle').value = title;
    document.getElementById('experienceTitlep').value = titlep;
    document.getElementById('experienceYear').value = year;
    document.getElementById('experienceDescription').value = description;
    document.getElementById('experienceSubmitBtn').textContent = 'Update Experience';
    
    new bootstrap.Modal(document.getElementById('addExperienceModal')).show();
}

// Reset experience modal when adding new
document.querySelector('[data-bs-target="#addExperienceModal"]').addEventListener('click', function() {
    document.getElementById('experienceModalTitle').textContent = 'Add New Experience';
    document.getElementById('experienceForm').action = '{{ route("admin.aboutme.experience.store") }}';
    document.getElementById('experienceMethod').value = '';
    document.getElementById('experienceForm').reset();
    document.getElementById('experienceSubmitBtn').textContent = 'Save Experience';
});

// Skill Functions
function editSkill(id, icon, title, description, progressbar) {
    document.getElementById('skillModalTitle').textContent = 'Edit Skill';
    document.getElementById('skillForm').action = '{{ route("admin.aboutme.skills.update", ":id") }}'.replace(':id', id);
    document.getElementById('skillMethod').value = 'PUT';
    document.getElementById('skillIcon').value = icon;
    document.getElementById('skillTitle').value = title;
    document.getElementById('skillDescription').value = description;
    document.getElementById('skillProgressbar').value = progressbar;
    document.getElementById('skillSubmitBtn').textContent = 'Update Skill';
    
    new bootstrap.Modal(document.getElementById('addSkillModal')).show();
}

// Reset skill modal when adding new
document.querySelector('[data-bs-target="#addSkillModal"]').addEventListener('click', function() {
    document.getElementById('skillModalTitle').textContent = 'Add New Skill';
    document.getElementById('skillForm').action = '{{ route("admin.aboutme.skills.store") }}';
    document.getElementById('skillMethod').value = '';
    document.getElementById('skillForm').reset();
    document.getElementById('skillSubmitBtn').textContent = 'Save Skill';
});

// Award Functions
function editAward(id, icon, title, titlep, year, description) {
    document.getElementById('awardModalTitle').textContent = 'Edit Award';
    document.getElementById('awardForm').action = '{{ route("admin.aboutme.awards.update", ":id") }}'.replace(':id', id);
    document.getElementById('awardMethod').value = 'PUT';
    document.getElementById('awardIcon').value = icon;
    document.getElementById('awardTitle').value = title;
    document.getElementById('awardTitlep').value = titlep;
    document.getElementById('awardYear').value = year;
    document.getElementById('awardDescription').value = description;
    document.getElementById('awardSubmitBtn').textContent = 'Update Award';
    
    new bootstrap.Modal(document.getElementById('addAwardModal')).show();
}

// Reset award modal when adding new
document.querySelector('[data-bs-target="#addAwardModal"]').addEventListener('click', function() {
    document.getElementById('awardModalTitle').textContent = 'Add New Award';
    document.getElementById('awardForm').action = '{{ route("admin.aboutme.awards.store") }}';
    document.getElementById('awardMethod').value = '';
    document.getElementById('awardForm').reset();
    document.getElementById('awardSubmitBtn').textContent = 'Save Award';
});
</script>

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
</style>
@endpush

@push('scripts')
<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CKEditor for About Me Description
    ClassicEditor
        .create(document.querySelector('#aboutme_description_editor'), {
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
        .catch(error => {
            console.error('CKEditor initialization error:', error);
        });
});
</script>
@endpush