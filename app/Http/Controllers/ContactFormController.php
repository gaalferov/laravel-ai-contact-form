<?php

namespace App\Http\Controllers;

use App\Mail\ContactAutoReply;
use App\Mail\ContactNotification;
use App\Services\ContactClassifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactFormController extends Controller
{
    public function __construct(
        private ContactClassifier $classifier,
    ) {}

    public function show(): View
    {
        return view('contact');
    }

    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // Classify the message with AI
        try {
            $classification = $this->classifier->classify(
                $validated['subject'],
                $validated['message'],
            );
        } catch (\Throwable $e) {
            Log::warning('Contact form classification failed', [
                'from' => $validated['email'],
                'error' => $e->getMessage(),
            ]);
            $classification = ['category' => 'other', 'urgency' => 'normal', 'reason' => 'Classification unavailable'];
        }

        Log::info('Contact form classified', [
            'from' => $validated['email'],
            'category' => $classification['category'],
            'urgency' => $classification['urgency'],
            'reason' => $classification['reason'],
        ]);

        // Route notification to the right team (skip for spam)
        if ($classification['category'] !== 'spam') {
            $routingMap = config('contact.routing');
            $recipientEmail = $routingMap[$classification['category']] ?? $routingMap['other'];

            try {
                Mail::to($recipientEmail)->send(new ContactNotification(
                    senderName: $validated['name'],
                    senderEmail: $validated['email'],
                    messageSubject: $validated['subject'],
                    messageBody: $validated['message'],
                    category: $classification['category'],
                    urgency: $classification['urgency'],
                    reason: $classification['reason'],
                ));
            } catch (\Throwable $e) {
                Log::warning('Failed to send contact notification email', [
                    'recipient' => $recipientEmail,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Send auto-reply to the submitter (skip for spam)
        if ($classification['category'] !== 'spam') {
            try {
                Mail::to($validated['email'])->send(new ContactAutoReply(
                    senderName: $validated['name'],
                ));
            } catch (\Throwable $e) {
                Log::warning('Failed to send contact auto-reply email', [
                    'recipient' => $validated['email'],
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('contact.show')->with('success', 'Thanks! Your message has been sent.');
    }
}
