@extends('admin.layouts.app')

@section('title', 'Section & Menu Customize')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Section & Menu Customize</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-primary btn-sm" onclick="initializeDefaultData()">
                            <i class="fas fa-sync"></i> Initialize Default Data
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" id="customizeTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="sections-tab" data-bs-toggle="tab" data-bs-target="#sections" type="button" role="tab" aria-controls="sections" aria-selected="true">
                                <i class="fas fa-th-large"></i> Homepage Sections
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="menu-tab" data-bs-toggle="tab" data-bs-target="#menu" type="button" role="tab" aria-controls="menu" aria-selected="false">
                                <i class="fas fa-bars"></i> Menu Items
                            </button>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content mt-3" id="customizeTabContent">
                        <!-- Homepage Sections Tab -->
                        <div class="tab-pane fade show active" id="sections" role="tabpanel" aria-labelledby="sections-tab">
                            <div class="row">
                                <div class="col-12">
                                    <h5>Homepage Sections Management</h5>
                                    <p class="text-muted">Manage the visibility and order of homepage sections</p>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th width="50">Order</th>
                                                    <th>Section Name</th>
                                                    <th width="100">Status</th>
                                                    <th width="100">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="sectionsTableBody" class="sortable-sections">
                                                @foreach($sections as $section)
                                                <tr data-section-id="{{ $section->id }}" class="sortable-item">
                                                    <td class="text-center drag-handle">
                                                        <span class="badge badge-secondary">{{ $section->sort_order }}</span>
                                                        <div class="mt-1">
                                                            <i class="fas fa-grip-vertical text-muted" title="Drag to reorder"></i>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <strong>{{ $section->display_name }}</strong>
                                                        <br><small class="text-muted">{{ $section->name }}</small>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($section->is_active)
                                                            <span class="badge badge-success">Active</span>
                                                        @else
                                                            <span class="badge badge-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" class="custom-control-input section-toggle" 
                                                                   id="section_{{ $section->id }}" 
                                                                   data-section-id="{{ $section->id }}"
                                                                   {{ $section->is_active ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="section_{{ $section->id }}"></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Menu Items Tab -->
                        <div class="tab-pane fade" id="menu" role="tabpanel" aria-labelledby="menu-tab">
                            <div class="row">
                                <div class="col-12">
                                    <h5>Menu Items Management</h5>
                                    <p class="text-muted">Manage the visibility and order of navigation menu items</p>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th width="50">Order</th>
                                                    <th>Menu Name</th>
                                                    <th>URL</th>
                                                    <th>Parent Menu</th>
                                                    <th width="100">Status</th>
                                                    <th width="100">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="menuTableBody" class="sortable-menu">
                                                @foreach($menuItems as $menuItem)
                                                <tr data-menu-id="{{ $menuItem->id }}" class="sortable-item {{ $menuItem->parent_id ? 'child-menu' : 'parent-menu' }}">
                                                    <td class="text-center drag-handle">
                                                        <span class="badge badge-secondary">{{ $menuItem->sort_order }}</span>
                                                        <div class="mt-1">
                                                            <i class="fas fa-grip-vertical text-muted" title="Drag to reorder"></i>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($menuItem->parent_id)
                                                            <span class="text-muted ml-3">└─</span>
                                                        @endif
                                                        <strong>{{ $menuItem->name }}</strong>
                                                        @if($menuItem->children->count() > 0)
                                                            <span class="badge badge-info ml-2">{{ $menuItem->children->count() }} children</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <code>{{ $menuItem->url }}</code>
                                                    </td>
                                                    <td>
                                                        @if($menuItem->parent_id)
                                                            <span class="text-muted">{{ $menuItem->parent->name }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($menuItem->is_active)
                                                            <span class="badge badge-success">Active</span>
                                                        @else
                                                            <span class="badge badge-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" class="custom-control-input menu-toggle" 
                                                                   id="menu_{{ $menuItem->id }}" 
                                                                   data-menu-id="{{ $menuItem->id }}"
                                                                   {{ $menuItem->is_active ? 'checked' : '' }}>
                                                            <label class="custom-control-label" for="menu_{{ $menuItem->id }}"></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery UI for drag and drop -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize sortable for sections
    $('.sortable-sections').sortable({
        handle: '.drag-handle',
        placeholder: 'sortable-placeholder',
        helper: 'clone',
        cursor: 'move',
        tolerance: 'pointer',
        update: function(event, ui) {
            updateSectionOrder();
        }
    });
    
    // Initialize sortable for menu items
    $('.sortable-menu').sortable({
        handle: '.drag-handle',
        placeholder: 'sortable-placeholder',
        helper: 'clone',
        cursor: 'move',
        tolerance: 'pointer',
        update: function(event, ui) {
            updateMenuOrder();
        }
    });
    // Section toggle functionality
    $('.section-toggle').change(function() {
        const sectionId = $(this).data('section-id');
        const isActive = $(this).is(':checked');
        
        $.ajax({
            url: '{{ route("admin.section-menu-customize.section-status") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                section_id: sectionId,
                is_active: isActive ? 1 : 0
            },
            success: function(response) {
                if (response.success) {
                    // Update status badge
                    const row = $(`tr[data-section-id="${sectionId}"]`);
                    const statusBadge = row.find('td:nth-child(3) .badge');
                    if (isActive) {
                        statusBadge.removeClass('badge-danger').addClass('badge-success').text('Active');
                    } else {
                        statusBadge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                    }
                    
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message || 'Failed to update section status');
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred while updating section status';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
                // Revert checkbox state
                $(`input[data-section-id="${sectionId}"]`).prop('checked', !isActive);
            }
        });
    });
    
    // Menu toggle functionality
    $('.menu-toggle').change(function() {
        const menuId = $(this).data('menu-id');
        const isActive = $(this).is(':checked');
        
        $.ajax({
            url: '{{ route("admin.section-menu-customize.menu-status") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                menu_id: menuId,
                is_active: isActive ? 1 : 0
            },
            success: function(response) {
                if (response.success) {
                    // Update status badge
                    const row = $(`tr[data-menu-id="${menuId}"]`);
                    const statusBadge = row.find('td:nth-child(4) .badge');
                    if (isActive) {
                        statusBadge.removeClass('badge-danger').addClass('badge-success').text('Active');
                    } else {
                        statusBadge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                    }
                    
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message || 'Failed to update menu status');
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred while updating menu status';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
                // Revert checkbox state
                $(`input[data-menu-id="${menuId}"]`).prop('checked', !isActive);
            }
        });
    });
    

    
    function updateSectionOrder() {
        const sections = [];
        $('#sectionsTableBody tr').each(function(index) {
            const sectionId = $(this).data('section-id');
            const sortOrder = index + 1;
            
            sections.push({
                id: sectionId,
                sort_order: sortOrder
            });
            
            // Update badge
            $(this).find('.badge-secondary').text(sortOrder);
        });
        
        $.ajax({
            url: '{{ route("admin.section-menu-customize.section-order") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                sections: sections
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message || 'Failed to update section order');
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred while updating section order';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            }
        });
    }
    
    function updateMenuOrder() {
        const menuItems = [];
        $('#menuTableBody tr').each(function(index) {
            const menuId = $(this).data('menu-id');
            const sortOrder = index + 1;
            
            menuItems.push({
                id: menuId,
                sort_order: sortOrder
            });
            
            // Update badge
            $(this).find('.badge-secondary').text(sortOrder);
        });
        
        $.ajax({
            url: '{{ route("admin.section-menu-customize.menu-order") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                menu_items: menuItems
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message || 'Failed to update menu order');
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred while updating menu order';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            }
        });
    }
});

