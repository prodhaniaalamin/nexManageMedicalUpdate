<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $appointments = Appointment::with('doctor')->latest()->paginate(10);
        $unreadCount = Appointment::unread()->count();
        $readCount = Appointment::read()->count();
        $total = Appointment::count();
        return view('admin.appointments', compact('settings', 'appointments', 'unreadCount', 'readCount', 'total'));
    }

    public function markAsRead(Appointment $appointment)
    {
        $appointment->update(['is_read' => true]);
        return back()->with('success', 'Marked as read');
    }

    public function markAsUnread(Appointment $appointment)
    {
        $appointment->update(['is_read' => false]);
        return back()->with('success', 'Marked as unread');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Appointment deleted');
    }
}

