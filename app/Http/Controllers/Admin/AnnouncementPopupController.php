<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnnouncementPopup;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementPopupController extends Controller
{
    public function index(Request $request)
    {
        $settings = WebsiteSetting::getSettings();
        $popups = AnnouncementPopup::latest()->paginate(10);
        $editPopup = null;
        
        // Check if edit parameter is provided
        if ($request->has('edit')) {
            $editPopup = AnnouncementPopup::find($request->get('edit'));
        }
        
        return view('admin.announcement-popup', compact('settings', 'popups', 'editPopup'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'h1title' => 'required|string|max:255',
            'ptitle' => 'required|string|max:255',
            'btntext' => 'required|string|max:255',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('announcement-popups', 'public');
        }

        // If this popup is being set as active, deactivate all others
        if ($request->has('is_active')) {
            AnnouncementPopup::where('is_active', true)->update(['is_active' => false]);
        }

        AnnouncementPopup::create([
            'image' => $imagePath,
            'h1title' => $request->h1title,
            'ptitle' => $request->ptitle,
            'btntext' => $request->btntext,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->back()->with('success', 'Announcement popup created successfully!');
    }

    public function update(Request $request, AnnouncementPopup $popup)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'h1title' => 'required|string|max:255',
            'ptitle' => 'required|string|max:255',
            'btntext' => 'required|string|max:255',
        ]);

        $data = [
            'h1title' => $request->h1title,
            'ptitle' => $request->ptitle,
            'btntext' => $request->btntext,
        ];

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($popup->image) {
                Storage::disk('public')->delete($popup->image);
            }
            $data['image'] = $request->file('image')->store('announcement-popups', 'public');
        }

        // If this popup is being set as active, deactivate all others
        if ($request->has('is_active')) {
            AnnouncementPopup::where('is_active', true)->where('id', '!=', $popup->id)->update(['is_active' => false]);
            $data['is_active'] = true;
        } else {
            $data['is_active'] = false;
        }

        $popup->update($data);

        return redirect()->back()->with('success', 'Announcement popup updated successfully!');
    }

    public function destroy(AnnouncementPopup $popup)
    {
        // Delete image file
        if ($popup->image) {
            Storage::disk('public')->delete($popup->image);
        }

        $popup->delete();

        return redirect()->back()->with('success', 'Announcement popup deleted successfully!');
    }
}
