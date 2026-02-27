@extends('admin.layouts.app')

@section('title', 'Quote Requests')
@section('page-title', 'Quote Requests')

@section('content')
<div class="container-fluid">
    <!-- Quote List Section -->
    <div id="quote-list-section">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">
                        <i class="fas fa-quote-left me-2"></i>
                        Quote Requests
                    </h4>
                    <div class="d-flex gap-2">
                        <select id="statusFilter" class="form-select" style="width: auto;">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="reviewed" {{ request('status') == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        <button class="btn btn-primary" onclick="refreshQuotes()">
                            <i class="fas fa-sync-alt me-1"></i>
                            Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="stats-card">
                    <div class="card-body">
                        @if($quotes->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Message</th>
                                            <th>File</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($quotes as $quote)
                                            <tr>
                                                <td><strong>#{{ $quote->id }}</strong></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                            <i class="fas fa-user text-white"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold">{{ $quote->name }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="mailto:{{ $quote->email }}" class="text-decoration-none">
                                                        {{ $quote->email }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <div class="message-preview">
                                                        {{ Str::limit($quote->message, 50) }}
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($quote->file_path)
                                                        <div class="d-flex align-items-center">
                                                            @if(Str::endsWith($quote->file_path, '.pdf'))
                                                                <i class="fas fa-file-pdf text-danger me-1"></i>
                                                            @else
                                                                <i class="fas fa-file-alt text-primary me-1"></i>
                                                            @endif
                                                            <small>{{ strtoupper(pathinfo($quote->file_path, PATHINFO_EXTENSION)) }}</small>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No file</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ $quote->status === 'pending' ? 'warning' : ($quote->status === 'reviewed' ? 'info' : 'success') }}">
                                                        {{ ucfirst($quote->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ $quote->created_at->format('M d, Y') }}<br>
                                                        {{ $quote->created_at->format('h:i A') }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                                onclick="viewQuote({{ $quote->id }})" 
                                                                title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-warning" 
                                                                onclick="editQuote({{ $quote->id }})" 
                                                                title="Edit Status">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        @if($quote->file_path)
                                                            <a href="{{ route('admin.quotes.download', $quote) }}" 
                                                               class="btn btn-sm btn-outline-info" 
                                                               title="Download File">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        @endif
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                onclick="deleteQuote({{ $quote->id }})" 
                                                                title="Delete">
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
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="text-muted">
                                    Showing {{ $quotes->firstItem() }} to {{ $quotes->lastItem() }} of {{ $quotes->total() }} results
                                </div>
                                {{ $quotes->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-quote-left fa-3x text-muted"></i>
                                </div>
                                <h5 class="text-muted">No Quote Requests Found</h5>
                                <p class="text-muted">There are no quote requests to display at the moment.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quote Details Section -->
    <div id="quote-details-section" style="display: none;">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="#" onclick="showQuoteList()">Quote Requests</a>
                            </li>
                            <li class="breadcrumb-item active" id="quote-breadcrumb">Quote Details</li>
                        </ol>
                    </nav>
                    <div class="d-flex gap-2">
                        <button class="btn btn-warning" onclick="editCurrentQuote()">
                            <i class="fas fa-edit me-1"></i>
                            Edit Status
                        </button>
                        <button class="btn btn-secondary" onclick="showQuoteList()">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to List
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Quote Details -->
            <div class="col-lg-8">
                <div class="stats-card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-quote-left me-2"></i>
                            <span id="quote-title">Quote Request Details</span>
                        </h5>
                    </div>
                    <div class="card-body" id="quote-details-content">
                        <!-- Content will be loaded dynamically -->
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4">
                <div class="stats-card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-cogs me-2"></i>
                            Quick Actions
                        </h6>
                    </div>
                    <div class="card-body" id="quote-actions">
                        <!-- Actions will be loaded dynamically -->
                    </div>
                </div>

                <!-- Status History -->
                <div class="stats-card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-history me-2"></i>
                            Status Timeline
                        </h6>
                    </div>
                    <div class="card-body" id="quote-timeline">
                        <!-- Timeline will be loaded dynamically -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Quote Section -->
    <div id="quote-edit-section" style="display: none;">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="#" onclick="showQuoteList()">Quote Requests</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="#" onclick="viewCurrentQuote()">Quote Details</a>
                            </li>
                            <li class="breadcrumb-item active">Edit Status</li>
                        </ol>
                    </nav>
                    <button class="btn btn-secondary" onclick="viewCurrentQuote()">
                        <i class="fas fa-arrow-left me-1"></i>
                        Back to Details
                    </button>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="stats-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Update Quote Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="edit-quote-form">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="quote-status" class="form-label">Status</label>
                                <select class="form-select" id="quote-status" name="status" required>
                                    <option value="pending">Pending</option>
                                    <option value="reviewed">Reviewed</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>
                                    Update Status
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="viewCurrentQuote()">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this quote request? This action cannot be undone.</p>
                <div class="alert alert-warning" id="delete-quote-info">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <span id="delete-quote-details"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
}

.avatar-lg {
    width: 60px;
    height: 60px;
    font-size: 24px;
}

.info-item {
    display: flex;
    align-items: center;
}

.message-content {
    line-height: 1.6;
    white-space: pre-wrap;
}

.message-preview {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.file-attachment {
    background: #f8f9fa;
}

.file-icon {
    display: flex;
    align-items: center;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 0 0 2px #e9ecef;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-weight: 600;
}

.card-header {
    background: rgba(var(--bs-primary-rgb), 0.1);
    border-bottom: 1px solid rgba(var(--bs-primary-rgb), 0.2);
}

.stats-card {
    border: none;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    color: #6c757d;
}

.btn-group .btn {
    border-radius: 0.375rem;
    margin-right: 2px;
}

.table th {
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
}

.table td {
    vertical-align: middle;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.025);
}
</style>
@endpush

@push('scripts')
<script>
let currentQuoteId = null;
let quotes = @json($quotes->items());

function refreshQuotes() {
    const status = document.getElementById('statusFilter').value;
    const url = new URL(window.location.href);
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    window.location.href = url.toString();
}

function showQuoteList() {
    document.getElementById('quote-list-section').style.display = 'block';
    document.getElementById('quote-details-section').style.display = 'none';
    document.getElementById('quote-edit-section').style.display = 'none';
    currentQuoteId = null;
}

function viewQuote(id) {
    currentQuoteId = id;
    const quote = quotes.find(q => q.id === id);
    if (!quote) return;

    // Update breadcrumb
    document.getElementById('quote-breadcrumb').textContent = `Quote #${quote.id}`;
    document.getElementById('quote-title').textContent = `Quote Request #${quote.id}`;

    // Load quote details
    const detailsContent = `
        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted mb-2">Customer Information</h6>
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-lg bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="fas fa-user text-white fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">${quote.name}</h5>
                        <a href="mailto:${quote.email}" class="text-decoration-none">
                            <i class="fas fa-envelope me-1"></i>
                            ${quote.email}
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted mb-2">Request Information</h6>
                <div class="info-item mb-2">
                    <strong>Status:</strong>
                    <span class="badge bg-${quote.status === 'pending' ? 'warning' : (quote.status === 'reviewed' ? 'info' : 'success')} ms-2">
                        ${quote.status.charAt(0).toUpperCase() + quote.status.slice(1)}
                    </span>
                </div>
                <div class="info-item mb-2">
                    <strong>Submitted:</strong>
                    <span class="ms-2">${new Date(quote.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</span>
                </div>
                <div class="info-item">
                    <strong>Last Updated:</strong>
                    <span class="ms-2">${new Date(quote.updated_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</span>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <h6 class="text-muted mb-3">Project Description</h6>
            <div class="message-content p-3 bg-light rounded">
                ${quote.message.replace(/\n/g, '<br>')}
            </div>
        </div>

        ${quote.file_path ? `
            <div class="mb-4">
                <h6 class="text-muted mb-3">Attached File</h6>
                <div class="file-attachment p-3 border rounded">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="file-icon me-3">
                                ${quote.file_path.endsWith('.pdf') ? 
                                    '<i class="fas fa-file-pdf fa-2x text-danger"></i>' : 
                                    '<i class="fas fa-file-alt fa-2x text-primary"></i>'
                                }
                            </div>
                            <div>
                                <div class="fw-semibold">${quote.file_name || 'Attached File'}</div>
                                <small class="text-muted">
                                    ${quote.file_path.split('.').pop().toUpperCase()} File
                                </small>
                            </div>
                        </div>
                        <a href="/admin/quotes/${quote.id}/download" class="btn btn-outline-primary">
                            <i class="fas fa-download me-1"></i>
                            Download
                        </a>
                    </div>
                </div>
            </div>
        ` : ''}
    `;

    document.getElementById('quote-details-content').innerHTML = detailsContent;

    // Load quick actions
    const actionsContent = `
        <div class="d-grid gap-2">
            <a href="mailto:${quote.email}?subject=Re: Quote Request #${quote.id}&body=Dear ${quote.name},%0D%0A%0D%0AThank you for your quote request. " 
               class="btn btn-primary">
                <i class="fas fa-reply me-2"></i>
                Reply via Email
            </a>
            
            <button onclick="editQuote(${quote.id})" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Update Status
            </button>
            
            ${quote.file_path ? `
                <a href="/admin/quotes/${quote.id}/download" class="btn btn-info">
                    <i class="fas fa-download me-2"></i>
                    Download File
                </a>
            ` : ''}
            
            <button type="button" class="btn btn-danger" onclick="deleteQuote(${quote.id})">
                <i class="fas fa-trash me-2"></i>
                Delete Request
            </button>
        </div>
    `;

    document.getElementById('quote-actions').innerHTML = actionsContent;

    // Load timeline
    const timelineContent = `
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-marker bg-success"></div>
                <div class="timeline-content">
                    <h6 class="mb-1">Request Submitted</h6>
                    <small class="text-muted">${new Date(quote.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</small>
                </div>
            </div>
            
            ${quote.status !== 'pending' ? `
                <div class="timeline-item">
                    <div class="timeline-marker bg-info"></div>
                    <div class="timeline-content">
                        <h6 class="mb-1">Status: ${quote.status.charAt(0).toUpperCase() + quote.status.slice(1)}</h6>
                        <small class="text-muted">${new Date(quote.updated_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</small>
                    </div>
                </div>
            ` : ''}
        </div>
    `;

    document.getElementById('quote-timeline').innerHTML = timelineContent;

    // Show details section
    document.getElementById('quote-list-section').style.display = 'none';
    document.getElementById('quote-details-section').style.display = 'block';
    document.getElementById('quote-edit-section').style.display = 'none';
}

function editQuote(id) {
    currentQuoteId = id;
    const quote = quotes.find(q => q.id === id);
    if (!quote) return;

    // Set current status
    document.getElementById('quote-status').value = quote.status;

    // Show edit section
    document.getElementById('quote-list-section').style.display = 'none';
    document.getElementById('quote-details-section').style.display = 'none';
    document.getElementById('quote-edit-section').style.display = 'block';
}

function editCurrentQuote() {
    if (currentQuoteId) {
        editQuote(currentQuoteId);
    }
}

function viewCurrentQuote() {
    if (currentQuoteId) {
        viewQuote(currentQuoteId);
    }
}

function deleteQuote(id) {
    const quote = quotes.find(q => q.id === id);
    if (!quote) return;

    document.getElementById('delete-quote-details').innerHTML = `<strong>Quote #${quote.id}</strong> from <strong>${quote.name}</strong> will be permanently deleted.`;
    document.getElementById('deleteForm').action = `/admin/quotes/${id}`;
    
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

// Handle edit form submission
document.getElementById('edit-quote-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentQuoteId) return;
    
    const formData = new FormData(this);
    
    fetch(`/admin/quotes/${currentQuoteId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update quote in local array
            const quoteIndex = quotes.findIndex(q => q.id === currentQuoteId);
            if (quoteIndex !== -1) {
                quotes[quoteIndex].status = formData.get('status');
                quotes[quoteIndex].updated_at = new Date().toISOString();
            }
            
            // Show success message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                ${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Insert alert at the top of the current section
            const currentSection = document.getElementById('quote-edit-section');
            currentSection.insertBefore(alertDiv, currentSection.firstChild);
            
            // Go back to details view
            setTimeout(() => {
                viewCurrentQuote();
            }, 1500);
        } else {
            alert('Error updating quote status: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating quote status');
    });
});

// Handle status filter change
document.getElementById('statusFilter').addEventListener('change', refreshQuotes);
</script>
@endpush