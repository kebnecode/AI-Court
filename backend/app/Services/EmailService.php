<?php

namespace App\Services;

use App\Mail\CaseFiledNotification;
use App\Mail\HearingReminderNotification;
use App\Mail\DocumentUploadedNotification;
use App\Mail\CaseStatusUpdatedNotification;
use App\Mail\WelcomeEmail;
use App\Mail\PaymentReceivedNotification;
use App\Mail\SubscriptionExpiryNotification;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public static function sendCaseFiled($case, $user)
    {
        try {
            Mail::to($user->email)->send(new CaseFiledNotification($case, $user));
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send case filed email: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendHearingReminder($hearing, $user)
    {
        try {
            Mail::to($user->email)->send(new HearingReminderNotification($hearing, $user));
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send hearing reminder email: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendDocumentUploaded($document, $user)
    {
        try {
            Mail::to($user->email)->send(new DocumentUploadedNotification($document, $user));
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send document uploaded email: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendCaseStatusUpdated($case, $user, $oldStatus, $notes = '')
    {
        try {
            Mail::to($user->email)->send(new CaseStatusUpdatedNotification($case, $user, $oldStatus, $notes));
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send case status email: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendWelcomeEmail($user)
    {
        try {
            Mail::to($user->email)->send(new WelcomeEmail($user));
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send welcome email: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendPaymentReceived($payment, $user)
    {
        try {
            Mail::to($user->email)->send(new PaymentReceivedNotification($payment, $user));
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send payment email: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendSubscriptionExpiry($subscription, $user)
    {
        try {
            Mail::to($user->email)->send(new SubscriptionExpiryNotification($subscription, $user));
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send subscription expiry email: ' . $e->getMessage());
            return false;
        }
    }

    public static function sendBulkEmails($emails, $subject, $view, $data)
    {
        $sent = 0;
        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new \Illuminate\Mail\Mailable($subject, $view, $data));
                $sent++;
            } catch (\Exception $e) {
                \Log::error('Failed to send bulk email to ' . $email . ': ' . $e->getMessage());
            }
        }
        return $sent;
    }
}
