<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $settings = WebsiteSetting::getSettings();
        $clients = Client::paginate(10);
        $editClient = null;
        
        if ($request->has('edit')) {
            $editClient = Client::find($request->edit);
        }
        
        return view('admin.clients', compact('settings', 'clients', 'editClient'));
    }
    
    public function storeTitle(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);
        
        // Check if there's already a title record, if yes update it, otherwise create new
        $client = Client::first();
        if ($client) {
            $client->update(['title' => $request->title]);
        } else {
            Client::create([
                'title' => $request->title,
                'image' => null
            ]);
        }
        
        return redirect()->route('admin.clients.index')->with('success', 'Section title updated successfully!');
    }
    
    public function storeImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('clients', 'public');
        }
        
        // Create new client record with only image, no title
        Client::create([
            'title' => null,
            'image' => $imagePath
        ]);
        
        return redirect()->route('admin.clients.index')->with('success', 'Client image added successfully!');
    }
    
    public function updateTitle(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);
        
        // Update title for all client records or create first one
        $client = Client::first();
        if ($client) {
            Client::query()->update(['title' => $request->title]);
        } else {
            Client::create([
                'title' => $request->title,
                'image' => null
            ]);
        }
        
        return redirect()->route('admin.clients.index')->with('success', 'Section title updated successfully!');
    }
    
    public function update(Request $request, Client $client)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Delete old image
        if ($client->image) {
            Storage::disk('public')->delete($client->image);
        }
        
        $imagePath = $request->file('image')->store('clients', 'public');
        $client->update(['image' => $imagePath]);
        
        return redirect()->route('admin.clients.index')->with('success', 'Client image updated successfully!');
    }
    
    public function destroy(Client $client)
    {
        // Only delete if it has an image (don't delete title-only records)
        if ($client->image) {
            Storage::disk('public')->delete($client->image);
            $client->delete();
            return redirect()->route('admin.clients.index')->with('success', 'Client image deleted successfully!');
        }
        
        return redirect()->route('admin.clients.index')->with('error', 'Cannot delete title record!');
    }
}
