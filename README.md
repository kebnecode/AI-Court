# AI Court Nigeria - SaaS Platform

## Overview
AI Court Nigeria is a comprehensive SaaS platform for Nigerian legal professionals featuring AI-powered case management, legal document summarization, precedent recommendations, and 20+ real-world features.

## Features

### AI Features (Python + OpenAI)
1. **Legal Document Summarization** - AI-powered summary of case files
2. **Precedent Recommendations** - ML-based case law suggestions  
3. **Legal Research Assistant** - Natural language legal queries
4. **Contract Analysis** - AI clause extraction and risk assessment
5. **Document Classification** - Auto-categorize legal documents
6. **Sentiment Analysis** - Analyze party statements and judgments
7. **Citation Extraction** - Auto-extract legal citations
8. **Case Outcome Prediction** - AI-based probability analysis

### Case Management
9. **Case Filing System** - Digital case submission
10. **Hearing Scheduler** - Calendar management with notifications
11. **Document Management** - Upload, organize, search documents
12. **Party Management** - Track plaintiffs, defendants, lawyers
13. **Evidence Tracking** - Digital evidence management
14. **Judgment Recording** - Structured judgment entry

### Admin & SaaS Features
15. **Multi-tier Subscription** - Free, Basic (₦10k/mo), Pro (₦25k/mo), Enterprise (₦50k/mo)
16. **Payment Integration** - Paystack/Flutterwave for Nigerian payments
17. **User Role Management** - Admin, Judge, Lawyer, Clerk, Litigant
18. **Analytics Dashboard** - Charts, reports, insights
19. **Notification System** - Email + in-app notifications
20. **Activity Logging** - Audit trail for compliance

## Technology Stack

- **Backend**: Laravel 10 (PHP 8.2+)
- **Database**: MySQL 8.0
- **AI/ML**: Python 3.11+ with LangChain, OpenAI API
- **Frontend**: Bootstrap 5, JavaScript, Custom CSS animations
- **AI Integration**: Python FastAPI microservice

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 8.0
- Node.js & NPM
- Python 3.11+
- OpenAI API Key

### Backend Setup (Laravel)

1. **Navigate to backend directory**
```bash
cd backend
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database**
Edit `.env` file and set your MySQL credentials:
```
DB_DATABASE=ai_court
DB_USERNAME=root
DB_PASSWORD=your_password
```

5. **Create database**
```bash
mysql -u root -p
CREATE DATABASE ai_court;
EXIT;
```

6. **Run migrations and seeders**
```bash
php artisan migrate --seed
```

7. **Install frontend dependencies**
```bash
npm install
npm run build
```

8. **Start Laravel development server**
```bash
php artisan serve
```

The application will be available at: http://localhost:8000

### AI Service Setup (Python)

1. **Navigate to AI service directory**
```bash
cd ai-service
```

2. **Create virtual environment**
```bash
python -m venv venv
```

3. **Activate virtual environment**

**Windows:**
```bash
venv\Scripts\activate
```

**Linux/Mac:**
```bash
source venv/bin/activate
```

4. **Install Python dependencies**
```bash
pip install -r requirements.txt
```

5. **Setup environment**
```bash
cp .env.example .env
```

6. **Add your OpenAI API key**
Edit `.env` file:
```
OPENAI_API_KEY=your_openai_api_key_here
```

7. **Start AI service**
```bash
python main.py
```

The AI service will be available at: http://localhost:8000

**Note**: If you want to run Laravel and AI service on different ports, change the port in AI service `.env`:
```
PORT=8001
```

And update Laravel `.env`:
```
AI_SERVICE_URL=http://localhost:8001
```

## Default Login Credentials

After running the seeder, you can login with:

**Admin Account:**
- Email: admin@aicourt.ng
- Password: admin123

**Judge Account:**
- Email: judge@aicourt.ng
- Password: judge123

**Lawyer Account:**
- Email: lawyer@aicourt.ng
- Password: lawyer123

## Project Structure

```
AI-Court/
├── backend/                    # Laravel Application
│   ├── app/
│   │   ├── Http/Controllers/  # Controllers
│   │   ├── Models/            # Eloquent Models
│   │   └── Middleware/        # Custom Middleware
│   ├── database/
│   │   ├── migrations/        # Database migrations
│   │   └── seeders/          # Database seeders
│   ├── resources/views/       # Blade templates
│   └── routes/                # Route definitions
├── ai-service/                # Python AI Microservice
│   ├── main.py               # FastAPI application
│   ├── services/             # AI service modules
│   │   ├── summarizer.py     # Document summarization
│   │   ├── precedent_finder.py # Precedent recommendations
│   │   └── legal_analyzer.py  # Legal analysis
│   └── requirements.txt      # Python dependencies
└── README.md
```

## API Endpoints

### Laravel Routes
- `GET /` - Welcome page
- `GET /dashboard` - User dashboard
- `GET /cases` - List cases
- `POST /cases` - Create case
- `POST /ai/summarize` - Summarize document
- `POST /ai/precedents` - Find precedents
- `POST /ai/research` - Legal research
- `POST /ai/analyze-contract` - Contract analysis
- `POST /ai/predict-outcome` - Predict outcome

### Admin Routes (Admin only)
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/users` - User management
- `GET /admin/courts` - Court management
- `GET /admin/subscriptions` - Subscription management
- `GET /admin/payments` - Payment tracking

### AI Service Endpoints
- `POST /api/summarize` - Document summarization
- `POST /api/precedents` - Find precedents
- `POST /api/research` - Legal research
- `POST /api/analyze-contract` - Contract analysis
- `POST /api/predict-outcome` - Outcome prediction

## Subscription Plans

### Free - ₦0/month
- 5 Cases
- Basic AI Features
- Email Support

### Basic - ₦10,000/month
- 50 Cases
- All AI Features
- Priority Support

### Pro - ₦25,000/month
- Unlimited Cases
- Advanced AI
- 24/7 Support

### Enterprise - ₦50,000/month
- Everything in Pro
- Custom Integration
- Dedicated Support

## Security Features

- Role-based access control (RBAC)
- CSRF protection
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade escaping)
- Password hashing (Bcrypt)
- API authentication (Laravel Sanctum)

## Nigerian Context

- Nigerian court structure (Supreme, Appeal, Federal High, State High, Magistrate)
- Naira currency (₦) for payments
- Nigerian legal citation format
- Local payment gateways ready (Paystack/Flutterwave)
- Nigerian public holidays in calendar

## Development

### Running in Development

**Terminal 1 - Laravel:**
```bash
cd backend
php artisan serve
```

**Terminal 2 - AI Service:**
```bash
cd ai-service
venv\Scripts\activate  # Windows
python main.py
```

**Terminal 3 - Vite (for asset compilation):**
```bash
cd backend
npm run dev
```

## Troubleshooting

### Database Connection Issues
- Ensure MySQL is running
- Check database credentials in `.env`
- Verify database exists

### AI Service Not Responding
- Check if Python virtual environment is activated
- Verify OpenAI API key is set
- Check AI service is running on correct port
- Review `AI_SERVICE_URL` in Laravel `.env`

### Permission Issues
```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache

# Windows - Run as Administrator
icacls storage /grant Users:F /t
icacls bootstrap/cache /grant Users:F /t
```

## Support

For support, contact:
- Email: support@aicourt.ng
- Phone: +234-800-AI-COURT

## License

This project is proprietary software. All rights reserved.

## Credits

Developed for the Nigerian legal community to modernize court case management with AI technology.

---

**AI Court Nigeria** - Transforming Legal Practice with AI
