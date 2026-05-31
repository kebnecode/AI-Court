@extends('emails.layout')

@section('content')
<h2>📅 Hearing Reminder</h2>

<p>Dear {{ $user->name }},</p>

<p>This is a reminder that you have an upcoming hearing scheduled:</p>

<div class="info-box">
    <h3>Hearing Details</h3>
    <ul>
        <li><strong>Case Number:</strong> {{ $hearing->case->case_number }}</li>
        <li><strong>Case Title:</strong> {{ $hearing->case->title }}</li>
        <li><strong>Date:</strong> {{ $hearing->date->format('F d, Y') }}</li>
        <li><strong>Time:</strong> {{ $hearing->time }}</li>
        <li><strong>Location:</strong> {{ $hearing->location }}</li>
        <li><strong>Status:</strong> <span class="badge badge-info">{{ ucfirst($hearing->status) }}</span></li>
    </ul>
</div>

<h3 style="margin-top: 30px; color: #1e3a8a;">📝 Preparation Checklist</h3>
<ul style="margin-left: 20px; color: #6b7280;">
    <li>Review all case documents</li>
    <li>Prepare witness statements</li>
    <li>Gather evidence files</li>
    <li>Review legal precedents</li>
    <li>Arrive at least 30 minutes early</li>
</ul>

<a href="{{ url('/cases/' . $hearing->case->id) }}" class="btn-primary">View Case Details</a>

<p style="margin-top: 30px;">Please ensure you are fully prepared for this hearing.</p>

<p>Best regards,<br><strong>International LegalTech SaaS Team</strong></p>
@endsection
