# JobHive (PHP + MySQL on XAMPP)

Minimal job board with roles (admin, employer, seeker), Medoo (PDO) for DB access, and simple admin/employer portals.

## Requirements
- XAMPP (Apache + MySQL)
- PHP 7.4+ (PDO, pdo_mysql, mysqli enabled)
- Composer (for Medoo)

## Install
1) Install Composer deps
```
cd project--semester1
composer install
```

2) Configure DB connection
- Edit `auth/db.php` and set `$user`, `$pass`, `$db` accordingly (default XAMPP often has empty password "").

3) Create/Update database schema
```
php auth/migrate.php
```

4) Seed base data (categories, companies, sample jobs)
```
php auth/seed_data.php
php auth/seed_more_jobs.php   # adds +50 jobs
```

5) Create default accounts
```
php auth/seed_accounts.php
```
- Admin: `admin / Admin123!`
- Employer: `employer1 / Employer123!`

## Run (XAMPP)
- Start Apache + MySQL in XAMPP
- Navigate to:
  - Home: `http://localhost/project--semester1/index.php`
  - Jobs: `http://localhost/project--semester1/jobs.php`
  - Job Detail: `http://localhost/project--semester1/job.php?id=1`
  - Register/Login: `http://localhost/project--semester1/auth/register.php`, `.../auth/login.php`
  - Employer: `http://localhost/project--semester1/employer/`
  - Admin: `http://localhost/project--semester1/admin/`

## Features
- Roles and auth (register/login/logout)
- Jobs listing with search, filters, sort, pagination
- Job detail + demo apply form (UI only)
- Feedback form (stores rating/message)
- Employer: create jobs
- Admin: dashboard with sidebar (Users, Jobs, Feedback), pagination, CRUD for Users

## Notes
- Contact form (`contact_process.php`) is template code and may require SMTP configuration; not used by app core.
- If CLI PHP differs from XAMPP PHP and lacks `mysqli`, we guard it in `auth/db.php` (Medoo/PDO still works).
- All seed scripts are idempotent enough for local use. Rerun migrate/seed if schema/data resets are needed.

## Project Entry Points
- `index.php` (home)
- `jobs.php`, `job.php`
- `auth/*` (db, helpers, login, register, logout, migrations, seeds)
- `admin/index.php`, `employer/*`

## License
- Frontend template from Colorlib. Keep attribution per their license unless you purchase a license.
