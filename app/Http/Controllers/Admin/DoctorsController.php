<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\WebsiteSetting;
use App\Models\DoctorsSetting;
use App\Models\DoctorDepartment;
use App\Models\Doctor;

class DoctorsController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $page = null;
        $departments = [];
        $doctors = [];
        try {
            $page = DoctorsSetting::getSettings();
            $departments = DoctorDepartment::orderBy('name')->get();
            $doctors = Doctor::with('department')->orderBy('sort_order')->latest()->get();
        } catch (\Throwable $e) {
            $page = [
                'page_header' => 'Our Doctors',
                'page_description' => 'Manage doctors and departments',
                'seo_title' => 'Doctors - Admin',
                'seo_meta_description' => 'Manage doctors page settings'
            ];
            $departments = [];
            $doctors = [];
        }
        return view('admin.doctors', compact('settings', 'page', 'departments', 'doctors'));
    }

    public function updatePageInfo(Request $request)
    {
        $data = $request->validate([
            'page_header' => 'nullable|string|max:255',
            'page_description' => 'nullable|string',
            'section_heading' => 'nullable|string|max:255',
            'section_title' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string'
        ]);
        DoctorsSetting::updateSettings($data);
        return back()->with('success', 'Doctors page info updated');
    }

    public function storeDepartment(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255'
        ]);
        DoctorDepartment::create([
            'name' => $data['name'],
            'is_active' => true
        ]);
        return back()->with('success', 'Department created');
    }

    public function updateDepartment(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean'
        ]);
        $dept = DoctorDepartment::findOrFail($id);
        $dept->update([
            'name' => $data['name'],
            'is_active' => $request->boolean('is_active', true)
        ]);
        return back()->with('success', 'Department updated');
    }

    public function deleteDepartment($id)
    {
        $dept = DoctorDepartment::findOrFail($id);
        $dept->delete();
        return back()->with('success', 'Department deleted');
    }

    public function storeDoctor(Request $request)
    {
        $data = $request->validate([
            'department_id' => 'required|exists:doctor_departments,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'duty_time' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'social.facebook' => 'nullable|url',
            'social.twitter' => 'nullable|url',
            'social.linkedin' => 'nullable|url'
        ]);
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('doctors', 'public');
        }
        Doctor::create([
            'department_id' => $data['department_id'],
            'photo' => $photoPath,
            'name' => $data['name'],
            'designation' => $data['designation'],
            'duty_time' => $data['duty_time'] ?? null,
            'description' => $data['description'] ?? null,
            'social_links' => $request->input('social', []),
            'is_active' => true,
            'sort_order' => 0
        ]);
        return back()->with('success', 'Doctor created');
    }

    public function updateDoctor(Request $request, $id)
    {
        $data = $request->validate([
            'department_id' => 'required|exists:doctor_departments,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'duty_time' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'social.facebook' => 'nullable|url',
            'social.twitter' => 'nullable|url',
            'social.linkedin' => 'nullable|url',
            'is_active' => 'nullable|boolean'
        ]);
        $doctor = Doctor::findOrFail($id);
        $photoPath = $doctor->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('doctors', 'public');
        }
        $doctor->update([
            'department_id' => $data['department_id'],
            'photo' => $photoPath,
            'name' => $data['name'],
            'designation' => $data['designation'],
            'duty_time' => $data['duty_time'] ?? null,
            'description' => $data['description'] ?? null,
            'social_links' => $request->input('social', []),
            'is_active' => $request->boolean('is_active', true)
        ]);
        return back()->with('success', 'Doctor updated');
    }

    public function deleteDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        if ($doctor->photo && Storage::disk('public')->exists($doctor->photo)) {
            Storage::disk('public')->delete($doctor->photo);
        }
        $doctor->delete();
        return back()->with('success', 'Doctor deleted');
    }

    public function toggleStatus(Request $request, $id)
    {
        $request->validate([
            'is_active' => 'required|boolean'
        ]);
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['is_active' => (bool)$request->is_active]);
        return back()->with('success', 'Doctor status updated');
    }

    public function edit($id)
    {
        $settings = WebsiteSetting::getSettings();
        $doctor = Doctor::findOrFail($id);
        $departments = DoctorDepartment::orderBy('name')->get();
        return view('admin.doctor-edit', compact('settings', 'doctor', 'departments'));
    }
}
