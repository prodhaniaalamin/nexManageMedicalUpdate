@if(isset($settings) && $settings->cookie_consent_enabled)
<div id="cookie-consent-banner" class="cookie-consent-banner" style="display: none;">
    <div class="cookie-consent-content">
        <div class="cookie-consent-text">
            <i class="fas fa-cookie-bite me-2"></i>
            <span>
                @if($settings->cookie_consent_message)
                    {{ $settings->cookie_consent_message }}
                @else
                    We use cookies to enhance your browsing experience and provide personalized content. By continuing to use our website, you consent to our use of cookies.
                @endif
            </span>
        </div>
        <div class="cookie-consent-actions">
            <button id="cookie-accept-btn" class="btn btn-primary btn-sm">
                @if($settings->cookie_consent_button_text)
                    {{ $settings->cookie_consent_button_text }}
                @else
                    Accept Cookies
                @endif
            </button>
            <button id="cookie-decline-btn" class="btn btn-outline-secondary btn-sm ms-2">
                Decline
            </button>
        </div>
    </div>
</div>

<style>
.cookie-consent-banner {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0, 0, 0, 0.95);
    color: white;
    padding: 15px 20px;
    z-index: 9999;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(10px);
}

.cookie-consent-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.cookie-consent-text {
    flex: 1;
    display: flex;
    align-items: center;
    font-size: 14px;
    line-height: 1.4;
}

.cookie-consent-actions {
    display: flex;
    align-items: center;
    flex-shrink: 0;
}

@media (max-width: 768px) {
    .cookie-consent-content {
        flex-direction: column;
        text-align: center;
    }
    
    .cookie-consent-text {
        margin-bottom: 10px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const banner = document.getElementById('cookie-consent-banner');
    const acceptBtn = document.getElementById('cookie-accept-btn');
    const declineBtn = document.getElementById('cookie-decline-btn');
    
    // Check if user has already made a choice
    const cookieConsent = localStorage.getItem('cookie-consent');
    
    if (!cookieConsent) {
        // Show banner after a short delay
        setTimeout(() => {
            banner.style.display = 'block';
            banner.style.animation = 'slideUp 0.5s ease-out';
        }, 1000);
    }
    
    // Accept cookies
    acceptBtn.addEventListener('click', function() {
        localStorage.setItem('cookie-consent', 'accepted');
        hideBanner();
    });
    
    // Decline cookies
    declineBtn.addEventListener('click', function() {
        localStorage.setItem('cookie-consent', 'declined');
        hideBanner();
    });
    
    function hideBanner() {
        banner.style.animation = 'slideDown 0.5s ease-out';
        setTimeout(() => {
            banner.style.display = 'none';
        }, 500);
    }
});
</script>

<style>
@keyframes slideUp {
    from {
        transform: translateY(100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes slideDown {
    from {
        transform: translateY(0);
        opacity: 1;
    }
    to {
        transform: translateY(100%);
        opacity: 0;
    }
}
</style>
@endif