@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Welcome Card -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title mb-1">Welcome back, {{ Auth::user()->name }}!</h4>
                        <p class="card-text text-muted">Here's what's happening with your business today.</p>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-3x text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Content Management Stats -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['hero_sliders'] }}</div>
                    <div class="stats-label">Hero Sliders</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-images fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['doctors'] }}</div>
                    <div class="stats-label">Doctors</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-user-md fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['contact_messages'] }}</div>
                    <div class="stats-label">Contact Messages</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-envelope fa-2x text-info opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['appointments'] }}</div>
                    <div class="stats-label">Appointments</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-calendar-check fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['quotes'] }}</div>
                    <div class="stats-label">Quotes</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-quote-right fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    </div>



    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['portfolio_items'] }}</div>
                    <div class="stats-label">Portfolio Items</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-briefcase fa-2x text-purple opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['blogs'] }}</div>
                    <div class="stats-label">Blog Posts</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-blog fa-2x text-danger opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['videos'] }}</div>
                    <div class="stats-label">Videos</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-video fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['images'] }}</div>
                    <div class="stats-label">Images</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-image fa-2x text-info opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['testimonials'] }}</div>
                    <div class="stats-label">Testimonials</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-star fa-2x text-warning opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['case_studies'] }}</div>
                    <div class="stats-label">Case Studies</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-chart-bar fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['pricing_plans'] }}</div>
                    <div class="stats-label">Pricing Plans</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-dollar-sign fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['products'] }}</div>
                    <div class="stats-label">Products</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-box fa-2x text-purple opacity-25"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- User Stats -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['total_users'] }}</div>
                    <div class="stats-label">Total Users</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-users fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['active_users'] }}</div>
                    <div class="stats-label">Active Users</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-user-check fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['new_users_today'] }}</div>
                    <div class="stats-label">New Users Today</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-user-plus fa-2x text-info opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <div class="stats-number">{{ $stats['new_users_this_month'] }}</div>
                    <div class="stats-label">New Users This Month</div>
                </div>
                <div class="flex-shrink-0">
                    <i class="fas fa-calendar-alt fa-2x text-warning opacity-25"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activity -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock me-2 text-primary"></i>Recent Activity
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">System Started</h6>
                            <p class="timeline-text text-muted">NexManage admin panel is now active and ready to use.</p>
                            <small class="text-muted">{{ now()->format('M d, Y - H:i A') }}</small>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Dashboard Loaded</h6>
                            <p class="timeline-text text-muted">All system components are functioning properly.</p>
                            <small class="text-muted">{{ now()->format('M d, Y - H:i A') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2 text-primary"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" disabled>
                        <i class="fas fa-user-plus me-2"></i>Add New User
                    </button>
                    <button class="btn btn-outline-secondary" disabled>
                        <i class="fas fa-cog me-2"></i>System Settings
                    </button>
                    <button class="btn btn-outline-info" disabled>
                        <i class="fas fa-chart-bar me-2"></i>View Reports
                    </button>
                    <button class="btn btn-outline-warning" disabled>
                        <i class="fas fa-database me-2"></i>Backup Data
                    </button>
                </div>
                <small class="text-muted mt-2 d-block">
                    <i class="fas fa-info-circle me-1"></i>
                    These features will be available after database setup.
                </small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- System Info -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2 text-primary"></i>System Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Application Name:</strong></td>
                                <td>{{ config('app.name') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Environment:</strong></td>
                                <td>
                                    <span class="badge bg-{{ config('app.env') === 'production' ? 'success' : 'warning' }}">
                                        {{ ucfirst(config('app.env')) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Laravel Version:</strong></td>
                                <td>{{ app()->version() }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>PHP Version:</strong></td>
                                <td>{{ PHP_VERSION }}</td>
                            </tr>
                            <tr>
                                <td><strong>Database:</strong></td>
                                <td>{{ config('database.default') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Current Time:</strong></td>
                                <td>{{ now()->format('M d, Y - H:i:s A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e2e8f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -37px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px #e2e8f0;
}

.timeline-title {
    margin-bottom: 5px;
    font-weight: 600;
}

.timeline-text {
    margin-bottom: 5px;
    font-size: 0.9rem;
}
</style>
@endsection
