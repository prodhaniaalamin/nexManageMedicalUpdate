<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use App\Models\ContactMessage;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Display contact management page
     */
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $contactSettings = ContactSetting::getSettings();
        $messages = ContactMessage::latest()->paginate(10);
        $unreadCount = ContactMessage::unread()->count();
        $readCount = ContactMessage::read()->count();
        $totalMessages = ContactMessage::count();
        
        return view('admin.contact', compact('settings', 'contactSettings', 'messages', 'unreadCount', 'readCount', 'totalMessages'));
    }

    /**
     * Update page info settings
     */
    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'header_title' => 'nullable|string|max:255',
            'header_description' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string',
        ]);

        ContactSetting::updateSettings($request->only([
            'header_title',
            'header_description', 
            'seo_title',
            'seo_meta_description'
        ]));

        return redirect()->back()->with('success', 'Page info updated successfully!');
    }

    /**
     * Update contact us settings
     */
    public function updateContactUs(Request $request)
    {
        $request->validate([
            'description' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'working_hour' => 'nullable|string',
            'location' => 'nullable|string',
        ]);

        ContactSetting::updateSettings($request->only([
            'description',
            'email',
            'phone',
            'working_hour',
            'location'
        ]));

        return redirect()->back()->with('success', 'Contact information updated successfully!');
    }

    /**
     * Mark message as read
     */
    public function markAsRead(ContactMessage $message)
    {
        $message->markAsRead();
        
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Message marked as read!'
            ]);
        }
        
        return redirect()->back()->with('success', 'Message marked as read!');
    }

    /**
     * Mark message as unread
     */
    public function markAsUnread(ContactMessage $message)
    {
        $message->markAsUnread();
        
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Message marked as unread!'
            ]);
        }
        
        return redirect()->back()->with('success', 'Message marked as unread!');
    }

    /**
     * Delete message
     */
    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();
        
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Message deleted successfully!'
            ]);
        }
        
        return redirect()->back()->with('success', 'Message deleted successfully!');
    }

    /**
     * View message details
     */
    public function viewMessage(ContactMessage $message)
    {
        // Mark as read when viewing
        if (!$message->is_read) {
            $message->markAsRead();
        }
        
        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Handle contact form submission from frontend
     */
    public function submitContact(Request $request)
    {
        $clientIp = $request->ip();
        $userAgent = $request->userAgent();
        
        // Log incoming request data for debugging
        \Log::info('Contact form submission received', [
            'ip' => $clientIp,
            'user_agent' => $userAgent,
            'email' => $request->email
        ]);

        // 1. RATE LIMITING - Check if IP has submitted recently
        $recentSubmissions = \Cache::get("contact_submissions_{$clientIp}", []);
        $currentTime = now();
        
        // Remove submissions older than 1 hour
        $recentSubmissions = array_filter($recentSubmissions, function($timestamp) use ($currentTime) {
            return $currentTime->diffInMinutes($timestamp) < 60;
        });
        
        // Check rate limits
        if (count($recentSubmissions) >= 5) { // Max 5 submissions per hour
            \Log::warning('Rate limit exceeded', ['ip' => $clientIp]);
            return redirect()->back()->with('error', 'You have reached the hourly limit of 5 messages. Please wait for the next hour to send more messages.');
        }
        


        // 2. BOT DETECTION - Check for suspicious patterns
        $suspiciousPatterns = [
            'viagra', 'cialis', 'casino', 'poker', 'loan', 'credit', 'bitcoin', 'crypto',
            'investment', 'trading', 'forex', 'seo service', 'link building', 'backlink'
        ];
        
        $messageContent = strtolower($request->name . ' ' . $request->email . ' ' . $request->message);
        foreach ($suspiciousPatterns as $pattern) {
            if (strpos($messageContent, $pattern) !== false) {
                \Log::warning('Suspicious content detected', [
                    'ip' => $clientIp,
                    'pattern' => $pattern,
                    'content' => $messageContent
                ]);
                return redirect()->back()->with('error', 'Your message contains inappropriate content.');
            }
        }

        // 3. EMAIL VALIDATION - Enhanced email validation
        $rules = [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[a-zA-Z\s\-\.\']+$/' // Only letters, spaces, hyphens, dots, apostrophes
            ],
            'email' => [
                'required',
                'email:rfc,dns', // RFC validation + DNS check
                'max:255',
                'not_regex:/\+.*@/', // Block emails with + (often used for spam)
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[\+]?[0-9\s\-\(\)]+$/' // Only numbers, spaces, +, -, (, )
            ],
            'message' => [
                'required',
                'string',
                'min:10',
                'max:1000'
            ],
        ];

        // 4. HONEYPOT FIELD CHECK (if exists)
        if ($request->filled('website') || $request->filled('url')) {
            \Log::warning('Honeypot field filled', ['ip' => $clientIp]);
            return redirect()->back()->with('error', 'Spam detected.');
        }

        // Get settings for other purposes if needed
        $settings = WebsiteSetting::getSettings();

        // Validate form data
        $validator = Validator::make($request->all(), $rules, [
            'name.required' => 'Name is required.',
            'name.min' => 'Name must be at least 2 characters.',
            'name.regex' => 'Name contains invalid characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.not_regex' => 'Email format not allowed.',
            'phone.regex' => 'Phone number format is invalid.',
            'message.required' => 'Message is required.',
            'message.min' => 'Message must be at least 10 characters.',
            'message.max' => 'Message is too long (max 1000 characters).',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // 5. CHECK FOR DUPLICATE SUBMISSIONS
        $duplicateCheck = ContactMessage::where('email', $request->email)
            ->where('message', $request->message)
            ->where('created_at', '>', now()->subHours(24))
            ->exists();
            
        if ($duplicateCheck) {
            \Log::warning('Duplicate submission detected', [
                'ip' => $clientIp,
                'email' => $request->email
            ]);
            return redirect()->back()->with('error', 'This message has already been sent recently.');
        }

        // 6. CHECK DISPOSABLE EMAIL DOMAINS
        $disposableEmailDomains = [
            '10minutemail.com', 'tempmail.org', 'guerrillamail.com', 'mailinator.com',
            'yopmail.com', 'temp-mail.org', 'throwaway.email', 'getnada.com'
        ];
        
        $emailDomain = substr(strrchr($request->email, "@"), 1);
        if (in_array(strtolower($emailDomain), $disposableEmailDomains)) {
            \Log::warning('Disposable email detected', [
                'ip' => $clientIp,
                'email' => $request->email,
                'domain' => $emailDomain
            ]);
            return redirect()->back()->with('error', 'Please use a permanent email address.');
        }



        try {
            // Save contact message with additional security info
            ContactMessage::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'message' => $request->message,
                'is_read' => false
            ]);

            // 7. UPDATE RATE LIMITING CACHE - Record this submission
            $recentSubmissions[] = $currentTime;
            \Cache::put("contact_submissions_{$clientIp}", $recentSubmissions, now()->addHours(2));

            // Log successful submission
            \Log::info('Contact message saved successfully', [
                'ip' => $clientIp,
                'email' => $request->email,
                'submission_count' => count($recentSubmissions)
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you! Your message has been sent successfully. We will contact you soon.'
                ]);
            }
            return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully. We will contact you soon.');

        } catch (\Exception $e) {
            \Log::error('Contact form submission failed', [
                'ip' => $clientIp,
                'email' => $request->email,
                'error' => $e->getMessage()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again.'
                ], 500);
            }
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }
}
