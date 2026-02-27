@extends('admin.layouts.app')

@section('title', 'Services Settings')
@section('page-title', 'Services Management')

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
        <div class="nav nav-pills mb-4" id="services-tabs" role="tablist">
            <button class="nav-link active" id="page-info-tab" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Service Page Info
            </button>
            <button class="nav-link" id="services-tab" data-bs-toggle="pill" data-bs-target="#services" type="button" role="tab">
                <i class="fas fa-cogs me-2"></i>Services
            </button>
            <button class="nav-link" id="process-tab" data-bs-toggle="pill" data-bs-target="#process" type="button" role="tab">
                <i class="fas fa-tasks me-2"></i>Our Process
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="services-content">
            <!-- Service Page Info Tab -->
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Service Page Information
                        </h5>

                        <form action="{{ route('admin.services.page-info') }}" method="POST" id="page-info-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Header</label>
                                        <input type="text" class="form-control" name="page_header" 
                                               value="{{ $services['page_header'] ?? '' }}" 
                                               placeholder="Enter page header">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" 
                                               value="{{ $services['seo_title'] ?? '' }}" 
                                               placeholder="Enter SEO title">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Page Description</label>
                                <textarea class="form-control" name="page_description" rows="4" 
                                          placeholder="Enter page description">{{ $services['page_description'] ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">SEO Meta Description</label>
                                <textarea class="form-control" name="seo_meta_description" rows="3" 
                                          placeholder="Enter SEO meta description">{{ $services['seo_meta_description'] ?? '' }}</textarea>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Page Info
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Services Tab -->
            <div class="tab-pane fade" id="services" role="tabpanel">
                <!-- Services Section Settings -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-cogs me-2 text-primary"></i>Services Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.services.services-section') }}" method="POST" id="services-section-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="services_heading" 
                                               value="{{ $services['services_heading'] ?? '' }}" 
                                               placeholder="Enter section heading">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Head Title</label>
                                        <input type="text" class="form-control" name="services_head_title" 
                                               value="{{ $services['services_head_title'] ?? '' }}" 
                                               placeholder="Enter head title">
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Section Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Services List -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-cogs me-2 text-primary"></i>Services
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                                <i class="fas fa-plus me-2"></i>Add New Service
                            </button>
                        </div>

                        <!-- Services List -->
                        <div class="row" id="services-list">
                            @if($services['services_data'] ?? false)
                                @foreach($services['services_data'] as $service)
                                    <div class="col-md-4 mb-3" data-service-id="{{ $service['id'] }}">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <i class="{{ $service['icon'] ?? 'fas fa-cog' }} fa-2x text-primary"></i>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-service" href="#" data-service='@json($service)'>Edit</a></li>
                                                            <li><a class="dropdown-item text-danger" href="{{ route('admin.services.services.delete', ['id' => $service['id']]) }}" onclick="return confirm('Are you sure you want to delete this service?')">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $service['title'] ?? '' }}</h6>
                                                <p class="card-text small">{{ $service['description'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Our Process Tab -->
            <div class="tab-pane fade" id="process" role="tabpanel">
                <!-- Process Section Settings -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-tasks me-2 text-primary"></i>Process Section Settings
                        </h5>
                        
                        <form action="{{ route('admin.services.process-section') }}" method="POST" id="process-section-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="process_heading" 
                                               value="{{ $services['process_heading'] ?? '' }}" 
                                               placeholder="Enter section heading">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Head Title</label>
                                        <input type="text" class="form-control" name="process_head_title" 
                                               value="{{ $services['process_head_title'] ?? '' }}" 
                                               placeholder="Enter head title">
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Section Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Process List -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-tasks me-2 text-primary"></i>Our Process
                            </h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProcessModal">
                                <i class="fas fa-plus me-2"></i>Add Our Process
                            </button>
                        </div>

                        <!-- Process List -->
                        <div class="row" id="process-list">
                            @if($services['process_data'] ?? false)
                                @foreach($services['process_data'] as $process)
                                    <div class="col-md-4 mb-3" data-process-id="{{ $process['id'] }}">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <i class="{{ $process['icon'] ?? 'fas fa-tasks' }} fa-2x text-primary"></i>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item edit-process" href="#" data-process='@json($process)'>Edit</a></li>
                                                            <li><a class="dropdown-item text-danger" href="{{ route('admin.services.process.delete', ['id' => $process['id']]) }}" onclick="return confirm('Are you sure you want to delete this process?')">Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <h6 class="card-title">{{ $process['title'] ?? '' }}</h6>
                                                <p class="card-text small">{{ $process['description'] ?? '' }}</p>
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

<!-- Add Service Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.services.services.store') }}" method="POST" id="add-service-form">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Icon (FontAwesome Class)</label>
                        <input type="text" class="form-control" name="icon" placeholder="e.g., fas fa-cog" required>
                        <small class="text-muted">Enter FontAwesome icon class (e.g., fas fa-cog, fas fa-laptop-code)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter service title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" placeholder="Enter service description" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Service Modal -->
<div class="modal fade" id="editServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" id="edit-service-form">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Icon (FontAwesome Class)</label>
                        <input type="text" class="form-control" name="icon" id="edit-service-icon" placeholder="e.g., fas fa-cog" required>
                        <small class="text-muted">Enter FontAwesome icon class (e.g., fas fa-cog, fas fa-laptop-code)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" id="edit-service-title" placeholder="Enter service title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="edit-service-description" rows="4" placeholder="Enter service description" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Process Modal -->
<div class="modal fade" id="addProcessModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Our Process</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.services.process.store') }}" method="POST" id="add-process-form">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Icon (FontAwesome Class)</label>
                        <input type="text" class="form-control" name="icon" placeholder="e.g., fas fa-tasks" required>
                        <small class="text-muted">Enter FontAwesome icon class (e.g., fas fa-tasks, fas fa-chart-line)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter process title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" placeholder="Enter process description" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Process</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Process Modal -->
<div class="modal fade" id="editProcessModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Process</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" id="edit-process-form">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Icon (FontAwesome Class)</label>
                        <input type="text" class="form-control" name="icon" id="edit-process-icon" placeholder="e.g., fas fa-tasks" required>
                        <small class="text-muted">Enter FontAwesome icon class (e.g., fas fa-tasks, fas fa-chart-line)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" id="edit-process-title" placeholder="Enter process title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="edit-process-description" rows="4" placeholder="Enter process description" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Process</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // All forms use normal submission with Laravel session messages
    // No AJAX needed

    // Add Service Form - uses normal form submission
    // No AJAX needed

    // Edit Service
    $(document).on('click', '.edit-service', function(e) {
        e.preventDefault();
        const service = $(this).data('service');
        
        if (!service || !service.id) {
            alert('Error: Service data not found');
            return;
        }
        
        // Set form action URL
        const actionUrl = '{{ route("admin.services.services.update", ":id") }}'.replace(':id', service.id);
        $('#edit-service-form').attr('action', actionUrl);
        
        // Fill form fields
        $('#edit-service-icon').val(service.icon);
        $('#edit-service-title').val(service.title);
        $('#edit-service-description').val(service.description);
        
        $('#editServiceModal').modal('show');
    });

    // Update Service Form - uses normal form submission
    // No AJAX needed

    // Delete operations use normal links with confirmation
    // No AJAX needed

    // Add Process Form - uses normal form submission
    // No AJAX needed

    // Edit Process
    $(document).on('click', '.edit-process', function(e) {
        e.preventDefault();
        const process = $(this).data('process');
        
        if (!process || !process.id) {
            alert('Error: Process data not found');
            return;
        }
        
        // Set form action URL
        const actionUrl = '{{ route("admin.services.process.update", ":id") }}'.replace(':id', process.id);
        $('#edit-process-form').attr('action', actionUrl);
        
        // Fill form fields
        $('#edit-process-icon').val(process.icon);
        $('#edit-process-title').val(process.title);
        $('#edit-process-description').val(process.description);
        
        $('#editProcessModal').modal('show');
    });

    // Update Process Form - uses normal form submission
    // No AJAX needed
});
</script>
@endpush