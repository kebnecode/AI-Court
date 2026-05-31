@extends('emails.layout')
@section('content')
<h2>💳 Payment Received</h2>
<p>Dear {{ $user->name }},</p>
<p>We have successfully received your payment:</p>
<div class="info-box">
    <h3>Payment Details</h3>
    <ul>
        <li><strong>Amount:</strong> ₦{{ number_format($payment->amount, 2) }}</li>
        <li><strong>Method:</strong> {{ ucfirst($payment->method) }}</li>
        <li><strong>Transaction ID:</strong> {{ $payment->transaction_id }}</li>
        <li><strong>Status:</strong> <span class="badge badge-info">{{ ucfirst($payment->status) }}</span></li>
        <li><strong>Date:</strong> {{ $payment->created_at->format('F d, Y H:i') }}</li>
    </ul>
</div>
<a href="{{ url('/dashboard') }}" class="btn-primary">View Dashboard</a>
<p style="margin-top: 30px;">Best regards,<br><strong>International LegalTech SaaS Team</strong></p>
@endsection
