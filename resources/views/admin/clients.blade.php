@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Clients Management</h3>
                </div>
                <div class="card-body">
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

                    <!-- Section Title Form -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Section Title</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $currentTitle = $clients->first() ? $clients->first()->title : 'Our Clients';
                                    @endphp
                                    <form action="{{ route('admin.clients.title.update') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Section Title</label>
                                            <input type="text" class="form-control" id="title" name="title" value="{{ $currentTitle }}" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Update Title</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Current Title Preview -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Current Title Preview</h5>
                                </div>
                                <div class="card-body text-center">
                                    <h2>{{ $currentTitle }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add Client Image Form -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Add Client Image</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.clients.image.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="image" class="form-label">Client Image</label>
                                            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                                        </div>
                                        <button type="submit" class="btn btn-success">Add Image</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Image Upload Preview -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Image Preview</h5>
                                </div>
                                <div class="card-body text-center">
                                    <p class="text-muted">Select an image to see preview</p>
                                    <img id="imagePreview" src="#" alt="Preview" style="max-width: 200px; height: auto; display: none;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Clients List -->
                    <div class="card">
                        <div class="card-header">
                            <h5>All Client Images</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $clientImages = $clients->filter(function($client) {
                                    return $client->image !== null;
                                });
                            @endphp
                            
                            @if($clientImages->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Image</th>
                                                <th>Created At</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($clientImages as $client)
                                                <tr>
                                                    <td>{{ $client->id }}</td>
                                                    <td>
                                                        <img src="{{ asset('storage/' . $client->image) }}" alt="Client Image" style="width: 80px; height: 80px; object-fit: cover;">
                                                    </td>
                                                    <td>{{ $client->created_at->format('M d, Y') }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $client->id }}">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this image?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                
                                                <!-- Edit Modal -->
                                                <div class="modal fade" id="editModal{{ $client->id }}" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Client Image</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form action="{{ route('admin.clients.update', $client) }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Current Image</label>
                                                                        <div>
                                                                            <img src="{{ asset('storage/' . $client->image) }}" alt="Current Image" style="max-width: 200px; height: auto;">
                                                                        </div>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="image{{ $client->id }}" class="form-label">New Image</label>
                                                                        <input type="file" class="form-control" id="image{{ $client->id }}" name="image" accept="image/*" required>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-primary">Update Image</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <p class="text-muted">No client images found. Add your first client image above.</p>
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
            const preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endsection