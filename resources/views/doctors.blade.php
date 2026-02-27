@extends('layouts.website')

@section('title', $page['seo_title'] ?? 'Doctors - NexManage')
@section('description', $page['seo_meta_description'] ?? 'Find specialists by department and explore doctor profiles.')

@section('content')
@php
    $colorSettings = \App\Models\WebsiteSetting::getSettings();
@endphp
<div class="page-header portfolio-header" style="
    background: linear-gradient(135deg, {{ $colorSettings->primary_color ?? '#3b82f6' }} 0%, {{ $colorSettings->secondary_color ?? '#06b6d4' }} 100%);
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
        <h1>{{ $page['page_header'] ?? 'Our Doctors' }}</h1>
        <p>{{ $page['page_description'] ?? 'Meet our experienced and compassionate medical team' }}</p>
    </div>
    </div>

<div class="container doctors-page-container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top:15px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(!empty($page['section_heading']) || !empty($page['section_title']))
        <div class="section-header doctors-section-header">
            @if(!empty($page['section_heading']))
                <h2>{{ $page['section_heading'] }}</h2>
            @endif
            @if(!empty($page['section_title']))
                <p>{{ $page['section_title'] }}</p>
            @endif
        </div>
    @endif
    @if(!empty($departments))
    <div class="portfolio-filter">
        <button class="filter-btn active" data-filter="all">All</button>
        @foreach($departments as $dept)
            <button class="filter-btn" data-filter="{{ $dept }}">{{ $dept }}</button>
        @endforeach
    </div>
    @endif

    <div class="portfolio-grid">
        @forelse($doctors as $d)
        <div class="portfolio-item" data-category="{{ $d['department'] }}">
            <div class="portfolio-image">
                <img src="{{ $d['photo'] }}" alt="{{ $d['name'] }}">
                <div class="portfolio-overlay">
                    <a href="{{ route('doctors.details', $d['id']) }}" title="View Profile">
                        <i class="fas fa-user-md"></i>
                    </a>
                    <h2 class="portfolio-title">{{ $d['name'] }}</h2>
                    @if(!empty($d['duty_time']))
                        <p class="portfolio-subtitle" style="margin:6px 0 0;font-size:14px;opacity:0.9;">
                            {{ $d['duty_time'] }}
                        </p>
                    @endif
                </div>
            </div>
            <div class="portfolio-content">
                <h3>{{ $d['designation'] }}</h3>
                <p>{{ $d['short_description'] }}</p>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                    <div style="display:flex;gap:10px;">
                        @if(!empty($d['social']['facebook']))<a href="{{ $d['social']['facebook'] }}"><i class="fab fa-facebook-f"></i></a>@endif
                        @if(!empty($d['social']['twitter']))<a href="{{ $d['social']['twitter'] }}"><i class="fab fa-twitter"></i></a>@endif
                        @if(!empty($d['social']['linkedin']))<a href="{{ $d['social']['linkedin'] }}"><i class="fab fa-linkedin-in"></i></a>@endif
                    </div>
                    <button type="button"
                            class="btn btn-outline-primary book-appointment-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#appointmentModal"
                            data-doc-id="{{ $d['id'] }}"
                            data-doc-name="{{ $d['name'] }}">
                        Book Appointment
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p>No doctors found.</p>
        </div>
        @endforelse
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
                            @foreach($doctors as $doc)
                                <option value="{{ $doc['id'] }}">{{ $doc['name'] }}</option>
                            @endforeach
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
.doctors-page-container{padding-bottom: 2.5rem}
@media (min-width: 992px){.doctors-page-container{padding-bottom: 4.5rem}}
.doctors-section-header{padding: 2.5rem 0; text-align:center}
@media (min-width: 992px){.doctors-section-header{padding: 3.5rem 0}}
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
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.portfolio-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.getAttribute('data-filter');
            cards.forEach(card => {
                const cat = card.getAttribute('data-category');
                if (filter === 'all' || cat === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
    
    // Appointment modal doctor preselect
    document.querySelectorAll('.book-appointment-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const docId = this.getAttribute('data-doc-id');
            const select = document.getElementById('appointmentDoctor');
            if (select && docId) {
                select.value = docId;
            }
        });
    });
});
</script>
@endsection
