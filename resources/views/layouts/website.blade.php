<!DOCTYPE html>
<html lang="en">
@if(isset($settings) && $settings->favicon)
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $settings->favicon) }}?v={{ time() }}">
@endif    
<head>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
     <!-- Custom Website CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}&colors={{ md5(($colorSettings->primary_color ?? '') . ($colorSettings->secondary_color ?? '') . ($colorSettings->light_color ?? '') . ($colorSettings->dark_color ?? '') . ($colorSettings->accent_color ?? '')) }}">
    
    <!-- Dynamic Color Variables -->
    @php
        $colorSettings = \App\Models\WebsiteSetting::getSettings();
    @endphp
    <style id="dynamic-colors" data-cache-buster="{{ time() }}">
        :root {
            --primary-color: {{ $colorSettings->primary_color ?? '#3b82f6' }};
            --secondary-color: {{ $colorSettings->secondary_color ?? '#64748b' }};
            --light-color: {{ $colorSettings->light_color ?? '#f8fafc' }};
            --dark-color: {{ $colorSettings->dark_color ?? '#1e293b' }};
            --accent-color: {{ $colorSettings->accent_color ?? '#f59e0b' }};
            
            /* Derived colors */
            @php
                $primaryHex = $colorSettings->primary_color ?? '#3b82f6';
                // Convert hex to RGB for transparency
                $primaryRgb = '';
                if ($primaryHex && strlen($primaryHex) === 7) {
                    $r = hexdec(substr($primaryHex, 1, 2));
                    $g = hexdec(substr($primaryHex, 3, 2));
                    $b = hexdec(substr($primaryHex, 5, 2));
                    $primaryRgb = "$r, $g, $b";
                } else {
                    $primaryRgb = "59, 130, 246"; // Default blue
                }
            @endphp
            --primary-light: {{ $primaryHex }}cc;
            --primary-dark: {{ $primaryHex }}dd;
            --primary-bg: rgba({{ $primaryRgb }}, 0.1);
            --primary-shadow: rgba({{ $primaryRgb }}, 0.3);
            --primary-overlay: rgba({{ $primaryRgb }}, 0.9);
            
            /* Text colors */
            --text-primary: {{ $colorSettings->dark_color ?? '#333333' }};
            --text-secondary: {{ $colorSettings->secondary_color ?? '#64748b' }};
            --text-light: {{ $colorSettings->light_color ?? '#f8fafc' }};
            
            /* Background colors */
            --bg-primary: {{ $colorSettings->light_color ?? '#ffffff' }};
            --bg-secondary: {{ $colorSettings->secondary_color ?? '#f1f5f9' }};
            
            /* Border colors */
            --border-primary: {{ $colorSettings->primary_color ?? '#e2e8f0' }};
            --border-secondary: {{ $colorSettings->secondary_color ?? '#cbd5e1' }};
            
            /* Layout Settings */
            --website-max-width: {{ $colorSettings->max_width ?? 100 }}%;
            --container-type: {{ $colorSettings->container_type ?? 'fluid' }};
            --content-padding: {{ $colorSettings->content_padding ?? 20 }}px;
            --section-spacing: {{ $colorSettings->section_spacing ?? 60 }}px;
        }
    </style>
    
    <!-- Force CSS Variables Update -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Force update CSS variables
            const root = document.documentElement;
            
            @if($colorSettings->primary_color)
                root.style.setProperty('--primary-color', '{{ $colorSettings->primary_color }}');
            @endif
            
            @if($colorSettings->secondary_color)
                root.style.setProperty('--secondary-color', '{{ $colorSettings->secondary_color }}');
            @endif
            
            @if($colorSettings->light_color)
                root.style.setProperty('--light-color', '{{ $colorSettings->light_color }}');
            @endif
            
            @if($colorSettings->dark_color)
                root.style.setProperty('--dark-color', '{{ $colorSettings->dark_color }}');
            @endif
            
            @if($colorSettings->accent_color)
                root.style.setProperty('--accent-color', '{{ $colorSettings->accent_color }}');
            @endif
            
            // Update derived colors
            @php
                $primaryHex = $colorSettings->primary_color ?? '#3b82f6';
                if ($primaryHex && strlen($primaryHex) === 7) {
                    $r = hexdec(substr($primaryHex, 1, 2));
                    $g = hexdec(substr($primaryHex, 3, 2));
                    $b = hexdec(substr($primaryHex, 5, 2));
                    $primaryRgb = "$r, $g, $b";
                } else {
                    $primaryRgb = "59, 130, 246";
                }
            @endphp
            
            root.style.setProperty('--primary-bg', 'rgba({{ $primaryRgb }}, 0.1)');
            root.style.setProperty('--primary-shadow', 'rgba({{ $primaryRgb }}, 0.3)');
            root.style.setProperty('--primary-overlay', 'rgba({{ $primaryRgb }}, 0.9)');
            root.style.setProperty('--text-primary', '{{ $colorSettings->dark_color ?? "#333333" }}');
            root.style.setProperty('--text-secondary', '{{ $colorSettings->secondary_color ?? "#64748b" }}');
            root.style.setProperty('--bg-primary', '{{ $colorSettings->light_color ?? "#ffffff" }}');
            root.style.setProperty('--border-primary', '{{ $colorSettings->primary_color ?? "#e2e8f0" }}');
            
            // Update layout variables
            root.style.setProperty('--website-max-width', '{{ $colorSettings->max_width ?? 100 }}%');
            root.style.setProperty('--container-type', '{{ $colorSettings->container_type ?? "fluid" }}');
            root.style.setProperty('--content-padding', '{{ $colorSettings->content_padding ?? 20 }}px');
            root.style.setProperty('--section-spacing', '{{ $colorSettings->section_spacing ?? 60 }}px');
            
            // Update body data attribute for container type
            document.body.setAttribute('data-container-type', '{{ $colorSettings->container_type ?? "fluid" }}');
            
            console.log('CSS Variables forcefully updated!');
        });
    </script>
    
    <!-- Debug: Show current colors -->
    @if(config('app.debug'))
    <script>
        console.log('Current Color Settings:', {
            primary: '{{ $colorSettings->primary_color ?? "null" }}',
            secondary: '{{ $colorSettings->secondary_color ?? "null" }}',
            light: '{{ $colorSettings->light_color ?? "null" }}',
            dark: '{{ $colorSettings->dark_color ?? "null" }}',
            accent: '{{ $colorSettings->accent_color ?? "null" }}'
        });
    </script>
    @endif
    
    @include('partials.absolutely_topbar')
    @include('partials.head')
    
    <!-- Google Analytics -->
    @if(isset($settings) && $settings->google_analytics_id)
        {!! $settings->google_analytics_id !!}
    @endif
    
    <!-- Google Tag Manager -->
    @if(isset($settings) && $settings->google_tag_manager_id)
        {!! $settings->google_tag_manager_id !!}
    @endif

    <!-- Facebook Pixel -->
    @if(isset($settings) && $settings->facebook_pixel)
        {!! $settings->facebook_pixel !!}
    @endif

    <!-- TikTok Pixel -->
    @if(isset($settings) && $settings->tiktok_pixel)
        {!! $settings->tiktok_pixel !!}
    @endif
