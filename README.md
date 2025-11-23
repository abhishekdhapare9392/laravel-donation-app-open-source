# Donation Management System

A comprehensive web application for managing donations, organizations, and volunteers. Built with Laravel 12 and Livewire 3, this platform provides a seamless experience for tracking donations, managing multiple organizations, and generating digital receipts.

![Laravel](https://img.shields.io/badge/Laravel-12.39.0-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.3.28-blue.svg)
![Livewire](https://img.shields.io/badge/Livewire-3.7.0-orange.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

## 📋 Table of Contents

- [About](#about)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Testing](#testing)
- [Contributing](#contributing)
- [License](#license)

## 🎯 About

The Donation Management System is a full-featured platform designed to streamline the donation collection and management process. It supports multiple organizations, volunteer management, real-time tracking, and comprehensive reporting capabilities.

![Landing Page](screenshots/landing.png)

### Key Capabilities

- **Multi-Organization Support**: Manage multiple charitable organizations from a single platform
- **Volunteer Management**: Assign volunteers to organizations and track their collection activities
- **Donation Collection**: Easy-to-use wizard for recording donations with multiple payment modes
- **Digital Receipts**: Generate professional receipts with unique numbers and organization branding
- **Advanced Reporting**: Comprehensive reports with filtering and export capabilities
- **Role-Based Access**: Separate dashboards for administrators and volunteers

## ✨ Features

### Admin Features

- **Dashboard Overview**: Real-time statistics including total collections, active volunteers, and pending approvals
- **Organization Management**: Create and manage organizations with complete details (PAN, 80G registration, payment info)
- **Volunteer Management**: Approve volunteer registrations, assign to organizations, and track activities
- **Advanced Reports**: Generate detailed reports with date filters, volunteer-wise analysis, and CSV export
- **Receipt Management**: View and manage all generated receipts

![Admin Dashboard](screenshots/admin_dashboard.png)

### Volunteer Features

- **Donation Collection Wizard**: Step-by-step process for collecting donations
- **Multiple Payment Modes**: Support for Cash, UPI, Cheque, and Bank Transfer
- **Donation History**: View personal collection history with search and filtering
- **Receipt Generation**: Instant digital receipt generation with unique receipt numbers
- **Organization Assignment**: Work with assigned organizations

![Donation Wizard](screenshots/donation_wizard.png)

### General Features

- **Modern UI**: Beautiful, responsive design with dark mode support
- **Real-time Updates**: Livewire-powered real-time interface updates
- **Secure Authentication**: Role-based access control with secure password hashing

![Login Page](screenshots/login.png)
- **Session Management**: Secure session handling with remember me functionality
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices

## 🛠 Technology Stack

### Backend

- **Laravel 12.39.0** - PHP web framework
- **PHP 8.3.28** - Programming language
- **MySQL** - Database management system
- **Livewire 3.7.0** - Full-stack framework for Laravel
- **Livewire Volt 1.10.0** - Functional API for Livewire
- **Laravel Breeze 2.3.8** - Authentication scaffolding
- **DomPDF** - PDF generation for receipts

### Frontend

- **Tailwind CSS 3.4.18** - Utility-first CSS framework
- **Vite 7.0.7** - Next-generation frontend tooling
- **Alpine.js** - Lightweight JavaScript framework (included with Livewire)
- **Axios** - HTTP client

### Development Tools

- **Laravel Pint** - Code style fixer
- **PHPUnit 11.5.44** - Testing framework
- **Laravel Sail** - Docker development environment
- **Laravel Boost** - Development tools

## 📦 Requirements

Before you begin, ensure you have the following installed:

- **PHP** >= 8.2 (8.3.28 recommended)
- **Composer** >= 2.0
- **Node.js** >= 18.x and npm
- **MySQL** >= 8.0 or **PostgreSQL** >= 13
- **Git**

### PHP Extensions

- BCMath
- Ctype
- cURL
- DOM
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PCRE
- PDO
- Tokenizer
- XML

## 🚀 Installation

### Step 1: Clone the Repository

```bash
git clone https://github.com/yourusername/donation-app.git
cd donation-app
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node Dependencies

```bash
npm install
```

### Step 4: Environment Configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### Step 5: Configure Database

Edit the `.env` file and set your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donation_app
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 6: Run Migrations

Create the database tables:

```bash
php artisan migrate
```

### Step 7: Build Frontend Assets

Build the frontend assets for production:

```bash
npm run build
```

Or for development with hot reload:

```bash
npm run dev
```

### Step 8: Create Storage Link

Create a symbolic link for file storage:

```bash
php artisan storage:link
```

### Step 9: Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Quick Setup (Alternative)

You can use the provided setup script:

```bash
composer run setup
```

This will automatically:
- Install Composer dependencies
- Copy `.env.example` to `.env` if it doesn't exist
- Generate application key
- Run migrations
- Install npm dependencies
- Build frontend assets

## ⚙️ Configuration

### Application Settings

Edit `.env` file to configure:

```env
APP_NAME="Donation Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### Database Configuration

Ensure your database credentials are correct in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donation_app
DB_USERNAME=root
DB_PASSWORD=
```

### Mail Configuration

Configure mail settings for email notifications (if needed):

```env
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### File Storage

The application stores organization logos and QR codes in `storage/app/public`. Ensure the storage link is created:

```bash
php artisan storage:link
```

## 📖 Usage

### Creating an Admin Account

1. Register a new account through the registration page
2. In the database, update the user's role to `admin`:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

Or use Tinker:

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'your-email@example.com')->first();
$user->role = 'admin';
$user->save();
```

### Admin Workflow

1. **Login** as admin
2. **Create Organizations**: Go to Organizations page and add organization details
3. **Manage Volunteers**: Approve volunteer registrations and assign them to organizations
4. **View Reports**: Generate and export donation reports
5. **Monitor Dashboard**: View real-time statistics and metrics

### Volunteer Workflow

1. **Register** as a volunteer (requires admin approval)
2. **Login** after approval
3. **Collect Donations**: Use the donation wizard to record donations
4. **Generate Receipts**: Receipts are automatically generated after donation collection
5. **View History**: Check personal donation collection history

### Payment Modes

The system supports four payment modes:

- **Cash**: Direct cash payments
- **UPI**: Unified Payments Interface
- **Cheque**: Cheque payments with cheque number
- **Bank Transfer**: Bank transfers with transaction details

## 📁 Project Structure

```
donation-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Application controllers
│   │   └── Middleware/         # Custom middleware
│   ├── Livewire/
│   │   ├── Admin/              # Admin Livewire components
│   │   ├── Volunteer/          # Volunteer Livewire components
│   │   └── Forms/              # Form objects
│   └── Models/                 # Eloquent models
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/               # Database seeders
├── resources/
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript files
│   └── views/                 # Blade templates
│       ├── components/        # Reusable components
│       ├── layouts/           # Layout templates
│       └── livewire/          # Livewire views
├── routes/
│   ├── web.php               # Web routes
│   └── auth.php              # Authentication routes
└── tests/                    # PHPUnit tests
```

### Key Models

- **User**: Represents administrators and volunteers
- **Organization**: Represents charitable organizations
- **Donation**: Represents individual donation records

### Key Components

- **Admin Dashboard**: Overview of system statistics
- **Organization Manager**: CRUD operations for organizations
- **Volunteer Manager**: Volunteer approval and assignment
- **Reports**: Advanced reporting with filters
- **Donation Wizard**: Step-by-step donation collection
- **Donation History**: Volunteer's collection history

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

Run specific test files:

```bash
php artisan test tests/Feature/Auth/AuthenticationTest.php
```

Run tests with coverage:

```bash
php artisan test --coverage
```

## 🎨 Development

### Code Style

The project uses Laravel Pint for code style. Format code:

```bash
vendor/bin/pint
```

Format only changed files:

```bash
vendor/bin/pint --dirty
```

### Development Server

Start the development server with hot reload:

```bash
composer run dev
```

This command runs:
- Laravel development server
- Queue worker
- Log viewer (Pail)
- Vite dev server

### Database Migrations

Create a new migration:

```bash
php artisan make:migration create_table_name
```

Run migrations:

```bash
php artisan migrate
```

Rollback last migration:

```bash
php artisan migrate:rollback
```

## 🔒 Security

- Passwords are hashed using bcrypt
- CSRF protection enabled on all forms
- SQL injection protection via Eloquent ORM
- XSS protection via Blade templating
- Role-based access control
- Session security with secure cookies

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📞 Support

For support, email support@example.com or create an issue in the repository.

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework
- [Livewire](https://livewire.laravel.com) - Full-stack framework
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [DomPDF](https://github.com/dompdf/dompdf) - PDF generation library
- [Codecasm Open Source Donation Manager](https://github.com/codecasm/opensource-donation-manager) - Inspiration for this project

---

**Made with ❤️ using Laravel and Livewire**
