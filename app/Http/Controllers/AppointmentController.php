<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:50',
            'appointment_at' => 'required|date',
            'message' => 'nullable|string'
        ]);

        Appointment::create($data);

        return back()->with('success', 'Your appointment request has been submitted.');
    }
}

