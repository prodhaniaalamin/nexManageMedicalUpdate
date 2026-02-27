@extends('admin.layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary">
                    <h4 class="mb-0">
                        <i class="fas fa-users me-2"></i>
                        User Management
                    </h4>
                </div>
                <div class="card-body p-0">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs nav-fill" id="userManagementTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="create-user-tab" data-bs-toggle="tab" data-bs-target="#create-user" type="button" role="tab" aria-controls="create-user" aria-selected="true">
                                <i class="fas fa-user-plus me-2"></i>
                                Create User
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="create-role-tab" data-bs-toggle="tab" data-bs-target="#create-role" type="button" role="tab" aria-controls="create-role" aria-selected="false">
                                <i class="fas fa-user-tag me-2"></i>
                                Create Role
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="userManagementTabsContent">
                        <!-- Create User Tab -->
                        <div class="tab-pane fade show active" id="create-user" role="tabpanel" aria-labelledby="create-user-tab">
                            <div class="p-4">
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-light">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-user-plus me-2 text-primary"></i>
                                                    Create New User
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                @if(session('success'))
                                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                        <i class="fas fa-check-circle me-2"></i>
                                                        {{ session('success') }}
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                                    </div>
                                                @endif

                                                @if($errors->any())
                                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                        <ul class="mb-0">
                                                            @foreach($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                                    </div>
                                                @endif

                                                <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="name" class="form-label">
                                                                <i class="fas fa-user me-1"></i>
                                                                Full Name <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="text" 
                                                                   class="form-control @error('name') is-invalid @enderror" 
                                                                   id="name" 
                                                                   name="name" 
                                                                   value="{{ old('name') }}" 
                                                                   placeholder="Enter full name"
                                                                   required>
                                                            @error('name')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="email" class="form-label">
                                                                <i class="fas fa-envelope me-1"></i>
                                                                Email Address <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="email" 
                                                                   class="form-control @error('email') is-invalid @enderror" 
                                                                   id="email" 
                                                                   name="email" 
                                                                   value="{{ old('email') }}" 
                                                                   placeholder="Enter email address"
                                                                   required>
                                                            @error('email')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="password" class="form-label">
                                                                <i class="fas fa-lock me-1"></i>
                                                                Password <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="password" 
                                                                   class="form-control @error('password') is-invalid @enderror" 
                                                                   id="password" 
                                                                   name="password" 
                                                                   placeholder="Enter password"
                                                                   required>
                                                            @error('password')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="password_confirmation" class="form-label">
                                                                <i class="fas fa-lock me-1"></i>
                                                                Confirm Password <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="password" 
                                                                   class="form-control" 
                                                                   id="password_confirmation" 
                                                                   name="password_confirmation" 
                                                                   placeholder="Confirm password"
                                                                   required>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="profile_image" class="form-label">
                                                            <i class="fas fa-image me-1"></i>
                                                            Profile Image
                                                        </label>
                                                        <input type="file" 
                                                               class="form-control @error('profile_image') is-invalid @enderror" 
                                                               id="profile_image" 
                                                               name="profile_image" 
                                                               accept="image/*">
                                                        <div class="form-text">
                                                            <i class="fas fa-info-circle me-1"></i>
                                                            Supported formats: JPG, PNG, GIF. Max size: 2MB
                                                        </div>
                                                        @error('profile_image')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    @if(isset($roles))
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="role_id" class="form-label">
                                                                <i class="fas fa-user-tag me-1"></i>
                                                                Role
                                                            </label>
                                                            <select class="form-control" id="role_id" name="role_id">
                                                                <option value="">Select a role</option>
                                                                @foreach($roles as $role)
                                                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @endif

                                                    @if(isset($permissions) && is_array($permissions))
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            <i class="fas fa-key me-1"></i>
                                                            Permissions
                                                        </label>
                                                        <div class="row">
                                                            @foreach($permissions as $key => $label)
                                                                <div class="col-md-4 mb-2">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" name="permissions[]" id="perm-{{ $key }}" value="{{ $key }}">
                                                                        <label class="form-check-label" for="perm-{{ $key }}">
                                                                            {{ $label }}
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    @endif

                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <button type="reset" class="btn btn-outline-secondary me-md-2">
                                                            <i class="fas fa-undo me-1"></i>
                                                            Reset
                                                        </button>
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fas fa-user-plus me-1"></i>
                                                            Create User
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        
                                        <!-- Users List -->
                                        <div class="card border-0 shadow-sm mt-4">
                                            <div class="card-header bg-light">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-users me-2 text-info"></i>
                                                    All Users
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                @if(isset($users) && $users->count() > 0)
                                                    <div class="table-responsive">
                                                        <table class="table table-hover">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Profile</th>
                                                                    <th>Name</th>
                                                                    <th>Email</th>
                                                                    <th>Created</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($users as $index => $user)
                                                                    <tr>
                                                                        <td>{{ $index + 1 }}</td>
                                                                        <td>
                                                                            @if($user->profile_image)
                                                                                <img src="{{ Storage::url($user->profile_image) }}" 
                                                                                     alt="{{ $user->name }}" 
                                                                                     class="rounded-circle" 
                                                                                     width="40" height="40">
                                                                            @else
                                                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                                                     style="width: 40px; height: 40px; font-size: 16px;">
                                                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                                                </div>
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            <strong>{{ $user->name }}</strong>
                                                                        </td>
                                                                        <td>{{ $user->email }}</td>
                                                                        <td>
                                                                            <small class="text-muted">
                                                                                {{ $user->created_at->format('M d, Y') }}
                                                                            </small>
                                                                        </td>
                                                                        <td>
                                                                            @php $canManage = auth()->check() && (auth()->user()->isAdmin() || auth()->user()->hasPermission('users.manage')); @endphp
                                                                            <div class="btn-group btn-group-sm" role="group">
                                                                                <div class="form-check form-switch" @if(!$canManage) style="opacity:0.5; pointer-events:none;" @endif>
                                                                                    <input class="form-check-input toggle-status-switch" 
                                                                                           type="checkbox" 
                                                                                           id="user-toggle-{{ $user->id }}"
                                                                                           {{ $user->status ? 'checked' : '' }}
                                                                                           data-user-id="{{ $user->id }}"
                                                                                           title="{{ $user->status ? 'Active - Click to Deactivate' : 'Inactive - Click to Activate' }}">
                                                                                    <label class="form-check-label" for="user-toggle-{{ $user->id }}">
                                                                                        <strong>{{ $user->status ? 'Active' : 'Inactive' }}&nbsp;&nbsp;</strong>
                                                                                    </label>
                                                                                </div>
                                                                                @if($canManage)
                                                                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary" title="Edit User">
                                                                                    <i class="fas fa-edit"></i>
                                                                                </a>
                                                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                                                                    @csrf
                                                                                    @method('DELETE')
                                                                                    <button type="submit" class="btn btn-outline-danger" title="Delete User">
                                                                                        <i class="fas fa-trash"></i>
                                                                                    </button>
                                                                                </form>
                                                                                @endif
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @else
                                                    <div class="text-center py-4">
                                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                        <h5 class="text-muted">No users found</h5>
                                                        <p class="text-muted">Create your first user using the form above.</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Create Role Tab -->
                        <div class="tab-pane fade" id="create-role" role="tabpanel" aria-labelledby="create-role-tab">
                            <div class="p-4">
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-light">
                                                <h5 class="mb-0">
                                                    <i class="fas fa-user-tag me-2 text-success"></i>
                                                    Create New Role
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                <form action="{{ route('admin.roles.store') }}" method="POST">
                                                    @csrf
                                                    
                                                    <div class="mb-3">
                                                        <label for="role_name" class="form-label">
                                                            <i class="fas fa-tag me-1"></i>
                                                            Role Name <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" 
                                                               class="form-control @error('role_name') is-invalid @enderror" 
                                                               id="role_name" 
                                                               name="role_name" 
                                                               value="{{ old('role_name') }}" 
                                                               placeholder="Enter role name (e.g., Admin, Editor, User)"
                                                               required>
                                                        @error('role_name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="role_description" class="form-label">
                                                            <i class="fas fa-align-left me-1"></i>
                                                            Role Description
                                                        </label>
                                                        <textarea class="form-control @error('role_description') is-invalid @enderror" 
                                                                  id="role_description" 
                                                                  name="role_description" 
                                                                  rows="3" 
                                                                  placeholder="Enter role description">{{ old('role_description') }}</textarea>
                                                        @error('role_description')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <button type="reset" class="btn btn-outline-secondary me-md-2">
                                                            <i class="fas fa-undo me-1"></i>
                                                            Reset
                                                        </button>
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="fas fa-user-tag me-1"></i>
                                                            Create Role
                                                        </button>
                                                    </div>
                                                </form>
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
    </div>
</div>

<style>
.nav-tabs .nav-link {
    border: none;
    /* border-bottom: 3px solid transparent; */
    color: #6c757d;
    font-weight: 500;
    padding: 1rem 1.5rem;
    transition: all 0.3s ease;
}

.nav-tabs .nav-link:hover {
    border-color: transparent;
    color: #495057;
    background-color: #f8f9fa;
}

.nav-tabs .nav-link.active {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    /* border-bottom: 3px solid #5a67d8; */
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.btn {
    border-radius: 8px;
    font-weight: 500;
    padding: 0.5rem 1.5rem;
}

.alert {
    border-radius: 10px;
    border: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configure toastr
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
    
    // Toggle user status
    document.querySelectorAll('.toggle-status-switch').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const userId = this.dataset.userId;
            const isActive = this.checked;
            const label = this.nextElementSibling.querySelector('strong');
            
            // Disable toggle during request
            this.disabled = true;
            
            fetch(`/admin/users/${userId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status: isActive })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update label text based on new status
                    label.textContent = data.status ? 'Active' : 'Inactive';
                    this.title = data.status ? 'Active - Click to Deactivate' : 'Inactive - Click to Activate';
                    
                    // Show success message
                    toastr.success(data.message || 'Status updated successfully');
                } else {
                    // Revert toggle state on error
                    this.checked = !isActive;
                    toastr.error('Failed to update user status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Revert toggle state on error
                this.checked = !isActive;
                toastr.error('An error occurred while updating user status');
            })
            .finally(() => {
                // Re-enable toggle
                this.disabled = false;
            });
        });
    });
    
    function showMessage(message, type) {
        if (type === 'success') {
            toastr.success(message);
        } else {
            toastr.error(message);
        }
    }
});
</script>
@endsection