function initializeDefaultData() {
    if (confirm('This will create default sections and menu items if they don\'t exist. Continue?')) {
        $.ajax({
            url: '{{ route("admin.section-menu-customize.initialize") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    location.reload();
                } else {
                    toastr.error(response.message || 'Failed to initialize default data');
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred while initializing default data';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            }
        });
    }
}
</script>
@endpush

@push('styles')
<!-- jQuery UI CSS for drag and drop -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/ui-lightness/jquery-ui.css">
<style>
.btn-xs {
    padding: 0.125rem 0.25rem;
    font-size: 0.75rem;
    line-height: 1.2;
    border-radius: 0.15rem;
}

.btn-group-vertical .btn {
    margin-bottom: 1px;
}

.custom-control-input:checked ~ .custom-control-label::before {
    background-color: #28a745;
    border-color: #28a745;
}

.table td {
    vertical-align: middle;
}

.nav-tabs .nav-link {
    color: #495057;
}

.nav-tabs .nav-link.active {
    color: #007bff;
    font-weight: 600;
}

/* Drag and Drop Styles */
.drag-handle {
    cursor: move;
    user-select: none;
}

.drag-handle:hover {
    background-color: #f8f9fa;
}

.sortable-item {
    transition: all 0.3s ease;
}

.sortable-placeholder {
    height: 60px;
    background-color: #e9ecef;
    border: 2px dashed #6c757d;
    visibility: visible !important;
}

.sortable-placeholder td {
    border: none !important;
    background: transparent !important;
}

.ui-sortable-helper {
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    border: 1px solid #dee2e6;
}

.ui-sortable-helper td {
    background-color: #fff;
}

.sortable-sections .sortable-item:hover,
.sortable-menu .sortable-item:hover {
    background-color: #f8f9fa;
}

.fas.fa-grip-vertical {
    font-size: 14px;
    opacity: 0.6;
}

.drag-handle:hover .fas.fa-grip-vertical {
    opacity: 1;
    color: #007bff !important;
}

/* Child menu styling */
.child-menu {
    background-color: #f8f9fa;
}

.child-menu td {
    border-left: 3px solid #007bff;
    padding-left: 15px;
}

.parent-menu {
    font-weight: 600;
}

.child-menu .text-muted {
    color: #6c757d !important;
    font-size: 14px;
}
</style>
@endpush