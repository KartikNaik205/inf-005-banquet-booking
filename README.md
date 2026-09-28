# INF-005 – Banquet Booking and Event Management System

A Laravel-based web application for managing banquet halls, customers, bookings, events, vendors, payments, invoices, expenses, and business reports.

> **Database recovery note:** The original INF-005 database was lost after a database crash affecting the local MySQL/MariaDB environment. The application database was recreated as a fresh database. The database structure/migrations are retained in the project, but the records that existed in the previous database are **not recoverable from the current repository**. The project should therefore be treated as a fresh installation from a data perspective.

---

## Project Overview

INF-005 is a web-based Banquet Booking and Event Management System designed to centralize day-to-day banquet operations for banquet halls and event venues.

**Main purpose:** replace manual/fragmented tracking of halls, customers, bookings and money with one role-based web application covering the full booking lifecycle — from customer enquiry, to hall booking and event scheduling, to invoicing, payment recording, expense tracking and financial reporting.

**Intended users / businesses:**

- Banquet hall owners and venue operators
- Booking managers handling enquiries and reservations
- Administrators managing halls, events, and vendors
- Accountants handling payments, invoices, expenses, and reports
- Super administrators with full system access

**What the system does:**

- User authentication (Laravel Breeze) with role-based access control
- Customer management
- Banquet hall management
- Booking management (including multi-day bookings)
- Event management
- Vendor management
- Payment management
- Invoice management (with PDF generation)
- Expense management
- Financial summaries and business reports
- Dashboard statistics, recent bookings/payments, upcoming event tracking
- In-app notifications

Access to each module is restricted by role (`Super Administrator`, `Administrator`, `Booking Manager`, `Accountant`, `Customer`). The `Super Administrator` role has unrestricted access.

---

## Technology Stack

| Component | Technology |
|---|---|
| Backend | Laravel 12 |
| PHP | PHP 8.2+ |
| Database | MySQL / MariaDB |
| Frontend | Blade templates |
| Styling | Tailwind CSS |
| JavaScript | Alpine.js, Axios (Vite build) |
| Authentication | Laravel Breeze |
| PDF generation | barryvdh/laravel-dompdf |
| Build tool | Vite |
| Dependency managers | Composer, npm |
| Local server environment | XAMPP (Apache + MariaDB + PHP) |

### Key dependencies

From `composer.json`:

- `laravel/framework` `^12.0`
- `barryvdh/laravel-dompdf` `^3.1` (invoice and payment PDFs)
- `laravel/tinker` `^2.10.1`
- Dev: `laravel/breeze`, `phpunit/phpunit` `^11.5`, `laravel/pint`, `laravel/pail`, `laravel/sail`, `fakerphp/faker`, `mockery/mockery`

From `package.json`:

- `vite` `^7.0.0`, `laravel-vite-plugin`
- `tailwindcss` `^3.1.0`, `@tailwindcss/forms`, `autoprefixer`, `postcss`
- `alpinejs` `^3.4.2`, `axios`, `concurrently`

### Current development environment

Developed and tested with:

- Laravel Framework 12.x
- PHP 8.2.12
- Composer 2.x
- MariaDB 10.4.x (XAMPP)
- Node.js / npm

Exact versions may differ on another machine, but the application should remain compatible with the requirements below.

---

## Requirements / Prerequisites

- PHP 8.2 or newer (`"php": "^8.2"` in `composer.json`)
- Composer 2.x
- MySQL or MariaDB
- Node.js and npm (for building Blade/CSS/JS assets)
- Git (recommended)
- XAMPP or another PHP/MySQL development environment

For Windows/XAMPP, the PHP executable is normally at:

```text
C:\xampp\php\php.exe
```

and the MySQL/MariaDB binaries are normally at:

```text
C:\xampp\mysql\bin\
```

If `php` or `mysqldump` is not recognized in PowerShell, use the full executable path or add the relevant XAMPP directories to the Windows `PATH`.

---

## Project Structure

