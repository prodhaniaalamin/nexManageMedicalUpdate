@extends('layouts.website')

@section('title', ($doctor['name'] ?? 'Doctor Detail') . ' - NexManage')
@section('description', $doctor['designation'] ?? 'Doctor profile')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header portfolio-header" style="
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
        <h1>{{ $doctor['name'] }}</h1>
        <p>{{ $doctor['designation'] }} • {{ $doctor['department'] }}</p>
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top:15px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="portfolio-details-content">
        <div class="row">
            <div class="col-lg-8">
                <div class="project-image">
                    <img src="{{ $doctor['photo'] }}" alt="{{ $doctor['name'] }}" class="img-fluid">
                </div>
                <div class="project-description">
                    <h2>About</h2>
                    <p>{{ $doctor['short_description'] }}</p>
                    <div style="display:flex;gap:12px;margin-top:10px;">
                        @if(!empty($doctor['social']['facebook']))<a href="{{ $doctor['social']['facebook'] }}"><i class="fab fa-facebook-f"></i></a>@endif
                        @if(!empty($doctor['social']['twitter']))<a href="{{ $doctor['social']['twitter'] }}"><i class="fab fa-twitter"></i></a>@endif
                        @if(!empty($doctor['social']['linkedin']))<a href="{{ $doctor['social']['linkedin'] }}"><i class="fab fa-linkedin-in"></i></a>@endif
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="project-info-card">
                    <h3>Information</h3>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-user-md"></i></div>
                        <div class="info-content">
                            <h4>Name</h4>
                            <p>{{ $doctor['name'] }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-briefcase"></i></div>
                        <div class="info-content">
                            <h4>Designation</h4>
                            <p>{{ $doctor['designation'] }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-hospital"></i></div>
                        <div class="info-content">
                            <h4>Department</h4>
                            <p>{{ $doctor['department'] }}</p>
                        </div>
                    </div>
                    <div class="project-actions">
                        <button type="button"
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#appointmentModal"
                                data-doc-id="{{ $doctor['id'] }}">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </button>
                        <a href="{{ route('doctors') }}" class="btn btn-outline-primary">Back to Doctors</a>
                    </div>
                </div>
            </div>
        </div>
        
        @if(!empty($relatedDoctors))
        <div style="margin-top: 3rem;">
            <h3 style="margin-bottom:1rem;">Related Doctors</h3>
            <div class="portfolio-grid">
                @foreach($relatedDoctors as $rd)
                <div class="portfolio-item" data-category="{{ $rd['department'] }}">
                    <div class="portfolio-image">
                        <img src="{{ $rd['photo'] }}" alt="{{ $rd['name'] }}">
                        <div class="portfolio-overlay">
                            <a href="{{ route('doctors.details', $rd['id']) }}" title="View Profile">
                                <i class="fas fa-user-md"></i>
                            </a>
                            <h2 class="portfolio-title">{{ $rd['name'] }}</h2>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <h3>{{ $rd['designation'] }}</h3>
                        <p>{{ $rd['short_description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
<div class="modal fade appointment-modal-center" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="appointmentModalLabel">
                    <i class="fas fa-calendar-check me-2"></i>
                    Book an Appointment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('appointments.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="appointment-form-wrapper">
                        <div class="mb-3">
                            <label class="form-label">Doctor</label>
                            <select name="doctor_id" id="appointmentDoctor" class="form-select form-control" required>
                            @if(!empty($allDoctors))
                                @foreach($allDoctors as $d)
                                    <option value="{{ $d['id'] }}" {{ ($d['id'] == $doctor['id']) ? 'selected' : '' }}>
                                        {{ $d['name'] }}
                                    </option>
                                @endforeach
                            @else
                                <option value="{{ $doctor['id'] }}" selected>{{ $doctor['name'] }}</option>
                            @endif
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Your name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" class="form-control" name="mobile" placeholder="01XXXXXXXXX" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date & Time</label>
                            <input type="datetime-local" class="form-control" name="appointment_at" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message (optional)</label>
                            <textarea class="form-control" name="message" rows="3" placeholder="Short note (optional)"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i>
                        Book Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
.appointment-modal-center .modal-content{border:none;border-radius:18px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.18)}
.appointment-modal-center .modal-header{background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));color:#fff;border:none;padding:22px 26px}
.appointment-modal-center .modal-title{font-weight:700}
.appointment-form-wrapper{background:#fff;border-radius:16px;padding:6px 6px 0;border:1px solid #e9eef5}
.appointment-modal-center .form-label{font-weight:600;color:#374151;margin-bottom:8px}
.appointment-modal-center .form-control,.appointment-modal-center .form-select{padding:14px 16px;border:2px solid #e5e7eb;border-radius:12px;background:#fafafa;transition:all .25s ease}
.appointment-modal-center .form-control:focus,.appointment-modal-center .form-select:focus{border-color:var(--primary-color);background:#fff;box-shadow:0 0 0 4px rgba(59,130,246,.12);transform:translateY(-1px)}
.appointment-modal-center .modal-footer{border:none;background:#fff;padding:16px 24px}
.appointment-modal-center .btn-primary{background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));border:none;border-radius:12px;padding:12px 22px;font-weight:600}
.appointment-modal-center .btn-primary:hover{box-shadow:0 8px 22px rgba(59,130,246,.35);transform:translateY(-1px)}
.appointment-modal-center .btn-secondary{border:2px solid #e2e8f0;color:#475569;border-radius:12px;padding:12px 18px;background:#f8fafc}
.appointment-modal-center .btn-secondary:hover{background:#e2e8f0}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.querySelector('[data-bs-target=\"#appointmentModal\"]');
    if (btn) {
        btn.addEventListener('click', function() {
            const docId = this.getAttribute('data-doc-id');
            const select = document.getElementById('appointmentDoctor');
            if (select && docId) {
                select.value = docId;
            }
        });
    }
});
</script>
@endsection
