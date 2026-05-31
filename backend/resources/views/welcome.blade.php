<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>International LegalTech SaaS - Global Legal Innovation Platform</title>
    
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(135deg, rgba(30, 58, 138, 0.85) 0%, rgba(118, 75, 162, 0.85) 100%),
                url('https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-blend-mode: multiply;
            z-index: -1;
        }

        .hero-section {
            padding: 80px 20px;
            text-align: center;
            color: white;
            animation: fadeIn 1s ease;
            position: relative;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            opacity: 0.15;
            z-index: -1;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-section h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            animation: slideDown 0.8s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-section p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .scale-icon {
            font-size: 5rem;
            margin-bottom: 30px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease;
            animation-fill-mode: both;
        }

        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }
        .feature-card:nth-child(4) { animation-delay: 0.4s; }
        .feature-card:nth-child(5) { animation-delay: 0.5s; }
        .feature-card:nth-child(6) { animation-delay: 0.6s; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .feature-card i {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            color: #1e3a8a;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #6b7280;
        }

        .cta-section {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%),
                        url('https://images.pexels.com/photos/5683285/pexels-photo-5683285.jpeg?auto=compress&cs=tinysrgb&w=1920') center/cover;
            margin: 40px 20px;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            opacity: 0.1;
            z-index: 0;
        }

        .cta-section > * {
            position: relative;
            z-index: 1;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
        }

        .btn-secondary-custom {
            background: white;
            color: #667eea;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }

        .btn-secondary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.4);
        }

        .pricing-section {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .pricing-section h2 {
            text-align: center;
            color: white;
            font-size: 2.5rem;
            margin-bottom: 50px;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .pricing-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .pricing-card:hover {
            transform: scale(1.05);
        }

        .pricing-card.featured {
            border: 3px solid #d4af37;
            position: relative;
        }

        .pricing-card h3 {
            color: #1e3a8a;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .price {
            font-size: 3rem;
            color: #667eea;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .price span {
            font-size: 1rem;
            color: #6b7280;
        }

        .pricing-card ul {
            list-style: none;
            padding: 0;
            margin: 30px 0;
        }

        .pricing-card ul li {
            padding: 10px 0;
            color: #6b7280;
        }

        .pricing-card ul li i {
            color: #10b981;
            margin-right: 10px;
        }

        footer {
            text-align: center;
            padding: 40px 20px;
            color: white;
            opacity: 0.8;
        }

        .lawyers-showcase {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .lawyers-showcase h2 {
            text-align: center;
            color: white;
            font-size: 2.5rem;
            margin-bottom: 50px;
            animation: fadeIn 1s ease;
        }

        .lawyers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .lawyer-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            transition: all 0.4s ease;
            animation: fadeInUp 0.8s ease;
            animation-fill-mode: both;
        }

        .lawyer-card:nth-child(1) { animation-delay: 0.2s; }
        .lawyer-card:nth-child(2) { animation-delay: 0.4s; }

        .lawyer-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
        }

        .lawyer-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            position: relative;
        }

        .lawyer-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        }

        .lawyer-info {
            padding: 30px;
            text-align: center;
        }

        .lawyer-info h3 {
            color: #1e3a8a;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .lawyer-info .role {
            color: #d4af37;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .lawyer-info p {
            color: #6b7280;
            line-height: 1.6;
        }

        .lawyer-badge {
            display: inline-block;
            background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 15px;
        }

        .floating-icon {
            position: absolute;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .testimonial-quote {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            max-width: 800px;
            margin: 40px auto;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .testimonial-quote::before {
            content: '\201C';
            font-size: 6rem;
            color: #d4af37;
            position: absolute;
            top: -20px;
            left: 20px;
            opacity: 0.3;
        }

        .testimonial-quote p {
            font-size: 1.2rem;
            font-style: italic;
            color: #1e3a8a;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .testimonial-author {
            font-weight: bold;
            color: #d4af37;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="scale-icon">
            <i class="fas fa-balance-scale"></i>
        </div>
        <h1>International LegalTech SaaS</h1>
        <p>Revolutionary AI-Powered Global Legal Case Management System</p>
        
        @if (Route::has('login'))
        <div>
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-primary-custom">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-primary-custom">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-secondary-custom">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                @endif
            @endauth
        </div>
        @endif
    </div>

    <!-- Lawyers Showcase -->
    <div class="lawyers-showcase">
        <h2><i class="fas fa-users"></i> Trusted by Nigerian Legal Professionals</h2>
        <div class="lawyers-grid">
            <div class="lawyer-card">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Professional African Male Lawyer" 
                     class="lawyer-image">
                <div class="lawyer-info">
                    <h3>Barr. Chukwudi Okonkwo</h3>
                    <div class="role"><i class="fas fa-balance-scale"></i> Senior Advocate</div>
                    <p>Leading corporate lawyer with 15+ years experience in Nigerian commercial law and international arbitration.</p>
                    <span class="lawyer-badge"><i class="fas fa-star"></i> Enterprise Plan</span>
                </div>
            </div>
            
            <div class="lawyer-card">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Professional African Female Lawyer" 
                     class="lawyer-image">
                <div class="lawyer-info">
                    <h3>Barr. Folake Adeyemi</h3>
                    <div class="role"><i class="fas fa-gavel"></i> Litigation Expert</div>
                    <p>Renowned criminal defense attorney specializing in constitutional rights and human rights cases across Nigeria.</p>
                    <span class="lawyer-badge"><i class="fas fa-star"></i> Pro Plan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonial -->
    <div class="testimonial-quote">
        <p>"International LegalTech SaaS has transformed how I manage my legal practice. The AI-powered document summarization and precedent finding features save me hours of research time every day. This is the future of legal practice globally!"</p>
        <div class="testimonial-author">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><br>
            Barr. Funke Adeyemi - Lagos State Bar Association
        </div>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <i class="fas fa-robot"></i>
            <h3>AI Document Analysis</h3>
            <p>Automatically summarize legal documents and extract key information using advanced AI</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-gavel"></i>
            <h3>Precedent Finder</h3>
            <p>Find relevant Nigerian case law and legal precedents instantly with AI recommendations</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-briefcase"></i>
            <h3>Case Management</h3>
            <p>Complete digital case filing, tracking, and management system for all court types</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-calendar-check"></i>
            <h3>Hearing Scheduler</h3>
            <p>Smart calendar management with automated reminders for hearings and deadlines</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-search"></i>
            <h3>Legal Research</h3>
            <p>AI-powered legal research assistant for Nigerian laws and regulations</p>
        </div>
        
        <div class="feature-card">
            <i class="fas fa-chart-line"></i>
            <h3>Outcome Prediction</h3>
            <p>Predict case outcomes based on historical data and legal precedents</p>
        </div>
    </div>

    <div class="pricing-section">
        <h2>Subscription Plans</h2>
        <div class="pricing-grid">
            <div class="pricing-card">
                <h3>Free</h3>
                <div class="price">₦0<span>/month</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> 5 Cases</li>
                    <li><i class="fas fa-check"></i> Basic AI Features</li>
                    <li><i class="fas fa-check"></i> Email Support</li>
                </ul>
                <a href="{{ route('register') }}" class="btn-primary-custom">Get Started</a>
            </div>
            
            <div class="pricing-card featured">
                <h3>Basic</h3>
                <div class="price">₦10,000<span>/month</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> 50 Cases</li>
                    <li><i class="fas fa-check"></i> All AI Features</li>
                    <li><i class="fas fa-check"></i> Priority Support</li>
                </ul>
                <a href="{{ route('register') }}" class="btn-primary-custom">Subscribe</a>
            </div>
            
            <div class="pricing-card">
                <h3>Pro</h3>
                <div class="price">₦25,000<span>/month</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> Unlimited Cases</li>
                    <li><i class="fas fa-check"></i> Advanced AI</li>
                    <li><i class="fas fa-check"></i> 24/7 Support</li>
                </ul>
                <a href="{{ route('register') }}" class="btn-primary-custom">Subscribe</a>
            </div>
            
            <div class="pricing-card">
                <h3>Enterprise</h3>
                <div class="price">₦50,000<span>/month</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> Everything in Pro</li>
                    <li><i class="fas fa-check"></i> Custom Integration</li>
                    <li><i class="fas fa-check"></i> Dedicated Support</li>
                </ul>
                <a href="{{ route('register') }}" class="btn-primary-custom">Contact Us</a>
            </div>
        </div>
    </div>

    <div class="cta-section">
        <h2 style="color: white; margin-bottom: 20px;">Ready to Transform Your Legal Practice?</h2>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.2rem; margin-bottom: 30px;">
            Join thousands of Nigerian legal professionals using AI Court
        </p>
        <a href="{{ route('register') }}" class="btn-primary-custom">
            Start Free Trial <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <footer>
        <p>&copy; {{ date('Y') }} International LegalTech SaaS. All rights reserved.</p>
        <p style="margin-top: 10px;">
            <i class="fas fa-envelope"></i> info@legaltechsaas.com | 
            <i class="fas fa-phone"></i> +1-800-LEGALTECH
        </p>
    </footer>
</body>
</html>