```text
inf-005-banquet-booking/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Domain + Auth controllers
│   │   ├── Middleware/       # RoleMiddleware (route role gating)
│   │   └── Requests/         # Form request validation
│   ├── Models/               # Eloquent models
│   ├── Services/             # NotificationService
│   └── View/Components/      # AppLayout / GuestLayout components
├── bootstrap/                # App bootstrap + middleware aliases
├── config/                   # Laravel configuration files
├── database/
│   ├── migrations/           # Database schema (source of truth)
│   ├── seeders/              # Roles + admin user seeders
│   └── factories/
├── public/                   # Web root (index.php, assets)
├── resources/
│   ├── css/                  # Tailwind entry CSS
│   ├── js/                   # Alpine/ Axios entry JS
│   └── views/                # Blade views (modules, auth, layouts)
├── routes/
│   ├── web.php               # Application routes
│   └── auth.php              # Breeze authentication routes
├── storage/                  # Logs, cache, compiled views
├── tests/                    # PHPUnit feature/unit tests
├── .env / .env.example
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

Do not manually edit files inside `vendor/` or `node_modules/`. Both directories are generated and are excluded from Git.

---

## Installation (Fresh Setup)

Clone or copy the project:

```powershell
git clone <repository-url>
cd inf-005-banquet-booking
```

If the project is already present locally, open PowerShell in the project directory.

Install PHP dependencies:

```powershell
composer install
```

Install frontend dependencies:

```powershell
npm install
```

> Alternative: `composer setup` runs `composer install`, copies `.env` if it does not exist, generates the application key, runs `php artisan migrate --force`, then runs `npm install` and `npm run build`.

---

## Environment Configuration

Copy the example environment file:

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```powershell
php artisan key:generate
```

Open `.env` and configure the database. Values below match the project's documented local setup:

```env
APP_NAME="INF-005 Banquet Booking"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inf005_banquet_booking
DB_USERNAME=root
DB_PASSWORD=
```

Notes:

- The application uses **MySQL/MariaDB** in development. `.env.example` ships with the Laravel default (`DB_CONNECTION=sqlite`), so it **must be changed to `mysql`** as shown above.
- If your MariaDB/MySQL installation uses a password for `root`, put that password in `DB_PASSWORD`.
- Sessions, cache, and queues are configured to use the database (`SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`); the required tables are created by the migrations.
- Never commit the real `.env` file to Git (it is already listed in `.gitignore`).

---

## Database Setup

The recommended and verified way to set up the database is **Laravel migrations + seeders**.

### 1. Create an empty database

```sql
CREATE DATABASE inf005_banquet_booking;
```

Or from the MariaDB/MySQL command line:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -p
```

Then:

```sql
CREATE DATABASE inf005_banquet_booking;
EXIT;
```

Update `.env` to point to that database.

### 2. Run migrations

```powershell
php artisan migrate
```

This creates all application tables defined in `database/migrations/`.

### 3. Seed the database

```powershell
php artisan db:seed
```

`DatabaseSeeder` runs, in order:

1. `RoleSeeder` — creates the five system roles:
   - `Super Administrator` — full system access
   - `Administrator` — manages halls, events, vendors, operational activities
   - `Booking Manager` — manages customers, enquiries, bookings
   - `Accountant` — manages payments, invoices, financial reports
   - `Customer` — submits booking requests and tracks event information
2. `AdminUserSeeder` — creates the development admin account (see below).

To migrate and seed in one step on a brand-new database:

```powershell
php artisan migrate --seed
```

### Rebuilding a disposable development database

```powershell
php artisan migrate:fresh --seed
```

> **Warning:** `migrate:fresh` drops all application tables before recreating them. Never run it against a database containing data you need to preserve.

### Seed data only

Migrations recreate **structure**; seeders recreate **roles and the admin user**. They do not restore historical customers, bookings, payments, invoices, or expenses.

---

## Default Admin Account

The admin account is **created by the seeder** (`database/seeders/AdminUserSeeder.php`), not by manual SQL.

