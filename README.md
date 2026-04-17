# Moon OMS - Order Management System

## Requirements
- PHP ^8.2
- Laravel ^12.0
- Composer
- Node.js & npm
- MySQL or compatible database
- XAMPP (for local development)

## Installation

### 1. Clone or Setup the Project

### 2. Install Dependencies
# Install PHP dependencies
composer install

# Install Node dependencies
npm install

### 3. Environment Configuration

# Generate application key
php artisan key:generate

Update your `.env` file with database credentials

### 4. Database Setup

# Run migrations
php artisan migrate

# Run tinker command for dummy customer
php artisan tinker

\App\Models\Customer::create(['name' => 'Ankur']);
\App\Models\Customer::create(['name' => 'Ved']);

### 5. Build Assets
# Development build
npm run dev

# Production build
npm run build

### 6. Serve the Application

# Start Laravel development server
php artisan serve

Access the application at `http://localhost:8000`

## Tech Stack

- **Framework**: Laravel 12
- **Frontend**: Bootstrap 5, Vite
- **Database**: MySQL
- **Authentication**: Laravel UI
- **Frontend Build**: Vite`

