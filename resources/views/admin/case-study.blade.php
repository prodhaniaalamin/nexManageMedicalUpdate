@extends('admin.layouts.app')

@section('title', 'Case Study Settings')
@section('page-title', 'Case Study Management')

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
        <div class="nav nav-pills mb-4" id="case-study-tabs" role="tablist">
            <button class="nav-link active" id="page-info-tab" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Page Info
            </button>
            <button class="nav-link" id="create-case-study-tab" data-bs-toggle="pill" data-bs-target="#create-case-study" type="button" role="tab">
                <i class="fas fa-plus me-2"></i>Create Case Study
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="case-study-content">
            <!-- Page Info Tab -->
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Case Study Page Information
                        </h5>

                        <form action="{{ route('admin.case-studies.page-info') }}" method="POST" id="page-info-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Header</label>
                                        <input type="text" class="form-control" name="page_header" 
                                               value="{{ $pageInfo['page_header'] ?? '' }}" 
                                               placeholder="Enter page header">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Title</label>
                                        <input type="text" class="form-control" name="page_title" 
                                               value="{{ $pageInfo['page_title'] ?? '' }}" 
                                               placeholder="Enter page title">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" 
                                               value="{{ $pageInfo['seo_title'] ?? '' }}" 
                                               placeholder="Enter SEO title">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Meta Description</label>
                                        <textarea class="form-control" name="seo_meta_description" rows="3" 
                                                  placeholder="Enter SEO meta description">{{ $pageInfo['seo_meta_description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Page Info
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Create Case Study Tab -->
            <div class="tab-pane fade" id="create-case-study" role="tabpanel">
                <!-- Create New Case Study -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-plus me-2 text-primary"></i>Create New Case Study
                        </h5>
                        
                        <form action="{{ route('admin.case-studies.store') }}" method="POST" enctype="multipart/form-data" id="create-case-study-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Image <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" name="image" accept="image/*" required>
                                        <small class="text-muted">Upload case study image (JPEG, PNG, JPG, GIF - Max: 2MB)</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="category" 
                                               placeholder="Enter category" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="h3title" 
                                               placeholder="Enter case study title" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="description" id="case-study-description" 
                                                  placeholder="Enter case study description"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Create Case Study
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Existing Case Studies -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-list me-2 text-primary"></i>Existing Case Studies
                        </h5>
                        
                        @if($caseStudies->where('category', '!=', 'page-info')->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Image</th>
                                            <th>Category</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($caseStudies->where('category', '!=', 'page-info') as $caseStudy)
                                            <tr>
                                                <td>
                                                    @if($caseStudy->image)
                                                        <img src="{{ asset('storage/' . $caseStudy->image) }}" 
                                                             alt="{{ $caseStudy->h3title }}" 
                                                             class="img-thumbnail" 
                                                             style="width: 60px; height: 60px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center" 
                                                             style="width: 60px; height: 60px;">
                                                            <i class="fas fa-image text-muted"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $caseStudy->category }}</span>
                                                </td>
                                                <td>
                                                    <strong>{{ $caseStudy->h3title }}</strong>
                                                </td>
                                                <td>
                                                    <div style="max-width: 200px;">
                                                        {{ Str::limit(strip_tags($caseStudy->description), 100) }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ $caseStudy->created_at->format('M d, Y') }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                                onclick="editCaseStudy({{ $caseStudy->id }})">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                onclick="deleteCaseStudy({{ $caseStudy->id }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">No case studies found</h6>
                                <p class="text-muted">Create your first case study using the form above.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Case Study Modal -->
<div class="modal fade" id="editCaseStudyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Case Study
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="edit-case-study-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="text-muted">Leave empty to keep current image</small>
                                <div id="current-image" class="mt-2"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="category" id="edit-category" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="h3title" id="edit-title" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="description" id="edit-description" rows="5" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Case Study
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteCaseStudyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2 text-danger"></i>Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this case study? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="delete-case-study-form" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
// Initialize CKEditor for description
let caseStudyEditor;
ClassicEditor
    .create(document.querySelector('#case-study-description'), {
        toolbar: [
            'heading', '|',
            'bold', 'italic', 'link', '|',
            'bulletedList', 'numberedList', '|',
            'outdent', 'indent', '|',
            'blockQuote', 'insertTable', '|',
            'undo', 'redo'
        ],
        heading: {
            options: [
                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
            ]
        },
        language: 'en',
        table: {
            contentToolbar: [
                'tableColumn',
                'tableRow',
                'mergeTableCells'
            ]
        }
    })
    .then(editor => {
        caseStudyEditor = editor;
    })
    .catch(error => {
        console.error('CKEditor initialization error:', error);
    });

// Handle create case study form submission
$('#create-case-study-form').on('submit', function(e) {
    e.preventDefault();
    
    // Get CKEditor data and validate
    if (caseStudyEditor) {
        const editorData = caseStudyEditor.getData().trim();
        
        // Check if description is empty
        if (!editorData || editorData === '<p>&nbsp;</p>' || editorData === '<p></p>') {
            alert('Please enter a description for the case study.');
            return false;
        }
        
        // Update textarea with CKEditor content
        document.querySelector('#case-study-description').value = editorData;
    } else {
        // Fallback validation if CKEditor is not initialized
        const textareaValue = document.querySelector('#case-study-description').value.trim();
        if (!textareaValue) {
            alert('Please enter a description for the case study.');
            return false;
        }
    }
    
    // Submit form
    this.submit();
});

// Edit case study function
function editCaseStudy(id) {
    fetch(`{{ route('admin.case-studies.edit', ':id') }}`.replace(':id', id))
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit-category').value = data.category;
            document.getElementById('edit-title').value = data.h3title;
            document.getElementById('edit-description').value = data.description;
            
            // Show current image if exists
            const currentImageDiv = document.getElementById('current-image');
            if (data.image) {
                currentImageDiv.innerHTML = `
                    <small class="text-muted">Current image:</small><br>
                    <img src="{{ asset('storage') }}/${data.image}" alt="Current" class="img-thumbnail" style="max-width: 100px;">
                `;
            } else {
                currentImageDiv.innerHTML = '';
            }
            
            // Set form action
            document.getElementById('edit-case-study-form').action = `{{ route('admin.case-studies.update', ':id') }}`.replace(':id', id);
            
            // Show modal
            new bootstrap.Modal(document.getElementById('editCaseStudyModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading case study data');
        });
}

// Delete case study function
function deleteCaseStudy(id) {
    document.getElementById('delete-case-study-form').action = `{{ route('admin.case-studies.destroy', ':id') }}`.replace(':id', id);
    new bootstrap.Modal(document.getElementById('deleteCaseStudyModal')).show();
}
</script>
@endpush