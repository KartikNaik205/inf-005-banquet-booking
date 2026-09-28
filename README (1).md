# INF-005 — Banquet Booking and Event Management System

A Laravel-based web application for managing banquet halls, customers, bookings, events, payments, expenses, invoices, and business reports.

> **Database recovery note:** The original INF-005 database was lost after a database crash affecting the local MySQL/MariaDB environment. The application database was recreated as a fresh database. The database structure/migrations are retained in the project, but the records that existed in the previous database are **not recoverable from the current database**. The project should therefore be treated as a fresh installation from a data perspective.

---

## 1. Project Overview

INF-005 is a web-based Banquet Booking and Event Management System designed to centralize day-to-day banquet operations.

The system provides functionality for:

- User authentication
- Customer management
- Banquet hall management
- Booking management
- Event management
- Payment management
- Invoice management
- Expense management
- Financial summaries
- Business reports
- Dashboard statistics
- Recent bookings and payments
- Upcoming event tracking

The dashboard provides an overview of the current operational and financial state of the system.

---

## 2. Technology Stack

| Component | Technology |
|---|---|
| Backend | Laravel 12 |
| PHP | PHP 8.2+ |
| Database | MySQL / MariaDB |
| Frontend | Blade |
| Styling | Tailwind CSS |
| Authentication | Laravel Breeze |
| Build Tool | Vite |
| Dependency Manager | Composer |
| JavaScript Package Manager | npm |
| Local Server Environment | XAMPP |

### Current development environment

The project has been developed and tested with:

- Laravel Framework 12.x
- PHP 8.2.12
- Composer 2.x
- MariaDB 10.4.x
- XAMPP

Exact versions may differ on another machine, but the application should remain compatible with the supported Laravel/PHP requirements.

---

# 3. Requirements

Before installing the project, make sure the following are available:

- PHP 8.2 or newer
- Composer
- MySQL or MariaDB
- Node.js and npm
- Git (recommended)
- XAMPP or another PHP/MySQL development environment

For Windows/XAMPP, the important PHP executable is normally located at:

```text
C:\xampp\php\php.exe
```

and MySQL/MariaDB binaries are normally located at:

```text
C:\xampp\mysql\bin\
```

If `php` or `mysqldump` is not recognized in PowerShell, use the full executable path or add the relevant XAMPP directories to the Windows PATH.

---

# 4. Project Structure

The important Laravel directories are:

```text
inf005-banquet-booking/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── ...
│   ├── Models/
│   └── ...
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
│
├── routes/
│   └── web.php
│
├── public/
├── storage/
├── tests/
├── .env
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

Do not manually edit files inside `vendor/` or `node_modules/`.

---

# 5. Installation — Fresh Setup

Clone or copy the project:

```powershell
git clone <repository-url>
cd inf005-banquet-booking
```

If the project is already present locally, simply open PowerShell in the project directory.

Install PHP dependencies:

```powershell
composer install
```

Install frontend dependencies:

```powershell
npm install
```

---

# 6. Environment Configuration

Copy the example environment file:

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```powershell
php artisan key:generate
```

Open `.env` and configure the database.

Example:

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

If your MariaDB/MySQL installation uses a password for `root`, put that password in `DB_PASSWORD`.

Never commit the real `.env` file to Git.

---

# 7. Database Setup

Create a fresh database:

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

Update `.env` to point to the database.

---

# 8. Run Migrations

After creating the database:

```powershell
php artisan migrate
```

This creates the database tables defined by the project's migrations.

If this is a completely disposable development database and you want to rebuild it from the migration files:

```powershell
php artisan migrate:fresh
```

### Important

Do **not** run `migrate:fresh` against a database containing data that you need to preserve.

It drops all application tables before recreating them.

---

# 9. Database State After the Previous Crash

The original local database was affected by a MySQL/MariaDB crash in the development environment.

As a result:

- The previous INF-005 database records were lost.
- The old application data is no longer present in the current database.
- A fresh `inf005_banquet_booking` database was created.
- The Laravel migrations remain the source of truth for the database structure.
- The application can be rebuilt using the migration files.
- Current records should be considered newly created records.
- The previous customers, bookings, payments, invoices, expenses, and other database records should **not** be assumed to exist.

This is a **data-loss event**, not a loss of the application source code.

### What was preserved

The project source code and migration files remain available, including database migrations for the application's modules.

For example, the payments module contains:

```text
database/migrations/
├── 2026_08_11_102113_create_payments_table.php
└── 2026_08_12_084327_add_invoice_id_to_payments_table.php
```

The payments table was subsequently recreated successfully.

The current payments table contains fields including:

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

At the time of the database repair, the recreated payments table was verified using Laravel Tinker.

---

# 10. Database Backup Strategy

Because the previous database was lost, regular backups are strongly recommended.

For a Windows/XAMPP installation, create a backup using:

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root -p inf005_banquet_booking > inf005_backup.sql
```

