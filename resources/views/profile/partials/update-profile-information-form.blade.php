<div>
    <p class="text-muted mb-3">
        {{ __("Update your account's profile information and email address.") }}
    </p>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Image Upload -->
        <div class="mb-4">
            <label for="profile_image" class="form-label">{{ __('Profile Image') }}</label>
            
            @if($user->profile_image)
                <div class="current-image mb-3">
                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Current Profile Image" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                    <p class="text-muted small mt-2">Current profile image</p>
                </div>
            @endif
            
            <div class="upload-area" onclick="document.getElementById('profile_image').click()">
                <div class="upload-content">
                    <i class="fas fa-camera"></i>
                    <p>Click to upload profile image</p>
                    <small>Supported formats: JPG, PNG, GIF (Max: 2MB)</small>
                </div>
            </div>
            <input type="file" class="d-none @error('profile_image') is-invalid @enderror" id="profile_image" name="profile_image" accept="image/*">
            @error('profile_image')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-warning small">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="btn btn-link p-0 text-decoration-underline small">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="text-success small mt-1">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>{{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success small">
                    <i class="fas fa-check me-1"></i>{{ __('Saved.') }}
                </span>
            @endif
        </div>
    </form>
</div>
