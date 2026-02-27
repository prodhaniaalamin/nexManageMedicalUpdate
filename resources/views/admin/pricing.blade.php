@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Pricing Management</h3>
                </div>
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs custom-tabs" id="pricingTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="page-info-tab" data-bs-toggle="tab" data-bs-target="#page-info" type="button" role="tab" aria-controls="page-info" aria-selected="true">
                                <i class="fas fa-info-circle me-2"></i>Pricing Page Info
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="create-pricing-tab" data-bs-toggle="tab" data-bs-target="#create-pricing" type="button" role="tab" aria-controls="create-pricing" aria-selected="false">
                                <i class="fas fa-plus-circle me-2"></i>Create Pricing
                            </button>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content mt-3" id="pricingTabContent">
                        <!-- Pricing Page Info Tab -->
                        <div class="tab-pane fade show active" id="page-info" role="tabpanel" aria-labelledby="page-info-tab">
                            <form action="{{ route('admin.pricing.page-info.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="page_header" class="form-label">Page Header</label>
                                            <input type="text" class="form-control" id="page_header" name="page_header" value="{{ old('page_header', $pageInfo->page_header ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="page_title" class="form-label">Page Title</label>
                                            <input type="text" class="form-control" id="page_title" name="page_title" value="{{ old('page_title', $pageInfo->page_title ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="seo_title" class="form-label">SEO Title</label>
                                            <input type="text" class="form-control" id="seo_title" name="seo_title" value="{{ old('seo_title', $pageInfo->seo_title ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="seo_meta_description" class="form-label">SEO Meta Description</label>
                                            <textarea class="form-control" id="seo_meta_description" name="seo_meta_description" rows="3">{{ old('seo_meta_description', $pageInfo->seo_meta_description ?? '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Update Page Info</button>
                            </form>
                        </div>

                        <!-- Create Pricing Tab -->
                        <div class="tab-pane fade" id="create-pricing" role="tabpanel" aria-labelledby="create-pricing-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>Pricing Plans</h5>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPricingModal">
                                    <i class="fas fa-plus"></i> Add New Pricing
                                </button>
                            </div>
                            
                            <!-- Pricing Cards List -->
                            <div class="row">
                                @forelse($pricings as $pricing)
                                    <div class="col-md-4 mb-3">
                                        <div class="card {{ $pricing->is_most_popular ? 'border-primary' : '' }}">
                                            @if($pricing->is_most_popular)
                                                <div class="card-header bg-primary text-white text-center">
                                                    <small>Most Popular</small>
                                                </div>
                                            @endif
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $pricing->h3_title }}</h5>
                                                <p class="card-text text-muted">{{ $pricing->p_title }}</p>
                                                <div class="pricing-amount mb-3">
                                                    <h4 class="text-primary">
                                                        ${{ number_format($pricing->monthly_price, 2) }}
                                                        <small class="text-muted">/month</small>
                                                    </h4>
                                                    @if($pricing->yearly_price)
                                                        <p class="text-muted">
                                                            ${{ number_format($pricing->yearly_price, 2) }}/year
                                                        </p>
                                                    @endif
                                                    @if($pricing->offer_percentage)
                                                        <span class="badge bg-success">{{ $pricing->offer_percentage }}% OFF</span>
                                                    @endif
                                                </div>
                                                @if($pricing->description_list)
                                                    <ul class="list-unstyled">
                                                        @foreach($pricing->description_list as $description)
                                                            <li><i class="fas fa-check text-success me-2"></i>{{ $description }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                                <div class="mt-3">
                                                    <button type="button" class="btn btn-sm btn-outline-primary me-2" onclick="editPricing({{ $pricing->id }})">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deletePricing({{ $pricing->id }})">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No pricing plans found</h5>
                                            <p class="text-muted">Click "Add New Pricing" to create your first pricing plan.</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Pricing Modal -->
<div class="modal fade" id="addPricingModal" tabindex="-1" aria-labelledby="addPricingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPricingModalLabel">Add New Pricing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="pricingForm" action="{{ route('admin.pricing.store') }}" method="POST">
                @csrf
                <input type="hidden" id="pricing_id" name="pricing_id">
                <input type="hidden" id="form_method" name="_method" value="POST">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="h3_title" class="form-label">H3 Title *</label>
                                <input type="text" class="form-control" id="h3_title" name="h3_title" required>
                                <small class="form-text text-muted">e.g., Basic, Standard, Premium</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="p_title" class="form-label">P Title</label>
                                <input type="text" class="form-control" id="p_title" name="p_title">
                                <small class="form-text text-muted">e.g., Best for small teams</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="monthly_price" class="form-label">Monthly Price *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="monthly_price" name="monthly_price" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="offer_percentage" class="form-label">Yearly Discount Percentage</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="offer_percentage" name="offer_percentage" min="0" max="100" placeholder="e.g., 20">
                                    <span class="input-group-text">%</span>
                                </div>
                                <small class="form-text text-muted">Yearly price will be automatically calculated as (Monthly × 12) - discount</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description List</label>
                        <div id="descriptionContainer">
                            <div class="description-item mb-2">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="descriptions[]" placeholder="Enter description">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeDescription(this)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="addDescription()">
                            <i class="fas fa-plus"></i> Add Description
                        </button>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_most_popular" name="is_most_popular" value="1">
                            <label class="form-check-label" for="is_most_popular">
                                Most Popular
                            </label>
                            <small class="form-text text-muted d-block">Only one pricing plan can be marked as most popular at a time.</small>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Pricing</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function addDescription() {
    const container = document.getElementById('descriptionContainer');
    const newItem = document.createElement('div');
    newItem.className = 'description-item mb-2';
    newItem.innerHTML = `
        <div class="input-group">
            <input type="text" class="form-control" name="descriptions[]" placeholder="Enter description">
            <button type="button" class="btn btn-outline-danger" onclick="removeDescription(this)">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    `;
    container.appendChild(newItem);
}

function removeDescription(button) {
    const container = document.getElementById('descriptionContainer');
    if (container.children.length > 1) {
        button.closest('.description-item').remove();
    }
}

function editPricing(id) {
    // Fetch pricing data and populate modal
    fetch(`/admin/pricing/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('pricing_id').value = data.id;
            document.getElementById('form_method').value = 'PUT';
            document.getElementById('pricingForm').action = `/admin/pricing/${data.id}`;
            document.getElementById('addPricingModalLabel').textContent = 'Edit Pricing';
            
            document.getElementById('h3_title').value = data.h3_title;
            document.getElementById('p_title').value = data.p_title;
            document.getElementById('monthly_price').value = data.monthly_price;
            document.getElementById('offer_percentage').value = data.offer_percentage || '';
            document.getElementById('is_most_popular').checked = data.is_most_popular;
            
            // Clear and populate descriptions
            const container = document.getElementById('descriptionContainer');
            container.innerHTML = '';
            
            if (data.description_list && data.description_list.length > 0) {
                data.description_list.forEach(description => {
                    const newItem = document.createElement('div');
                    newItem.className = 'description-item mb-2';
                    newItem.innerHTML = `
                        <div class="input-group">
                            <input type="text" class="form-control" name="descriptions[]" value="${description}" placeholder="Enter description">
                            <button type="button" class="btn btn-outline-danger" onclick="removeDescription(this)">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    `;
                    container.appendChild(newItem);
                });
            } else {
                addDescription();
            }
            
            new bootstrap.Modal(document.getElementById('addPricingModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading pricing data');
        });
}

function deletePricing(id) {
    if (confirm('Are you sure you want to delete this pricing plan?')) {
        fetch(`/admin/pricing/${id}`, {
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
                alert('Error deleting pricing plan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting pricing plan');
        });
    }
}

// Handle Most Popular toggle - only one can be selected
document.getElementById('is_most_popular').addEventListener('change', function() {
    if (this.checked) {
        // Show warning that this will remove most popular from other plans
        if (!confirm('Setting this as most popular will remove the most popular status from other pricing plans. Continue?')) {
            this.checked = false;
            return;
        }
    }
});

// Reset modal when closed
document.getElementById('addPricingModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('pricingForm').reset();
    document.getElementById('pricing_id').value = '';
    document.getElementById('form_method').value = 'POST';
    document.getElementById('pricingForm').action = '{{ route("admin.pricing.store") }}';
    document.getElementById('addPricingModalLabel').textContent = 'Add New Pricing';
    
    // Reset descriptions to one empty field
    const container = document.getElementById('descriptionContainer');
    container.innerHTML = `
        <div class="description-item mb-2">
            <div class="input-group">
                <input type="text" class="form-control" name="descriptions[]" placeholder="Enter description">
                <button type="button" class="btn btn-outline-danger" onclick="removeDescription(this)">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>
    `;
});
</script>

<style>
.custom-tabs {
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 20px;
}

.custom-tabs .nav-link {
    border: none;
    border-radius: 8px 8px 0 0;
    color: #6c757d;
    font-weight: 500;
    padding: 12px 20px;
    margin-right: 5px;
    background: #f8f9fa;
    transition: all 0.3s ease;
    position: relative;
}

.custom-tabs .nav-link:hover {
    background: #e9ecef;
    color: #495057;
    transform: translateY(-2px);
}

.custom-tabs .nav-link.active {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    /* border-bottom: 3px solid #5a67d8; */
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.custom-tabs .nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2px;
    background: white;
}

.custom-tabs .nav-link i {
    font-size: 14px;
}

.tab-content {
    background: white;
    border-radius: 0 8px 8px 8px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
</style>
@endpush