If a broken table prevents a complete dump, a specific table can temporarily be excluded:

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root -p --ignore-table=inf005_banquet_booking.payments inf005_banquet_booking > inf005_backup.sql
```

Only use the second command when necessary. A normal full database backup is preferred.

### Recommended backup practice

Create backups:

- Before major database changes
- Before running `migrate:fresh`
- Before importing large datasets
- Before upgrading Laravel or PHP
- At the end of important development milestones
- Before deploying database changes to production

Keep backups outside the project directory and preferably in more than one location.

---

# 11. Running the Application Locally

Start the MySQL/MariaDB service through your configured local environment.

Then start Laravel:

```powershell
php artisan serve
```

The application will normally be available at:

```text
http://127.0.0.1:8000
```

You can also use:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

---

# 12. Running the Frontend

For development, run Vite:

```powershell
npm run dev
```

Keep the Vite process running while developing frontend assets.

For a production build:

```powershell
npm run build
```

---

# 13. Useful Laravel Commands

### Check Laravel version

```powershell
php artisan --version
```

### Check migration status

```powershell
php artisan migrate:status
```

### Clear application caches

```powershell
php artisan optimize:clear
```

### Run migrations

```powershell
php artisan migrate
```

### Rebuild the database

```powershell
php artisan migrate:fresh
```

### Open Laravel Tinker

```powershell
php artisan tinker
```

Example:

```php
App\Models\Payment::count();
```

Check whether a table exists:

```php
Schema::hasTable('payments');
```

Check its columns:

```php
Schema::getColumnListing('payments');
```

Exit Tinker:

```text
exit
```

---

# 14. Main Application Modules

## Authentication

Users can authenticate through the Laravel authentication system.

Authentication is provided through Laravel Breeze.

---

## Customers

The customer module manages banquet customers.

Typical customer information includes:

- Customer name
- Contact information
- Address/details
- Customer-related booking information

---

## Halls

The hall module manages banquet halls available for reservations.

A hall can be configured and associated with bookings/events.

---

## Bookings

Bookings represent banquet reservations.

The booking workflow connects customers, halls, events, and financial information.

The project uses booking codes such as:

```text
BOOK-000001
BOOK-000002
BOOK-000007
```

The booking system also supports multi-day events.

### Date logic

The booking date structure uses:

```text
Start Date
+
Number of Event Days
=
End Date
```

This allows the application to calculate the booking end date rather than requiring users to manually calculate it.

---

## Events

Events are associated with bookings and contain information such as:

- Event name
- Event date
- Start time
- End time
- Duration
- Status
- Booking reference
- Hall

The dashboard displays upcoming events separately from recent bookings.

---

## Payments

The payment module records transactions against bookings/customers.

Payment types include:

```text
advance
installment
final
refund
```

Payment methods include:

```text
cash
card
bank_transfer
upi
online
```

Payment statuses include:

```text
pending
completed
failed
refunded
```

Payments can also contain:

- Transaction reference
- Payment date
- Notes
- Invoice association

---

## Invoices

Invoices provide financial documentation associated with bookings/payments.

Payments can optionally reference an invoice.

---

## Expenses

Expenses track operational/business expenditure.

Expenses are used in the dashboard's financial calculations.

---

## Reports

The reports section provides business and financial analysis based on the application's current database records.

---

# 15. Dashboard

The dashboard provides an operational overview.

Current dashboard sections include:

### Statistics

- Bookings
- Events
- Revenue
- Pending payments

### Upcoming Events

Displays:

- Event name
- Booking code
- Hall
- Status
- Date
- Duration
- Time

### Recent Bookings

Displays:

- Booking code
- Status
- Customer
- Hall
- Booking dates
- Total amount

### Financial Overview

Displays:

- Completed Revenue
- Total Expenses
- Net Revenue
- Detailed Reports link

### Recent Payments

Displays:

- Payment code
- Status
- Customer
- Payment method
- Payment date
- Amount
- Transaction reference

### Quick Actions

Provides shortcuts for:

- Add Customer
- New Booking
- Add Hall
- View Reports

---

# 16. Indian Currency Formatting

The dashboard uses Indian-style number formatting.

For example:

```text
₹1,00,000.00
₹12,50,000.00
₹1,25,00,000.00
```

This is handled in the Blade dashboard using the `$formatInr` formatter.

---

# 17. Deployment

The application can be deployed to a server that supports:

- PHP 8.2+
- MySQL/MariaDB
- Composer
- Node.js/npm for building assets
- A web server such as Apache or Nginx

For production, Laravel should not be served from the project root.

The web server's document root should point to:

```text
/path/to/inf005-banquet-booking/public
```

---

# 18. Production Deployment — General Process

## Step 1 — Upload the project

Clone the repository on the production server:

```bash
git clone <repository-url>
cd inf005-banquet-booking
```

## Step 2 — Install PHP dependencies

```bash
composer install --no-dev --optimize-autoloader
```

## Step 3 — Install/build frontend dependencies

```bash
npm install
npm run build
```

## Step 4 — Configure `.env`

Create a production `.env` file.

Example:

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

Generate the application key if required:

```bash
php artisan key:generate
```

Do not use development database credentials in production.

---

# 19. Production Database

Create the production database and user.

Example:

```sql
CREATE DATABASE inf005_banquet_booking;
```

Then configure the production credentials in `.env`.

Run:

```bash
php artisan migrate --force
```

The `--force` flag allows migrations to run in production mode.

### Important

Do not use:

```bash
php artisan migrate:fresh
```

on a production database unless you intentionally want to destroy the database.

---

# 20. Laravel Production Optimization

After deployment:

```bash
php artisan optimize
```

You can also clear and rebuild caches with:

```bash
php artisan optimize:clear
php artisan optimize
```

Make sure the following directories are writable by the web server:

```text
storage/
bootstrap/cache/
```

---

# 21. Apache/Nginx Configuration

The server should point to:

```text
inf005-banquet-booking/public
```

not:

```text
inf005-banquet-booking/
```

For example:

```text
DocumentRoot /var/www/inf005-banquet-booking/public
```

This protects Laravel application files from being directly exposed.

---

# 22. Deployment Checklist

Before going live:

- [ ] PHP 8.2+ installed
- [ ] MySQL/MariaDB configured
- [ ] Production database created
- [ ] Production database user created
- [ ] `.env` configured
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` configured
- [ ] Composer dependencies installed
- [ ] Frontend assets built
- [ ] Migrations executed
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