Run:

```powershell
php artisan db:seed
```

Credentials:

| Field | Value |
|---|---|
| Email | `admin@inf005.local` |
| Password | `Admin@12345` |
| Role | `Super Administrator` |

> **These are DEVELOPMENT / LOCAL seed credentials only.** Do not use them in production. On a production deployment, create your own administrator account and change or remove the seeded password immediately.

Access is role-based: only users that have a role assigned (such as the seeded admin) can enter the management dashboard.

---

## Running the Application

Start the MySQL/MariaDB service through your local environment (e.g. XAMPP), then:

```powershell
php artisan serve
```

The application will normally be available at:

```text
http://127.0.0.1:8000
```

You can also specify host/port explicitly:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

For an all-in-one development process (server, queue listener, logs, Vite):

```powershell
composer dev
```

---

## Running the Frontend / Asset Build

For development, run Vite and keep the process running:

```powershell
npm run dev
```

For a production build:

```powershell
npm run build
```

Notes:

- `public/build/` (compiled CSS/JS) is listed in `.gitignore`, so a fresh clone **must** run `npm install` and either `npm run dev` or `npm run build` before the styles/scripts load correctly.
- The built assets are served through `@vite(...)` in `resources/views/layouts/app.blade.php` and `resources/views/welcome.blade.php`.

---

## Modules

All modules below are implemented in the current source code (controllers, models, routes, and Blade views).

### Authentication

- Laravel Breeze authentication (`routes/auth.php`): login, registration, forgot/reset password, email verification, password confirmation, logout.
- Protected by the `auth` middleware and the custom `role` middleware alias registered in `bootstrap/app.php`.

### Customers

- Full resource CRUD (`CustomerController`, `resources/views/customers/`).
- Customer code (e.g. `CUS-000001`), name, email, phone/alternate phone, address, and related booking information.
- Roles: `Super Administrator`, `Booking Manager`.

### Halls

- Full resource CRUD (`HallController`, `resources/views/halls/`).
- Hall code (e.g. `HALL-000001`), name, description, capacity, pricing/charges, and status; halls are referenced by bookings and events.
- Roles: `Super Administrator`, `Administrator`.

### Bookings

- Full resource CRUD (`BookingController`, `resources/views/bookings/`).
- Booking code (e.g. `BOOK-000001`), customer, hall, event type, status, amounts, and advance details.
- **Multi-day date logic:** `Start Date + Number of Event Days = End Date` — the end date is calculated rather than entered manually.
- Roles: `Super Administrator`, `Administrator`, `Booking Manager`.

### Events

- Full resource CRUD (`EventController`, `resources/views/events/`).
- Event name/type, dates, start/end time, duration, status, booking reference, and hall; supports multi-day events.
- The dashboard lists upcoming events separately from recent bookings.
- Roles: `Super Administrator`, `Administrator`.

### Vendors

- Full resource CRUD (`VendorController`, `resources/views/vendors/`).
- Vendor code (e.g. `VND-000001`), company name, service type, contact person, phone/email, and address.
- Roles: `Super Administrator`, `Administrator`.

### Payments

- Full resource CRUD plus PDF view (`PaymentController`, `resources/views/payments/`).
- Payment code, amount, payment type (`advance`, `installment`, `final`, `refund`), method (`cash`, `card`, `bank_transfer`, `upi`, `online`), status (`pending`, `completed`, `failed`, `refunded`), payment date, transaction reference, notes, and optional invoice association.
- PDF export via `barryvdh/laravel-dompdf` at route `payments.pdf`.
- Roles: `Super Administrator`, `Accountant`.

### Invoices

- Full resource CRUD plus PDF view (`InvoiceController`, `resources/views/invoices/`).
- Invoice code (e.g. `INV-000001`), booking/customer association, line totals, discount/tax/extra charges, paid and due amounts, and status.
- PDF export via `barryvdh/laravel-dompdf` at route `invoices.pdf`.
- Roles: `Super Administrator`, `Accountant`.

