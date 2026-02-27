@extends('admin.layouts.app')

@section('title', 'Portfolio Settings')
@section('page-title', 'Portfolio Management')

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
        <div class="nav nav-pills mb-4" id="portfolio-tabs" role="tablist">
            <button class="nav-link active" id="page-info-tab" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Portfolio Page Info
            </button>
            <button class="nav-link" id="category-tab" data-bs-toggle="pill" data-bs-target="#category" type="button" role="tab">
                <i class="fas fa-tags me-2"></i>Category
            </button>
            <button class="nav-link" id="create-portfolio-tab" data-bs-toggle="pill" data-bs-target="#create-portfolio" type="button" role="tab">
                <i class="fas fa-plus me-2"></i>Create Portfolio
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="portfolio-content">
            <!-- Portfolio Page Info Tab -->
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Portfolio Page Information
                        </h5>

                        <form action="{{ route('admin.portfolio.page-info') }}" method="POST" id="page-info-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Header</label>
                                        <input type="text" class="form-control" name="page_header" 
                                               value="{{ $portfolio['page_header'] ?? '' }}" 
                                               placeholder="Enter page header">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" 
                                               value="{{ $portfolio['seo_title'] ?? '' }}" 
                                               placeholder="Enter SEO title">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Page Description</label>
                                        <textarea class="form-control" name="page_description" rows="3" 
                                                  placeholder="Enter page description">{{ $portfolio['page_description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Meta Description</label>
                                        <textarea class="form-control" name="seo_meta_description" rows="3" 
                                                  placeholder="Enter SEO meta description">{{ $portfolio['seo_meta_description'] ?? '' }}</textarea>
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

            <!-- Category Tab -->
            <div class="tab-pane fade" id="category" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-tags me-2 text-primary"></i>Portfolio Categories
                        </h5>

                        <!-- Add Category Form -->
                        <form action="{{ route('admin.portfolio.category.store') }}" method="POST" id="category-form" class="mb-4">
                            @csrf
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Category Name</label>
                                        <input type="text" class="form-control" name="name" 
                                               placeholder="Enter category name" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary d-block w-100">
                                            <i class="fas fa-plus me-2"></i>Add Category
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Categories List -->
                        <div class="row" id="categories-list">
                            @if(isset($categories) && count($categories) > 0)
                                @foreach($categories as $category)
                                    <div class="col-md-4 mb-3" data-category-id="{{ $category['id'] }}">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="card-title mb-0">{{ $category['name'] }}</h6>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-category" href="#" data-category='@json($category)'>Edit</a></li>
                                                            <li><a class="dropdown-item delete-category" href="#" data-id="{{ $category['id'] }}">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <small class="text-muted">Created: {{ $category['created_at'] ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <div class="text-center py-4">
                                        <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No categories found. Create your first category above.</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create Portfolio Tab -->
            <div class="tab-pane fade" id="create-portfolio" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-plus me-2 text-primary"></i>Create Portfolio Item
                        </h5>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('admin.portfolio.store') }}" method="POST" enctype="multipart/form-data" id="portfolio-form">
                            @csrf
                            <div class="row">
                                <!-- Thumbnail Image -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Thumbnail Image</label>
                                        <input type="file" class="form-control" name="thumbnail_img" accept="image/*" required>
                                        <small class="text-muted">Upload portfolio thumbnail image</small>
                                    </div>
                                </div>
                                <!-- Icon -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Icon (Font Awesome Class)</label>
                                        <input type="text" class="form-control" name="icon" 
                                               placeholder="e.g., fas fa-eye" required>
                                        <small class="text-muted">Font Awesome icon class for overlay</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- H2 Heading -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Project Title (H2 Heading)</label>
                                        <input type="text" class="form-control" name="h2_heading" 
                                               placeholder="Enter project title" required>
                                    </div>
                                </div>
                                <!-- Category -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select class="form-control" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @if(isset($categories) && count($categories) > 0)
                                                @foreach($categories as $category)
                                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Portfolio Details Section -->
                            <hr class="my-4">
                            <h6 class="mb-3"><i class="fas fa-info-circle me-2"></i>Portfolio Details</h6>
                            
                            <div class="row">
                                <!-- Description -->
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" id="portfolio_description_editor" rows="4" 
                                  placeholder="Enter project description"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- Date -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Project Date</label>
                                        <input type="date" class="form-control" name="date" required>
                                    </div>
                                </div>
                                <!-- Client -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Client</label>
                                        <input type="text" class="form-control" name="client" 
                                               placeholder="Enter client name" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- Website -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Website URL</label>
                                        <input type="url" class="form-control" name="website" 
                                               placeholder="https://example.com">
                                    </div>
                                </div>
                                <!-- Location -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control" name="location" 
                                               placeholder="Enter project location" required>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Portfolio Item
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Portfolio Items List -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-briefcase me-2 text-primary"></i>Portfolio Items
                        </h5>
                        
                        <div class="row" id="portfolio-items-list">
                            @if(isset($portfolioItems) && count($portfolioItems) > 0)
                                @foreach($portfolioItems as $item)
                                    <div class="col-md-4 mb-3" data-portfolio-id="{{ $item['id'] }}">
                                        <div class="card h-100">
                                            @if($item['thumbnail_img'])
                                                <img src="{{ asset('storage/' . $item['thumbnail_img']) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                                            @endif
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="card-title mb-0">{{ $item['h2_heading'] }}</h6>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-portfolio" href="#" data-portfolio='@json($item)'>Edit</a></li>
                                                            <li><a class="dropdown-item delete-portfolio" href="#" data-id="{{ $item['id'] }}">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <p class="card-text small">{{ Str::limit(strip_tags($item['description']), 100) }}</p>
                                                <small class="text-muted">Client: {{ $item['client'] }}</small><br>
                                                <small class="text-muted">Date: {{ $item['date'] }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <div class="text-center py-4">
                                        <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No portfolio items found. Create your first portfolio item above.</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Category Edit Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCategoryForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="editCategoryId">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="editCategoryName" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Portfolio Edit Modal -->
<div class="modal fade" id="editPortfolioModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Portfolio Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPortfolioForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="editPortfolioId">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Thumbnail Image</label>
                                <input type="file" class="form-control" id="editThumbnailImg" name="thumbnail_img" accept="image/*">
                                <small class="text-muted">Leave empty to keep current image</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Icon (Font Awesome Class)</label>
                                <input type="text" class="form-control" id="editIcon" name="icon" placeholder="e.g., fas fa-eye" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Heading</label>
                                <input type="text" class="form-control" id="editHeading" name="h2_heading" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" id="editCategorySelect" name="category_id">
                                    <option value="">Select Category</option>
                                    @if(isset($categories) && count($categories) > 0)
                                        @foreach($categories as $category)
                                            <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Project Date</label>
                                <input type="date" class="form-control" id="editDate" name="date" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="editDescription" name="description" rows="4"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Client</label>
                                <input type="text" class="form-control" id="editClient" name="client" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Website URL</label>
                                <input type="url" class="form-control" id="editWebsite" name="website" placeholder="https://example.com">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control" id="editLocation" name="location" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Portfolio</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Edit Category
    $('.edit-category').on('click', function(e) {
        e.preventDefault();
        const category = $(this).data('category');
        $('#editCategoryId').val(category.id);
        $('#editCategoryName').val(category.name);
        $('#editCategoryModal').modal('show');
    });

    // Update Category
    $('#editCategoryForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#editCategoryId').val();
        const name = $('#editCategoryName').val();
        
        $.ajax({
            url: `/admin/portfolio/category/${id}`,
            method: 'PUT',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                name: name
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Error updating category');
            }
        });
    });

    // Edit Portfolio
    $('.edit-portfolio').on('click', function(e) {
        e.preventDefault();
        const portfolio = $(this).data('portfolio');
        
        $('#editPortfolioId').val(portfolio.id);
        $('#editHeading').val(portfolio.h2_heading);
        $('#editIcon').val(portfolio.icon);
        $('#editCategorySelect').val(portfolio.category_id);
        $('#editDate').val(portfolio.date);
        $('#editDescription').val(portfolio.description);
        $('#editClient').val(portfolio.client);
        $('#editWebsite').val(portfolio.website);
        $('#editLocation').val(portfolio.location);
        
        $('#editPortfolioModal').modal('show');
        
        // Initialize CKEditor for edit modal description
        setTimeout(() => {
            if (window.editPortfolioDescriptionEditor) {
                window.editPortfolioDescriptionEditor.destroy();
            }
            ClassicEditor
                .create(document.querySelector('#editDescription'), {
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
                            '|',
                            'link',
                            '|',
                            'undo',
                            'redo'
                        ]
                    },
                    language: 'en',
                    removePlugins: ['HTMLEmbed', 'MediaEmbed'],
                    htmlSupport: {
                        allow: [
                            {
                                name: 'p',
                                attributes: false,
                                classes: false,
                                styles: false
                            },
                            {
                                name: 'br',
                                attributes: false,
                                classes: false,
                                styles: false
                            },
                            {
                                name: /^(strong|b|em|i|u)$/,
                                attributes: false,
                                classes: false,
                                styles: false
                            }
                        ],
                        disallow: [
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
                    window.editPortfolioDescriptionEditor = editor;
                    editor.setData(portfolio.description || '');
                })
                .catch(error => {
                    console.error('Edit CKEditor initialization error:', error);
                });
        }, 300);
    });

    // Update Portfolio
    $('#editPortfolioForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#editPortfolioId').val();
        const formData = new FormData(this);
        
        // Get CKEditor data for edit form
        if (window.editPortfolioDescriptionEditor) {
            const editorData = window.editPortfolioDescriptionEditor.getData();
            formData.set('description', editorData);
        }
        
        $.ajax({
            url: `/admin/portfolio/${id}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#editPortfolioModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                alert('Error updating portfolio item');
            }
        });
    });

    // Delete Category
    $('.delete-category').on('click', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this category?')) {
            $.ajax({
                url: `/admin/portfolio/category/${id}`,
                method: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr) {
                    alert('Error deleting category');
                }
            });
        }
    });

    // Delete Portfolio
    $('.delete-portfolio').on('click', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this portfolio item?')) {
            $.ajax({
                url: `/admin/portfolio/${id}`,
                method: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr) {
                    alert('Error deleting portfolio item');
                }
            });
        }
    });
});
</script>

<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CKEditor for Portfolio Description
    ClassicEditor
        .create(document.querySelector('#portfolio_description_editor'), {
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
            // Remove HTML support to prevent HTML tags in output
            removePlugins: ['HTMLEmbed', 'MediaEmbed'],
            // Configure to output plain text with basic formatting
            htmlSupport: {
                allow: [
                    {
                        name: 'p',
                        attributes: false,
                        classes: false,
                        styles: false
                    },
                    {
                        name: 'br',
                        attributes: false,
                        classes: false,
                        styles: false
                    },
                    {
                        name: /^(strong|b|em|i|u)$/,
                        attributes: false,
                        classes: false,
                        styles: false
                    }
                ],
                disallow: [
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
            // Store editor instance globally
            window.portfolioDescriptionEditor = editor;
            
            // Add form submit validation and data handling
            document.getElementById('portfolio-form').addEventListener('submit', function(e) {
                const editorData = editor.getData().trim();
                if (!editorData || editorData === '<p>&nbsp;</p>' || editorData === '<p></p>') {
                    e.preventDefault();
                    alert('Please enter a description for the portfolio item.');
                    return false;
                }
                
                // Set the CKEditor data to the hidden textarea
                const descriptionTextarea = document.querySelector('#portfolio_description_editor');
                if (descriptionTextarea) {
                    descriptionTextarea.value = editorData;
                }
            });
        })
        .catch(error => {
            console.error('CKEditor initialization error:', error);
        });
});
</script>
@endpush
@endsection