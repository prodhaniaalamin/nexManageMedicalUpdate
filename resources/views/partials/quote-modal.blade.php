<!-- Quote Modal -->
<div class="modal fade quote-modal" id="quoteModal" tabindex="-1" aria-labelledby="quoteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="quoteModalLabel">
                    <i class="fas fa-quote-left me-2"></i>
                    Get Your Quote
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="quote-form-wrapper">
                    <p class="quote-subtitle">Tell us about your project and we'll provide you with a detailed quote</p>
                    
                    <form id="quoteForm" class="quote-form" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Honeypot fields for bot detection (hidden from users) -->
                        <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                            <input type="url" name="url" tabindex="-1" autocomplete="off">
                            <input type="email" name="email_confirm" tabindex="-1" autocomplete="off">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="quoteName" class="form-label">
                                    <i class="fas fa-user me-1"></i>
                                    Full Name
                                </label>
                                <input type="text" class="form-control" id="quoteName" name="name" placeholder="Enter your full name" required maxlength="100" minlength="2">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="quoteEmail" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>
                                    Email Address
                                </label>
                                <input type="email" class="form-control" id="quoteEmail" name="email" placeholder="Enter your email address" required maxlength="255">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="quoteFile" class="form-label">
                                <i class="fas fa-file-upload me-1"></i>
                                Project File (Optional)
                            </label>
                            <input type="file" class="form-control" id="quoteFile" name="file" accept=".txt,.pdf">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Upload your project requirements (TXT, PDF - Max 10MB)
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="quoteMessage" class="form-label">
                                <i class="fas fa-comment-dots me-1"></i>
                                Project Description
                            </label>
                            <textarea class="form-control" id="quoteMessage" name="message" rows="5" 
                                      placeholder="Please describe your project requirements, timeline, and any specific details (minimum 10 characters)..." required maxlength="1000" minlength="10"></textarea>
                            <small style="color: #666; font-size: 0.9em;">Character count: <span id="char-count">0</span>/1000</small>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <!-- Rate limiting notice -->
                        <div style="background: #e3f2fd; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.9em; color: #1565c0;">
                            <i class="fas fa-info-circle"></i> Please note: You can send maximum 5 quote requests per hour.
                        </div>
                        
                        <!-- Success/Error Messages -->
                        <div id="quoteAlert" class="alert d-none" role="alert"></div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i>
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary submit-btn" id="submitQuoteBtn">
                                <i class="fas fa-paper-plane me-1"></i>
                                Submit Quote Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Quote Modal Beautiful Styling - Inspired by Testimonial Form */
.quote-modal .modal-dialog {
    max-width: 900px;
}

.quote-modal .modal-content {
    border: none;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    overflow: hidden;
}

.quote-modal .modal-header {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 30px 40px 25px 40px;
    border: none;
    position: relative;
}

.quote-modal .modal-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    pointer-events: none;
}

.quote-modal .modal-title {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0;
    position: relative;
    z-index: 1;
}

.quote-modal .btn-close {
    filter: invert(1);
    opacity: 0.8;
    font-size: 1.2rem;
    position: relative;
    z-index: 1;
}

.quote-modal .btn-close:hover {
    opacity: 1;
    transform: scale(1.1);
}

.quote-modal .modal-body {
    padding: 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.quote-form-wrapper {
    padding: 50px;
    background: white;
    margin: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    position: relative;
}

.quote-form-wrapper::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 17px;
    z-index: -1;
    opacity: 0.1;
}

.quote-subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 40px;
    font-size: 1.1rem;
    line-height: 1.6;
}

.quote-form {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.quote-modal .form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 10px;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
}

.quote-modal .form-label i {
    color: var(--primary-color);
    margin-right: 8px;
}

.quote-modal .form-control {
    padding: 15px 18px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fafafa;
    font-family: inherit;
}

.quote-modal .form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    background: white;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    transform: translateY(-1px);
}

.quote-modal .form-control::placeholder {
    color: #9ca3af;
    font-style: italic;
}

.quote-modal textarea.form-control {
    resize: vertical;
    min-height: 120px;
    line-height: 1.6;
}

.quote-modal .form-text {
    color: #6b7280;
    font-size: 0.875rem;
    margin-top: 8px;
    display: flex;
    align-items: center;
}

