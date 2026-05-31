<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f3f4f6; line-height: 1.6; }
        .email-wrapper { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .email-header { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; padding: 40px 30px; text-align: center; }
        .email-header h1 { font-size: 28px; margin-bottom: 10px; }
        .email-header .logo { font-size: 48px; margin-bottom: 15px; }
        .email-body { padding: 40px 30px; color: #374151; }
        .email-body h2 { color: #1e3a8a; margin-bottom: 20px; font-size: 24px; }
        .email-body p { margin-bottom: 15px; color: #6b7280; }
        .info-box { background: #f9fafb; border-left: 4px solid #d4af37; padding: 20px; margin: 20px 0; border-radius: 5px; }
        .info-box h3 { color: #1e3a8a; margin-bottom: 10px; font-size: 18px; }
        .info-box ul { list-style: none; padding-left: 0; }
        .info-box ul li { padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .info-box ul li:last-child { border-bottom: none; }
        .info-box ul li strong { color: #1e3a8a; display: inline-block; width: 140px; }
        .btn-primary { display: inline-block; background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%); color: white; padding: 15px 40px; text-decoration: none; border-radius: 8px; margin: 20px 0; font-weight: 600; text-align: center; }
        .btn-primary:hover { background: linear-gradient(135deg, #b8941f 0%, #9a7b1a 100%); }
        .email-footer { background: #1f2937; color: #9ca3af; padding: 30px; text-align: center; font-size: 14px; }
        .email-footer a { color: #d4af37; text-decoration: none; }
        .badge { display: inline-block; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-header">
            <div class="logo">⚖️</div>
            <h1>International LegalTech SaaS</h1>
            <p>Global Legal Innovation Platform</p>
        </div>
        
        <div class="email-body">
            @yield('content')
        </div>
        
        <div class="email-footer">
            <p>&copy; {{ date('Y') }} International LegalTech SaaS. All rights reserved.</p>
            <p style="margin-top: 10px;">
                <a href="{{ url('/') }}">Visit Website</a> | 
                <a href="mailto:support@legaltechsaas.com">Contact Support</a>
            </p>
            <p style="margin-top: 15px; font-size: 12px;">
                This is an automated message from International LegalTech SaaS. Please do not reply directly to this email.
            </p>
        </div>
    </div>
</body>
</html>
