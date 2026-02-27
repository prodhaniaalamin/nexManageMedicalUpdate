<div class="absolutely-topbar">
    <div class="topbar-container">
        <div class="emergency-contact">
            @if(isset($settings) && $settings->email)
            <span class="contact-item">
                <i class="fas fa-envelope"></i>
                <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
            </span>
            @endif
            @if(isset($settings) && $settings->phone)
            <span class="contact-item">
                <i class="fas fa-phone"></i>
                <a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a>
            </span>
            @endif
        </div>
    
        <div class="social-icons">
           @foreach($settings->social_media_links as $platform => $url)
            <a href="{{ $url }}" target="_blank" title="{{ $platform }}">
                <i class="fab fa-{{ strtolower($platform) }}"></i>
            </a>
            @endforeach
        <div class="quote-button">
            <button type="button" class="btn-quote" data-bs-toggle="modal" data-bs-target="#quoteModal">
                <i class="fas fa-quote-left"></i>
                Get a Quote
            </button>
        </div>
        </div>
        
       
    </div>
</div>
