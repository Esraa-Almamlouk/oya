# OYA

A web app for managing financial accounts and their transactions: create accounts, record money coming in and going out, track running balances, and export account statements as PDF.

Built with **Laravel 12**, Blade, Bootstrap 5 and Vite. The interface supports Arabic (right-to-left).

## Features

- **Dashboard** — totals for users, accounts and transactions, today's activity, total incoming vs. outgoing, and a 7-day cash-flow chart.
- **Accounts** — create, edit and delete accounts, each with a category (general, personal, cash, company, machine, savings, wallet) and a currency (USD, EUR, LYD).
- **Transactions** — record credits and debits with a date, description, reference and optional attachment. Every transaction stores the balance before and after, and the account row is locked while a transaction is written so concurrent entries can't corrupt the balance.
- **PDF statements** — download a statement for any account, rendered right-to-left with mPDF.
- **Users** — manage who can log in.
- **Authentication** — login-protected; guests only see the login page.

## Tech stack

| Layer | Tools |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Bootstrap 5, Vite, ApexCharts |
| PDF | mPDF |
| Database | SQLite by default (MySQL also works) |

## Getting started

Requirements: PHP 8.2+, Composer, Node.js 18+.

```bash
git clone https://github.com/Esraa-Almamlouk/oya.git
cd oya

composer install
npm install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite   # skip if you use MySQL and set DB_* in .env
php artisan migrate --seed

npm run dev          # in one terminal
php artisan serve    # in another
```

Open http://127.0.0.1:8000.

### Default login

The seeder creates an admin user:

- Email: `admin@oya.ly`
- Password: `Admin@12345`

Change this password after your first login, and never use the seeded credentials in production.

## Project structure

```
app/
  Enums/            Category and Currency enums
  Http/Controllers/ Auth, Account, Transaction and User controllers
  Models/           Account, Transaction, User
database/migrations accounts and transactions tables
resources/views/    Blade views (dashboard, accounts, transactions, users, PDF statement)
routes/web.php      All routes
```

## Running tests

```bash
php artisan test
```
