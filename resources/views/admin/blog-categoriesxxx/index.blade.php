@extends('layouts.admin')

@section('title', 'Blog Categories')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Blog Categories</h1>
            <p class="mb-0 text-muted">Manage your blog categories</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="fas fa-plus me-2"></i>Add Category
            </button>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Categories List</h6>
            <div>
                <button type="button" class="btn btn-sm btn-outline-danger" id="bulkDeleteBtn" style="display: none;">
                    <i class="fas fa-trash me-1"></i>Delete Selected
                </button>
                <button type="button" class="btn btn-sm btn-outline-success" id="bulkActivateBtn" style="display: none;">
                    <i class="fas fa-check me-1"></i>Activate Selected
                </button>
                <button type="button" class="btn btn-sm btn-outline-warning" id="bulkDeactivateBtn" style="display: none;">
                    <i class="fas fa-times me-1"></i>Deactivate Selected
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="categoriesTable">
                    <thead>
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>Category Name</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sortable-categories">
                        @forelse($categories as $category)
                        <tr data-id="{{ $category->id }}">
                            <td>
                                <input type="checkbox" class="category-checkbox" value="{{ $category->id }}">
                            </td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary edit-category" 
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-category" 
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3"></i>
                                    <p>No categories found. Create your first category!</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCategoryForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_name" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="add_name" name="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Category</button>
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
            <form id="editCategoryForm">
                <input type="hidden" id="edit_category_id" name="category_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Category Name *</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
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

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize sortable
    const sortable = Sortable.create(document.getElementById('sortable-categories'), {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function(evt) {
            updateCategoriesOrder();
        }
    });

    // Select all checkbox
    $('#selectAll').change(function() {
        $('.category-checkbox').prop('checked', this.checked);
        toggleBulkActions();
    });

    // Individual checkbox
    $(document).on('change', '.category-checkbox', function() {
        toggleBulkActions();
    });

    // Toggle bulk action buttons
    function toggleBulkActions() {
        const checkedCount = $('.category-checkbox:checked').length;
        if (checkedCount > 0) {
            $('#bulkDeleteBtn, #bulkActivateBtn, #bulkDeactivateBtn').show();
        } else {
            $('#bulkDeleteBtn, #bulkActivateBtn, #bulkDeactivateBtn').hide();
        }
    }

    // Add category form
    $('#addCategoryForm').submit(function(e) {
        e.preventDefault();
        
        const formData = {
            name: $('#add_name').val()
        };

        $.ajax({
            url: '{{ route("admin.blog-categories.store") }}',
            method: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#addCategoryModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                // Handle validation errors
                Object.keys(errors).forEach(key => {
                    $(`#add_${key}`).addClass('is-invalid');
                });
            }
        });
    });

    // Edit category
    $(document).on('click', '.edit-category', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');

        $('#edit_category_id').val(id);
        $('#edit_name').val(name);

        $('#editCategoryModal').modal('show');
    });

    // Update category form
    $('#editCategoryForm').submit(function(e) {
        e.preventDefault();
        
        const categoryId = $('#edit_category_id').val();
        const formData = {
            name: $('#edit_name').val()
        };

        $.ajax({
            url: `/admin/blog-categories/${categoryId}`,
            method: 'PUT',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#editCategoryModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                // Handle validation errors
                Object.keys(errors).forEach(key => {
                    $(`#edit_${key}`).addClass('is-invalid');
                });
            }
        });
    });

    // Delete category
    $(document).on('click', '.delete-category', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const blogsCount = $(this).data('blogs-count');

        let message = `Are you sure you want to delete the category "${name}"?`;
        if (blogsCount > 0) {
            message += `\n\nThis category has ${blogsCount} blog(s). You cannot delete it until you move or delete those blogs.`;
        }

        if (confirm(message)) {
            $.ajax({
                url: `/admin/blog-categories/${id}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    alert('Error deleting category');
                }
            });
        }
    });

    // Toggle status
    $(document).on('change', '.status-toggle', function() {
        const id = $(this).data('id');
        
        $.ajax({
            url: `/admin/blog-categories/${id}/toggle-status`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            }
        });
    });

    // Update categories order
    function updateCategoriesOrder() {
        const categories = [];
        $('#sortable-categories tr').each(function(index) {
            const id = $(this).data('id');
            if (id) {
                categories.push({
                    id: id,
                    sort_order: index + 1
                });
                $(this).find('.sort-order').text(index + 1);
            }
        });

        $.ajax({
            url: '{{ route("admin.blog-categories.update-order") }}',
            method: 'POST',
            data: { categories: categories },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    }

    // Bulk actions
    $('#bulkDeleteBtn').click(function() {
        const selectedIds = $('.category-checkbox:checked').map(function() {
            return this.value;
        }).get();

        if (confirm(`Are you sure you want to delete ${selectedIds.length} selected categories?`)) {
            $.ajax({
                url: '{{ route("admin.blog-categories.bulk-delete") }}',
                method: 'POST',
                data: { category_ids: selectedIds },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    });

    $('#bulkActivateBtn').click(function() {
        bulkUpdateStatus(true);
    });

    $('#bulkDeactivateBtn').click(function() {
        bulkUpdateStatus(false);
    });

    function bulkUpdateStatus(isActive) {
        const selectedIds = $('.category-checkbox:checked').map(function() {
            return this.value;
        }).get();

        $.ajax({
            url: '{{ route("admin.blog-categories.bulk-update-status") }}',
            method: 'POST',
            data: { 
                category_ids: selectedIds,
                is_active: isActive
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            }
        });
    }

    // Clear validation errors when modal is hidden
    $('.modal').on('hidden.bs.modal', function() {
        $(this).find('.is-invalid').removeClass('is-invalid');
        $(this).find('form')[0].reset();
    });
});
</script>
@endpush