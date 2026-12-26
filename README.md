# Student Management System

A professional school administration application built with Laravel 13, PHP 8.3+, Bootstrap 5, and MySQL/SQLite.

## Features

- Authentication and role-ready user accounts
- Student and teacher management
- Classes and subjects
- Daily attendance
- Examinations
- Fee balances and payment transactions
- Dashboard statistics and reports
- Khmer and English interface with a remembered language preference

The interface defaults to Khmer (`km`). Use the language selector in the navigation to switch to English (`en`); the selection is remembered in the session and a one-year cookie. Khmer pages and printable reports use Noto Sans Khmer with Inter for English text. CSV report labels and values are localized and include a UTF-8 BOM for spreadsheet compatibility.

## WAMP setup

```powershell
cd D:\wamp64\www\student-management-system
composer install
npm ci
copy .env.example .env
php artisan key:generate
# Set SEED_ADMIN_PASSWORD in .env to a long random secret
php artisan migrate --seed
npm run build
php artisan storage:link
php artisan serve
```

Run the seed command only for a new, empty database. For an existing installation, use `php artisan migrate`; `migrate:fresh` deletes all application data.

For MySQL, create `student_management` in phpMyAdmin and configure `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=
```

For production, set `APP_ENV=production` and `APP_DEBUG=false` in the deployment environment. Keep `.env` out of version control.

Set `SEED_ADMIN_PASSWORD` before running seeders. This value becomes the initial super-admin password and must not be committed.

```env
SEED_ADMIN_PASSWORD=generate-a-long-random-secret
```

Seeded login:

- Email: `admin@school.test`
- Password: value of `SEED_ADMIN_PASSWORD`

## Test and quality commands

```powershell
php artisan view:cache
php artisan route:list
php artisan test
composer validate --no-check-publish
composer audit
vendor\bin\pint --test
npm audit
npm run build
```

## GitHub deployment

```powershell
git init
git add .
git commit -m "Complete student management system"
git branch -M main
git remote add origin https://github.com/YOUR_USER/YOUR_REPOSITORY.git
git push -u origin main
```

Never commit `.env`, `/vendor`, `/node_modules`, `/public/storage`, database dumps, uploaded files, or private credentials. The repository `.gitignore` already excludes these paths.