### Expenses

- Full resource CRUD (`ExpenseController`, `resources/views/expenses/`).
- Expense code (e.g. `EXP-000001`), category, date, amount, payment method, status, reference, and notes; used in the dashboard's financial calculations.
- Roles: `Super Administrator`, `Administrator`, `Accountant`.

### Notifications

- In-app notification centre (`NotificationController`, `resources/views/notifications/`), backed by the `notifications` table and `NotificationService` (e.g. booking-created alerts).
- Routes: list, mark as read, mark all as read, delete.
- Roles: all authenticated management users.

### Reports

- `ReportController` + `resources/views/reports/index.blade.php`.
- Date-range filter (`from_date` / `to_date`), financial summary, booking summary, and breakdowns grouped by event type, expense category, hall, and month.
- Roles: `Super Administrator`, `Administrator`, `Accountant`.

### Dashboard

Route `/dashboard` (roles: `Super Administrator`, `Administrator`, `Booking Manager`, `Accountant`). Sections:

- **Statistics** — bookings, events, revenue, pending payments
- **Upcoming events** — event name, booking code, hall, status, date, duration, time
- **Recent bookings** — booking code, status, customer, hall, dates, total amount
- **Financial overview** — completed revenue, total expenses, net revenue, link to detailed reports
- **Recent payments** — payment code, status, customer, method, date, amount, transaction reference
- **Quick actions** — add customer, new booking, add hall, view reports

### Profile

Standard profile editing (`ProfileController`, `resources/views/profile/`): update information, update password, delete account.

### Indian Currency Formatting

Dashboard amounts are rendered with Indian-style grouping (e.g. `₹1,00,000.00`, `₹12,50,000.00`, `₹1,25,00,000.00`) through the `$formatInr` formatter defined in `resources/views/dashboard.blade.php`.

> **Note:** This project is a server-rendered Laravel application. There is **no REST API layer** (`routes/api.php` is not present) and no mobile application in this repository.

---

## Database / Migration Notes

### Source of truth

- `database/migrations/` is the **source of truth** for the database structure (19 migration files covering users, roles, customers, halls, bookings, events, vendors, payments, invoices, expenses, notifications, and supporting framework tables such as sessions, cache, and jobs).
- `database/seeders/` provides the roles and the development admin account.

### Historical SQL snapshot in the repository

The repository contains:

```text
inf005_before_payments_repair.sql
```

Important — read before using it:

- It is a **historical / pre-repair snapshot** (MariaDB dump taken on 2026-08-19 during the database recovery work), **not** the current or complete database backup.
- It was produced while the `payments` table was damaged, so the dump **does not contain the `payments` table**.
- It contains no `CREATE DATABASE` statement; the target database must be created first.
- **Do not use this file as the sole basis for a fresh installation.** A fresh setup must use `php artisan migrate` + `php artisan db:seed` as described above.
- Do not treat any data in it as current application data.

### Database state after the crash

The original local database was affected by a MySQL/MariaDB crash:

- Previous INF-005 records were lost and are **not recoverable** from this repository.
- The schema was rebuilt from the Laravel migrations; the payments table was recreated from `2026_08_11_102113_create_payments_table.php` and `2026_08_12_084327_add_invoice_id_to_payments_table.php`, and verified with Laravel Tinker.
- The recreated payments table contains:

```text
id
payment_code
invoice_id
booking_id
customer_id
amount
payment_type
payment_method
payment_date
status
transaction_reference
notes
created_at
updated_at
```
- Any data currently visible in the application was entered **after** the database was recreated.
- This was a **data-loss event**, not a loss of application source code.

### Backup strategy

Because a database has already been lost, take regular backups. On Windows/XAMPP:

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root -p inf005_banquet_booking > inf005_backup.sql
```

If a broken table prevents a complete dump, a table can be temporarily excluded (use only when necessary):

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root -p --ignore-table=inf005_banquet_booking.payments inf005_banquet_booking > inf005_backup.sql
```

