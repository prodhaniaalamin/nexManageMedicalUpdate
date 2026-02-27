@extends('admin.layouts.app')

@section('page-title', 'Site Policies')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Site Policies Management</h4>
                </div>
                <div class="card-body">
                    <!-- Policy Tabs -->
                    <ul class="nav nav-tabs" id="policyTabs" role="tablist">
                        @foreach($policyTypes as $type => $name)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" 
                                        id="{{ $type }}-tab" 
                                        data-bs-toggle="tab" 
                                        data-bs-target="#{{ $type }}" 
                                        type="button" 
                                        role="tab" 
                                        aria-controls="{{ $type }}" 
                                        aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                    <i class="fas fa-file-contract me-2"></i>{{ $name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="policyTabContent">
                        @foreach($policyTypes as $type => $name)
                            @php
                                $policy = $policies->where('type', $type)->first();
                            @endphp
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                                 id="{{ $type }}" 
                                 role="tabpanel" 
                                 aria-labelledby="{{ $type }}-tab">
                                
                                <form action="{{ $policy ? route('admin.site-policies.update', $policy->id) : route('admin.site-policies.store') }}" 
                                      method="POST" 
                                      class="policy-form">
                                    @csrf
                                    @if($policy)
                                        @method('PUT')
                                    @else
                                        <input type="hidden" name="type" value="{{ $type }}">
                                    @endif

                                    <div class="row">
                                        <!-- SEO Title -->
                                        <div class="col-md-6 mb-3">
                                            <label for="seo_title_{{ $type }}" class="form-label">
                                                <i class="fas fa-search me-1"></i>SEO Title
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="seo_title_{{ $type }}" 
                                                   name="seo_title" 
                                                   value="{{ old('seo_title', $policy->seo_title ?? '') }}" 
                                                   placeholder="Enter SEO title for {{ $name }}">
                                        </div>

                                        <!-- Page Header -->
                                        <div class="col-md-6 mb-3">
                                            <label for="page_header_{{ $type }}" class="form-label">
                                                <i class="fas fa-heading me-1"></i>Page Header
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="page_header_{{ $type }}" 
                                                   name="page_header" 
                                                   value="{{ old('page_header', $policy->page_header ?? '') }}" 
                                                   placeholder="Enter page header for {{ $name }}">
                                        </div>

                                        <!-- Page Title -->
                                        <div class="col-md-6 mb-3">
                                            <label for="page_title_{{ $type }}" class="form-label">
                                                <i class="fas fa-title me-1"></i>Page Title
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="page_title_{{ $type }}" 
                                                   name="page_title" 
                                                   value="{{ old('page_title', $policy->page_title ?? '') }}" 
                                                   placeholder="Enter page title for {{ $name }}">
                                        </div>

                                        <!-- SEO Meta Description -->
                                        <div class="col-md-6 mb-3">
                                            <label for="seo_meta_description_{{ $type }}" class="form-label">
                                                <i class="fas fa-tags me-1"></i>SEO Meta Description
                                            </label>
                                            <textarea class="form-control" 
                                                      id="seo_meta_description_{{ $type }}" 
                                                      name="seo_meta_description" 
                                                      rows="3" 
                                                      placeholder="Enter SEO meta description for {{ $name }}">{{ old('seo_meta_description', $policy->seo_meta_description ?? '') }}</textarea>
                                        </div>

                                        <!-- Description -->
                                        <div class="col-12 mb-3">
                                            <label for="description_{{ $type }}" class="form-label">
                                                <i class="fas fa-file-alt me-1"></i>{{ $name }} Content
                                            </label>
                                            <textarea class="form-control ckeditor" 
                                                      id="description_{{ $type }}" 
                                                      name="description" 
                                                      rows="10" 
                                                      placeholder="Enter {{ $name }} content">{{ old('description', $policy->description ?? '') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save {{ $name }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .ck-editor__editable {
        min-height: 300px;
    }
    
    /* Styles for CKEditor content display */
    .ck-content p {
        margin-bottom: 1em;
        line-height: 1.6;
    }
    
    .ck-content br {
        display: block;
        margin: 0.5em 0;
    }
    
    /* Tab navigation styles */
    .nav-tabs .nav-link {
        color: #6c757d;
        border: 1px solid transparent;
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
    }

    .nav-tabs .nav-link:hover {
        border-color: #e9ecef #e9ecef #dee2e6;
        color: #495057;
    }

    .nav-tabs .nav-link.active {
        color: #495057;
        background-color: #fff;
        border-color: #dee2e6 #dee2e6 #fff;
    }

    .tab-content {
        border: 1px solid #dee2e6;
        border-top: none;
        padding: 1.5rem;
        background-color: #fff;
        border-radius: 0 0 0.375rem 0.375rem;
    }

    .form-label {
        font-weight: 600;
        color: #495057;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004085;
    }
</style>
@endpush

@push('scripts')
<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CKEditor for all description textareas
    const editorInstances = {};
    
    // Policy types
    const policyTypes = ['terms_of_service', 'privacy_policy', 'cookie_policy', 'legal_disclaimer'];
    
    policyTypes.forEach(function(type) {
        const textareaId = 'description_' + type;
        const textarea = document.querySelector('#' + textareaId);
        
        if (textarea) {
            ClassicEditor
                .create(textarea, {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'underline', '|',
                        'bulletedList', 'numberedList', '|',
                        'outdent', 'indent', '|',
                        'blockQuote', 'insertTable', '|',
                        'link', '|',
                        'undo', 'redo'
                    ],
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                        ]
                    },
                    language: 'en',
                    table: {
                        contentToolbar: [
                            'tableColumn',
                            'tableRow',
                            'mergeTableCells'
                        ]
                    }
                })
                .then(editor => {
                    editorInstances[type] = editor;
                    
                    // Handle form submission for this specific policy type
                    const form = textarea.closest('form');
                    if (form) {
                        form.addEventListener('submit', function(e) {
                            const editorData = editor.getData().trim();
                            if (!editorData || editorData === '<p>&nbsp;</p>' || editorData === '<p></p>') {
                                e.preventDefault();
                                alert('Please enter content for the policy.');
                                return false;
                            }
                            
                            // Update textarea with CKEditor content
                            textarea.value = editorData;
                        });
                    }
                })
                .catch(error => {
                    console.error('CKEditor initialization error for ' + type + ':', error);
                });
        }
    });
});
</script>
@endpush