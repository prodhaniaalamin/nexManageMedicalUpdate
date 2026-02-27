@extends('admin.layouts.app')

@section('title', 'Announcement Popup')
@section('page-title', 'Announcement Popup')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Error Messages -->
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Add/Edit Form -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-plus-circle me-2"></i>
                                        {{ isset($editPopup) ? 'Edit Announcement Popup' : 'Add New Announcement Popup' }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ isset($editPopup) ? route('admin.announcement-popup.update', $editPopup->id) : route('admin.announcement-popup.store') }}" 
                                          method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @if(isset($editPopup))
                                            @method('PUT')
                                        @endif

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="image" class="form-label">Background Image</label>
                                                    <input type="file" class="form-control" id="image" name="image" 
                                                           accept="image/*" {{ !isset($editPopup) ? 'required' : '' }}>
                                                    @if(isset($editPopup) && $editPopup->image)
                                                        <div class="mt-2">
                                                            <img src="{{ asset('storage/' . $editPopup->image) }}" 
                                                                 alt="Current Image" class="img-thumbnail" style="max-width: 150px;">
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="h1title" class="form-label">Main Title (H1)</label>
                                                    <input type="text" class="form-control" id="h1title" name="h1title" 
                                                           value="{{ old('h1title', $editPopup->h1title ?? '') }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="ptitle" class="form-label">Subtitle/Description</label>
                                                    <textarea class="form-control" id="ptitle" name="ptitle" rows="3" required>{{ old('ptitle', $editPopup->ptitle ?? '') }}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="btntext" class="form-label">Button Text</label>
                                                    <input type="text" class="form-control" id="btntext" name="btntext" 
                                                           value="{{ old('btntext', $editPopup->btntext ?? '') }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                                               {{ old('is_active', $editPopup->is_active ?? false) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="is_active">
                                                            Active Status
                                                        </label>
                                                    </div>
                                                    <small class="text-muted">Only one popup can be active at a time</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-2"></i>
                                                {{ isset($editPopup) ? 'Update Popup' : 'Create Popup' }}
                                            </button>
                                            @if(isset($editPopup))
                                                <a href="{{ route('admin.announcement-popup.index') }}" class="btn btn-secondary">
                                                    <i class="fas fa-times me-2"></i>Cancel
                                                </a>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Card -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-eye me-2"></i>Preview
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if(isset($editPopup) && $editPopup->image)
                                        <div class="popup-preview" style="
                                            background-image: url('{{ asset('storage/' . $editPopup->image) }}');
                                            background-size: cover;
                                            background-position: center;
                                            height: 200px;
                                            border-radius: 8px;
                                            position: relative;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            color: white;
                                            text-align: center;
                                        ">
                                            <div style="background: rgba(0,0,0,0.5); padding: 20px; border-radius: 8px;">
                                                <h5>{{ $editPopup->h1title }}</h5>
                                                <p class="mb-2">{{ $editPopup->ptitle }}</p>
                                                <button class="btn btn-primary btn-sm">{{ $editPopup->btntext }}</button>
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center text-muted">
                                            <i class="fas fa-image fa-3x mb-3"></i>
                                            <p>Upload an image to see preview</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Popups List -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>Existing Announcement Popups
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($popups->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Image</th>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>Button Text</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($popups as $popup)
                                                <tr>
                                                    <td>
                                                        @if($popup->image)
                                                            <img src="{{ asset('storage/' . $popup->image) }}" 
                                                                 alt="Popup Image" class="img-thumbnail" style="width: 60px; height: 40px; object-fit: cover;">
                                                        @else
                                                            <span class="text-muted">No Image</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ Str::limit($popup->h1title, 30) }}</td>
                                                    <td>{{ Str::limit($popup->ptitle, 40) }}</td>
                                                    <td>{{ $popup->btntext }}</td>
                                                    <td>
                                                        @if($popup->is_active)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('admin.announcement-popup.index', ['edit' => $popup->id]) }}" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <form action="{{ route('admin.announcement-popup.destroy', $popup->id) }}" 
                                                                  method="POST" class="d-inline" 
                                                                  onsubmit="return confirm('Are you sure you want to delete this popup?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                @if($popups->hasPages())
                                    <div class="d-flex justify-content-center mt-3">
                                        {{ $popups->links() }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No Announcement Popups Found</h5>
                                    <p class="text-muted">Create your first announcement popup using the form above.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Image preview functionality
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add image preview logic here if needed
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection