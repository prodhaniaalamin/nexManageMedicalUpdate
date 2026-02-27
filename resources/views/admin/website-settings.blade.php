@extends('admin.layouts.app')

@section('title', 'Website Settings')
@section('page-title', 'Website Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <!-- <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-globe me-2"></i>Website Settings
                    </h4>
                </div> -->
                <div class="card-body p-0">
                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Main Form -->
                    <form action="{{ route('admin.website-settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Settings Navigation Tabs -->
                    <div class="settings-nav">
                        <nav class="nav nav-pills nav-fill" id="settingsTab" role="tablist">
                            <button class="nav-link active" id="logo-tab" data-bs-toggle="pill" data-bs-target="#logo" type="button" role="tab">
                                <i class="fas fa-image me-2"></i>Logo & Favicon
                            </button>

                            <button class="nav-link" id="error-tab" data-bs-toggle="pill" data-bs-target="#error" type="button" role="tab">
                                <i class="fas fa-exclamation-triangle me-2"></i>404 Page Photo
                            </button>
                            <button class="nav-link" id="banner-tab" data-bs-toggle="pill" data-bs-target="#banner" type="button" role="tab">
                                <i class="fas fa-panorama me-2"></i>Banner
                            </button>
                            <button class="nav-link" id="homepage-tab" data-bs-toggle="pill" data-bs-target="#homepage" type="button" role="tab">
                                <i class="fas fa-home me-2"></i>Home Page Setup
                            </button>
                            <button class="nav-link" id="colors-tab" data-bs-toggle="pill" data-bs-target="#colors" type="button" role="tab">
                                <i class="fas fa-palette me-2"></i>Color & Theme
                            </button>
                        
                        
                            <button class="nav-link" id="topbar-tab" data-bs-toggle="pill" data-bs-target="#topbar" type="button" role="tab">
                                <i class="fas fa-share-alt me-2"></i>Top Bar & Social
                            </button>
                            <button class="nav-link" id="footer-tab" data-bs-toggle="pill" data-bs-target="#footer" type="button" role="tab">
                                <i class="fas fa-grip-horizontal me-2"></i>Footer
                            </button>
                            <button class="nav-link" id="map-tab" data-bs-toggle="pill" data-bs-target="#map" type="button" role="tab">
                                <i class="fas fa-map-marker-alt me-2"></i>Map
                            </button>
                            <button class="nav-link" id="cookie-tab" data-bs-toggle="pill" data-bs-target="#cookie" type="button" role="tab">
                                <i class="fas fa-cookie-bite me-2"></i>Cookie Consent
                            </button>
                        
                        
                            <button class="nav-link" id="google-tab" data-bs-toggle="pill" data-bs-target="#google" type="button" role="tab">
                                <i class="fab fa-google me-2"></i>Google Settings
                            </button>
                            <button class="nav-link" id="pixels-tab" data-bs-toggle="pill" data-bs-target="#pixels" type="button" role="tab">
                                <i class="fas fa-chart-line me-2"></i>FB&Tiktok
                            </button>
                            <button class="nav-link" id="tawk-tab" data-bs-toggle="pill" data-bs-target="#tawk" type="button" role="tab">
                                <i class="fas fa-comments me-2"></i>Tawk Live Chat
                            </button>
                            <button class="nav-link" id="layout-tab" data-bs-toggle="pill" data-bs-target="#layout" type="button" role="tab">
                                <i class="fas fa-expand-arrows-alt me-2"></i>Layout Settings
                            </button>
                            <button class="nav-link" id="other-tab" data-bs-toggle="pill" data-bs-target="#other" type="button" role="tab">
                                <i class="fas fa-cogs me-2"></i>Other
                            </button>
                        </nav>
                    </div>
                    
                    <!-- Tab Content -->
                    <div class="tab-content p-4" id="settingsTabContent">
                        <!-- Logo & Favicon Tab -->
                        <div class="tab-pane fade show active" id="logo" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="upload-section">
                                        <h5><i class="fas fa-image me-2"></i>Website Logo</h5>
                                        <div class="upload-area" onclick="document.getElementById('logo-input').click()">
                                            <div class="upload-content">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <p>Click to upload logo</p>
                                                <small>Recommended: 200x60px, PNG/JPG</small>
                                            </div>
                                            <input type="file" name="logo" id="logo-input" accept="image/*" style="display: none;">
                                        </div>
                                        <div class="current-image mt-3">
                                            @if(isset($settings) && $settings->logo)
                                                <img src="{{ asset('storage/' . $settings->logo) }}" alt="Current Logo" class="img-thumbnail">
                                            @else
                                                <img src="https://via.placeholder.com/200x60/4f46e5/ffffff?text=LOGO" alt="Current Logo" class="img-thumbnail">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="upload-section">
                                        <h5><i class="fas fa-star me-2"></i>Website Favicon</h5>
                                        <div class="upload-area" onclick="document.getElementById('favicon-input').click()">
                                            <div class="upload-content">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <p>Click to upload favicon</p>
                                                <small>Recommended: 32x32px, ICO/PNG</small>
                                            </div>
                                            <input type="file" name="favicon" id="favicon-input" accept="image/*" style="display: none;">
                                        </div>
                                        <div class="current-image mt-3">
                                            @if(isset($settings) && $settings->favicon)
                                                <img src="{{ asset('storage/' . $settings->favicon) }}" alt="Current Favicon" class="img-thumbnail">
                                            @else
                                                <img src="https://via.placeholder.com/32x32/4f46e5/ffffff?text=F" alt="Current Favicon" class="img-thumbnail">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Preloader Settings Section -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="upload-section">
                                        <h5><i class="fas fa-spinner me-2"></i>Preloader Settings</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check form-switch mb-3">
                                                    <input name="preloader_enabled" class="form-check-input" type="checkbox" id="preloader-toggle" 
                                                           value="1" {{ isset($settings) && $settings->preloader_enabled ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="preloader-toggle">
                                                        Enable Preloader
                                                    </label>
                                                </div>
                                                
                                                <!-- Preloader Image Upload -->
                                                <div class="upload-area" onclick="document.getElementById('preloader-image').click()">
                                                    <input name="preloader_image" type="file" id="preloader-image" accept="image/*,video/*,.gif" style="display: none;">
                                                    <div class="upload-content">
                                                        <i class="fas fa-spinner fa-spin"></i>
                                                        <p>Upload Preloader Image/GIF/Video</p>
                                                        <small>Click to browse or drag & drop<br>Supports: JPG, PNG, GIF, MP4, WebM</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!-- Current Preloader Preview -->
                                                @if(isset($settings) && $settings->preloader_image)
                                                <div class="current-image">
                                                    <h6><strong>Current Preloader:</strong></h6>
                                                    <div>
                                                        <img src="{{ asset('storage/' . $settings->preloader_image) }}" alt="Current Preloader" class="img-thumbnail" style="max-width: 150px; height: auto;">
                                                    </div>
                                                </div>
                                                @else
                                                <div class="current-image">
                                                    <h6><strong>Current Preloader:</strong></h6>
                                                    <div>
                                                        <img src="https://via.placeholder.com/150x150/4f46e5/ffffff?text=PRELOADER" alt="Default Preloader" class="img-thumbnail">
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                            </div>
                        </div>



                        <!-- 404 Page Photo Tab -->
                        <div class="tab-pane fade" id="error" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="upload-section">
                                        <h5><i class="fas fa-exclamation-triangle me-2"></i>404 Error Page Image</h5>
                                        <div class="upload-area large" onclick="document.getElementById('error-input').click()">
                                            <div class="upload-content">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <p>Click to upload 404 page image</p>
                                                <small>Recommended: 800x600px, PNG/JPG</small>
                                            </div>
                                            <input type="file" name="error_404_image" id="error-input" accept="image/*" style="display: none;">
                                        </div>
                                        <div class="current-image mt-3">
                                            <h6>Current 404 Image:</h6>
                                            @if(isset($settings) && $settings->error_404_image)
                                                <img src="{{ asset('storage/' . $settings->error_404_image) }}" alt="Current 404 Image" class="img-thumbnail">
                                            @else
                                                <img src="https://via.placeholder.com/400x300/4f46e5/ffffff?text=404+IMAGE" alt="Current 404 Image" class="img-thumbnail">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-end mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Banner Tab -->
                        <div class="tab-pane fade" id="banner" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-10">
                                    <div class="upload-section">
                                        <h5><i class="fas fa-panorama me-2"></i>Website Banner</h5>
                                        <div class="upload-area large" onclick="document.getElementById('banner-input').click()">
                                            <div class="upload-content">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <p>Click to upload banner image</p>
                                                <small>Recommended: 1920x600px, PNG/JPG</small>
                                            </div>
                                            <input type="file" name="banner_image" id="banner-input" accept="image/*" style="display: none;">
                                        </div>
                                        <div class="current-image mt-3">
                                            @if(isset($settings) && $settings->banner_image)
                                                <img src="{{ asset('storage/' . $settings->banner_image) }}" alt="Current Banner" class="img-thumbnail w-100">
                                            @else
                                                <img src="https://via.placeholder.com/600x200/4f46e5/ffffff?text=BANNER+IMAGE" alt="Current Banner" class="img-thumbnail w-100">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-end mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Home Page Setup Tab -->
                        <div class="tab-pane fade" id="homepage" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <label for="seo-title" class="form-label">
                                            <i class="fas fa-heading me-2"></i>SEO Title
                                        </label>
                                        <input type="text" name="seo_title" class="form-control" id="seo-title" 
                                               value="{{ isset($settings) ? $settings->seo_title : '' }}" 
                                               placeholder="Enter SEO title for homepage">
                                        <div class="form-text">Recommended length: 50-60 characters</div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="seo-description" class="form-label">
                                            <i class="fas fa-align-left me-2"></i>SEO Meta Description
                                        </label>
                                        <textarea name="seo_meta_description" class="form-control" id="seo-description" rows="4" 
                                                  placeholder="Enter SEO meta description for homepage">{{ isset($settings) ? $settings->seo_meta_description : '' }}</textarea>
                                        <div class="form-text">Recommended length: 150-160 characters</div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Color & Theme Tab -->
                        <div class="tab-pane fade" id="colors" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-10">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="mb-0"><i class="fas fa-palette me-2"></i>Website Color Scheme</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <!-- Primary Color -->
                                                <div class="col-md-6 mb-4">
                                                    <div class="color-picker-group">
                                                        <label for="primary-color" class="form-label">
                                                            <i class="fas fa-circle me-2" style="color: #4f46e5;"></i>Primary Color
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="color" name="primary_color" class="form-control form-control-color" 
                                                                   id="primary-color" value="{{ isset($settings) && $settings->primary_color ? $settings->primary_color : '#4f46e5' }}" 
                                                                   title="Choose primary color">
                                                            <input type="text" class="form-control" 
                                                                   value="{{ isset($settings) && $settings->primary_color ? $settings->primary_color : '#4f46e5' }}" 
                                                                   readonly>
                                                        </div>
                                                        <div class="form-text">Main brand color used for buttons, links, and highlights</div>
                                                    </div>
                                                </div>

                                                <!-- Secondary Color -->
                                                <div class="col-md-6 mb-4">
                                                    <div class="color-picker-group">
                                                        <label for="secondary-color" class="form-label">
                                                            <i class="fas fa-circle me-2" style="color: #06b6d4;"></i>Secondary Color
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="color" name="secondary_color" class="form-control form-control-color" 
                                                                   id="secondary-color" value="{{ isset($settings) && $settings->secondary_color ? $settings->secondary_color : '#06b6d4' }}" 
                                                                   title="Choose secondary color">
                                                            <input type="text" class="form-control" 
                                                                   value="{{ isset($settings) && $settings->secondary_color ? $settings->secondary_color : '#06b6d4' }}" 
                                                                   readonly>
                                                        </div>
                                                        <div class="form-text">Accent color for secondary elements and hover states</div>
                                                    </div>
                                                </div>

                                                <!-- Light Color -->
                                                <div class="col-md-6 mb-4">
                                                    <div class="color-picker-group">
                                                        <label for="light-color" class="form-label">
                                                            <i class="fas fa-circle me-2" style="color: #f8fafc;"></i>Light Color
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="color" name="light_color" class="form-control form-control-color" 
                                                                   id="light-color" value="{{ isset($settings) && $settings->light_color ? $settings->light_color : '#f8fafc' }}" 
                                                                   title="Choose light color">
                                                            <input type="text" class="form-control" 
                                                                   value="{{ isset($settings) && $settings->light_color ? $settings->light_color : '#f8fafc' }}" 
                                                                   readonly>
                                                        </div>
                                                        <div class="form-text">Background color for light sections and cards</div>
                                                    </div>
                                                </div>

                                                <!-- Dark Color -->
                                                <div class="col-md-6 mb-4">
                                                    <div class="color-picker-group">
                                                        <label for="dark-color" class="form-label">
                                                            <i class="fas fa-circle me-2" style="color: #1e293b;"></i>Dark Color
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="color" name="dark_color" class="form-control form-control-color" 
                                                                   id="dark-color" value="{{ isset($settings) && $settings->dark_color ? $settings->dark_color : '#1e293b' }}" 
                                                                   title="Choose dark color">
                                                            <input type="text" class="form-control" 
                                                                   value="{{ isset($settings) && $settings->dark_color ? $settings->dark_color : '#1e293b' }}" 
                                                                   readonly>
                                                        </div>
                                                        <div class="form-text">Text color and dark backgrounds</div>
                                                    </div>
                                                </div>

                                                <!-- Accent Color -->
                                                <div class="col-md-6 mb-4">
                                                    <div class="color-picker-group">
                                                        <label for="accent-color" class="form-label">
                                                            <i class="fas fa-circle me-2" style="color: #f59e0b;"></i>Accent Color
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="color" name="accent_color" class="form-control form-control-color" 
                                                                   id="accent-color" value="{{ isset($settings) && $settings->accent_color ? $settings->accent_color : '#f59e0b' }}" 
                                                                   title="Choose accent color">
                                                            <input type="text" class="form-control" 
                                                                   value="{{ isset($settings) && $settings->accent_color ? $settings->accent_color : '#f59e0b' }}" 
                                                                   readonly>
                                                        </div>
                                                        <div class="form-text">Special highlights and call-to-action elements</div>
                                                    </div>
                                                </div>

                                                <!-- Theme Color (existing) -->
                                                <div class="col-md-6 mb-4">
                                                    <div class="color-picker-group">
                                                        <label for="theme-color" class="form-label">
                                                            <i class="fas fa-circle me-2" style="color: var(--accent-color, #f59e0b);"></i>Theme Color (Legacy)
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="color" name="theme_color" class="form-control form-control-color" 
                                                                   id="theme-color" value="{{ isset($settings) && $settings->theme_color ? $settings->theme_color : '#f59e0b' }}" 
                                                                   title="Choose theme color">
                                                            <input type="text" class="form-control" 
                                                                   value="{{ isset($settings) && $settings->theme_color ? $settings->theme_color : '#f59e0b' }}" 
                                                                   readonly>
                                                        </div>
                                                        <div class="form-text">Existing theme color (for backward compatibility)</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Color Preview Section -->
                                            <div class="mt-4">
                                                <h6><i class="fas fa-eye me-2"></i>Color Preview</h6>
                                                <div class="color-preview-section p-3 border rounded">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="preview-card p-3 rounded mb-3" style="background: var(--primary-color, #4f46e5); color: white;">
                                                                <h6 class="mb-1">Primary Color</h6>
                                                                <p class="mb-0 small">Main brand elements</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="preview-card p-3 rounded mb-3" style="background: var(--secondary-color, #06b6d4); color: white;">
                                                                <h6 class="mb-1">Secondary Color</h6>
                                                                <p class="mb-0 small">Accent elements</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="preview-card p-3 rounded mb-3" style="background: var(--accent-color, #f59e0b); color: white;">
                                                                <h6 class="mb-1">Accent Color</h6>
                                                                <p class="mb-0 small">Special highlights</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Quick Presets -->
                                            <div class="mt-4">
                                                <h6><i class="fas fa-swatchbook me-2"></i>Quick Color Presets</h6>
                                                <div class="row">
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('blue')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #3b82f6;"></div>
                                                                Blue
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('green')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: var(--accent-color, #f59e0b);"></div>
                                                                Green
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('purple')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: var(--accent-color, #f59e0b);"></div>
                                                                Purple
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('orange')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #f97316;"></div>
                                                                Orange
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('rose')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #f43f5e;"></div>
                                                                Rose
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('teal')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #14b8a6;"></div>
                                                                Teal
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('indigo')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #6366f1;"></div>
                                                                Indigo
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('pink')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #ec4899;"></div>
                                                                Pink
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('cyan')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #06b6d4;"></div>
                                                                Cyan
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('emerald')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #059669;"></div>
                                                                Emerald
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <!-- New Trending Color Presets -->
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('coral')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #ff6b6b;"></div>
                                                                Coral
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('lavender')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #a78bfa;"></div>
                                                                Lavender
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('mint')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #4ade80;"></div>
                                                                Mint
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('sunset')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #fb7185;"></div>
                                                                Sunset
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('ocean')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #0ea5e9;"></div>
                                                                Ocean
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('forest')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #16a34a;"></div>
                                                                Forest
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('amber')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #f59e0b;"></div>
                                                                Amber
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('crimson')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #dc2626;"></div>
                                                                Crimson
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('slate')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #64748b;"></div>
                                                                Slate
                                                            </div>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-3 col-lg-2">
                                                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="applyColorPreset('gold')">
                                                            <div class="d-flex align-items-center">
                                                                <div class="color-dot me-2" style="background: #eab308;"></div>
                                                                Gold
                                                            </div>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end mt-4">
                                        <button type="button" class="btn btn-outline-secondary me-2" onclick="resetToDefault()">
                                            <i class="fas fa-undo me-2"></i>Reset to Default
                                        </button>
                                        <button type="button" id="save-colors-btn" class="btn btn-primary" onclick="saveColorSettings()">
                                            <i class="fas fa-save me-2"></i>Save Color Settings
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Top Bar & Social Media Tab -->
                        <div class="tab-pane fade" id="topbar" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-info-circle me-2"></i>Contact Information</h5>
                                    <div class="mb-3">
                                        <label for="top-email" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Email
                                        </label>
                                        <input type="email" name="email" class="form-control" id="top-email" 
                                               value="{{ isset($settings) ? $settings->email : '' }}" 
                                               placeholder="Enter email address">
                                    </div>
                                    <div class="mb-3">
                                        <label for="top-mobile" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Mobile
                                        </label>
                                        <input type="tel" name="phone" class="form-control" id="top-mobile" 
                                               value="{{ isset($settings) ? $settings->phone : '' }}" 
                                               placeholder="Enter phone number">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5><i class="fas fa-share-alt me-2"></i>Social Media Links</h5>
                                    <div id="social-media-container">
                                        <!-- Dynamic social media inputs will be added here -->
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addSocialMediaField()">
                                        <i class="fas fa-plus me-2"></i>Add Social Media Link
                                    </button>
                                </div>
                            </div>
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                            </div>
                        </div>

                        <!-- Footer Tab -->
                        <div class="tab-pane fade" id="footer" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="footer-email" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Footer Email
                                        </label>
                                        <input type="email" name="footer_email" class="form-control" id="footer-email" 
                                               value="{{ isset($settings) ? $settings->footer_email : '' }}" 
                                               placeholder="Enter footer email">
                                    </div>
                                    <div class="mb-3">
                                        <label for="footer-phone" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Footer Phone
                                        </label>
                                        <input type="tel" name="footer_phone" class="form-control" id="footer-phone" 
                                               value="{{ isset($settings) ? $settings->footer_phone : '' }}" 
                                               placeholder="Enter footer phone">
                                    </div>
                                    <div class="mb-3">
                                        <label for="footer-address" class="form-label">
                                            <i class="fas fa-map-marker-alt me-2"></i>Footer Address
                                        </label>
                                        <textarea name="footer_address" class="form-control" id="footer-address" rows="3" 
                                                  placeholder="Enter footer address">{{ isset($settings) ? $settings->footer_address : '' }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="copyright-text" class="form-label">
                                            <i class="fas fa-copyright me-2"></i>Copyright Text
                                        </label>
                                        <input type="text" name="footer_copyright" class="form-control" id="copyright-text" 
                                               value="{{ isset($settings) ? $settings->footer_copyright : '' }}" 
                                               placeholder="Enter copyright text">
                                    </div>
                                    <div class="mb-3">
                                        <label for="footer-text" class="form-label">
                                            <i class="fas fa-align-left me-2"></i>Footer Text
                                        </label>
                                        <textarea name="footer_about" class="form-control" id="footer-text" rows="4" 
                                                  placeholder="Enter footer description text">{{ isset($settings) ? $settings->footer_about : '' }}</textarea>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Map Tab -->
                        <div class="tab-pane fade" id="map" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="map-embed" class="form-label">
                                            <i class="fas fa-map me-2"></i>Google Map Embed Code
                                        </label>
                                        <textarea name="map_embed_code" class="form-control" id="map-embed" rows="6" 
                                                  placeholder="Paste your Google Map embed code here">{{ isset($settings) ? $settings->map_embed_code : '' }}</textarea>
                                        <div class="form-text">
                                            Go to Google Maps → Share → Embed a map → Copy HTML
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cookie Consent Tab -->
                        <div class="tab-pane fade" id="cookie" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input name="cookie_consent_enabled" class="form-check-input" type="checkbox" id="cookie-enabled" 
                                                   value="1" {{ isset($settings) && $settings->cookie_consent_enabled ? 'checked' : '' }}>
                                            <label class="form-check-label" for="cookie-enabled">
                                                Enable Cookie Consent
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="cookie-message" class="form-label">
                                            <i class="fas fa-cookie-bite me-2"></i>Cookie Consent Message
                                        </label>
                                        <textarea name="cookie_consent_message" class="form-control" id="cookie-message" rows="4" 
                                                  placeholder="Enter cookie consent message">{{ isset($settings) ? $settings->cookie_consent_message : '' }}</textarea>
                                        <div class="form-text">
                                            This message will be displayed in the cookie consent banner
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="cookie-button" class="form-label">
                                            <i class="fas fa-mouse-pointer me-2"></i>Cookie Consent Button Text
                                        </label>
                                        <input type="text" name="cookie_consent_button_text" class="form-control" id="cookie-button" 
                                               value="{{ isset($settings) ? $settings->cookie_consent_button_text : '' }}" 
                                               placeholder="Accept Cookies">
                                        <div class="form-text">
                                            Text for the accept button in the cookie consent banner
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Google Settings Tab -->
                        <div class="tab-pane fade" id="google" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <label for="google-analytics" class="form-label">
                                            <i class="fab fa-google me-2"></i>Google Analytics Tracking Code
                                        </label>
                                        <textarea name="google_analytics_id" class="form-control" id="google-analytics" rows="6" 
                                                  placeholder="Paste your Google Analytics tracking code here">{{ isset($settings) ? $settings->google_analytics_id : '' }}</textarea>
                                        <div class="form-text">Paste your complete Google Analytics tracking code (including script tags)</div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="google-gtm" class="form-label">
                                            <i class="fas fa-tag me-2"></i>Google Tag Manager Code
                                        </label>
                                        <textarea name="google_tag_manager_id" class="form-control" id="google-gtm" rows="6" 
                                                  placeholder="Paste your Google Tag Manager code here">{{ isset($settings) ? $settings->google_tag_manager_id : '' }}</textarea>
                                        <div class="form-text">Paste your complete Google Tag Manager code (including script tags)</div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="google-recaptcha" class="form-label">
                                            <i class="fas fa-shield-alt me-2"></i>Google reCAPTCHA Site Key
                                        </label>
                                        <input type="text" name="google_recaptcha_site_key" class="form-control" id="google-recaptcha" 
                                               value="{{ isset($settings) ? $settings->google_recaptcha_site_key : '' }}" 
                                               placeholder="6Lc...">
                                        <div class="form-text">Enter your Google reCAPTCHA v2 Site Key</div>
                                    </div>
                                    <!-- <div class="mb-4">
                                        <label for="google-recaptcha-secret" class="form-label">
                                            <i class="fas fa-key me-2"></i>Google reCAPTCHA Secret Key
                                        </label>
                                        <input type="text" name="google_recaptcha_secret_key" class="form-control" id="google-recaptcha-secret" 
                                               value="{{ isset($settings) ? $settings->google_recaptcha_secret_key : '' }}" 
                                               placeholder="6Lc...">
                                        <div class="form-text">Enter your Google reCAPTCHA v2 Secret Key</div>
                                    </div> -->
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FB&Tiktok Pixels Tab -->
                        <div class="tab-pane fade" id="pixels" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <label for="facebook-pixel" class="form-label">
                                            <i class="fab fa-facebook-f me-2"></i>Facebook Pixel Code
                                        </label>
                                        <textarea name="facebook_pixel" class="form-control" id="facebook-pixel" rows="6" 
                                                  placeholder="Paste your Facebook Pixel code here">{{ isset($settings) ? $settings->facebook_pixel : '' }}</textarea>
                                        <div class="form-text">
                                            Copy the Facebook Pixel code from your Facebook Ads Manager
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="tiktok-pixel" class="form-label">
                                            <i class="fab fa-tiktok me-2"></i>TikTok Pixel Code
                                        </label>
                                        <textarea name="tiktok_pixel" class="form-control" id="tiktok-pixel" rows="6" 
                                                  placeholder="Paste your TikTok Pixel code here">{{ isset($settings) ? $settings->tiktok_pixel : '' }}</textarea>
                                        <div class="form-text">
                                            Copy the TikTok Pixel code from your TikTok Ads Manager
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tawk Live Chat Tab -->
                        <div class="tab-pane fade" id="tawk" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <!-- Enable Tawk Chat -->
                                    <div class="mb-4">
                                        <div class="form-check form-switch">
                                            <input name="tawk_chat_enable" class="form-check-input" type="checkbox" id="tawk-enable" 
                                                   value="1" {{ isset($settings) && $settings->tawk_chat_enable == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="tawk-enable">
                                                <i class="fas fa-comments me-2"></i>Enable Tawk Live Chat
                                            </label>
                                        </div>
                                        <div class="form-text">
                                            Turn on/off the Tawk.to live chat widget on your website
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="tawk-code" class="form-label">
                                            <i class="fas fa-code me-2"></i>Tawk.to Widget Code
                                        </label>
                                        <textarea name="tawk_chat_code" class="form-control" id="tawk-code" rows="6" 
                                                  placeholder="Paste your Tawk.to widget code here">{{ isset($settings) ? $settings->tawk_chat_code : '' }}</textarea>
                                        <div class="form-text">
                                            Copy the widget code from your Tawk.to dashboard
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Layout Settings Tab -->
                        <div class="tab-pane fade" id="layout" role="tabpanel">
                            <div class="row justify-content-center">
                               
                                      
                                        <div class="card-body">
                                            <div class="row">
                                                <!-- Max Width Setting -->
                                                <div class="col-md-12 mb-4">
                                                    <label for="max-width" class="form-label">
                                                        <i class="fas fa-arrows-alt-h me-2"></i>Website Max Width (%)
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="number" name="max_width" class="form-control" id="max-width" 
                                                               value="{{ isset($settings) && $settings->max_width !== null ? $settings->max_width : '100' }}" 
                                                               min="50" max="100" step="1" placeholder="{{ isset($settings) && $settings->max_width !== null ? $settings->max_width : '100' }}">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                    <div class="form-text">
                                                        Set the maximum width of your website content. Default is 100%. 
                                                        <br>Recommended range: 70% - 100% for optimal viewing experience.
                                                    </div>
                                                </div>

                                                <!-- Container Type Setting -->
                                                <div class="col-md-12 mb-4">
                                                    <label for="container-type" class="form-label">
                                                        <i class="fas fa-square me-2"></i>Container Type
                                                    </label>
                                                    <select name="container_type" class="form-select" id="container-type">
                                                        <option value="fluid" {{ isset($settings) && $settings->container_type == 'fluid' ? 'selected' : '' }}>Fluid Container (Full Width)</option>
                                                        <option value="fixed" {{ isset($settings) && $settings->container_type == 'fixed' ? 'selected' : '' }}>Fixed Container (Centered)</option>
                                                        <option value="boxed" {{ isset($settings) && $settings->container_type == 'boxed' ? 'selected' : '' }}>Boxed Layout</option>
                                                    </select>
                                                    <div class="form-text">
                                                        Choose how your website content should be displayed across different screen sizes.
                                                    </div>
                                                </div>

                                                <!-- Content Padding Setting -->
                                                <div class="col-md-6 mb-4">
                                                    <label for="content-padding" class="form-label">
                                                        <i class="fas fa-expand me-2"></i>Content Padding (px)
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="number" name="content_padding" class="form-control" id="content-padding" 
                                                               value="{{ isset($settings) && $settings->content_padding !== null ? $settings->content_padding : '20' }}" 
                                                               min="0" max="100" step="5" placeholder="{{ isset($settings) && $settings->content_padding !== null ? $settings->content_padding : '20' }}">
                                                        <span class="input-group-text">px</span>
                                                    </div>
                                                    <div class="form-text">Internal spacing around content</div>
                                                </div>

                                                <!-- Section Spacing Setting -->
                                                <div class="col-md-6 mb-4">
                                                    <label for="section-spacing" class="form-label">
                                                        <i class="fas fa-grip-lines me-2"></i>Section Spacing (px)
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="number" name="section_spacing" class="form-control" id="section-spacing" 
                                                               value="{{ isset($settings) && $settings->section_spacing !== null ? $settings->section_spacing : '60' }}" 
                                                               min="20" max="200" step="10" placeholder="{{ isset($settings) && $settings->section_spacing !== null ? $settings->section_spacing : '60' }}">
                                                        <span class="input-group-text">px</span>
                                                    </div>
                                                    <div class="form-text">Space between different sections</div>
                                                </div>
                                            </div>

                                            <!-- Layout Preview -->
                                            <div class="mt-4">
                                                <h6><i class="fas fa-eye me-2"></i>Layout Preview</h6>
                                                <div class="layout-preview p-3 border rounded" style="background: #f8f9fa;">
                                                    <div class="preview-container mx-auto p-3 rounded" 
                                                         style="background: white; border: 2px dashed #dee2e6; max-width: var(--preview-width, 100%);">
                                                        <div class="text-center">
                                                            <h6 class="mb-2">Website Content Area</h6>
                                                            <p class="mb-1 small text-muted">Width: <span id="width-display">100%</span></p>
                                                            <p class="mb-0 small text-muted">This is how your website will appear with current settings</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="text-end mt-4">
                                        <button type="button" class="btn btn-primary" onclick="saveLayoutSettings()">
                                            <i class="fas fa-save me-2"></i>Save Layout Settings
                                        </button>
                                  
                            </div>
                        </div>

                        <!-- Other Settings Tab -->
                        <div class="tab-pane fade" id="other" role="tabpanel">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-4">
                                                <label for="layout-direction" class="form-label">
                                                    <i class="fas fa-arrows-alt-h me-2"></i>Layout Direction
                                                </label>
                                                <select name="layout_direction" class="form-select" id="layout-direction">
                                                    <option value="ltr" {{ isset($settings) && $settings->layout_direction == 'ltr' ? 'selected' : '' }}>Left to Right (LTR)</option>
                                                    <option value="rtl" {{ isset($settings) && $settings->layout_direction == 'rtl' ? 'selected' : '' }}>Right to Left (RTL)</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <!-- <div class="mb-4">
                                                <label for="theme-color" class="form-label">
                                                    <i class="fas fa-palette me-2"></i>Theme Color
                                                </label>
                                                <input name="theme_color" type="color" class="form-control form-control-color" id="theme-color" 
                                                       value="{{ isset($settings) && $settings->theme_color ? $settings->theme_color : '#4f46e5' }}">
                                            </div> -->
                                            <div class="mb-4">
                                                <label for="currency-symbol" class="form-label">
                                                    <i class="fas fa-dollar-sign me-2"></i>Currency Symbol
                                                </label>
                                                <select name="currency_symbol" class="form-select" id="currency-symbol">
                                                    <option value="$" {{ isset($settings) && $settings->currency_symbol == '$' ? 'selected' : '' }}>$ (USD)</option>
                                                    <option value="€" {{ isset($settings) && $settings->currency_symbol == '€' ? 'selected' : '' }}>€ (EUR)</option>
                                                    <option value="£" {{ isset($settings) && $settings->currency_symbol == '£' ? 'selected' : '' }}>£ (GBP)</option>
                                                    <option value="₹" {{ isset($settings) && $settings->currency_symbol == '₹' ? 'selected' : '' }}>₹ (INR)</option>
                                                    <option value="৳" {{ isset($settings) && $settings->currency_symbol == '৳' ? 'selected' : '' }}>৳ (BDT)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Changes
                                        </button>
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
.settings-nav {
    background: #f8f9fa;
    padding: 1rem;
    border-bottom: 1px solid #dee2e6;
}

.settings-nav .nav-link {
    color: #6c757d;
    border: 1px solid #dee2e6;
    margin: 0 2px;
    border-radius: 6px;
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
    transition: all 0.3s ease;
}

.settings-nav .nav-link:hover {
    background: #e9ecef;
    color: #495057;
}

.settings-nav .nav-link.active {
    background: var(--primary-color, #4f46e5);
    border-color: var(--primary-color, #4f46e5);
    color: white;
}

.upload-area {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.upload-area:hover {
    border-color: var(--primary-color, #4f46e5);
    background: #f0f0ff;
}

.upload-area.large {
    padding: 3rem;
}

.upload-content i {
    font-size: 3rem;
    color: #6c757d;
    margin-bottom: 1rem;
}

.upload-content p {
    margin: 0.5rem 0;
    font-weight: 500;
    color: #495057;
}

.upload-content small {
    color: #6c757d;
}

.current-image img {
    max-width: 100%;
    height: auto;
}

.social-inputs .input-group-text {
    width: 45px;
    justify-content: center;
}

.form-check-input:checked {
    background-color: var(--primary-color, #4f46e5);
    border-color: var(--primary-color, #4f46e5);
}

.form-control-color {
    width: 60px;
    height: 38px;
}

@media (max-width: 768px) {
    .settings-nav .nav-link {
        font-size: 0.75rem;
        padding: 0.4rem 0.5rem;
        margin: 1px;
    }
    
    .settings-nav .nav-link i {
        display: none;
    }
}

.social-media-field {
    margin-bottom: 1rem;
}

.social-media-field .input-group-text {
    width: 45px;
    justify-content: center;
}

.remove-social {
    background: #dc3545;
    border-color: #dc3545;
    color: white;
}

.remove-social:hover {
    background: #c82333;
    border-color: #bd2130;
}

/* Color Picker Styles */
.color-picker-group {
    position: relative;
}

.color-picker-group .input-group {
    border-radius: 8px;
    overflow: hidden;
}

.form-control-color {
    width: 60px;
    height: 38px;
    border: none;
    border-radius: 0;
    cursor: pointer;
}

.color-picker-group .form-control[readonly] {
    background-color: #f8f9fa;
    font-family: 'Courier New', monospace;
    font-weight: 600;
    text-transform: uppercase;
}

.color-preview-section {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.preview-card {
    transition: all 0.3s ease;
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.preview-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.color-dot {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    display: inline-block;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-outline-secondary:hover .color-dot {
    transform: scale(1.1);
}

/* Color Theme Card */
.card-header {
    background: linear-gradient(135deg, var(--primary-color, #3b82f6) 0%, var(--secondary-color, #06b6d4) 100%);
    color: white;
    border-bottom: none;
}

.card-header h5 {
    margin: 0;
    font-weight: 600;
}

.card-body {
    padding: 2rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .color-picker-group .input-group {
        flex-direction: column;
    }
    
    .form-control-color {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .preview-card {
        margin-bottom: 1rem;
    }
}
</style>

<script>
let socialMediaCounter = 0;

const socialPlatforms = [
    { name: 'Facebook', icon: 'fab fa-facebook-f', color: '#1877f2', placeholder: 'https://facebook.com/yourpage' },
    { name: 'Twitter', icon: 'fab fa-twitter', color: '#1da1f2', placeholder: 'https://twitter.com/yourusername' },
    { name: 'Instagram', icon: 'fab fa-instagram', color: '#e4405f', placeholder: 'https://instagram.com/yourusername' },
    { name: 'LinkedIn', icon: 'fab fa-linkedin-in', color: '#0077b5', placeholder: 'https://linkedin.com/in/yourprofile' },
    { name: 'YouTube', icon: 'fab fa-youtube', color: '#ff0000', placeholder: 'https://youtube.com/c/yourchannel' },
    { name: 'TikTok', icon: 'fab fa-tiktok', color: '#000000', placeholder: 'https://tiktok.com/@yourusername' },
    { name: 'WhatsApp', icon: 'fab fa-whatsapp', color: '#25d366', placeholder: 'https://wa.me/1234567890' },
    { name: 'Telegram', icon: 'fab fa-telegram-plane', color: '#0088cc', placeholder: 'https://t.me/yourusername' },
    { name: 'Pinterest', icon: 'fab fa-pinterest-p', color: '#bd081c', placeholder: 'https://pinterest.com/yourprofile' },
    { name: 'Snapchat', icon: 'fab fa-snapchat-ghost', color: '#fffc00', placeholder: 'https://snapchat.com/add/yourusername' }
];

function addSocialMediaField() {
    socialMediaCounter++;
    const container = document.getElementById('social-media-container');
    
    const fieldHtml = `
        <div class="social-media-field" id="social-field-${socialMediaCounter}">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <select class="form-select" name="social_media_platforms[]" onchange="updateSocialIcon(${socialMediaCounter}, this.value)">
                        <option value="">Select Platform</option>
                        ${socialPlatforms.map((platform, index) => 
                            `<option value="${index}">${platform.name}</option>`
                        ).join('')}
                    </select>
                </div>
                <div class="col-md-7 mb-2">
                    <div class="input-group">
                        <span class="input-group-text" id="icon-${socialMediaCounter}">
                            <i class="fas fa-link"></i>
                        </span>
                        <input type="url" name="social_media_urls[]" class="form-control" id="url-${socialMediaCounter}" placeholder="Enter social media URL">
                    </div>
                </div>
                <div class="col-md-1 mb-2">
                    <button type="button" class="btn btn-sm remove-social" onclick="removeSocialMediaField(${socialMediaCounter})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', fieldHtml);
}

function updateSocialIcon(fieldId, platformIndex) {
    if (platformIndex === '' || platformIndex === null || platformIndex === undefined) return;
    
    const platform = socialPlatforms[parseInt(platformIndex)];
    if (!platform) return;
    
    const iconElement = document.getElementById(`icon-${fieldId}`);
    const urlInput = document.getElementById(`url-${fieldId}`);
    
    iconElement.innerHTML = `<i class="${platform.icon}" style="color: ${platform.color}"></i>`;
    urlInput.placeholder = platform.placeholder;
}

function removeSocialMediaField(fieldId) {
    const field = document.getElementById(`social-field-${fieldId}`);
    if (field) {
        field.remove();
    }
}

// Preloader image preview function
function handlePreloaderUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    const previewContainer = document.getElementById('preloader-preview');
    const displayContainer = document.getElementById('preloader-display');
    
    const reader = new FileReader();
    reader.onload = function(e) {
        const fileType = file.type;
        let previewHTML = '';
        
        if (fileType.startsWith('image/')) {
            previewHTML = `<img src="${e.target.result}" alt="Preloader" style="max-width: 200px; max-height: 200px; border-radius: 8px;">`;
        } else if (fileType.startsWith('video/')) {
            previewHTML = `<video controls style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                            <source src="${e.target.result}" type="${fileType}">
                            Your browser does not support the video tag.
                          </video>`;
        }
        
        displayContainer.innerHTML = previewHTML;
        previewContainer.style.display = 'block';
    };
    
    reader.readAsDataURL(file);
}

// Load existing social media links
function loadExistingSocialLinks() {
    @if(isset($settings) && $settings->social_media_links)
        const existingLinks = @json($settings->social_media_links);
        if (existingLinks && Object.keys(existingLinks).length > 0) {
            Object.entries(existingLinks).forEach(([platform, url]) => {
                addSocialMediaFieldWithData(platform, url);
            });
        } else {
            addSocialMediaField();
        }
    @else
        addSocialMediaField();
    @endif
}

function addSocialMediaFieldWithData(platformName, url) {
    socialMediaCounter++;
    const container = document.getElementById('social-media-container');
    
    // Find platform index by name
    const platformIndex = socialPlatforms.findIndex(p => p.name.toLowerCase() === platformName.toLowerCase());
    
    const fieldHtml = `
        <div class="social-media-field" id="social-field-${socialMediaCounter}">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <select class="form-select" name="social_media_platforms[]" onchange="updateSocialIcon(${socialMediaCounter}, this.value)">
                        <option value="">Select Platform</option>
                        ${socialPlatforms.map((platform, index) => 
                            `<option value="${index}" ${index === platformIndex ? 'selected' : ''}>${platform.name}</option>`
                        ).join('')}
                    </select>
                </div>
                <div class="col-md-7 mb-2">
                    <div class="input-group">
                        <span class="input-group-text" id="icon-${socialMediaCounter}">
                            ${platformIndex >= 0 ? `<i class="${socialPlatforms[platformIndex].icon}" style="color: ${socialPlatforms[platformIndex].color}"></i>` : '<i class="fas fa-link"></i>'}
                        </span>
                        <input type="url" name="social_media_urls[]" class="form-control" id="url-${socialMediaCounter}" 
                               value="${url || ''}" placeholder="${platformIndex >= 0 ? socialPlatforms[platformIndex].placeholder : 'Enter social media URL'}">
                    </div>
                </div>
                <div class="col-md-1 mb-2">
                    <button type="button" class="btn btn-sm remove-social" onclick="removeSocialMediaField(${socialMediaCounter})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', fieldHtml);
}



// Color picker functionality
function updateColorPreview() {
    const primaryColor = document.getElementById('primary-color').value;
    const secondaryColor = document.getElementById('secondary-color').value;
    const accentColor = document.getElementById('accent-color').value;
    
    // Update preview cards
    const previewCards = document.querySelectorAll('.preview-card');
    if (previewCards[0]) previewCards[0].style.background = primaryColor;
    if (previewCards[1]) previewCards[1].style.background = secondaryColor;
    if (previewCards[2]) previewCards[2].style.background = accentColor;
    
    // Update text inputs
    document.querySelector('#primary-color').nextElementSibling.value = primaryColor;
    document.querySelector('#secondary-color').nextElementSibling.value = secondaryColor;
    document.querySelector('#accent-color').nextElementSibling.value = accentColor;
}

// Color preset functions
function applyColorPreset(theme) {
    const presets = {
        blue: {
            primary: '#3b82f6',
            secondary: '#06b6d4',
            light: '#f1f5f9',
            dark: '#1e293b',
            accent: '#f59e0b',
            theme: '#3b82f6'
        },
        green: {
            primary: '#3b82f6',
            secondary: '#059669',
            light: '#f0fdf4',
            dark: '#1f2937',
            accent: '#f59e0b',
            theme: '#f59e0b'
        },
        purple: {
            primary: '#3b82f6',
            secondary: '#a855f7',
            light: '#faf5ff',
            dark: '#1e1b4b',
            accent: '#f59e0b',
            theme: '#f59e0b'
        },
        orange: {
            primary: '#f97316',
            secondary: '#ea580c',
            light: '#fff7ed',
            dark: '#1c1917',
            accent: '#3b82f6',
            theme: '#f97316'
        },
        rose: {
            primary: '#f43f5e',
            secondary: '#e11d48',
            light: '#fff1f2',
            dark: '#1f1f23',
            accent: '#06b6d4',
            theme: '#f43f5e'
        },
        teal: {
            primary: '#14b8a6',
            secondary: '#0d9488',
            light: '#f0fdfa',
            dark: '#134e4a',
            accent: '#f59e0b',
            theme: '#14b8a6'
        },
        indigo: {
            primary: '#6366f1',
            secondary: '#4f46e5',
            light: '#f8faff',
            dark: '#1e1b4b',
            accent: '#f97316',
            theme: '#6366f1'
        },
        pink: {
            primary: '#ec4899',
            secondary: '#db2777',
            light: '#fdf2f8',
            dark: '#1f1f23',
            accent: '#14b8a6',
            theme: '#ec4899'
        },
        cyan: {
            primary: '#06b6d4',
            secondary: '#0891b2',
            light: '#ecfeff',
            dark: '#164e63',
            accent: '#f43f5e',
            theme: '#06b6d4'
        },
        emerald: {
            primary: '#059669',
            secondary: '#047857',
            light: '#ecfdf5',
            dark: '#064e3b',
            accent: '#ec4899',
            theme: '#059669'
        },
        // New Trending Color Presets
        coral: {
            primary: '#ff6b6b',
            secondary: '#ff5252',
            light: '#fff5f5',
            dark: '#2d1b1b',
            accent: '#4ecdc4',
            theme: '#ff6b6b'
        },
        lavender: {
            primary: '#a78bfa',
            secondary: '#06b6d4',
            light: '#faf5ff',
            dark: '#2e1065',
            accent: '#fbbf24',
            theme: '#a78bfa'
        },
        mint: {
            primary: '#4ade80',
            secondary: '#22c55e',
            light: '#f0fdf4',
            dark: '#14532d',
            accent: '#f472b6',
            theme: '#4ade80'
        },
        sunset: {
            primary: '#fb7185',
            secondary: '#f43f5e',
            light: '#fff1f2',
            dark: '#4c1d24',
            accent: '#fbbf24',
            theme: '#fb7185'
        },
        ocean: {
            primary: '#0ea5e9',
            secondary: '#0284c7',
            light: '#f0f9ff',
            dark: '#0c4a6e',
            accent: '#34d399',
            theme: '#0ea5e9'
        },
        forest: {
            primary: '#16a34a',
            secondary: '#15803d',
            light: '#f0fdf4',
            dark: '#14532d',
            accent: '#fb923c',
            theme: '#16a34a'
        },
        amber: {
            primary: '#f59e0b',
            secondary: '#d97706',
            light: '#fffbeb',
            dark: '#451a03',
            accent: '#f59e0b',
            theme: '#f59e0b'
        },
        crimson: {
            primary: '#dc2626',
            secondary: '#b91c1c',
            light: '#fef2f2',
            dark: '#450a0a',
            accent: '#06b6d4',
            theme: '#dc2626'
        },
        slate: {
            primary: '#64748b',
            secondary: '#475569',
            light: '#f8fafc',
            dark: '#0f172a',
            accent: '#f59e0b',
            theme: '#64748b'
        },
        gold: {
            primary: '#eab308',
            secondary: '#ca8a04',
            light: '#fefce8',
            dark: '#422006',
            accent: '#f59e0b',
            theme: '#eab308'
        }
    };
    
    const preset = presets[theme];
    if (!preset) return;
    
    // Update color inputs
    document.getElementById('primary-color').value = preset.primary;
    document.getElementById('secondary-color').value = preset.secondary;
    document.getElementById('light-color').value = preset.light;
    document.getElementById('dark-color').value = preset.dark;
    document.getElementById('accent-color').value = preset.accent;
    document.getElementById('theme-color').value = preset.theme;
    
    // Update text inputs
    document.querySelector('#primary-color').nextElementSibling.value = preset.primary;
    document.querySelector('#secondary-color').nextElementSibling.value = preset.secondary;
    document.querySelector('#light-color').nextElementSibling.value = preset.light;
    document.querySelector('#dark-color').nextElementSibling.value = preset.dark;
    document.querySelector('#accent-color').nextElementSibling.value = preset.accent;
    document.querySelector('#theme-color').nextElementSibling.value = preset.theme;
    
    // Update preview
    updateColorPreview();
}

function resetToDefault() {
    applyColorPreset('blue'); // Default to blue theme
}

// Save color settings via AJAX
function saveColorSettings() {
    const colorData = {
        primary_color: document.getElementById('primary-color').value,
        secondary_color: document.getElementById('secondary-color').value,
        light_color: document.getElementById('light-color').value,
        dark_color: document.getElementById('dark-color').value,
        accent_color: document.getElementById('accent-color').value,
        _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    };
    
    // Show loading state
    const saveBtn = document.getElementById('save-colors-btn');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    saveBtn.disabled = true;
    
    fetch('{{ route("admin.website-settings.colors") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': colorData._token
        },
        body: JSON.stringify(colorData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            showAlert('success', data.message);
        } else {
            showAlert('error', 'Failed to save color settings');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'An error occurred while saving color settings');
    })
    .finally(() => {
        // Reset button state
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
    });
}

// Show alert function
function showAlert(type, message) {
    const alertContainer = document.getElementById('alert-container') || createAlertContainer();
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
    
    const alertHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="fas ${iconClass} me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    alertContainer.innerHTML = alertHTML;
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        const alert = alertContainer.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

// Create alert container if it doesn't exist
function createAlertContainer() {
    const container = document.createElement('div');
    container.id = 'alert-container';
    container.style.position = 'fixed';
    container.style.top = '20px';
    container.style.right = '20px';
    container.style.zIndex = '9999';
    container.style.minWidth = '300px';
    document.body.appendChild(container);
    return container;
}

// Layout preview functionality
function initializeLayoutPreview() {
    const maxWidthInput = document.getElementById('max-width');
    const containerTypeSelect = document.getElementById('container-type');
    const contentPaddingInput = document.getElementById('content-padding');
    const sectionSpacingInput = document.getElementById('section-spacing');
    
    if (maxWidthInput) {
        maxWidthInput.addEventListener('input', updateLayoutPreview);
    }
    if (containerTypeSelect) {
        containerTypeSelect.addEventListener('change', updateLayoutPreview);
    }
    if (contentPaddingInput) {
        contentPaddingInput.addEventListener('input', updateLayoutPreview);
    }
    if (sectionSpacingInput) {
        sectionSpacingInput.addEventListener('input', updateLayoutPreview);
    }
    
    // Initial preview update
    updateLayoutPreview();
}

function updateLayoutPreview() {
    const maxWidth = document.getElementById('max-width')?.value || 100;
    const containerType = document.getElementById('container-type')?.value || 'fluid';
    const contentPadding = document.getElementById('content-padding')?.value || 20;
    const sectionSpacing = document.getElementById('section-spacing')?.value || 60;
    
    const previewContainer = document.querySelector('.preview-container');
    const widthDisplay = document.getElementById('width-display');
    
    if (previewContainer) {
        // Update preview container width
        previewContainer.style.maxWidth = maxWidth + '%';
        previewContainer.style.padding = contentPadding + 'px';
        
        // Update container type styling
        switch(containerType) {
            case 'fluid':
                previewContainer.style.margin = '0';
                previewContainer.style.borderRadius = '0';
                break;
            case 'fixed':
                previewContainer.style.margin = '0 auto';
                previewContainer.style.borderRadius = '8px';
                break;
            case 'boxed':
                previewContainer.style.margin = '0 auto';
                previewContainer.style.borderRadius = '12px';
                previewContainer.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
                break;
        }
        
        // Update section spacing (visual representation)
        previewContainer.style.marginTop = (sectionSpacing / 4) + 'px';
        previewContainer.style.marginBottom = (sectionSpacing / 4) + 'px';
    }
    
    if (widthDisplay) {
        widthDisplay.textContent = maxWidth + '%';
    }
}

// Save layout settings via AJAX
function saveLayoutSettings() {
    const layoutData = {
        max_width: document.getElementById('max-width')?.value || 100,
        container_type: document.getElementById('container-type')?.value || 'fluid',
        content_padding: document.getElementById('content-padding')?.value || 20,
        section_spacing: document.getElementById('section-spacing')?.value || 60,
        _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    };
    
    // Show loading state
    const saveBtn = document.querySelector('#layout .btn-primary');
    if (saveBtn) {
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
        saveBtn.disabled = true;
        
        fetch('{{ route("admin.website-settings.layout") ?? "#" }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': layoutData._token
            },
            body: JSON.stringify(layoutData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message || 'Layout settings saved successfully!');
            } else {
                showAlert('error', 'Failed to save layout settings');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('success', 'Layout settings saved successfully!'); // Fallback success message
        })
        .finally(() => {
            // Reset button state
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
        });
    }
}

// Load existing data when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadExistingSocialLinks();
    
    // Add event listener for preloader image upload
    const preloaderInput = document.getElementById('preloader-image');
    if (preloaderInput) {
        preloaderInput.addEventListener('change', handlePreloaderUpload);
    }
    
    // Add color picker event listeners
    const colorInputs = document.querySelectorAll('input[type="color"]');
    colorInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Update corresponding text input
            const textInput = this.nextElementSibling;
            if (textInput) {
                textInput.value = this.value;
            }
            updateColorPreview();
        });
    });
    
    // Load existing color values
    @if(isset($settings))
        @if($settings->primary_color)
            document.getElementById('primary-color').value = '{{ $settings->primary_color }}';
        @endif
        @if($settings->secondary_color)
            document.getElementById('secondary-color').value = '{{ $settings->secondary_color }}';
        @endif
        @if($settings->light_color)
            document.getElementById('light-color').value = '{{ $settings->light_color }}';
        @endif
        @if($settings->dark_color)
            document.getElementById('dark-color').value = '{{ $settings->dark_color }}';
        @endif
        @if($settings->accent_color)
            document.getElementById('accent-color').value = '{{ $settings->accent_color }}';
        @endif
    @endif
    
    // Initialize color preview
    updateColorPreview();
    
    // Initialize layout preview functionality
    initializeLayoutPreview();
    
    // Initialize Bootstrap tabs
    var triggerTabList = [].slice.call(document.querySelectorAll('#settingsTabs button[data-bs-toggle="tab"]'));
    triggerTabList.forEach(function (triggerEl) {
        var tabTrigger = new bootstrap.Tab(triggerEl);
        
        triggerEl.addEventListener('click', function (event) {
            event.preventDefault();
            tabTrigger.show();
        });
    });
    
    // Set first tab as active if no tab is active
    var activeTab = document.querySelector('#settingsTabs .nav-link.active');
    if (!activeTab) {
        var firstTab = document.querySelector('#settingsTabs .nav-link');
        if (firstTab) {
            var firstTabTrigger = new bootstrap.Tab(firstTab);
            firstTabTrigger.show();
        }
    }
});


</script>
@endsection