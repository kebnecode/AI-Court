# Quick Start Guide - AI Court Nigeria

## Prerequisites Check
Before starting, ensure you have:
- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] MySQL 8.0 installed and running
- [ ] Node.js installed
- [ ] Python 3.11+ installed
- [ ] OpenAI API Key

## Step-by-Step Setup

### 1. Database Setup

Open MySQL and create the database:

```sql
CREATE DATABASE ai_court CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Backend Configuration

Navigate to backend folder:
```bash
cd backend
```

Copy environment file:
```bash
copy .env.example .env
```

Edit `.env` file and update:
```env
DB_DATABASE=ai_court
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### 3. AI Service Configuration

Navigate to ai-service folder:
```bash
cd ..\ai-service
```

Copy environment file:
```bash
copy .env.example .env
```

Edit `.env` and add your OpenAI API key:
```env
OPENAI_API_KEY=sk-your-api-key-here
```

### 4. Install Dependencies & Setup

**Option A: Use Setup Script (Recommended)**

Double-click `setup.bat` in the root folder

**Option B: Manual Setup**

```bash
# Backend
cd backend
composer install
npm install
npm run build
php artisan key:generate

# AI Service
cd ..\ai-service
python -m venv venv
venv\Scripts\activate
pip install -r requirements.txt
```

### 5. Run Migrations

```bash
cd backend
php artisan migrate --seed
```

This will create all tables and insert sample data including:
- Admin user (admin@aicourt.ng / admin123)
- Judge user (judge@aicourt.ng / judge123)
- Lawyer user (lawyer@aicourt.ng / lawyer123)
- 5 Nigerian courts
- 3 legal precedents

### 6. Start the Application

**Open 2 Terminal Windows:**

**Terminal 1 - Laravel Backend:**
```bash
cd backend
php artisan serve
```
✅ Backend running at: http://localhost:8000

**Terminal 2 - Python AI Service:**
```bash
cd ai-service
venv\Scripts\activate
python main.py
```
✅ AI Service running at: http://localhost:8000

**Note:** If both services need port 8000, change AI service port in `ai-service\.env`:
```env
PORT=8001
```

And update `backend\.env`:
```env
AI_SERVICE_URL=http://localhost:8001
```

### 7. Access the Application

Open your browser and go to:
```
http://localhost:8000
```

### 8. Login

Use these credentials:

**Admin (Full Access):**
- Email: `admin@aicourt.ng`
- Password: `admin123`

**Judge:**
- Email: `judge@aicourt.ng`
- Password: `judge123`

**Lawyer:**
- Email: `lawyer@aicourt.ng`
- Password: `lawyer123`

## Testing Features

### Test Case Management
1. Login as admin or lawyer
2. Click "File New Case"
3. Fill in the form and submit
4. View the case in the cases list

### Test AI Features (Requires OpenAI API Key)
1. Upload a document to a case
2. Use AI Document Summarization
3. Try Legal Research
4. Find Precedents for a case

### Test Admin Panel
1. Login as admin
2. Navigate to Admin Panel
3. View dashboard statistics
4. Manage users, courts, subscriptions

## Common Issues

### Issue: Database connection error
**Solution:** 
- Check MySQL is running
- Verify database name and credentials in `.env`
- Ensure database exists

### Issue: AI Service not responding
**Solution:**
- Verify OpenAI API key is correct
- Check AI service is running
- Check port configuration
- Review AI service logs

### Issue: Page not loading properly
**Solution:**
```bash
cd backend
npm run build
php artisan optimize:clear
```

### Issue: Permission denied (storage)
**Solution:**
```bash
cd backend
icacls storage /grant Users:F /t
icacls bootstrap\cache /grant Users:F /t
```

## Next Steps

1. **Customize Branding**
   - Update logo in views
   - Change colors in CSS
   - Update contact information

2. **Configure Payment Gateway**
   - Sign up for Paystack
   - Add API keys to `.env`
   - Test payment flow

3. **Setup Email Notifications**
   - Configure mail settings in `.env`
   - Test email delivery

4. **Deploy to Production**
   - Set up cloud server
   - Configure production database
   - Set environment variables
   - Deploy code

## Support

Need help? Contact:
- Email: support@aicourt.ng
- Documentation: See README.md

---

**Welcome to AI Court Nigeria!** 🎉

Transform your legal practice with AI-powered case management.
