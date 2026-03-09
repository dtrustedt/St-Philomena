# St. Philomena Catholic Hospital Portal

Production-style Laravel 11 codebase for:
- Public institutional website
- School of Midwifery portal
- College of Nursing Sciences portal
- Admissions, student management, finance, CMS, and nursing clinical workflows

## Core Features
- Public website pages (About, Hospital Services, Schools, Admissions, News, Contact)
- Applicant multi-step-ready admissions flow and status tracking
- Admission review workflow and applicant-to-student conversion
- Student portal (results, fees, competencies)
- Parent/sponsor portal shell
- Admin dashboard + CMS pages
- Payment abstraction with Paystack gateway service
- Invoicing and receipt-ready ledger tables
- Clinical postings and competency tracking
- Hostel, library, support ticket modules

## Tech Stack
- PHP 8.3+
- Laravel 11 structure
- Blade + Bootstrap 5
- MySQL/MariaDB

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan test
php artisan serve
```

## Sample Credentials
All seeded users use password: `Password123!`
- super_admin@stphilomena.edu.ng
- admissions_officer@stphilomena.edu.ng
- bursary_accountant@stphilomena.edu.ng
- student@stphilomena.edu.ng
- parent_sponsor@stphilomena.edu.ng

## Payment Configuration
Set in `.env`:
- `PAYMENT_PROVIDER=paystack`
- `PAYSTACK_PUBLIC_KEY`
- `PAYSTACK_SECRET_KEY`
- `PAYSTACK_WEBHOOK_SECRET`

## SMTP Configuration
Set `MAIL_*` values for your SMTP provider.

## Shared Hosting / cPanel Notes
- Point document root to `/public`
- Configure `.env` in account root
- Run migrations/seeders over SSH or temporary route command
- Use cron for queued jobs if async mail/reporting is enabled

## ERD
See `docs/ERD.md`.

## Security Notes
- CSRF and validation expected through Laravel middleware/form requests
- No raw card data storage
- Webhook verification required before marking invoice paid
- Keep secrets in `.env` only

## Backup Recommendations
- Daily DB backup
- Weekly file backup (`storage`, uploads, `.env` encrypted copy)