Back up before: major database changes, `migrate:fresh`, importing large datasets, Laravel/PHP upgrades, the end of important milestones, and production database changes. Keep backups **outside** the project directory and in more than one location.

### Database safety rules

- **Never run `migrate:fresh` casually** — it deletes existing application tables.
- **Always back up before database changes.**
- **Keep backups outside the project** (e.g. `D:\Database Backups\INF-005\`).
- **Migrations are not data backups** — they recreate structure only.

### Recommended three-level protection

1. **Git** — source code, controllers, models, views, routes, migrations, configuration templates.
2. **Database backups** — customers, bookings, events, payments, invoices, expenses, and all other records.
3. **Off-machine / cloud backup** — copies stored somewhere other than the development machine.

---

## Testing

The project uses PHPUnit (`phpunit.xml`), with tests in `tests/Feature/` and `tests/Unit/`.

Run the test suite with any of:

```powershell
composer test
```

```powershell
php artisan test
```

Test configuration uses an in-memory SQLite database (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`), so tests do not touch your MySQL data.

Existing tests: application smoke test (`/`), Laravel Breeze authentication, email verification, password reset/confirmation/update, registration, and profile tests. Module-specific tests (bookings, halls, invoices, etc.) are not yet present.

---

## Useful Commands

```powershell
php artisan --version          # Laravel version
php artisan migrate:status     # Migration status
php artisan migrate            # Run migrations
php artisan db:seed            # Seed roles + admin user
php artisan migrate:fresh      # Drop and rebuild (development only)
php artisan optimize:clear     # Clear caches
php artisan optimize           # Production optimisation
php artisan tinker             # Interactive shell
```

Tinker verification examples:

```php
DB::connection()->getDatabaseName();
Schema::hasTable('payments');
Schema::getColumnListing('payments');
App\Models\Payment::count();
```

Type `exit` to leave Tinker.

---

## Deployment

The application can be deployed to any server supporting PHP 8.2+, MySQL/MariaDB, Composer, Node.js/npm, and Apache or Nginx.

For production, Laravel must **not** be served from the project root. The document root must point to:

```text
/path/to/inf-005-banquet-booking/public
```

### Local deployment (development machine)

1. Start MySQL/MariaDB.
2. `php artisan serve`
3. Open `http://127.0.0.1:8000`

### Production deployment — general process

**Step 1 — Upload the project**

```bash
git clone <repository-url>
cd inf-005-banquet-booking
```

**Step 2 — Install PHP dependencies**

```bash
composer install --no-dev --optimize-autoloader
```

**Step 3 — Install/build frontend dependencies**

```bash
npm install
npm run build
```

**Step 4 — Configure `.env`**

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inf005_banquet_booking
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

```bash
php artisan key:generate
```

Do not use development database credentials in production.

### Production database

```sql
CREATE DATABASE inf005_banquet_booking;
```

Then configure the production credentials in `.env` and run:

```bash
php artisan migrate --force
```

`--force` allows migrations to run in production mode.

> **Never** run `php artisan migrate:fresh` against a production database unless you intentionally want to destroy it.

Seed the roles/admin only if appropriate for the environment, and immediately replace the seeded admin password:

```bash
php artisan db:seed
```

### Laravel production optimisation

```bash
php artisan optimize
```

To clear and rebuild caches:

```bash
php artisan optimize:clear
php artisan optimize
```

Make sure these directories are writable by the web server:

```text
storage/
bootstrap/cache/
```

### Deployment checklist

