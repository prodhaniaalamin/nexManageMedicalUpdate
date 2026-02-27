@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Product Management</h3>
                </div>
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs custom-tabs" id="productTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="page-info-tab" data-bs-toggle="tab" data-bs-target="#page-info" type="button" role="tab" aria-controls="page-info" aria-selected="true">
                                <i class="fas fa-info-circle me-2"></i>Product Page Info
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="category-tab" data-bs-toggle="tab" data-bs-target="#category" type="button" role="tab" aria-controls="category" aria-selected="false">
                                <i class="fas fa-tags me-2"></i>Category
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="create-product-tab" data-bs-toggle="tab" data-bs-target="#create-product" type="button" role="tab" aria-controls="create-product" aria-selected="false">
                                <i class="fas fa-plus-circle me-2"></i>Create Product
                            </button>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content mt-3" id="productTabContent">
                        <!-- Product Page Info Tab -->
                        <div class="tab-pane fade show active" id="page-info" role="tabpanel" aria-labelledby="page-info-tab">
                            <form id="pageInfoForm" action="{{ route('admin.products.page-info') }}" method="POST">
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
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Page Info
                                </button>
                            </form>
                        </div>

                        <!-- Category Tab -->
                        <div class="tab-pane fade" id="category" role="tabpanel" aria-labelledby="category-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>Product Categories</h5>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                    <i class="fas fa-plus"></i> Add New Category
                                </button>
                            </div>
                            
                            <!-- Categories List -->
                            <div class="row">
                                @forelse($categories ?? [] as $category)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="card-title">{{ $category->name }}</h6>
                                                @if($category->description)
                                                    <p class="card-text text-muted">{{ $category->description }}</p>
                                                @endif
                                                <div class="mt-3">
                                                    <button type="button" class="btn btn-sm btn-outline-primary me-2" onclick="editCategory({{ $category->id }}, '{{ $category->name }}')">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCategory({{ $category->id }})">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <h5 class="text-muted">No categories found</h5>
                                            <p class="text-muted">Click "Add New Category" to create your first category.</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Create Product Tab -->
                        <div class="tab-pane fade" id="create-product" role="tabpanel" aria-labelledby="create-product-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>Products</h5>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                    <i class="fas fa-plus"></i> Add New Product
                                </button>
                            </div>
                            
                            <!-- Products List -->
                            <div class="row">
                                @forelse($products ?? [] as $product)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $product->h3title }}">
                                            @endif
                                            <div class="card-body">
                                                <h6 class="card-title">{{ $product->h3title }}</h6>
                                                <p class="card-text">{{ $product->ptitle }}</p>
                                                @if($product->productCategory)
                                                    <span class="badge bg-secondary mb-2">{{ $product->productCategory->name }}</span>
                                                @endif
                                                @if($product->price)
                                                    <p class="text-primary fw-bold">${{ number_format($product->price, 2) }}</p>
                                                @endif
                                                <div class="mt-3">
                                                    <button type="button" class="btn btn-sm btn-outline-primary me-2" onclick="editProduct({{ $product->id }})">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProduct({{ $product->id }})">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <h5 class="text-muted">No products found</h5>
                                            <p class="text-muted">Click "Add New Product" to create your first product.</p>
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

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="categoryForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="category_name" name="category_name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add/Edit Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="productForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="product_id" name="product_id">
                <input type="hidden" id="form_method" name="_method" value="POST">
                
                <div class="modal-body">
                    <div class="row">
                        <!-- Product Thumbnail Section -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Product Thumbnail</h6>
                            <div class="mb-3">
                                <label for="image" class="form-label">Main Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div id="current_image" class="mt-2" style="display: none;">
                                    <img id="current_image_preview" src="" alt="Current Image" style="max-width: 100px; height: auto;">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="h3title" class="form-label">H3 Title</label>
                                <input type="text" class="form-control" id="h3title" name="h3title" required>
                            </div>
                            <div class="mb-3">
                                <label for="ptitle" class="form-label">P Title</label>
                                <input type="text" class="form-control" id="ptitle" name="ptitle">
                            </div>
                        </div>
                        
                        <!-- Product Detail Section -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Product Details</h6>
                            <div class="mb-3">
                                <label for="product_category_id" class="form-label">Category</label>
                                <select class="form-control" id="product_category_id" name="product_category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="small_thumb_image" class="form-label">Small Thumbnail Images (3-4 images)</label>
                                <input type="file" class="form-control" id="small_thumb_image" name="small_thumb_image[]" accept="image/*" multiple>
                                <small class="text-muted">You can select 3-4 images</small>
                                <div id="current_small_images" class="mt-2" style="display: none;">
                                    <div id="small_images_preview"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="h1title" class="form-label">H1 Title</label>
                                <input type="text" class="form-control" id="h1title" name="h1title">
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" class="form-control" id="price" name="price" step="0.01" min="0">
                            </div>
                            <div class="mb-3">
                                <label for="service_detail" class="form-label">Service Detail</label>
                                <textarea class="form-control" id="service_detail" name="service_detail" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="text" class="form-control" id="phone" name="phone">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Page Info Form will submit normally (no JavaScript needed)

