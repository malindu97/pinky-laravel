# Pinky E-Commerce Platform

A comprehensive Laravel-based e-commerce platform with multi-vendor support, Stripe payment integration, and email notifications.

## Features

- 🛍️ **Multi-vendor Marketplace**: Businesses can register and sell products
- 💳 **Stripe Payment Integration**: Secure online payments with 3D Secure support
- 📧 **Email Notifications**: Automated order confirmations and admin notifications
- 📦 **Product Management**: Full CRUD with image uploads using Spatie Media Library
- 🛒 **Shopping Cart**: Session-based cart system
- 👥 **User Roles**: Admin, Business, and Customer roles
- 📊 **Reports & Analytics**: Sales, product, customer, and payment reports
- 🔍 **Product Search**: Keyword-based product search
- 📱 **Responsive Design**: Mobile-friendly Bootstrap-based UI

## Quick Start

### Prerequisites

- PHP 8.1+
- Composer
- MySQL 5.7+
- Web Server (Apache/Nginx) or Laravel Serve

### Installation

1. **Install dependencies:**
```bash
composer install
```

2. **Copy environment file:**
```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

3. **Generate application key:**
```bash
php artisan key:generate
```

4. **Configure database in `.env` file:**
```env
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Run migrations:**
```bash
php artisan migrate
```

6. **Create storage link:**
```bash
php artisan storage:link
```

7. **Create admin account:**
```bash
php artisan db:seed --class=SuperAdminSeeder
```

8. **Start development server:**
```bash
php artisan serve
```

Visit `http://localhost:8000` to see your application.

## 📖 Complete Setup Guide

For detailed setup instructions including:
- Stripe payment gateway configuration
- Mailtrap email testing setup
- Production deployment checklist
- Troubleshooting guide

See **[SETUP_GUIDE.md](SETUP_GUIDE.md)**

## User Roles

- **Admin**: Full platform management, product approval, order management, reports
- **Business**: Product management, order tracking, business reports
- **Customer**: Shopping, cart management, order placement, order history

## Default Admin Credentials

After running the seeder:
- **Email**: admin@pinky.com
- **Username**: superadmin
- **Password**: admin123

⚠️ **IMPORTANT**: Change the password immediately after first login!

## Technology Stack

- **Framework**: Laravel 10.x
- **Database**: MySQL
- **Payment**: Stripe
- **Media**: Spatie Media Library
- **Frontend**: Bootstrap 5, Font Awesome, SweetAlert2
- **Email**: SMTP (Mailtrap for testing)

## Project Structure

```
pinky-laravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Admin controllers
│   │   ├── Business/       # Business controllers
│   │   └── ...             # Public controllers
│   ├── Models/             # Eloquent models
│   ├── Mail/               # Email classes
│   └── Services/           # Business logic services
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   └── views/             # Blade templates
├── routes/
│   └── web.php            # Application routes
└── storage/               # Uploaded files and logs
```

## Configuration

### Required Environment Variables

```env
# Application
APP_URL=http://localhost:8000

# Database
DB_DATABASE=pinky_ecommerce
DB_USERNAME=root
DB_PASSWORD=

# Stripe (for payments)
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...

# Email (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_USERNAME=...
MAIL_PASSWORD=...
ADMIN_EMAIL=admin@pinky.com
```

## License

MIT License

## Support

For setup issues, see [SETUP_GUIDE.md](SETUP_GUIDE.md) or check `storage/logs/laravel.log` for errors.

