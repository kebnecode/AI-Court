@extends('emails.layout')

@section('content')
<h2>📋 New Case Filed Successfully</h2>

<p>Dear {{ $user->name }},</p>

<p>Your new case has been successfully filed in the International LegalTech SaaS system. Here are the details:</p>

<div class="info-box">
    <h3>Case Information</h3>
    <ul>
        <li><strong>Case Number:</strong> {{ $case->case_number }}</li>
        <li><strong>Title:</strong> {{ $case->title }}</li>
        <li><strong>Court:</strong> {{ $case->court->name }}</li>
        <li><strong>Status:</strong> <span class="badge badge-warning">{{ ucfirst(str_replace('_', ' ', $case->status)) }}</span></li>
        <li><strong>Priority:</strong> <span class="badge badge-info">{{ ucfirst($case->priority) }}</span></li>
        <li><strong>Filing Date:</strong> {{ $case->filing_date->format('F d, Y') }}</li>
        @if($case->hearing_date)
        <li><strong>Hearing Date:</strong> {{ $case->hearing_date->format('F d, Y') }}</li>
        @endif
        <li><strong>Assigned Judge:</strong> {{ $case->judge ? $case->judge->name : 'Pending Assignment' }}</li>
    </ul>
</div>

<p>What happens next?</p>
<ul style="margin-left: 20px; color: #6b7280;">
    <li>Your case will be reviewed by the court administration</li>
    <li>You will be notified when a judge is assigned</li>
    <li>Hearing schedule will be communicated via email</li>
    <li>You can track your case progress in your dashboard</li>
</ul>

<a href="{{ url('/cases/' . $case->id) }}" class="btn-primary">View Case Details</a>

<p style="margin-top: 30px;">If you have any questions, please contact our support team.</p>

<p>Best regards,<br><strong>International LegalTech SaaS Team</strong></p>
@endsection
