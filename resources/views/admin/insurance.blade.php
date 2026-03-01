@extends('admin.layouts.app')

@section('title', 'Insurance Settings')
@section('page-title', 'Insurance Management')

@section('content')
<div class="container-fluid">
    <div class="settings-nav">
        <div class="nav nav-pills mb-4" role="tablist">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#page-info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Insurance Page Info
            </button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#create-insurance" type="button" role="tab">
                <i class="fas fa-plus me-2"></i>Create Insurance
            </button>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="page-info" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-file-alt me-2 text-primary"></i>Insurance Page Information
                        </h5>
                        <form id="insurance-page-info-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Header</label>
                                        <input type="text" class="form-control" name="page_header" value="{{ $pageInfo->page_header ?? '' }}" placeholder="HEALTH INSURANCE">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Page Title</label>
                                        <input type="text" class="form-control" name="page_title" value="{{ $pageInfo->page_title ?? '' }}" placeholder="We accept over 25+ health insurance plans">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" value="{{ $pageInfo->seo_title ?? '' }}" placeholder="Health Insurance - Your Site">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Meta Description</label>
                                        <input type="text" class="form-control" name="seo_meta_description" value="{{ $pageInfo->seo_meta_description ?? '' }}" placeholder="Most medical insurance in Saudi Arabia is included in our service, secure your health!">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Page Info
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fas fa-undo me-2"></i>Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="create-insurance" role="tabpanel">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <i class="fas fa-plus-circle me-2 text-primary"></i>Add Insurance
                                </h5>
                                <form id="create-insurance-form" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Company Logo</label>
                                        <input type="file" class="form-control" name="logo" accept="image/*" required>
                                        <div class="form-text">Recommended size 300x200</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title" placeholder="ACIG" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Link</label>
                                        <input type="url" class="form-control" name="link" placeholder="https://example.com" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create Insurance
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <i class="fas fa-list me-2 text-primary"></i>Existing Insurances
                                </h5>
                                <div id="insurances-grid" class="row">
                                    @forelse($items as $item)
                                        <div class="col-md-6 mb-4" data-item-id="{{ $item->id }}">
                                            <div class="card h-100">
                                                <div class="card-img-top position-relative" style="height: 160px; overflow: hidden;">
                                                    <img src="{{ $item->logo ? asset('storage/' . $item->logo) : 'https://via.placeholder.com/300x200?text=Logo' }}" alt="{{ $item->title }}" style="width:100%; height:100%; object-fit:cover;">
                                                </div>
                                                <div class="card-body">
                                                    <h6 class="card-title">{{ $item->title }}</h6>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <a href="{{ $item->link }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-external-link-alt me-1"></i>Open Link
                                                        </a>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-primary edit-item" data-item='@json($item)'>
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger delete-item" data-id="{{ $item->id }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="text-center py-5">
                                                <i class="fas fa-shield-heart fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">No insurance items found</h5>
                                                <p class="text-muted">Add insurance companies using the form on the left.</p>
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
</div>

@push('scripts')
<script>
$(function() {
    function showAlert(type, message) {
        const html = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
        $('.content-area').prepend(html);
        setTimeout(() => $('.alert').alert('close'), 4000);
    }

    $('#insurance-page-info-form').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: '{{ route("admin.insurance.page-info") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    showAlert('success', res.message);
                }
            },
            error: function() {
                showAlert('danger', 'Error saving page info');
            }
        });
    });

    $('#create-insurance-form').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: '{{ route("admin.insurance.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    showAlert('success', res.message);
                    const item = res.item;
                    const card = `
                        <div class="col-md-6 mb-4" data-item-id="${item.id}">
                            <div class="card h-100">
                                <div class="card-img-top position-relative" style="height: 160px; overflow: hidden;">
                                    <img src="${item.logo ? '{{ asset('storage') }}/' + item.logo : 'https://via.placeholder.com/300x200?text=Logo'}" alt="${item.title}" style="width:100%; height:100%; object-fit:cover;">
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">${item.title}</h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="${item.link}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt me-1"></i>Open Link
                                        </a>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary edit-item" data-item='${JSON.stringify(item)}'>
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger delete-item" data-id="${item.id}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    $('#insurances-grid').prepend(card);
                    $('#create-insurance-form')[0].reset();
                }
            },
            error: function() {
                showAlert('danger', 'Error creating insurance');
            }
        });
    });

    $(document).on('click', '.edit-item', function() {
        const item = $(this).data('item');
        const modalHtml = `
            <div class="modal fade" id="editInsuranceModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Insurance</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="edit-insurance-form" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label class="form-label">Company Logo</label>
                                    <input type="file" class="form-control" name="logo" accept="image/*">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" value="${item.title}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Link</label>
                                    <input type="url" class="form-control" name="link" value="${item.link}" required>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="save-edit">Save Changes</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('body').append(modalHtml);
        const modal = new bootstrap.Modal(document.getElementById('editInsuranceModal'));
        modal.show();

        $('#save-edit').on('click', function() {
            const formData = new FormData(document.getElementById('edit-insurance-form'));
            $.ajax({
                url: `{{ url('/admin/insurance/items') }}/${item.id}`,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'X-HTTP-Method-Override': 'PUT' },
                success: function(res) {
                    if (res.success) {
                        showAlert('success', res.message);
                        const card = $(`[data-item-id="${item.id}"]`);
                        card.find('.card-title').text(res.item.title);
                        card.find('a.btn-outline-primary').attr('href', res.item.link);
                        if (res.item.logo) {
                            card.find('img').attr('src', '{{ asset('storage') }}/' + res.item.logo);
                        }
                        modal.hide();
                        $('#editInsuranceModal').remove();
                    }
                },
                error: function() {
                    showAlert('danger', 'Error updating insurance');
                }
            });
        });

        $('#editInsuranceModal').on('hidden.bs.modal', function () {
            $(this).remove();
        });
    });

    $(document).on('click', '.delete-item', function() {
        const id = $(this).data('id');
        if (!confirm('Delete this insurance item?')) return;
        $.ajax({
            url: `{{ url('/admin/insurance/items') }}/${id}`,
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                if (res.success) {
                    showAlert('success', res.message);
                    $(`[data-item-id="${id}"]`).fadeOut(200, function() { $(this).remove(); });
                }
            },
            error: function() {
                showAlert('danger', 'Error deleting insurance');
            }
        });
    });
});
</script>
@endpush
@endsection
