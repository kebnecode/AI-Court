@extends('emails.layout')
@section('content')
<h2>📄 New Document Uploaded</h2>
<p>Dear {{ $user->name }},</p>
<p>A new document has been uploaded to your case:</p>
<div class="info-box">
    <h3>Document Information</h3>
    <ul>
        <li><strong>Case:</strong> {{ $document->case->case_number }}</li>
        <li><strong>Title:</strong> {{ $document->title }}</li>
        <li><strong>Type:</strong> {{ ucfirst($document->document_type) }}</li>
        <li><strong>Uploaded by:</strong> {{ $document->uploadedBy->name }}</li>
    </ul>
</div>
<a href="{{ url('/cases/' . $document->case->id) }}" class="btn-primary">View Document</a>
<p style="margin-top: 30px;">Best regards,<br><strong>International LegalTech SaaS Team</strong></p>
@endsection
