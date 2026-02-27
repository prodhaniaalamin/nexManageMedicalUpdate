@extends('admin.layouts.app')

@section('title', 'Doctors Settings')
@section('page-title', 'Doctors Management')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="settings-nav">
        <div class="nav nav-pills mb-4" role="tablist">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Doctors Page Info
            </button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#departments" type="button" role="tab">
                <i class="fas fa-sitemap me-2"></i>Departments
            </button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#create-doctor" type="button" role="tab">
                <i class="fas fa-user-md me-2"></i>Create Doctors
            </button>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4"><i class="fas fa-info-circle me-2 text-primary"></i>Doctors Page Information</h5>
                        <form action="{{ route('admin.doctors.page-info') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Header</label>
                                        <input type="text" class="form-control" name="page_header" value="{{ $page['page_header'] ?? '' }}" placeholder="Enter page header">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" value="{{ $page['seo_title'] ?? '' }}" placeholder="Enter SEO title">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Page Description</label>
                                        <textarea class="form-control" name="page_description" rows="3" placeholder="Enter page description">{{ $page['page_description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Section Heading</label>
                                        <input type="text" class="form-control" name="section_heading" value="{{ $page['section_heading'] ?? '' }}" placeholder="Enter section heading (H2)">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Section Title</label>
                                        <input type="text" class="form-control" name="section_title" value="{{ $page['section_title'] ?? '' }}" placeholder="Enter section title/subtitle">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Meta Description</label>
                                        <textarea class="form-control" name="seo_meta_description" rows="3" placeholder="Enter SEO meta description">{{ $page['seo_meta_description'] ?? '' }}</textarea>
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

            <div class="tab-pane fade" id="departments" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4"><i class="fas fa-sitemap me-2 text-primary"></i>Departments</h5>
                        <form action="{{ route('admin.doctors.department.store') }}" method="POST" class="mb-4">
                            @csrf
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <input type="text" class="form-control" name="name" placeholder="Enter department name" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary d-block w-100">
                                            <i class="fas fa-plus me-2"></i>Add Department
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div class="row">
                            @if(isset($departments) && count($departments) > 0)
                                @foreach($departments as $dept)
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="card-title mb-0">{{ $dept['name'] }}</h6>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="#" onclick="openEditDept('{{ $dept['id'] }}', '{{ $dept['name'] }}', '{{ $dept['is_active'] ? 1 : 0 }}')">Edit</a>
                                                            </li>
                                                            <li>
                                                                <form action="{{ route('admin.doctors.department.delete', $dept['id']) }}" method="POST" onsubmit="return confirm('Delete this department?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="dropdown-item">Delete</button>
                                                                </form>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <small class="text-muted">Status: {{ $dept['is_active'] ? 'Active' : 'Inactive' }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <div class="text-center py-4">
                                        <i class="fas fa-sitemap fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No departments found. Create one above.</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="create-doctor" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4"><i class="fas fa-user-md me-2 text-primary"></i>Create Doctor</h5>
                        <form action="{{ route('admin.doctors.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department</label>
                                        <select class="form-control" name="department_id" required>
                                            <option value="">Select Department</option>
                                            @if(isset($departments) && count($departments) > 0)
                                                @foreach($departments as $dept)
                                                    <option value="{{ $dept['id'] }}">{{ $dept['name'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Doctor Photo</label>
                                        <input type="file" class="form-control" name="photo" accept="image/*">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name" placeholder="Enter name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Designation</label>
                                        <input type="text" class="form-control" name="designation" placeholder="Enter designation" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="3" placeholder="Enter description"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Duty Time</label>
                                        <input type="text" class="form-control" name="duty_time" placeholder="e.g., Sun-Thu, 10:00AM - 4:00PM">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Facebook URL</label>
                                        <input type="url" class="form-control" name="social[facebook]" placeholder="https://facebook.com/...">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Twitter URL</label>
                                        <input type="url" class="form-control" name="social[twitter]" placeholder="https://twitter.com/...">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">LinkedIn URL</label>
                                        <input type="url" class="form-control" name="social[linkedin]" placeholder="https://linkedin.com/in/...">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Doctor
                            </button>
                        </form>
                        
                        <hr class="my-4">
                        <h5 class="card-title mb-3"><i class="fas fa-list me-2 text-primary"></i>Doctors List</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th width="60">Photo</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Department</th>
                                        <th width="100">Status</th>
                                        <th width="200">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($doctors as $doc)
                                    <tr>
                                        <td class="text-center">
                                            <img src="{{ $doc->photo_url }}" alt="{{ $doc->name }}" style="height:48px;width:48px;object-fit:cover;border-radius:6px;">
                                        </td>
                                        <td><strong>{{ $doc->name }}</strong><br><small class="text-muted">{{ $doc->duty_time }}</small></td>
                                        <td>{{ $doc->designation }}</td>
                                        <td>{{ $doc->department->name ?? 'General' }}</td>
                                        <td class="text-center">
                                            @if($doc->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('admin.doctors.edit', $doc->id) }}" class="btn btn-sm btn-outline-secondary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.doctors.toggle-status', $doc->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="is_active" value="{{ $doc->is_active ? 0 : 1 }}">
                                                    @if($doc->is_active)
                                                        <button type="submit" class="btn btn-sm btn-outline-warning"><i class="fas fa-ban"></i> Inactive</button>
                                                    @else
                                                        <button type="submit" class="btn btn-sm btn-outline-success"><i class="fas fa-check"></i> Active</button>
                                                    @endif
                                                </form>
                                                <form action="{{ route('admin.doctors.delete', $doc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this doctor?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No doctors found. Create one using the form above.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editDeptModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Department</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="editDeptForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Department Name</label>
                <input type="text" class="form-control" name="name" id="editDeptName" required>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="editDeptActive" name="is_active">
                <label class="form-check-label" for="editDeptActive">Active</label>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="document.getElementById('editDeptForm').submit()">Save changes</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
function openEditDept(id, name, isActive) {
    document.getElementById('editDeptName').value = name;
    document.getElementById('editDeptActive').checked = isActive == 1;
    var form = document.getElementById('editDeptForm');
    form.action = "{{ url('admin/doctors/department') }}/" + id;
    var modal = new bootstrap.Modal(document.getElementById('editDeptModal'));
    modal.show();
}
</script>
@endpush
@endsection