---

# 23. Git and Environment Files

The following should generally not be committed:

```text
.env
/vendor
/node_modules
/storage/*.log
```

Make sure `.gitignore` is configured appropriately.

Commit:

```text
app/
database/
resources/
routes/
public/
config/
composer.json
composer.lock
package.json
package-lock.json
vite.config.js
```

and other required source files.

---

# 24. Recommended Development Workflow

Before making major changes:

```powershell
git status
```

Create a backup of the database:

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root -p inf005_banquet_booking > inf005_backup.sql
```

Make the code/database change.

Run:

```powershell
php artisan migrate:status
```

Then test the application.

For frontend changes:

```powershell
npm run dev
```

Before committing:

```powershell
php artisan optimize:clear
php artisan migrate:status
git status
```

Then commit the changes.

---

# 25. Important Database Safety Rules

Because the project has already experienced database loss, these rules are especially important.

### Never use `migrate:fresh` casually

This command deletes the existing application tables.

```powershell
php artisan migrate:fresh
```

Use it only when you intentionally want a completely rebuilt development database.

### Always back up before database changes

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root -p inf005_banquet_booking > inf005_backup.sql
```

### Keep database backups outside the project

For example:

```text
D:\Database Backups\INF-005\
```

### Do not rely on migrations as data backups

