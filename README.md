# ប្រព័ន្ធតាមដានចំណូល និងចំណាយ (Expense Tracking System)

**Mid-term MVP** – Laravel 13 + Bootstrap 5

## Project Overview

ប្រព័ន្ធតាមដានចំណូល និងចំណាយផ្ទាល់ខ្លួន ដែលអនុញ្ញាតឱ្យអ្នកប្រើប្រាស់គ្រប់គ្រងប្រតិបត្តិការហិរញ្ញវត្ថុ ប្រភេទ និងមើល Dashboard / របាយការណ៍។

## Features

- Authentication (Register / Login / Logout)
- Dashboard ជាមួយ Summary Cards, Charts និង Recent Transactions
- Category Management (CRUD) ជាមួយ Ownership & Validation
- Transaction Management (CRUD) ជាមួយ Search, Filter, Pagination
- Reports តាមខែ/ឆ្នាំ
- Responsive UI (Mobile / Tablet / Desktop)
- Feature Tests

## Technology Stack

| Component       | Technology          |
|-----------------|---------------------|
| Backend         | PHP 8.3, Laravel 13 |
| Database        | MySQL               |
| Frontend        | Blade, Bootstrap 5  |
| Icons           | Bootstrap Icons     |
| Charts          | Chart.js (CDN)      |
| Font            | Kantumruy Pro       |
| JS              | Vanilla JavaScript  |

## Requirements

- PHP ^8.3
- Composer
- MySQL 8+

## Installation

```bash
# 1. Enter project directory
cd expense-tracker

# 2. Install dependencies
composer install

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Configure Database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_tracker
DB_USERNAME=root
DB_PASSWORD=

# 5. Create database
mysql -u root -e "CREATE DATABASE expense_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Migrate & Seed
php artisan migrate --seed

# 7. Run the application
php artisan serve
```

បើក browser នៅ `http://127.0.0.1:8000`

## Demo Account

| Field    | Value             |
|----------|-------------------|
| Email    | demo@example.com  |
| Password | password          |

## Running Tests

```bash
php artisan test
```

## Project Structure

```
app/
  Http/
    Controllers/
      Auth/
      CategoryController.php
      DashboardController.php
      ReportController.php
      TransactionController.php
    Requests/
  Models/
    User.php
    Category.php
    Transaction.php
database/
  migrations/
  seeders/
  factories/
resources/views/
  layouts/
  auth/
  dashboard/
  categories/
  transactions/
  reports/
routes/web.php
tests/Feature/
```

## Security

- Authentication Middleware
- Ownership checks (IDOR protection)
- CSRF protection
- Form Request Validation
- Mass Assignment protection
- Password Hashing
- Eloquent ORM

## License

MIT – សម្រាប់គម្រោងសិក្សា
