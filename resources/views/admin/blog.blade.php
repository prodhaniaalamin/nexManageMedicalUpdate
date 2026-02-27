@extends('admin.layouts.app')

@section('title', 'Blog Settings')
@section('page-title', 'Blog Management')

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
        <div class="nav nav-pills mb-4" id="blog-tabs" role="tablist">
            <button class="nav-link active" id="page-info-tab" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Blog Page Info
            </button>
            <button class="nav-link" id="category-tab" data-bs-toggle="pill" data-bs-target="#category" type="button" role="tab">
                <i class="fas fa-tags me-2"></i>Category
            </button>
            <button class="nav-link" id="create-blog-tab" data-bs-toggle="pill" data-bs-target="#create-blog" type="button" role="tab">
                <i class="fas fa-plus me-2"></i>Create Blog
            </button>
            <button class="nav-link" id="blog-comments-tab" data-bs-toggle="pill" data-bs-target="#blog-comments" type="button" role="tab">
                <i class="fas fa-comments me-2"></i>Blog Comments
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="blog-content">
            <!-- Blog Page Info Tab -->
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Blog Page Information
                        </h5>

                        <form action="{{ route('admin.blog.page-info') }}" method="POST" id="page-info-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Header</label>
                                        <input type="text" class="form-control" name="page_header" 
                                               value="{{ $blog['page_header'] ?? '' }}" 
                                               placeholder="Enter page header">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Title</label>
                                        <input type="text" class="form-control" name="page_title" 
                                               value="{{ $blog['page_title'] ?? '' }}" 
                                               placeholder="Enter page title">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" 
                                               value="{{ $blog['seo_title'] ?? '' }}" 
                                               placeholder="Enter SEO title">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Meta Description</label>
                                        <textarea class="form-control" name="seo_meta_description" rows="3" 
                                                  placeholder="Enter SEO meta description">{{ $blog['seo_meta_description'] ?? '' }}</textarea>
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
                            <i class="fas fa-tags me-2 text-primary"></i>Blog Categories
                        </h5>

                        <!-- Add Category Form -->
                        <form action="{{ route('admin.blog.category.store') }}" method="POST" id="category-form" class="mb-4">
                            @csrf
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="mb-3">
                                        <label class="form-label">Category Name</label>
                                        <input type="text" class="form-control" name="name" 
                                               placeholder="Enter category name" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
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
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="card-title mb-0">{{ $category['name'] }}</h6>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-category" href="#" data-id="{{ $category['id'] }}" data-name="{{ $category['name'] }}">Edit</a></li>
                                                            <li><a class="dropdown-item delete-category" href="#" data-id="{{ $category['id'] }}">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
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

            <!-- Create Blog Tab -->
            <div class="tab-pane fade" id="create-blog" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-plus me-2 text-primary"></i>Create Blog Post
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

                        <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" id="blog-form">
                            @csrf
                            <div class="row">
                                <!-- Blog Image -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Blog Image</label>
                                        <input type="file" class="form-control" name="image" accept="image/*" required>
                                        <small class="text-muted">Upload blog image</small>
                                    </div>
                                </div>
                                <!-- Date -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Date</label>
                                        <input type="date" class="form-control" name="date" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- User -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">User/Author</label>
                                        <input type="text" class="form-control" name="user" 
                                               value="{{ Auth::user()->name ?? 'Admin' }}" placeholder="Enter author name" required>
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
                            <div class="row">
                                <!-- H3 Title (for thumbnail) -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">H3 Title (Thumbnail)</label>
                                        <input type="text" class="form-control" name="h3title" 
                                               placeholder="Enter thumbnail title" required>
                                    </div>
                                </div>
                                <!-- H1 Title (for detail page) -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">H1 Title (Detail Page)</label>
                                        <input type="text" class="form-control" name="h1title" 
                                               placeholder="Enter detail page title" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <!-- Description -->
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" id="blog_description_editor" rows="6" 
                                                  placeholder="Enter blog description"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Blog Post
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Blog Posts List -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-blog me-2 text-primary"></i>Blog Posts
                        </h5>
                        
                        <div class="row" id="blog-posts-list">
                            @if(isset($blogPosts) && count($blogPosts) > 0)
                                @foreach($blogPosts as $post)
                                    <div class="col-md-4 mb-3" data-blog-id="{{ $post['id'] }}">
                                        <div class="card h-100">
                                            @if($post['image'])
                                                <img src="{{ asset('storage/' . $post['image']) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                                            @endif
                                            <div class="card-body">
                                                <h6 class="card-title">{{ $post['h3title'] }}</h6>
                                                <p class="card-text text-muted small">{{ Str::limit($post['description'], 100) }}</p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        <i class="fas fa-calendar me-1"></i>{{ $post['date'] }}
                                                    </small>
                                                    <span class="badge bg-primary">{{ $post['category'] }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-2">
                                                    <small class="text-muted">
                                                        <i class="fas fa-user me-1"></i>{{ $post['user'] }}
                                                    </small>
                                                    <small class="text-muted">
                                                        <i class="fas fa-comments me-1"></i>{{ $post['comment'] }}
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-transparent">
                                                <div class="btn-group w-100" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary edit-blog" data-blog='@json($post)'>
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-info view-blog" data-blog='@json($post)'>
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger delete-blog" data-id="{{ $post['id'] }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <div class="text-center py-4">
                                        <i class="fas fa-blog fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No blog posts found. Create your first blog post above.</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Blog Comments Tab -->
            <div class="tab-pane fade" id="blog-comments" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-comments me-2 text-primary"></i>Blog Comments
                        </h5>
                        
                        <div class="table-responsive">
                            <table class="table table-hover" id="commentsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Comment</th>
                                        <th>Blog Post</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="commentsTableBody">
                                    <!-- Comments will be loaded here via AJAX -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div id="noCommentsMessage" class="text-center py-4" style="display: none;">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No comments found.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Blog Modal -->
<div class="modal fade" id="editBlogModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Blog Post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editBlogForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Blog Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <div id="currentImage" class="mt-2"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">User/Author</label>
                                <input type="text" class="form-control" name="user" required>
                            </div>
                        </div>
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">H3 Title (Thumbnail)</label>
                                <input type="text" class="form-control" name="h3title" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">H1 Title (Detail Page)</label>
                                <input type="text" class="form-control" name="h1title" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="edit_blog_description_editor" rows="6"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Blog Post</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" required>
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

<!-- View Blog Modal -->
<div class="modal fade" id="viewBlogModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">View Blog Post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewBlogContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Edit Category
    $('.edit-category').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const form = $('#editCategoryForm');
        
        form.attr('action', `/admin/blog/category/${id}`);
        form.find('[name="name"]').val(name);
        
        $('#editCategoryModal').modal('show');
    });
    
    // Edit Blog Form Submit
    $('#editBlogForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        // Get CKEditor data if available
        if (window.editBlogDescriptionEditor) {
            const editorData = window.editBlogDescriptionEditor.getData();
            formData.set('description', editorData);
        }
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#editBlogModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                console.log('Error:', xhr.responseText);
                alert('Error updating blog post');
            }
        });
    });
    
    // Edit Category Form Submit
    $('#editCategoryForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData + '&_method=PUT',
            success: function(response) {
                $('#editCategoryModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                console.log('Error:', xhr.responseText);
                alert('Error updating category');
            }
        });
    });
    
    // Edit Blog
    $('.edit-blog').on('click', function() {
        const blog = $(this).data('blog');
        const form = $('#editBlogForm');
        
        form.attr('action', `/admin/blog/${blog.id}`);
        form.find('[name="date"]').val(blog.date);
        form.find('[name="user"]').val(blog.user);
        form.find('[name="category_id"]').val(blog.category_id);
        form.find('[name="h3title"]').val(blog.h3title);
        form.find('[name="h1title"]').val(blog.h1title);
        form.find('[name="description"]').val(blog.description);
        
        if (blog.image) {
            $('#currentImage').html(`<img src="/storage/${blog.image}" class="img-thumbnail" style="max-height: 100px;">`);
        } else {
            $('#currentImage').html('');
        }
        
        $('#editBlogModal').modal('show');
        
        // Initialize CKEditor for edit modal
        setTimeout(() => {
            if (window.editBlogDescriptionEditor) {
                window.editBlogDescriptionEditor.destroy();
            }
            ClassicEditor
                .create(document.querySelector('#edit_blog_description_editor'), {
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
                    window.editBlogDescriptionEditor = editor;
                    editor.setData(blog.description || '');
                })
                .catch(error => {
                    console.error('Edit CKEditor initialization error:', error);
                });
        }, 300);
    });
    
    // View Blog
    $('.view-blog').on('click', function() {
        const blog = $(this).data('blog');
        let content = `
            <div class="row">
                <div class="col-md-12">
                    ${blog.image ? `<img src="/storage/${blog.image}" class="img-fluid mb-3 rounded">` : ''}
                    <h3>${blog.h1title}</h3>
                    <div class="mb-3">
                        <span class="badge bg-primary me-2">${blog.category}</span>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>${blog.date} | 
                            <i class="fas fa-user me-1"></i>${blog.user} | 
                            <i class="fas fa-comments me-1"></i>${blog.comment} comments
                        </small>
                    </div>
                    <p>${blog.description.replace(/\n/g, '<br>')}</p>
                </div>
            </div>
        `;
        
        $('#viewBlogContent').html(content);
        $('#viewBlogModal').modal('show');
    });
    
    // Delete Blog
    $('.delete-blog').on('click', function() {
        const blogId = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this blog post?')) {
            $.ajax({
                url: `/admin/blog/${blogId}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr) {
                    console.log('Error:', xhr.responseText);
                    alert('Error deleting blog post');
                }
            });
        }
    });
    
    // Delete Category
    $('.delete-category').on('click', function() {
        const categoryName = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this category?')) {
            $.ajax({
                url: `/admin/blog/category/${encodeURIComponent(categoryName)}`,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    _method: 'DELETE'
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr) {
                    console.log('Error:', xhr.responseText);
                    alert('Error deleting category');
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
    // Initialize CKEditor for Blog Description
    ClassicEditor
        .create(document.querySelector('#blog_description_editor'), {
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
            window.blogDescriptionEditor = editor;
            
            // Add form submit validation and data handling
            const blogForm = document.querySelector('#blog-form');
            if (blogForm) {
                blogForm.addEventListener('submit', function(e) {
                    const editorData = editor.getData().trim();
                    if (!editorData || editorData === '<p>&nbsp;</p>' || editorData === '<p></p>') {
                        e.preventDefault();
                        alert('Please enter a description for the blog post.');
                        return false;
                    }
                    
                    // Set the CKEditor data to the textarea
                    const descriptionTextarea = document.querySelector('#blog_description_editor');
                    if (descriptionTextarea) {
                        descriptionTextarea.value = editorData;
                    }
                });
            }
        })
        .catch(error => {
            console.error('CKEditor initialization error:', error);
        });
});

// Comments functionality
function loadComments() {
    fetch('{{ route("admin.blog.comments.list") }}')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('commentsTableBody');
            const noCommentsMessage = document.getElementById('noCommentsMessage');
            
            if (data.length === 0) {
                tbody.innerHTML = '';
                noCommentsMessage.style.display = 'block';
                return;
            }
            
            noCommentsMessage.style.display = 'none';
            tbody.innerHTML = data.map(comment => `
                <tr>
                    <td>${comment.name}</td>
                    <td>${comment.comment.length > 100 ? comment.comment.substring(0, 100) + '...' : comment.comment}</td>
                    <td>${comment.blog ? comment.blog.h3title : 'N/A'}</td>
                    <td>${new Date(comment.created_at).toLocaleDateString()}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-danger delete-comment" data-id="${comment.id}">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
            `).join('');
            
            // Add delete event listeners
            document.querySelectorAll('.delete-comment').forEach(btn => {
                btn.addEventListener('click', function() {
                    const commentId = this.getAttribute('data-id');
                    if (confirm('Are you sure you want to delete this comment?')) {
                        deleteComment(commentId);
                    }
                });
            });
        })
        .catch(error => {
            console.error('Error loading comments:', error);
        });
}

function deleteComment(commentId) {
    fetch(`{{ url('admin/blog/comments') }}/${commentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadComments(); // Reload comments
            alert('Comment deleted successfully!');
        } else {
            alert('Error deleting comment.');
        }
    })
    .catch(error => {
        console.error('Error deleting comment:', error);
        alert('Error deleting comment.');
    });
}

// Load comments when Blog Comments tab is clicked
document.getElementById('blog-comments-tab').addEventListener('click', function() {
    loadComments();
});
</script>
@endpush