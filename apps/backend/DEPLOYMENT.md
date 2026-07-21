# Deployment Guide

## Overview

This is a standalone Windows deployment of the PSCA Member Management System. The application uses SQLite as its database — no MySQL, XAMPP, Laragon, or Node.js is required on the target machine.

## System Requirements

- Windows 10 or later (64-bit)
- PHP 8.2 or later with the following extensions enabled:
  - `pdo_sqlite` (SQLite PDO driver)
  - `gd` (image processing for logos)
  - `mbstring` (multibyte string support)
  - `xml` / `dom` (PDF generation via DOMPDF)
- At least 100MB free disk space
- 512MB RAM minimum

## Quick Start

1. **Install PHP** if not already installed:
   - Download from https://windows.php.net/download/
   - Extract to a folder (e.g., `C:\php`)
   - Add PHP to your system PATH
   - Ensure `extension=pdo_sqlite` and `extension=sqlite3` are uncommented in `php.ini`

2. **Start the application**:
   - Double-click `start.bat`
   - The application will be available at http://localhost:8000

3. **Login**:
   - Default admin credentials are configured in your `.env` file
   - See the admin username and password set during initial setup

## First-Time Setup

The SQLite database file is created automatically at `database/database.sqlite` when migrations run. No manual database setup is required.

## Important Notes

- **No MySQL required**: The application uses SQLite exclusively.
- **No Node.js required**: The frontend is pre-built and bundled with the application.
- **Backup**: Use the built-in backup feature (admin panel) to create backups. Backup files are stored in `storage/app/backups/`.
- **Database file**: All data is stored in `database/database.sqlite`. Back up this file regularly.

## Rebuilding the Frontend

If you need to make changes to the frontend (React application):

1. Install Node.js 22.x LTS from https://nodejs.org/
2. Open a terminal in the `apps/frontend` directory
3. Run `npm ci` to install dependencies
4. Run `npm run build` to build the frontend
5. Copy the contents of `apps/frontend/dist/` to `apps/backend/public/`

## File Structure

```
pscamms/
├── start.bat                     # Windows launcher
├── apps/
│   └── backend/
│       ├── database/
│       │   └── database.sqlite   # SQLite database (auto-created)
│       ├── public/               # Built frontend assets
│       ├── storage/              # Application storage (logs, backups)
│       └── .env                  # Environment configuration
```

## Troubleshooting

| Problem | Solution |
|---------|----------|
| "PHP is not found in PATH" | Install PHP and add it to your system PATH environment variable |
| "could not find driver" | Ensure `extension=pdo_sqlite` is uncommented in `php.ini` |
| Port 8000 already in use | Edit `start.bat` and change `--port=8000` to a different port |
| Database error after restore | Restart the application after restoring a backup |
