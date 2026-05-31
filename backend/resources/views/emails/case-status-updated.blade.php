@extends('emails.layout')
@section('content')
<h2>🔄 Case Status Updated</h2>
<p>Dear {{ $user->name }},</p>
<p>The status of your case has been updated:</p>
<div class="info-box">
    <h3>Case Details</h3>
    <ul>
        <li><strong>Case Number:</strong> {{ $case->case_number }}</li>
        <li><strong>Title:</strong> {{ $case->title }}</li>
        <li><strong>Old Status:</strong> {{ $oldStatus }}</li>
        <li><strong>New Status:</strong> <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $case->status)) }}</span></li>
    </ul>
</div>
<p><strong>Note:</strong> {{ $notes }}</p>
<a href="{{ url('/cases/' . $case->id) }}" class="btn-primary">View Case</a>
<p style="margin-top: 30px;">Best regards,<br><strong>International LegalTech SaaS Team</strong></p>
@endsection
