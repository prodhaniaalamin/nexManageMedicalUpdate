@extends('admin.layouts.app')

@section('title', 'Appointments')
@section('page-title', 'Appointments')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Appointments</h6>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary" onclick="filterRows('all')">All ({{ $total }})</button>
                    <button class="btn btn-sm btn-outline-warning" onclick="filterRows('unread')">Unread ({{ $unreadCount }})</button>
                    <button class="btn btn-sm btn-outline-success" onclick="filterRows('read')">Read ({{ $readCount }})</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Doctor</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Date & Time</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="apptTable">
                        @foreach($appointments as $appt)
                        <tr class="appt-row {{ $appt->is_read ? 'read' : 'unread' }}" data-status="{{ $appt->is_read ? 'read' : 'unread' }}">
                            <td><strong>{{ $appt->doctor->name ?? 'N/A' }}</strong></td>
                            <td>{{ $appt->name }}</td>
                            <td>{{ $appt->mobile }}</td>
                            <td>{{ $appt->appointment_at?->format('M d, Y h:i A') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($appt->message, 60) }}</td>
                            <td>
                                @if($appt->is_read)
                                    <span class="badge bg-success">Read</span>
                                @else
                                    <span class="badge bg-warning text-dark">Unread</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    @if(!$appt->is_read)
                                    <form action="{{ route('admin.appointments.read', $appt->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success">Mark Read</button>
                                    </form>
                                    @else
                                    <form action="{{ route('admin.appointments.unread', $appt->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-warning">Mark Unread</button>
                                    </form>
                                    @endif
                                    <form action="{{ route('admin.appointments.delete', $appt->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this appointment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $appointments->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function filterRows(status) {
    const rows = document.querySelectorAll('#apptTable .appt-row');
    rows.forEach(row => {
        if (status === 'all') {
            row.style.display = '';
        } else {
            const rs = row.getAttribute('data-status');
            row.style.display = (rs === status) ? '' : 'none';
        }
    });
}
</script>
@endpush
@endsection

