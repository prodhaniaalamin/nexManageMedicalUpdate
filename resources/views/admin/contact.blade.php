@extends('admin.layouts.app')

@section('title', 'Contact Settings')
@section('page-title', 'Contact Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <!-- <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-envelope me-2"></i>Contact Management
                    </h5>
                </div> -->
                
                <div class="card-body">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-pills mb-4" id="contactTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="page-info-tab" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                                <i class="fas fa-info-circle me-2"></i>Page Info
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-us-tab" data-bs-toggle="pill" data-bs-target="#contact-us" type="button" role="tab">
                                <i class="fas fa-address-book me-2"></i>Contact Us
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="visitors-message-tab" data-bs-toggle="pill" data-bs-target="#visitors-message" type="button" role="tab">
                                <i class="fas fa-comments me-2"></i>Visitors Message
                                @if($unreadCount > 0)
                                    <span class="badge bg-danger ms-1">{{ $unreadCount }}</span>
                                @endif
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="contactTabsContent">
                        <!-- Page Info Tab -->
                        <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                            <form action="{{ route('admin.contact.page-info') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="header_title" class="form-label">Page Header Title</label>
                                            <input type="text" class="form-control" id="header_title" name="header_title" 
                                                   value="{{ old('header_title', $contactSettings->header_title ?? '') }}" 
                                                   placeholder="Contact Us">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="seo_title" class="form-label">SEO Meta Title</label>
                                            <input type="text" class="form-control" id="seo_title" name="seo_title" 
                                                   value="{{ old('seo_title', $contactSettings->seo_title ?? '') }}" 
                                                   placeholder="Contact Us - Your Website">
                                        </div>
                                    </div>
                                </div>
                                
                              
                                <div class="mb-3">
                                    <label for="header_description" class="form-label">Page Header Description</label>
                                    <textarea class="form-control" id="header_description" name="header_description" 
                                              rows="3" placeholder="Get in touch with us">{{ old('header_description', $contactSettings->header_description ?? '') }}</textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="seo_meta_description" class="form-label">SEO Meta Description</label>
                                    <textarea class="form-control" id="seo_meta_description" name="seo_meta_description" 
                                              rows="3" placeholder="Contact us for any inquiries...">{{ old('seo_meta_description', $contactSettings->seo_meta_description ?? '') }}</textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Page Info
                                </button>
                            </form>
                        </div>

                        <!-- Contact Us Tab -->
                        <div class="tab-pane fade" id="contact-us" role="tabpanel">
                            <form action="{{ route('admin.contact.contact-us') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="4" placeholder="We'd love to hear from you...">{{ old('description', $contactSettings->description ?? '') }}</textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" 
                                                   value="{{ old('email', $contactSettings->email ?? '') }}" 
                                                   placeholder="contact@example.com">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input type="text" class="form-control" id="phone" name="phone" 
                                                   value="{{ old('phone', $contactSettings->phone ?? '') }}" 
                                                   placeholder="+1 234 567 8900">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="working_hour" class="form-label">Working Hours</label>
                                            <input type="text" class="form-control" id="working_hour" name="working_hour" 
                                                   value="{{ old('working_hour', $contactSettings->working_hour ?? '') }}" 
                                                   placeholder="Mon - Fri: 9:00 AM - 6:00 PM">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="location" class="form-label">Location</label>
                                            <input type="text" class="form-control" id="location" name="location" 
                                                   value="{{ old('location', $contactSettings->location ?? '') }}" 
                                                   placeholder="123 Main St, City, Country">
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Contact Info
                                </button>
                            </form>
                        </div>

                        <!-- Visitors Message Tab -->
                        <div class="tab-pane fade" id="visitors-message" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Contact Messages</h6>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-primary" onclick="filterMessages('all')">
                                        All ({{ $totalMessages }})
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning" onclick="filterMessages('unread')">
                                        Unread ({{ $unreadCount }})
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" onclick="filterMessages('read')">
                                        Read ({{ $readCount }})
                                    </button>
                                </div>
                            </div>
                            
                            @if($messages->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Message</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="messagesTable">
                                            @foreach($messages as $message)
                                                <tr class="message-row {{ $message->is_read ? 'read' : 'unread' }}" 
                                                    data-status="{{ $message->is_read ? 'read' : 'unread' }}">
                                                    <td>
                                                        <strong>{{ $message->name }}</strong>
                                                        @if(!$message->is_read)
                                                            <span class="badge bg-primary ms-1">New</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $message->email }}</td>
                                                    <td>{{ $message->phone ?? 'N/A' }}</td>
                                                    <td>
                                                        <div class="message-preview">
                                                            {{ Str::limit($message->message, 50) }}
                                                        </div>
                                                    </td>
                                                    <td>{{ $message->created_at->format('M d, Y H:i') }}</td>
                                                    <td>
                                                        @if($message->is_read)
                                                            <span class="badge bg-success">Read</span>
                                                        @else
                                                            <span class="badge bg-warning">Unread</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-primary" 
                                                                    onclick="viewMessage({{ $message->id }})" 
                                                                    title="View Message">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            @if(!$message->is_read)
                                                                <button class="btn btn-outline-success" 
                                                                        onclick="markAsRead({{ $message->id }})" 
                                                                        title="Mark as Read">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            @else
                                                                <button class="btn btn-outline-warning" 
                                                                        onclick="markAsUnread({{ $message->id }})" 
                                                                        title="Mark as Unread">
                                                                    <i class="fas fa-undo"></i>
                                                                </button>
                                                            @endif
                                                            <button class="btn btn-outline-danger" 
                                                                    onclick="deleteMessage({{ $message->id }})" 
                                                                    title="Delete Message">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Pagination -->
                                <div class="d-flex justify-content-center">
                                    {{ $messages->links() }}
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No messages yet</h5>
                                    <p class="text-muted">Contact messages will appear here when visitors submit the contact form.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Message View Modal -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Message Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="messageContent">
                <!-- Message content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Filter messages
    function filterMessages(status) {
        const rows = document.querySelectorAll('.message-row');
        
        rows.forEach(row => {
            if (status === 'all') {
                row.style.display = '';
            } else {
                const rowStatus = row.getAttribute('data-status');
                row.style.display = rowStatus === status ? '' : 'none';
            }
        });
        
        // Update button states
        document.querySelectorAll('.btn-outline-primary, .btn-outline-warning, .btn-outline-success').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');
    }

    // View message
    function viewMessage(messageId) {
        fetch(`/admin/contact/message/${messageId}/view`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('messageContent').innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Name:</strong> ${data.message.name}
                            </div>
                            <div class="col-md-6">
                                <strong>Email:</strong> ${data.message.email}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <strong>Phone:</strong> ${data.message.phone || 'N/A'}
                            </div>
                            <div class="col-md-6">
                                <strong>Date:</strong> ${new Date(data.message.created_at).toLocaleString()}
                            </div>
                        </div>
                        <div class="mt-3">
                            <strong>Message:</strong>
                            <div class="border p-3 mt-2 bg-light rounded">
                                ${data.message.message}
                            </div>
                        </div>
                    `;
                    
                    const modal = new bootstrap.Modal(document.getElementById('messageModal'));
                    modal.show();
                    
                    // Refresh page to update read status
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading message');
            });
    }

    // Mark as read
    function markAsRead(messageId) {
        fetch(`/admin/contact/message/${messageId}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating message status');
        });
    }

    // Mark as unread
    function markAsUnread(messageId) {
        fetch(`/admin/contact/message/${messageId}/unread`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating message status');
        });
    }

    // Delete message
    function deleteMessage(messageId) {
        if (confirm('Are you sure you want to delete this message?')) {
            fetch(`/admin/contact/message/${messageId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting message');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting message');
            });
        }
    }
</script>
@endpush