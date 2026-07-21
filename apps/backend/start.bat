@echo off
title PSCA Member Management System
echo ============================================
echo   PSCA Member Management System
echo ============================================
echo.

REM Check if PHP is available
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: PHP is not found in PATH.
    echo Please install PHP 8.2+ with PDO SQLite extension.
    echo.
    echo Required PHP extensions: pdo_sqlite, gd, mbstring, xml, dom
    echo.
    pause
    exit /b 1
)

REM Create .env from .env.example if it doesn't exist
if not exist ".env" (
    echo First-time setup detected. Creating .env file...
    copy .env.example .env >nul
    echo Generating application key...
    php artisan key:generate --force
    echo.
)

REM Run pending migrations
echo Checking database migrations...
php artisan migrate --force

REM Seed the database with default admin user if not already seeded
php artisan db:seed --force

echo Starting application server...
echo.
echo Access the application at: http://localhost:8000
echo.
echo Press Ctrl+C to stop the server.
echo.

php artisan serve --host=localhost --port=8000

pause
