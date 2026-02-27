@extends('layouts.website')

@section('title', $contactSettings->seo_title ?? 'Contact Us')
@section('description', $contactSettings->seo_meta_description ?? 'Get in touch with us for any inquiries or support.')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header contact-header" style="
    background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#667eea' }} 0%, {{ $colorSettings->secondary_color ?? '#764ba2' }} 100%);
    @if(isset($settings) && $settings->banner_image)
        background-image: 
            linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
            url('{{ asset('storage/' . $settings->banner_image) }}');
        background-size: cover;
        background-position: center;
        background-blend-mode: overlay;
    @endif
">
    <div class="container">
        <h1>{{ $contactSettings->header_title ?? 'Get In Touch' }}</h1>
        <p>{{ $contactSettings->header_description ?? 'Let\'s discuss your project and bring your ideas to life' }}</p>
    </div>
</div>

<div class="container">
    <div class="contact-section">
        <div class="contact-info">
            <h2>Let's Talk</h2>
            <p>{{ $contactSettings->description ?? 'I\'m always interested in hearing about new projects and opportunities. Whether you have a question or just want to say hi, I\'ll try my best to get back to you!' }}</p>
            
            @if($contactSettings->email)
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="contact-details">
                    <h3>Email</h3>
                    <p>{{ $contactSettings->email }}</p>
                </div>
            </div>
            @endif
            
            @if($contactSettings->phone)
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <div class="contact-details">
                    <h3>Phone</h3>
                    <p>{{ $contactSettings->phone }}</p>
                </div>
            </div>
            @endif
            
            @if($contactSettings->working_hour)
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="contact-details">
                    <h3>Working Hours</h3>
                    <p>{{ $contactSettings->working_hour }}</p>
                </div>
            </div>
            @endif
            
            @if($contactSettings->location)
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="contact-details">
                    <h3>Location</h3>
                    <p>{{ $contactSettings->location }}</p>
                </div>
            </div>
            @endif
        </div>

        <div class="contact-form">
            <h2>Send Message</h2>
            
            @if(session('success'))
            <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-error" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <form method="POST" action="{{ route('contact.submit') }}" id="contact-form">
                @csrf
                
                <!-- Honeypot fields for bot detection (hidden from users) -->
                <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                    <input type="url" name="url" tabindex="-1" autocomplete="off">
                    <input type="email" name="email_confirm" tabindex="-1" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="Enter your full name" value="{{ old('name') }}" required maxlength="100" minlength="2">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email address" value="{{ old('email') }}" required maxlength="255">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-input" placeholder="Enter your phone number (optional)" value="{{ old('phone') }}" maxlength="20">
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" class="form-input form-textarea" placeholder="Enter your message (minimum 10 characters)" rows="5" required maxlength="1000" minlength="10">{{ old('message') }}</textarea>
                    <small style="color: #666; font-size: 0.9em;">Character count: <span id="char-count">0</span>/1000</small>
                </div>
                
                <!-- Rate limiting notice -->
                <div style="background: #e3f2fd; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.9em; color: #1565c0;">
                    <i class="fas fa-info-circle"></i> Please note: You can send maximum 5 messages per hour.
                </div>
                
                <button type="submit" class="submit-btn" id="submit-btn">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<div class="map-section">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 2rem; color: #1e293b;">Find Me Here</h2>
        <div class="map-container" style="text-align: center;">
            @if(!empty($settings->map_embed_code))
            {!! $settings->map_embed_code !!}
            @else
            <p>Map not available.</p>   
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Enhanced form validation and security
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contact-form');
    const messageTextarea = document.getElementById('message');
    const charCountSpan = document.getElementById('char-count');
    const submitBtn = document.getElementById('submit-btn');
    
    // Character counter for message
    if (messageTextarea && charCountSpan) {
        function updateCharCount() {
            const currentLength = messageTextarea.value.length;
            charCountSpan.textContent = currentLength;
            
            // Change color based on character count
            if (currentLength > 1800) {
                charCountSpan.style.color = '#d32f2f';
            } else if (currentLength > 1500) {
                charCountSpan.style.color = '#f57c00';
            } else {
                charCountSpan.style.color = '#666';
            }
        }
        
        messageTextarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
    }
    
    // Form submission validation
    if (form) {
        let isSubmitting = false;
        
        form.addEventListener('submit', function(e) {
            // Prevent double submission
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            
            // Client-side validation
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            
            // Check for suspicious patterns
            const suspiciousPatterns = [
                /viagra/i, /cialis/i, /casino/i, /poker/i, /loan/i, /credit/i,
                /bitcoin/i, /crypto/i, /investment/i, /trading/i, /forex/i,
                /seo.?service/i, /link.?building/i, /backlink/i
            ];
            
            const fullContent = (name + ' ' + email + ' ' + message).toLowerCase();
            for (let pattern of suspiciousPatterns) {
                if (pattern.test(fullContent)) {
                    e.preventDefault();
                    alert('Your message contains inappropriate content. Please revise and try again.');
                    return false;
                }
            }
            
            // Check honeypot fields
            const honeypotFields = ['website', 'url', 'email_confirm'];
            for (let field of honeypotFields) {
                const honeypotInput = document.querySelector(`input[name="${field}"]`);
                if (honeypotInput && honeypotInput.value.trim() !== '') {
                    e.preventDefault();
                    console.log('Bot detected - honeypot field filled');
                    return false;
                }
            }
            
            // Validate name (only letters, spaces, hyphens, dots, apostrophes)
            const namePattern = /^[a-zA-Z\s\-\.']+$/;
            if (!namePattern.test(name)) {
                e.preventDefault();
                alert('Name can only contain letters, spaces, hyphens, dots, and apostrophes.');
                return false;
            }
            
            // Validate message length
            if (message.length < 10) {
                e.preventDefault();
                alert('Message must be at least 10 characters long.');
                return false;
            }
            
            if (message.length > 1000) {
                e.preventDefault();
                alert('Message is too long (maximum 1000 characters).');
                return false;
            }
            
            // Check for disposable email domains
            const disposableDomains = [
                '10minutemail.com', 'tempmail.org', 'guerrillamail.com', 'mailinator.com',
                'yopmail.com', 'temp-mail.org', 'throwaway.email', 'getnada.com'
            ];
            
            const emailDomain = email.split('@')[1];
            if (emailDomain && disposableDomains.includes(emailDomain.toLowerCase())) {
                e.preventDefault();
                alert('Please use a permanent email address instead of a temporary one.');
                return false;
            }
            
            // Prevent rapid submissions
            const lastSubmission = localStorage.getItem('lastContactSubmission');
            const now = Date.now();
            
            if (lastSubmission && (now - parseInt(lastSubmission)) < 60000) { // 1 minute
                e.preventDefault();
                alert('Please wait at least 1 minute before sending another message.');
                return false;
            }
            
            // Set submission flag and update UI
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            
            // Store submission time
            localStorage.setItem('lastContactSubmission', now.toString());
            
            console.log('Contact form validation passed - submitting');
        });
    }
    
    // Reset form state on page load
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
    }
});
</script>
@endpush