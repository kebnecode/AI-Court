@extends('emails.layout')

@section('content')
<h2>👋 Welcome to International LegalTech SaaS!</h2>

<p>Dear {{ $user->name }},</p>

<p>Welcome to International LegalTech SaaS - Your AI-powered global legal case management platform! We're excited to have you join our community of legal professionals.</p>

<div class="info-box">
    <h3>Your Account Details</h3>
    <ul>
        <li><strong>Name:</strong> {{ $user->name }}</li>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Role:</strong> {{ ucfirst($user->role) }}</li>
        <li><strong>Subscription:</strong> {{ ucfirst($user->subscription_tier) }} Plan</li>
    </ul>
</div>

<h3 style="margin-top: 30px; color: #1e3a8a;">🚀 Getting Started</h3>
<ul style="margin-left: 20px; color: #6b7280;">
    <li>Complete your profile setup</li>
    <li>Explore your dashboard</li>
    <li>File your first case</li>
    <li>Try our AI-powered features</li>
    <li>Upload and manage documents</li>
</ul>

<h3 style="margin-top: 30px; color: #1e3a8a;">✨ Features Available to You</h3>
<ul style="margin-left: 20px; color: #6b7280;">
    <li>AI Document Summarization</li>
    <li>Legal Precedent Finder</li>
    <li>Case Management System</li>
    <li>Hearing Scheduler</li>
    <li>Legal Research Assistant</li>
    <li>Contract Analysis</li>
</ul>

<a href="{{ url('/dashboard') }}" class="btn-primary">Go to Dashboard</a>

<p style="margin-top: 30px;">If you need any assistance, our support team is here to help!</p>

<p>Best regards,<br><strong>The International LegalTech SaaS Team</strong></p>
@endsection
