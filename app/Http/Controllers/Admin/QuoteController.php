<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Quote::latest();
        
        // Filter by status if provided
        if (request('status')) {
            $query->where('status', request('status'));
        }
        
        $quotes = $query->paginate(10);
        $settings = \App\Models\WebsiteSetting::getSettings();
        return view('admin.quotes', compact('quotes', 'settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Not needed for quotes as they come from frontend
        return redirect()->route('admin.quotes.index');
    }

    /**
     * Store a newly created resource in storage (Frontend form submission).
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'message' => 'required|string|max:2000',
                'file' => 'nullable|file|mimetypes:text/plain,application/pdf|extensions:txt,pdf|max:10240', // 10MB max
            ]);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'message' => $request->message,
                'status' => Quote::STATUS_PENDING,
            ];

            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('quotes', $fileName, 'public');
                $data['file_path'] = $filePath;
            }

            Quote::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Your quote request has been submitted successfully! We will get back to you soon.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Quote submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while submitting your quote. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the specified resource (handled by index view).
     */
    public function show(Quote $quote)
    {
        return redirect()->route('admin.quotes.index');
    }

    /**
     * Show the form for editing the specified resource (handled by index view).
     */
    public function edit(Quote $quote)
    {
        return redirect()->route('admin.quotes.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quote $quote)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,completed'
        ]);

        $quote->update([
            'status' => $request->status
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Quote status updated successfully!'
            ]);
        }

        return redirect()->route('admin.quotes.index')
            ->with('success', 'Quote status updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quote $quote)
    {
        // Delete associated file if exists
        if ($quote->file_path && Storage::disk('public')->exists($quote->file_path)) {
            Storage::disk('public')->delete($quote->file_path);
        }

        $quote->delete();

        return redirect()->route('admin.quotes.index')
            ->with('success', 'Quote deleted successfully!');
    }

    /**
     * Download the uploaded file
     */
    public function downloadFile(Quote $quote)
    {
        if (!$quote->file_path || !Storage::disk('public')->exists($quote->file_path)) {
            return redirect()->back()->with('error', 'File not found!');
        }

        return Storage::disk('public')->download($quote->file_path, $quote->file_name);
    }
}
