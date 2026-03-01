<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name') }}</title>
    
    <!-- Favicon -->
    @if(isset($settings) && $settings->favicon)
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $settings->favicon) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <!-- Custom Admin CSS -->
    <style>
        :root {
            --sidebar-width: 280px;
            --topbar-height: 70px;
            --primary-color: #3b82f6;
            --secondary-color: #06b6d4;
            --accent-color: #f59e0b;
            --sidebar-bg: linear-gradient(135deg, var(--primary-color) 30%, var(--secondary-color) 100%);
            --sidebar-text: rgba(255, 255, 255, 0.8);
            --sidebar-hover: rgba(255, 255, 255, 0.1);
            --sidebar-active: rgba(255, 255, 255, 0.2);
            --glass-bg: rgba(255, 255, 255, 0.05);
            --shadow-light: 0 8px 32px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            margin: 0;
            padding: 0;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            backdrop-filter: blur(20px);
            z-index: 1000;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: var(--shadow-medium);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
        }

        .sidebar-brand h4 {
            color: white;
            margin: 0;
            font-weight: 700;
            font-size: 1.4rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
        }

        .sidebar-brand h4 i {
            background: linear-gradient(45deg, #f59e0b, #f5576c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-right: 0.5rem;
            font-size: 1.6rem;
        }

        .sidebar-nav {
            padding: 1.5rem 0;
        }

        .nav-item {
            margin: 0.4rem 1rem;
        }

        .nav-link {
            color: var(--sidebar-text);
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            border-radius: 12px;
            position: relative;
            overflow: hidden;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s;
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link:hover {
            background: var(--sidebar-hover);
            color: white;
            transform: translateX(8px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .nav-link.active {
            background: var(--sidebar-active);
            color: white;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: linear-gradient(45deg, #f59e0b, #f5576c);
            border-radius: 2px;
        }

        .nav-link i {
            width: 24px;
            margin-right: 1rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .nav-link:hover i {
            transform: scale(1.1);
            color: #f59e0b;
        }

        .nav-link.active i {
            color: #f59e0b;
            transform: scale(1.1);
        }

        /* Dropdown Styles */
        .dropdown-menu-custom {
            background: rgba(255, 255, 255, 0.08);
            border: none;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.1);
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            margin: 0.5rem 0;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dropdown-menu-custom.show {
            max-height: 600px;
            padding: 0.5rem 0;
        }

        .dropdown-item-custom {
            color: var(--sidebar-text);
            padding: 0.8rem 1.5rem 0.8rem 3.5rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-size: 0.9rem;
            font-weight: 500;
            margin: 0.2rem 1rem;
            border-radius: 8px;
            position: relative;
        }

        .dropdown-item-custom::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 0;
            background: linear-gradient(45deg, #f59e0b, #f5576c);
            border-radius: 2px;
            transition: height 0.3s ease;
        }

        .dropdown-item-custom:hover::before {
            height: 70%;
        }

        .dropdown-item-custom:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(6px);
        }

        .dropdown-item-custom.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dropdown-item-custom.active::before {
            height: 70%;
        }

        .dropdown-item-custom i {
            width: 18px;
            margin-right: 0.8rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .dropdown-item-custom:hover i {
            color: #f59e0b;
            transform: scale(1.1);
        }

        .dropdown-item-custom.active i {
            color: #f59e0b;
        }

        .dropdown-toggle-custom {
            cursor: pointer;
            position: relative;
        }

        .dropdown-toggle-custom .fa-chevron-down {
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            margin-left: auto;
            font-size: 0.8rem;
            opacity: 0.7;
        }

        .dropdown-toggle-custom.expanded .fa-chevron-down {
            transform: rotate(180deg);
            color: #f59e0b;
            opacity: 1;
        }

        .dropdown-toggle-custom:hover .fa-chevron-down {
            color: #f59e0b;
            opacity: 1;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .topbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            height: var(--topbar-height);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            box-shadow: var(--shadow-light);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .topbar h5 {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
            margin: 0;
        }

        .content-area {
            padding: 2rem;
            background: rgba(255, 255, 255, 0.02);
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-light);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stats-label {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .card {
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow-light);
        }

        .alert {
            border-radius: 12px;
            border: none;
            backdrop-filter: blur(20px);
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            color: #059669;
            border-left: 4px solid #10b981;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }

        /* Upload Area Styles */
        .upload-area {
            border: 2px dashed rgba(102, 126, 234, 0.3);
            border-radius: 16px;
            padding: 3rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .upload-area::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(102, 126, 234, 0.05), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
            opacity: 0;
        }

        .upload-area:hover::before {
            opacity: 1;
            animation: shimmer 1.5s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .upload-area:hover {
            border-color: var(--primary-color);
            background: rgba(102, 126, 234, 0.05);
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }

        .upload-content {
            position: relative;
            z-index: 2;
        }

        .upload-content i {
            font-size: 3rem;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .upload-area:hover .upload-content i {
            transform: scale(1.1);
        }

        .upload-content p {
            margin: 0.8rem 0;
            color: #374151;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .upload-content small {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .current-image img {
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
        }

        .current-image img:hover {
            transform: scale(1.02);
            box-shadow: var(--shadow-medium);
        }

        /* Settings Navigation */
        .settings-nav .nav-pills .nav-link {
            color: #6b7280;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-right: 0.8rem;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .settings-nav .nav-pills .nav-link:hover {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        }

        .settings-nav .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
        }

        /* General Nav Pills States */
        .nav-pills .nav-link {
            color: #6b7280;
        }
        
        .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
            color: white;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            :root {
                --sidebar-width: 260px;
            }
        }

        @media (max-width: 992px) {
            :root {
                --sidebar-width: 240px;
            }
            
            .content-area {
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: none;
            }
            
            .sidebar.show {
                transform: translateX(0);
                box-shadow: var(--shadow-medium);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .topbar {
                padding: 0 1rem;
            }
            
            .content-area {
                padding: 1rem;
            }
            
            .stats-card {
                padding: 1.5rem;
            }
            
            .upload-area {
                padding: 2rem;
            }
        }

        @media (max-width: 576px) {
            .sidebar-brand {
                padding: 1rem;
            }
            
            .sidebar-brand h4 {
                font-size: 1.2rem;
            }
            
            .nav-link {
                padding: 0.8rem 1rem;
                font-size: 0.9rem;
            }
            
            .dropdown-item-custom {
                padding: 0.6rem 1rem 0.6rem 2.5rem;
                font-size: 0.85rem;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            @if(isset($settings) && $settings->logo)
                <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo" style="height: 40px; max-width: 180px;">
            @else
                <h4><i class="fas fa-chart-line me-2"></i>{{ config('app.name') }}</h4>
            @endif
        </div>
        
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                @if(Auth::user()->hasPermission('dashboard'))
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>
                @endif

                @if(Auth::user()->hasPermission('hero-slider'))
                <li class="nav-item">
                    <a href="{{ route('admin.hero-slider') }}" class="nav-link {{ request()->routeIs('admin.hero-slider*') ? 'active' : '' }}">
                        <i class="fas fa-images"></i>
                        Hero Slider
                    </a>
                </li>
                @endif

                <!-- Content Management Dropdown -->
                @if(Auth::user()->hasPermission('about-us') || Auth::user()->hasPermission('about-me') || Auth::user()->hasPermission('services') || Auth::user()->hasPermission('portfolio') || Auth::user()->hasPermission('doctors') || Auth::user()->hasPermission('blog') || Auth::user()->hasPermission('video-gallery') || Auth::user()->hasPermission('image-gallery') || Auth::user()->hasPermission('testimonial') || Auth::user()->hasPermission('case-study') || Auth::user()->hasPermission('pricing') || Auth::user()->hasPermission('product'))
                <li class="nav-item">
                    <div class="nav-link dropdown-toggle-custom {{ request()->routeIs('admin.aboutus*', 'admin.aboutme*', 'admin.services*', 'admin.portfolio*', 'admin.blog*', 'admin.video-gallery*', 'admin.image-gallery*', 'admin.testimonial*', 'admin.case-studies*', 'admin.pricing*', 'admin.products*') ? 'expanded' : '' }}" onclick="toggleDropdown(this)">
                        <i class="fas fa-folder"></i>
                        Content Management
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="dropdown-menu-custom {{ request()->routeIs('admin.aboutus*', 'admin.aboutme*', 'admin.services*', 'admin.portfolio*', 'admin.doctors*', 'admin.blog*', 'admin.video-gallery*', 'admin.image-gallery*', 'admin.testimonial*', 'admin.case-studies*', 'admin.pricing*', 'admin.products*') ? 'show' : '' }}">
                        @if(Auth::user()->hasPermission('about-us'))
                        <a href="{{ route('admin.aboutus') }}" class="dropdown-item-custom {{ request()->routeIs('admin.aboutus*') ? 'active' : '' }}">
                            <i class="fas fa-info-circle"></i>
                            About Us
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('about-me'))
                        <a href="{{ route('admin.aboutme') }}" class="dropdown-item-custom {{ request()->routeIs('admin.aboutme*') ? 'active' : '' }}">
                            <i class="fas fa-user"></i>
                            About Me
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('services'))
                        <a href="{{ route('admin.services') }}" class="dropdown-item-custom {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
                            <i class="fas fa-cogs"></i>
                            Services
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('portfolio'))
                        <a href="{{ route('admin.portfolio') }}" class="dropdown-item-custom {{ request()->routeIs('admin.portfolio*') ? 'active' : '' }}">
                            <i class="fas fa-briefcase"></i>
                            Portfolio
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('doctors'))
                        <a href="{{ route('admin.doctors') }}" class="dropdown-item-custom {{ request()->routeIs('admin.doctors*') ? 'active' : '' }}">
                            <i class="fas fa-user-md"></i>
                            Doctors
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('blog'))
                        <a href="{{ route('admin.blog.index') }}" class="dropdown-item-custom {{ request()->routeIs('admin.blog.index', 'admin.blog.create', 'admin.blog.edit', 'admin.blog.show') ? 'active' : '' }}">
                            <i class="fas fa-blog"></i>
                            Blog
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('video-gallery'))
                        <a href="{{ route('admin.video-gallery') }}" class="dropdown-item-custom {{ request()->routeIs('admin.video-gallery*') ? 'active' : '' }}">
                            <i class="fas fa-video"></i>
                            Video Gallery
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('image-gallery'))
                        <a href="{{ route('admin.image-gallery') }}" class="dropdown-item-custom {{ request()->routeIs('admin.image-gallery*') ? 'active' : '' }}">
                            <i class="fas fa-images"></i>
                            Image Gallery
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('insurance'))
                        <a href="{{ route('admin.insurance') }}" class="dropdown-item-custom {{ request()->routeIs('admin.insurance*') ? 'active' : '' }}">
                            <i class="fas fa-shield-heart"></i>
                            Insurance
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('testimonial'))
                        <a href="{{ route('admin.testimonial') }}" class="dropdown-item-custom {{ request()->routeIs('admin.testimonial*') ? 'active' : '' }}">
                            <i class="fas fa-star"></i>
                            Testimonial
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('case-study'))
                        <a href="{{ route('admin.case-studies') }}" class="dropdown-item-custom {{ request()->routeIs('admin.case-studies*') ? 'active' : '' }}">
                            <i class="fas fa-clipboard-list"></i>
                            Case Study
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('pricing'))
                        <a href="{{ route('admin.pricing') }}" class="dropdown-item-custom {{ request()->routeIs('admin.pricing*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i>
                            Pricing
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('product'))
                        <a href="{{ route('admin.products.index') }}" class="dropdown-item-custom {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                            <i class="fas fa-box"></i>
                            Product
                        </a>
                        @endif
                    </div>
                </li>
                @endif

                @if(Auth::user()->hasPermission('contact'))
                <li class="nav-item">
                    <a href="{{ route('admin.contact') }}" class="nav-link {{ request()->routeIs('admin.contact*') ? 'active' : '' }}">
                        <i class="fas fa-envelope"></i>
                        Contact
                    </a>
                </li>
                @endif
                @if(Auth::user()->hasPermission('appointments'))
                <li class="nav-item">
                    <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i>
                        Appointments
                    </a>
                </li>
                @endif

                @if(Auth::user()->hasPermission('quotes'))
                <li class="nav-item">
                    <a href="{{ route('admin.quotes.index') }}" class="nav-link {{ request()->routeIs('admin.quotes*') ? 'active' : '' }}">
                        <i class="fas fa-quote-left"></i>
                        Quote Requests
                    </a>
                </li>
                @endif

                @if(Auth::user()->hasPermission('announcement-popup'))
                <li class="nav-item">
                    <a href="{{ route('admin.announcement-popup.index') }}" class="nav-link {{ request()->routeIs('admin.announcement-popup*') ? 'active' : '' }}">
                        <i class="fas fa-bullhorn"></i>
                        Announcement Popup
                    </a>
                </li>
                @endif

                @if(Auth::user()->hasPermission('clients'))
                <li class="nav-item">
                    <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">
                        <i class="fas fa-handshake"></i>
                        Clients
                    </a>
                </li>
                @endif
           
                @if(Auth::user()->hasPermission('website-settings'))
                <li class="nav-item">
                    <a href="{{ route('admin.website-settings') }}" class="nav-link {{ request()->routeIs('admin.website-settings') ? 'active' : '' }}">
                        <i class="fas fa-globe"></i>
                        Website Settings
                    </a>
                </li>
                @endif
                
                @if(Auth::user()->hasPermission('section-menu-customize'))
                <li class="nav-item">
                    <a href="{{ route('admin.section-menu-customize') }}" class="nav-link {{ request()->routeIs('admin.section-menu-customize*') ? 'active' : '' }}">
                        <i class="fas fa-th-list"></i>
                        Section & Menu Customize
                    </a>
                </li>
                @endif
                
                <!-- Clear & Optimize Dropdown -->
                @if(Auth::user()->hasPermission('clear-optimize'))
                <li class="nav-item">
                    <div class="nav-link dropdown-toggle-custom {{ request()->routeIs('admin.clear-optimize*') ? 'expanded' : '' }}" onclick="toggleDropdown(this)">
                        <i class="fas fa-broom"></i>
                        Clear & Optimize
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="dropdown-menu-custom {{ request()->routeIs('admin.clear-optimize*') ? 'show' : '' }}">
                        <a href="#" class="dropdown-item-custom" onclick="clearCache(event)">
                            <i class="fas fa-trash-alt"></i>
                            Clear Cache
                        </a>
                        <a href="#" class="dropdown-item-custom" onclick="clearRoute(event)">
                            <i class="fas fa-route"></i>
                            Clear Route
                        </a>
                        <a href="#" class="dropdown-item-custom" onclick="clearView(event)">
                            <i class="fas fa-eye"></i>
                            Clear View
                        </a>
                    </div>
                </li>
                @endif
                
                <!-- Site Policies -->
                @if(Auth::user()->hasPermission('site-policies'))
                <li class="nav-item">
                    <a href="{{ route('admin.site-policies.index') }}" class="nav-link {{ request()->routeIs('admin.site-policies*') ? 'active' : '' }}">
                        <i class="fas fa-file-contract"></i>
                        Site Policies
                    </a>
                </li>
                @endif
                
                @if(Auth::user()->hasPermission('users'))
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        Users
                    </a>
                </li>
                @endif
                <!-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-cog"></i>
                        Settings
                    </a>
                </li> -->
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-link d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 ms-2">@yield('page-title', 'Dashboard')</h5>
            </div>
            
            <div class="dropdown">
                <button class="btn btn-link dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                    @if(Auth::user()->profile_image)
                        <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" 
                             alt="Profile" 
                             class="rounded-circle me-2" 
                             style="width: 32px; height: 32px; object-fit: cover;">
                    @else
                        <i class="fas fa-user-circle me-2" style="font-size: 32px;"></i>
                    @endif
                    {{ Auth::user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                    <!-- <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li> -->
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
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

            @yield('content')
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <script>
        // Dropdown toggle function
        function toggleDropdown(element) {
            const dropdown = element.nextElementSibling;
            const isExpanded = element.classList.contains('expanded');
            
            if (isExpanded) {
                element.classList.remove('expanded');
                dropdown.classList.remove('show');
            } else {
                element.classList.add('expanded');
                dropdown.classList.add('show');
            }
        }

        // Clear Cache function
        function clearCache(event) {
            event.preventDefault();
            if (confirm('Are you sure you want to clear the cache?')) {
                fetch('{{ route("admin.clear-cache") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Cache cleared successfully!');
                    } else {
                        alert('Error clearing cache: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error.message);
                });
            }
        }

        // Clear Route function
        function clearRoute(event) {
            event.preventDefault();
            if (confirm('Are you sure you want to clear the route cache?')) {
                fetch('{{ route("admin.clear-route") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Route cache cleared successfully!');
                    } else {
                        alert('Error clearing route cache: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error.message);
                });
            }
        }

        // Clear View function
        function clearView(event) {
            event.preventDefault();
            if (confirm('Are you sure you want to clear the view cache?')) {
                fetch('{{ route("admin.clear-view") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('View cache cleared successfully!');
                    } else {
                        alert('Error clearing view cache: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error.message);
                });
            }
        }

        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !toggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
