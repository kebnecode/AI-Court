@extends('layouts.court')

@section('title', 'Email Testing')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-envelope"></i> Email Testing Center</h1>
    <p>Test all email notifications in the system</p>
</div>

<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-paper-plane"></i> Send Test Email</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('email-test.send') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Recipient Email</label>
                        <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Type</label>
                        <select name="type" class="form-select" required>
                            <option value="">Select Email Type</option>
                            <option value="welcome">👋 Welcome Email</option>
                            <option value="case_filed">📋 Case Filed Notification</option>
                            <option value="hearing">📅 Hearing Reminder</option>
                            <option value="document">📄 Document Uploaded</option>
                            <option value="status">🔄 Case Status Updated</option>
                            <option value="payment">💳 Payment Received</option>
                            <option value="subscription">⚠️ Subscription Expiry</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Test Email
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h3><i class="fas fa-info-circle"></i> Available Email Notifications</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="feature-card">
                            <h5>👋 Welcome Email</h5>
                            <p>Sent when a new user registers. Includes account details and getting started guide.</p>
                            <span class="badge bg-success">Automated</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <h5>📋 Case Filed Notification</h5>
                            <p>Sent when a new case is filed. Includes case details and next steps.</p>
                            <span class="badge bg-success">Automated</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <h5>📅 Hearing Reminder</h5>
                            <p>Sent before scheduled hearings. Includes preparation checklist.</p>
                            <span class="badge bg-warning">Scheduled</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <h5>📄 Document Uploaded</h5>
                            <p>Sent when new documents are added to a case.</p>
                            <span class="badge bg-success">Automated</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <h5>🔄 Case Status Updated</h5>
                            <p>Sent when case status changes. Includes old and new status.</p>
                            <span class="badge bg-success">Automated</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <h5>💳 Payment Received</h5>
                            <p>Sent when payment is successfully processed.</p>
                            <span class="badge bg-success">Automated</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <h5>⚠️ Subscription Expiry</h5>
                            <p>Sent when subscription is about to expire. Includes renewal link.</p>
                            <span class="badge bg-warning">Scheduled</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h3><i class="fas fa-cog"></i> Email Configuration</h3>
            </div>
            <div class="card-body">
                <h5>To enable real email sending:</h5>
                <ol>
                    <li><strong>Option 1: Mailtrap (Recommended for Testing)</strong>
                        <ul>
                            <li>Sign up at <a href="https://mailtrap.io" target="_blank">mailtrap.io</a></li>
                            <li>Get your SMTP credentials from inbox settings</li>
                            <li>Update <code>.env</code> file with your Mailtrap credentials</li>
                        </ul>
                    </li>
                    <li><strong>Option 2: Gmail SMTP</strong>
                        <ul>
                            <li>Use your Gmail account with App Password</li>
                            <li>MAIL_HOST=smtp.gmail.com</li>
                            <li>MAIL_PORT=587</li>
                            <li>MAIL_USERNAME=your@gmail.com</li>
                            <li>MAIL_PASSWORD=your_app_password</li>
                        </ul>
                    </li>
                    <li><strong>Option 3: SendGrid</strong>
                        <ul>
                            <li>Sign up at <a href="https://sendgrid.com" target="_blank">sendgrid.com</a></li>
                            <li>Create API key and update .env</li>
                        </ul>
                    </li>
                </ol>

                <div class="alert alert-info mt-3">
                    <strong>Current Status:</strong> Using Mailtrap configuration. 
                    Update the .env file with your actual SMTP credentials to send real emails.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.feature-card {
    padding: 20px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    margin-bottom: 15px;
    background: #f9fafb;
}
.feature-card h5 {
    color: #1e3a8a;
    margin-bottom: 10px;
}
.feature-card p {
    color: #6b7280;
    font-size: 14px;
}
.badge {
    font-size: 12px;
    padding: 5px 10px;
}
</style>
