@echo off
echo ========================================
echo AI Court Nigeria - Setup Script
echo ========================================
echo.

echo [1/8] Setting up Laravel backend...
cd backend

echo [2/8] Installing PHP dependencies...
call composer install

echo.
echo [3/8] Setting up environment file...
if not exist .env (
    copy .env.example .env
    echo Environment file created!
)

echo.
echo [4/8] Generating application key...
call php artisan key:generate

echo.
echo [5/8] Installing Node dependencies...
call npm install

echo.
echo [6/8] Building frontend assets...
call npm run build

echo.
cd ..

echo [7/8] Setting up Python AI Service...
cd ai-service

echo Creating Python virtual environment...
python -m venv venv

echo Activating virtual environment...
call venv\Scripts\activate

echo Installing Python dependencies...
call pip install -r requirements.txt

echo.
cd ..

echo [8/8] Setup Complete!
echo.
echo ========================================
echo NEXT STEPS:
echo ========================================
echo.
echo 1. Create MySQL database: ai_court
echo 2. Update backend\.env with your database credentials
echo 3. Add your OpenAI API key to ai-service\.env
echo 4. Run migrations: cd backend ^&^& php artisan migrate --seed
echo 5. Start Laravel: cd backend ^&^& php artisan serve
echo 6. Start AI Service: cd ai-service ^&^& venv\Scripts\activate ^&^& python main.py
echo.
echo Default Login:
echo Email: admin@aicourt.ng
echo Password: admin123
echo.
echo ========================================

pause
