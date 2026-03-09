# St. Philomena Catholic Hospital Portal

Integrated Laravel 11 platform for:
- Catholic Archdiocese of Benin City-owned institution profile and operations
- Public institutional website
- School of Midwifery portal
- College of Nursing Sciences portal
- Admissions, tuition finance, result workflow, student management, clinical support, CMS

## Key Functional Coverage
- Public profile pages + news/contact + Catholic identity content
- Applicant registration/application with prior-qualification path and document proof upload
- Advanced-standing admission logic:
  - Standard track: 4 years / 12 terms
  - Advanced track: final 2 years / 6 terms
- Three-term session model (First/Second/Third term)
- Tuition fee schedule by programme, session, year, term, and track type
- Student invoicing, outstanding tracking, statement of account
- Result management workflow:
  - Lecturer draft/submit
  - HOD review
  - Exam Officer review
  - Registrar publication + lock
- Student published result portal with print slip support
- Admin tuition setup + result approval dashboards
- Paystack adapter via payment abstraction layer

## Academic Defaults Seeded
- Midwifery duration: 4 years
- Nursing duration: 4 years
- Terms per session: 3
- Full programme duration: 12 terms
- Advanced-standing duration: 6 terms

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

## Demo Credentials
All seeded users use password: `Password123!`
- super_admin@stphilomena.edu.ng
- admissions_officer@stphilomena.edu.ng
- bursary_accountant@stphilomena.edu.ng
- lecturer@stphilomena.edu.ng
- exam_officer@stphilomena.edu.ng
- registrar@stphilomena.edu.ng
- student@stphilomena.edu.ng
- advanced_nursing_student@stphilomena.edu.ng
- advanced_midwifery_student@stphilomena.edu.ng

## Payment Configuration
Set in `.env`:
- `PAYMENT_PROVIDER=paystack`
- `PAYSTACK_PUBLIC_KEY`
- `PAYSTACK_SECRET_KEY`
- `PAYSTACK_WEBHOOK_SECRET`

## Shared Hosting / cPanel Notes
- Point document root to `/public`
- Configure `.env` in account root
- Run migrations/seeders over SSH
- Use cron for scheduled jobs/queued notifications if enabled

## Additional Docs
- ERD: `docs/ERD.md`

## Assumptions
- Advanced-standing requires admissions approval before conversion to student track.
- Billing can include tuition + acceptance + application categories.
- Result publication is restricted to registrar stage; published rows are locked.


## Ownership Note
St. Philomena Catholic Hospital and its schools are presented as Catholic Archdiocese of Benin City-owned private institutions, not government-owned.
