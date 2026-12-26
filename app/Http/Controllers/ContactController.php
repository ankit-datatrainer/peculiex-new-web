<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryMail;
use App\Models\Contact;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'service' => ['nullable', 'string', 'max:120'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:5000'],
            // honeypot — bots fill it, humans never see it
            'website' => ['nullable', 'size:0'],
        ], [
            'website.size' => 'Submission rejected.',
        ]);

        unset($data['website']);

        $contact = Contact::create($data + [
            'status' => 'new',
            'source' => $request->headers->get('referer'),
            'ip_address' => $request->ip(),
        ]);

        // Send notification email to support@rankmetricmedia.com via Hostinger SMTP
        $recipient = setting('contact_email', 'support@rankmetricmedia.com');
        try {
            Mail::to($recipient)->send(new ContactInquiryMail($contact));
        } catch (\Throwable $e) {
            Log::error('Failed to send contact inquiry notification: '.$e->getMessage(), [
                'contact_id' => $contact->id,
                'recipient' => $recipient,
            ]);
        }

        return back()->with('success', 'Thanks for reaching out — we will get back to you within one business day.');
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        Subscriber::updateOrCreate(
            ['email' => $data['email']],
            ['name' => $data['name'] ?? null, 'is_active' => true, 'source' => 'blog']
        );

        return back()->with('subscribed', 'You are on the list. Expect our next dispatch soon.');
    }
}
