@echo off
title PSCA Member Management System
cd /d "%~dp0"

set PHP=php\php.exe

echo ============================================
echo   PSCA Member Management System
echo ============================================
echo.

REM Check if bundled PHP exists
if not exist "%PHP%" (
    echo ERROR: PHP runtime not found.
    echo.
    pause
    exit /b 1
)

REM Create .env with SQLite config if missing
if not exist ".env" (
    echo First-time setup detected. Creating .env file...
    (
        echo APP_NAME="PSCA Member Management System"
        echo APP_ENV=local
        echo APP_KEY=
        echo APP_DEBUG=true
        echo APP_URL=http://localhost
        echo.
        echo DB_CONNECTION=sqlite
        echo DB_FOREIGN_KEYS=true
        echo DB_JOURNAL_MODE=WAL
        echo DB_BUSY_TIMEOUT=5000
        echo DB_SYNCHRONOUS=NORMAL
        echo.
        echo SESSION_DRIVER=database
        echo SESSION_LIFETIME=120
        echo.
        echo CACHE_STORE=database
        echo QUEUE_CONNECTION=database
        echo.
        echo BCRYPT_ROUNDS=12
        echo.
        echo LOG_CHANNEL=stack
        echo LOG_LEVEL=debug
        echo.
        echo FILESYSTEM_DISK=local
        echo.
        echo ADMIN_USERNAME="admin"
        echo ADMIN_NAME="Administrator"
        echo ADMIN_EMAIL="admin@seniors-association.org"
        echo ADMIN_PASSWORD="admin123"
    ) > ".env"
)

REM Generate app key if missing
"%PHP%" artisan key:generate --force

REM Ensure storage directories exist
if not exist "storage\framework\cache" mkdir "storage\framework\cache"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\logs" mkdir "storage\logs"

REM Run pending migrations
echo Checking database migrations...
"%PHP%" artisan migrate --force

REM Seed the database with default admin user if not already seeded
"%PHP%" artisan db:seed --force

REM Start the application server
echo.
echo Starting application server...
echo.
echo Access the application at: http://localhost:8000
echo.
echo Press Ctrl+C to stop the server.
echo.
"%PHP%" artisan serve --host=localhost --port=8000

pause
