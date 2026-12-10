<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Display the contact form view.
     */
    public function index()
    {
        return view('public_pages.emails.contact-us');
    }

    /**
     * Validate and send the contact form message via email.
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
            'subject.required' => 'الموضوع مطلوب.',
            'message.required' => 'الرسالة مطلوبة.',
            'message.min' => 'الرسالة قصيرة جدًا (10 أحرف على الأقل).',
        ]);

        try {
            Mail::to(config('mail.from.address'))->send(new ContactMail($validated));

            return back()->with('success-sending-message', 'تم إرسال رسالتك بنجاح. هنرد عليك في أقرب وقت.');
        } catch (Throwable $e) {
            Log::error('Contact email failed: ' . $e->getMessage(), [
                'email' => $validated['email'],
                'subject' => $validated['subject'],
            ]);

            return back()
                ->withInput()
                ->with('error-sending-message', 'تعذر إرسال الرسالة حاليًا. حاول مرة أخرى لاحقًا.');
        }
    }
}