// Category Form Submit
document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("admin.products.categories.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Something went wrong'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while saving the category.');
    });
});

// Product Form Submit with proper method handling
document.getElementById('productForm').addEventListener('submit', function(e) {
    const productId = document.getElementById('product_id').value;
    const method = document.getElementById('form_method').value;
    
    if (productId && method === 'PUT') {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('_method', 'PUT');
        
        fetch(`{{ route('admin.products.update', ':id') }}`.replace(':id', productId), {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (response.ok) {
                return response.json();
            }
            throw new Error('Network response was not ok');
        })
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Something went wrong'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the product.');
        });
    }
});

// Edit Product Function
function editProduct(id) {
    fetch(`{{ route('admin.products.edit', ':id') }}`.replace(':id', id))
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const product = data.product;
                
                document.getElementById('addProductModalLabel').textContent = 'Edit Product';
                document.getElementById('product_id').value = product.id;
                document.getElementById('form_method').value = 'PUT';
                document.getElementById('h3title').value = product.h3title || '';
                document.getElementById('ptitle').value = product.ptitle || '';
                document.getElementById('product_category_id').value = product.product_category_id || '';
                document.getElementById('h1title').value = product.h1title || '';
                document.getElementById('price').value = product.price || '';
                document.getElementById('service_detail').value = product.service_detail || '';
                document.getElementById('phone').value = product.phone || '';
                document.getElementById('email').value = product.email || '';
                
                // Show current images
                if (product.image) {
                    document.getElementById('current_image').style.display = 'block';
                    document.getElementById('current_image_preview').src = `/storage/${product.image}`;
                }
                
                if (product.small_thumb_image && product.small_thumb_image.length > 0) {
                    document.getElementById('current_small_images').style.display = 'block';
                    const previewContainer = document.getElementById('small_images_preview');
                    previewContainer.innerHTML = '';
                    product.small_thumb_image.forEach(img => {
                        const imgElement = document.createElement('img');
                        imgElement.src = `/storage/${img}`;
                        imgElement.style.cssText = 'max-width: 80px; height: auto; margin-right: 10px; margin-bottom: 10px;';
                        previewContainer.appendChild(imgElement);
                    });
                }
                
                new bootstrap.Modal(document.getElementById('addProductModal')).show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while fetching product data.');
        });
}

// Delete Product Function
function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        fetch(`{{ route('admin.products.destroy', ':id') }}`.replace(':id', id), {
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
                alert('Error: ' + (data.message || 'Something went wrong'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the product.');
        });
    }
}

// Reset modal when closed
document.getElementById('addProductModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('addProductModalLabel').textContent = 'Add New Product';
    document.getElementById('productForm').reset();
    document.getElementById('product_id').value = '';
    document.getElementById('form_method').value = 'POST';
    document.getElementById('current_image').style.display = 'none';
    document.getElementById('current_small_images').style.display = 'none';
});

// Edit Category Function
function editCategory(id, name) {
    const newName = prompt('Enter new category name:', name);
    if (newName && newName !== name) {
        fetch(`{{ route('admin.products.categories.update', ':id') }}`.replace(':id', id), {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                name: newName
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Something went wrong'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the category.');
        });
    }
}

// Delete Category Function
function deleteCategory(id) {
    if (confirm('Are you sure you want to delete this category? This will also delete all products in this category.')) {
        fetch(`{{ route('admin.products.categories.delete', ':id') }}`.replace(':id', id), {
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
                alert('Error: ' + (data.message || 'Something went wrong'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the category.');
        });
    }
}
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
@endsection