</head>
<body data-container-type="{{ $colorSettings->container_type ?? 'fluid' }}">
    <!-- Color Debug Info (Hidden) -->
    <div id="color-debug" style="display: none;" 
         data-primary="{{ $colorSettings->primary_color ?? 'null' }}"
         data-secondary="{{ $colorSettings->secondary_color ?? 'null' }}"
         data-light="{{ $colorSettings->light_color ?? 'null' }}"
         data-dark="{{ $colorSettings->dark_color ?? 'null' }}"
         data-accent="{{ $colorSettings->accent_color ?? 'null' }}">
    </div>
    
    <!-- Preloader -->
    @php
        $settings = \App\Models\WebsiteSetting::getSettings();
    @endphp
    @if($settings && $settings->preloader_enabled)
        <div id="preloader" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #fff; z-index: 9999; display: flex; align-items: center; justify-content: center;">
            @if($settings->preloader_image)
                @php
                    $extension = pathinfo($settings->preloader_image, PATHINFO_EXTENSION);
                @endphp
                @if(in_array(strtolower($extension), ['mp4', 'webm']))
                    <video autoplay muted loop style="max-width: 200px; max-height: 200px;">
                        <source src="{{ asset('storage/' . $settings->preloader_image) }}" type="video/{{ $extension }}">
                    </video>
                @else
                    <img src="{{ asset('storage/' . $settings->preloader_image) }}" alt="Loading..." style="max-width: 200px; max-height: 200px;">
                @endif
            @else
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
            @endif
        </div>
    @endif
    
    <!-- Google Tag Manager (noscript) -->
    @if(isset($settings) && $settings->google_tag_manager_id && strpos($settings->google_tag_manager_id, 'GTM-') !== false)
        @php
            preg_match('/GTM-[A-Z0-9]+/', $settings->google_tag_manager_id, $matches);
            $gtmId = $matches[0] ?? '';
        @endphp
        @if($gtmId)
            <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        @endif
    @endif
    
    @include('partials.header')
    
    <main class="website-container">
        @yield('content')
    </main>
    
    @include('partials.footer')
    
    <!-- Quote Modal -->
    @include('partials.quote-modal')
    
    <!-- Cookie Consent -->
    @include('partials.cookie-consent')
    
    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Preloader Script -->
    @if($settings && $settings->preloader_enabled)
        <script>
            window.addEventListener('load', function() {
                const preloader = document.getElementById('preloader');
                if (preloader) {
                    preloader.style.opacity = '0';
                    preloader.style.transition = 'opacity 0.5s ease';
                    setTimeout(function() {
                        preloader.style.display = 'none';
                    }, 500);
                }
            });
        </script>
    @endif
    
    <!-- Tawk Live Chat -->
    @if(isset($settings) && $settings->tawk_chat_enable && $settings->tawk_chat_code)
        {!! $settings->tawk_chat_code !!}
    @endif
</body>
</html>
