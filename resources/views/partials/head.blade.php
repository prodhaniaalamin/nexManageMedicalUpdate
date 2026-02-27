<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', isset($settings) && $settings->seo_title ? $settings->seo_title : 'NexManage - Business Management Solutions')</title>
<meta name="description" content="@yield('description', isset($settings) && $settings->seo_meta_description ? $settings->seo_meta_description : 'NexManage - Modern business management platform providing comprehensive solutions for business operations.')">
<meta name="keywords" content="@yield('keywords', 'NexManage, business management, enterprise solutions, business operations, management platform')">
<meta name="author" content="NexManage">

<!-- Favicon -->
@if(isset($settings) && $settings->favicon)
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $settings->favicon) }}?v={{ time() }}">
@endif


<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet">

<!-- Custom CSS -->
<link href="{{ asset('css/style.css') }}" rel="stylesheet">

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>