.quote-modal .form-text i {
    color: var(--primary-color);
    margin-right: 6px;
}

.form-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
    padding-top: 25px;
    border-top: 1px solid #e5e7eb;
}

.quote-modal .submit-btn {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
    border-radius: 12px;
    padding: 15px 30px;
    font-weight: 600;
    font-size: 1rem;
    color: white;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    min-width: 200px;
}

.quote-modal .submit-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.quote-modal .submit-btn:hover::before {
    left: 100%;
}

.quote-modal .submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
}

.quote-modal .submit-btn:active {
    transform: translateY(0);
}

.quote-modal .btn-secondary {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    color: #64748b;
    border-radius: 12px;
    padding: 15px 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.quote-modal .btn-secondary:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
    color: #475569;
    transform: translateY(-1px);
}

/* Alert Styling */
.quote-modal .alert {
    border-radius: 12px;
    border: none;
    padding: 15px 20px;
    font-weight: 500;
    margin-bottom: 20px;
}

.quote-modal .alert-success {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
    border-left: 4px solid #10b981;
}

.quote-modal .alert-danger {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

/* Validation Styling */
.quote-modal .is-invalid {
    border-color: #ef4444;
    background: #fef2f2;
}

.quote-modal .is-invalid:focus {
    border-color: #ef4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
}

.quote-modal .invalid-feedback {
    display: block;
    color: #ef4444;
    font-size: 0.875rem;
    margin-top: 8px;
    font-weight: 500;
}

/* Loading State */
.quote-modal .submit-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.quote-modal .spinner-border-sm {
    width: 1rem;
    height: 1rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .quote-modal .modal-dialog {
        margin: 10px;
        max-width: none;
    }
    
    .quote-form-wrapper {
        padding: 30px 25px;
        margin: 15px;
    }
    
    .quote-modal .modal-header {
        padding: 25px 30px 20px 30px;
    }
    
    .quote-modal .modal-title {
        font-size: 1.8rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .form-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .quote-modal .submit-btn,
    .quote-modal .btn-secondary {
        width: 100%;
        margin: 0;
    }
}

@media (max-width: 480px) {
    .quote-form-wrapper {
        padding: 25px 20px;
        margin: 10px;
    }
    
    .quote-modal .modal-title {
        font-size: 1.6rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quoteForm = document.getElementById('quoteForm');
    const submitBtn = document.getElementById('submitQuoteBtn');
    const alertDiv = document.getElementById('quoteAlert');
    const messageTextarea = document.getElementById('quoteMessage');
    const charCountSpan = document.getElementById('char-count');
    
    // Character counter for message
    if (messageTextarea && charCountSpan) {
        function updateCharCount() {
            const currentLength = messageTextarea.value.length;
            charCountSpan.textContent = currentLength;
            
            // Change color based on character count
            if (currentLength > 800) {
                charCountSpan.style.color = '#d32f2f';
            } else if (currentLength > 600) {
                charCountSpan.style.color = '#f57c00';
            } else {
                charCountSpan.style.color = '#666';
            }
        }
        
        messageTextarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
    }
    
    if (quoteForm) {
        let isSubmitting = false;
        
        quoteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Prevent double submission
            if (isSubmitting) {
                return false;
            }
            
            // Client-side validation
            const name = document.getElementById('quoteName').value.trim();
            const email = document.getElementById('quoteEmail').value.trim();
            const message = document.getElementById('quoteMessage').value.trim();
            
            // Check for suspicious patterns
            const suspiciousPatterns = [
                /viagra/i, /cialis/i, /casino/i, /poker/i, /loan/i, /credit/i,
                /bitcoin/i, /crypto/i, /investment/i, /trading/i, /forex/i,
                /seo.?service/i, /link.?building/i, /backlink/i
            ];
            
            const fullContent = (name + ' ' + email + ' ' + message).toLowerCase();
            for (let pattern of suspiciousPatterns) {
                if (pattern.test(fullContent)) {
                    showAlert('danger', 'Your message contains inappropriate content. Please revise and try again.');
                    return false;
                }
            }
            
            // Check honeypot fields
            const honeypotFields = ['website', 'url', 'email_confirm'];
            for (let field of honeypotFields) {
                const honeypotInput = document.querySelector(`input[name="${field}"]`);
                if (honeypotInput && honeypotInput.value.trim() !== '') {
                    console.log('Bot detected - honeypot field filled');
                    return false;
                }
            }
            
            // Validate name (only letters, spaces, hyphens, dots, apostrophes)
            const namePattern = /^[a-zA-Z\s\-\.']+$/;
            if (!namePattern.test(name)) {
                showAlert('danger', 'Name can only contain letters, spaces, hyphens, dots, and apostrophes.');
                return false;
            }
            
            // Validate message length
            if (message.length < 10) {
                showAlert('danger', 'Message must be at least 10 characters long.');
                return false;
            }
            
            if (message.length > 1000) {
                showAlert('danger', 'Message is too long (maximum 1000 characters).');
                return false;
            }
            
            // Check for disposable email domains
            const disposableDomains = [
                '10minutemail.com', 'tempmail.org', 'guerrillamail.com', 'mailinator.com',
                'yopmail.com', 'temp-mail.org', 'throwaway.email', 'getnada.com'
            ];
            
            const emailDomain = email.split('@')[1];
            if (emailDomain && disposableDomains.includes(emailDomain.toLowerCase())) {
                showAlert('danger', 'Please use a permanent email address instead of a temporary one.');
                return false;
            }
            
            // Prevent rapid submissions
            const lastSubmission = localStorage.getItem('lastQuoteSubmission');
            const now = Date.now();
            
            if (lastSubmission && (now - parseInt(lastSubmission)) < 60000) { // 1 minute
                showAlert('danger', 'Please wait at least 1 minute before sending another quote request.');
                return false;
            }
            
            // Clear previous errors
            clearErrors();
            
            // Set submission flag and show loading state
            isSubmitting = true;
            showLoading(true);
            
            // Store submission time
            localStorage.setItem('lastQuoteSubmission', now.toString());
            
            const formData = new FormData(this);
            
            console.log('Submitting quote to:', '{{ route("quotes.store") }}');
            console.log('Form data:', Object.fromEntries(formData));
            
            fetch('{{ route("quotes.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                                   document.querySelector('input[name="_token"]')?.value
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                showLoading(false);
                
                if (data.success) {
                    showAlert('success', data.message || 'Quote request submitted successfully!');
                    quoteForm.reset();
                    
                    // Close modal after 2 seconds
                    setTimeout(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('quoteModal'));
                        if (modal) {
                            modal.hide();
                        }
                    }, 2000);
                } else {
                    if (data.errors) {
                        showValidationErrors(data.errors);
                    } else {
                        showAlert('danger', data.message || 'Something went wrong. Please try again.');
                    }
                }
            })
            .catch(error => {
                showLoading(false);
                console.error('Error:', error);
                showAlert('danger', 'Network error. Please check your connection and try again.');
            });
        });
    }
    
    function showLoading(loading) {
        if (loading) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Submitting...';
        } else {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Submit Quote Request';
            isSubmitting = false;
        }
    }
    
    function showAlert(type, message) {
        alertDiv.className = `alert alert-${type}`;
        alertDiv.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>${message}`;
        alertDiv.classList.remove('d-none');
        
        // Auto hide success messages
        if (type === 'success') {
            setTimeout(() => {
                alertDiv.classList.add('d-none');
            }, 5000);
        }
    }
    
    function showValidationErrors(errors) {
        Object.keys(errors).forEach(field => {
            const input = document.querySelector(`[name="${field}"]`);
            const feedback = input?.parentElement.querySelector('.invalid-feedback');
            
            if (input && feedback) {
                input.classList.add('is-invalid');
                feedback.textContent = errors[field][0];
            }
        });
    }
    
    function clearErrors() {
        alertDiv.classList.add('d-none');
        
        document.querySelectorAll('.is-invalid').forEach(input => {
            input.classList.remove('is-invalid');
        });
        
        document.querySelectorAll('.invalid-feedback').forEach(feedback => {
            feedback.textContent = '';
        });
    }
    
    // Clear errors when user starts typing
    document.querySelectorAll('#quoteForm input, #quoteForm textarea').forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
                const feedback = this.parentElement.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.textContent = '';
                }
            }
            
            // Clear alert when user starts typing
            if (!alertDiv.classList.contains('d-none')) {
                alertDiv.classList.add('d-none');
            }
        });
    });
    
    // Reset form state on page load
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Submit Quote Request';
        isSubmitting = false;
    }
});
</script>