- [ ] PHP 8.2+ installed
- [ ] MySQL/MariaDB configured
- [ ] Production database created
- [ ] Production database user created
- [ ] `.env` configured
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` configured
- [ ] Composer dependencies installed (`--no-dev`)
- [ ] Frontend assets built (`npm run build`)
- [ ] Migrations executed (`php artisan migrate --force`)
- [ ] Seeded admin credentials changed/removed
- [ ] Storage permissions configured
- [ ] Web server points to `/public`
- [ ] HTTPS configured
- [ ] Login tested
- [ ] Customer creation tested
- [ ] Booking creation tested
- [ ] Event creation tested
- [ ] Payment creation tested
- [ ] Invoice functionality tested
- [ ] Expense functionality tested
- [ ] Reports tested
- [ ] Database backup configured

### Git and environment files

Never commit:

```text
.env
/vendor
/node_modules
/public/build
```

Do commit the source directories (`app/`, `database/`, `resources/`, `routes/`, `public/`, `config/`) plus `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, and `vite.config.js`.

### Recommended development workflow

```powershell
git status                                    # before major changes
C:\xampp\mysql\bin\mysqldump.exe -u root -p inf005_banquet_booking > inf005_backup.sql
# ... make the change ...
php artisan migrate:status
npm run dev                                   # for frontend changes
php artisan optimize:clear
git status
# ... commit ...
```

---

## Apache / Nginx

The web server must point to the `public` directory:

```text
inf-005-banquet-booking/public
```

and **not** to:

```text
inf-005-banquet-booking/
```

Example (Apache):

```apache
DocumentRoot /var/www/inf-005-banquet-booking/public
```

Example (Nginx):

```nginx
root /var/www/inf-005-banquet-booking/public;
```

This protects Laravel application files from being directly exposed.

---

## Troubleshooting

### `php` is not recognized

Use the XAMPP PHP executable:

```powershell
C:\xampp\php\php.exe artisan serve
```

or add `C:\xampp\php` to the Windows `PATH`.

### `mysqldump` is not recognized

Use the full path instead:

```powershell
C:\xampp\mysql\bin\mysqldump.exe
```

### Database connection error

Check:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inf005_banquet_booking
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```powershell
php artisan optimize:clear
```

### Table does not exist

```powershell
php artisan migrate:status
php artisan migrate
```

### `Table doesn't exist in engine`

If MariaDB reports:

```text
SQLSTATE[42S02]
Base table or view not found in engine
```

the database may contain inconsistent/corrupted table metadata.

Do **not** immediately run `migrate:fresh` if data must be preserved. First:

1. Back up all recoverable data.
2. Inspect the affected table.
3. Check migration status (`php artisan migrate:status`).
4. Repair/recreate only the affected table when appropriate.
5. Verify the application with Tinker (`Schema::hasTable(...)`, `Schema::getColumnListing(...)`).

### Styles/scripts missing after cloning

`public/build/` is not committed. Run:

```powershell
npm install
npm run build
```

or use `npm run dev` during development.

### Seeded admin login fails

Make sure the seeder has run:

```powershell
php artisan db:seed
```

Then log in with `admin@inf005.local` / `Admin@12345` (development only).

---

## Project Status

**Project:** INF-005 – Banquet Booking and Event Management System

**Application status:** Development / functional

**Database status:** Freshly recreated

**Historical database data:** Lost following the local database crash

**Database schema:** Reconstructed through Laravel migrations

**Repository contents:** Complete Laravel source code, migrations, seeders, tests, and a historical (pre-repair, payments-table-missing) SQL snapshot

**Important:** Back up the current database regularly from this point forward.

---

## Quick Start

For a fresh clone on a development machine:

```powershell
git clone <repository-url>
cd inf-005-banquet-booking

composer install
npm install

Copy-Item .env.example .env
php artisan key:generate
```

Edit `.env` to use MySQL (`DB_CONNECTION=mysql`, `DB_DATABASE=inf005_banquet_booking`, ...), then create the database:

```sql
CREATE DATABASE inf005_banquet_booking;
```

Build the database and seed it:

```powershell
php artisan migrate
php artisan db:seed
```

Build/serve the frontend and the application:

```powershell
npm run dev
```

In another terminal:

```powershell
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

Log in with the seeded development admin: `admin@inf005.local` / `Admin@12345`.

For production, run `npm run build` and configure the web server to serve the `public/` directory.

---

## License

This project is intended as an academic/development project unless a separate license is provided.