Migrations recreate the **database structure**.

They do not restore the old customers, bookings, payments, invoices, or expenses.

---

# 26. Current Data Situation

The current INF-005 database should be considered a **fresh database**.

The application structure is reconstructed from the Laravel migration files, but the previous production/development records were lost during the database crash.

Therefore:

```text
Previous Database
       │
       └── Lost database records
               │
               ├── Customers
               ├── Bookings
               ├── Events
               ├── Payments
               ├── Invoices
               ├── Expenses
               └── Other historical records

Current Database
       │
       └── Fresh database
               │
               └── Recreated through Laravel migrations
```

Any data currently visible in the application was entered after the database was recreated.

---

# 27. Troubleshooting

## `php` is not recognized

Use the XAMPP PHP executable:

```powershell
C:\xampp\php\php.exe artisan serve
```

or add:

```text
C:\xampp\php
```

to the Windows PATH.

---

## `mysqldump` is not recognized

Use:

```powershell
C:\xampp\mysql\bin\mysqldump.exe
```

instead of:

```powershell
mysqldump
```

---

## Database connection error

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

---

## Table does not exist

Check migration status:

```powershell
php artisan migrate:status
```

Then run:

```powershell
php artisan migrate
```

---

## `Table doesn't exist in engine`

If MariaDB reports an error such as:

```text
SQLSTATE[42S02]
Base table or view not found in engine
```

the database may contain inconsistent/corrupted table metadata.

Do not immediately run `migrate:fresh` if other data must be preserved.

First:

1. Back up all recoverable data.
2. Inspect the affected table.
3. Check migration status.
4. Repair/recreate only the affected table when appropriate.
5. Verify the application using Tinker.

---

# 28. Useful Verification Commands

Check the database:

```powershell
php artisan tinker
```

Then:

```php
DB::connection()->getDatabaseName();
```

Check a table:

```php
Schema::hasTable('payments');
```

Count records:

```php
App\Models\Payment::count();
```

Check columns:

```php
Schema::getColumnListing('payments');
```

Exit:

```php
exit
```

---

# 29. Backup and Recovery Recommendation

For future versions of INF-005, use a minimum three-level protection strategy:

### Level 1 — Git

Protects:

- Source code
- Controllers
- Models
- Views
- Routes
- Migrations
- Configuration templates

### Level 2 — Database backups

Protects:

- Customers
- Bookings
- Events
- Payments
- Invoices
- Expenses
- Other application records

### Level 3 — Off-machine/cloud backup

Store important database backups somewhere other than the same development machine.

A local backup cannot protect against every type of disk/system failure.

---

# 30. Project Status

**Project:** INF-005 — Banquet Booking and Event Management System

**Application status:** Development / functional

**Database status:** Freshly recreated

**Historical database data:** Lost following the local database crash

**Database schema:** Reconstructed through Laravel migrations

**Important:** The current database should be backed up regularly from this point forward.

---

# 31. Quick Start

For an already-configured development machine:

```powershell
cd "C:\path\to\inf005-banquet-booking"

composer install
npm install

php artisan key:generate

php artisan migrate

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

For production, build the frontend with:

```powershell
npm run build
```

and configure the web server to serve:

```text
public/
```

---

## License

This project is intended as an academic/development project unless a separate license is provided.
