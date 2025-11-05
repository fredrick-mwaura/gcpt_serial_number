<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|in:mr,mrs,ms,dr,prof',
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:255',
            'interest' => 'required|string|max:255',
            'message' => 'required|string',
            'gdpr_consent' => 'required|accepted',
        ]);
        // Add the full name to the validated data
        $validated['name'] = trim("{$validated['title']} {$validated['firstName']} {$validated['lastName']}");
        
        // Create the message
        Message::create($validated);
        $validated['user_message'] = $validated['message'];
        unset($validated['message']);
       
        $this->send($validated);
        
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    public function index()
    {
        $messages = Message::latest()->paginate(10);
        return view('admin.messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        // Mark as read when viewed
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }
        
        return view('admin.messages.show', compact('message'));
    }
public function send($data)
{
    try {
        Mail::send('mail.email', $data, function ($message) use ($data) {
            $message->to('mwangimuthui955@gmail.com')
                    ->subject('New Contact Form Submission')
                    ->from('ceo@condororiental.com', $data['name']);
        });

        // If no exception, Laravel attempted to send it
        Log::info('Mail sent successfully to mwangimuthui955@gmail.com');
        return response()->json(['success' => true, 'message' => 'Email sent successfully.']);

    } catch (\Exception $e) {
        // Log error message
        Log::error('Mail sending failed: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Failed to send email. Check logs for details.']);
    }
}
}