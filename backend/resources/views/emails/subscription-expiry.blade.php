@extends('emails.layout')
@section('content')
<h2>⚠️ Subscription Expiring Soon</h2>
<p>Dear {{ $user->name }},</p>
<p>Your subscription is expiring soon. Please renew to continue enjoying our services:</p>
<div class="info-box">
    <h3>Subscription Details</h3>
    <ul>
        <li><strong>Plan:</strong> {{ ucfirst($subscription->plan_type) }}</li>
        <li><strong>Expiry Date:</strong> {{ $subscription->end_date->format('F d, Y') }}</li>
        <li><strong>Days Remaining:</strong> {{ now()->diffInDays($subscription->end_date) }} days</li>
    </ul>
</div>
<a href="{{ url('/subscription/renew') }}" class="btn-primary">Renew Subscription</a>
<p style="margin-top: 30px;">Best regards,<br><strong>International LegalTech SaaS Team</strong></p>
@endsection
