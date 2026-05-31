<?php

namespace App\Http\Controllers;

use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailTestController extends Controller
{
    public function index()
    {
        return view('emails.test');
    }

    public function sendTestEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'type' => 'required|in:welcome,case_filed,hearing,document,status,payment,subscription',
        ]);

        $user = auth()->user();
        $sent = false;
        $message = '';

        try {
            switch ($request->type) {
                case 'welcome':
                    $sent = EmailService::sendWelcomeEmail($user);
                    $message = 'Welcome email sent!';
                    break;
                case 'case_filed':
                    $case = \App\Models\CaseModel::first();
                    if ($case) {
                        $sent = EmailService::sendCaseFiled($case, $user);
                        $message = 'Case filed email sent!';
                    }
                    break;
                case 'hearing':
                    $hearing = \App\Models\Hearing::first();
                    if ($hearing) {
                        $sent = EmailService::sendHearingReminder($hearing, $user);
                        $message = 'Hearing reminder email sent!';
                    }
                    break;
                case 'document':
                    $document = \App\Models\Document::first();
                    if ($document) {
                        $sent = EmailService::sendDocumentUploaded($document, $user);
                        $message = 'Document uploaded email sent!';
                    }
                    break;
                case 'status':
                    $case = \App\Models\CaseModel::first();
                    if ($case) {
                        $sent = EmailService::sendCaseStatusUpdated($case, $user, 'filed', 'Test status update');
                        $message = 'Case status email sent!';
                    }
                    break;
                case 'payment':
                    $payment = \App\Models\Payment::first();
                    if ($payment) {
                        $sent = EmailService::sendPaymentReceived($payment, $user);
                        $message = 'Payment received email sent!';
                    }
                    break;
                case 'subscription':
                    $subscription = \App\Models\Subscription::first();
                    if ($subscription) {
                        $sent = EmailService::sendSubscriptionExpiry($subscription, $user);
                        $message = 'Subscription expiry email sent!';
                    }
                    break;
            }

            if ($sent) {
                return back()->with('success', $message . ' Check your inbox at ' . $request->email);
            } else {
                return back()->with('error', 'Failed to send email. Check logs for details.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
