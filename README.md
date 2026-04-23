# Behavioral Center Patient Management System

A comprehensive web-based platform for managing behavioral health services, appointments, therapists, patients, and payments. Built with PHP, MySQL, and modern web technologies.

## 📋 Table of Contents

- [Features](#features)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Configuration](#configuration)
- [Project Structure](#project-structure)
- [User Roles](#user-roles)
- [Usage](#usage)
- [Payment Integration](#payment-integration)
- [Security](#security)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### Core Features
- **Multi-Role User System**
  - Administrators: Full system control and monitoring
  - Behavioral Centers: Manage therapists, services, and appointments
  - Therapists: View sessions, patient progress, and profiles
  - Guardians: Book appointments, track progress, manage payments
  - Patients: Progress tracking and session history

- **Appointment Management**
  - Booking and scheduling system
  - Appointment types: Consultation, Session, Follow-up
  - Dynamic pricing per appointment type
  - Rebook and edit appointments
  - Availability checking

- **Subscription System**
  - Multiple subscription plans
  - Automated billing and payment processing
  - Subscription management dashboard
  - Cancellation and renewal options

- **Patient Progress Tracking**
  - Track behavioral progress over time
  - Performance metrics and analytics
  - Progress reports for guardians and therapists
  - Historical data management

- **Behavioral Health Information**
  - ADHD information and resources
  - Autism Spectrum Disorder (ASD) information
  - Speech therapy resources
  - Educational content for users

- **Payment Processing**
  - PayMongo integration for online payments
  - Multiple payment methods (GCash, Card, PayMaya)
  - Payment history and receipts
  - Transaction tracking

- **Communication**
  - Therapist-Guardian messaging system
  - Real-time chat functionality
  - Message history and archives
  - Help desk support system

- **Administrative Features**
  - Center management dashboard
  - Guardian and therapist management
  - Subscription and billing oversight
  - System analytics and reporting
  - Document upload verification

## 🖥️ System Requirements

- **Server**
  - PHP 8.0 or higher
  - MySQL 5.7 or higher (or MariaDB 10.4+)
  - Apache/Nginx with mod_rewrite enabled
  - 100MB+ storage space

- **Client**
  - Modern web browser (Chrome, Firefox, Safari, Edge)
  - JavaScript enabled
  - Minimum 2GB RAM

- **Dependencies**
  - PHPMailer 6.9+ (for email functionality)
  - Composer (for dependency management)
  - Git (for version control)

## 📦 Installation

### Prerequisites

1. Install PHP 8.0+ and MySQL Server
2. Install Composer
3. Clone or download the repository

### Step-by-Step Installation

1. **Clone the Repository**
   ```bash
   git clone https://github.com/Earltzy/behavioral-center-system.git
   cd behavioral-center-system
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Create Environment Configuration**
   ```bash
   cp .env.example .env
   ```

4. **Configure .env file** (see Configuration section)

5. **Set Up Web Server**
   - Point your web root to the project directory
   - For Apache, ensure `.htaccess` is enabled and `mod_rewrite` is active
   - Set proper file permissions: `chmod 755 images/` for upload directories

6. **Import Database**
   ```bash
   mysql -u root -p brightfuturedb < brightfuturedb.sql
   ```

## 🗄️ Database Setup

### Creating the Database

1. **Using MySQL CLI:**
   ```bash
   mysql -u root -p
   CREATE DATABASE brightfuturedb;
   USE brightfuturedb;
   source brightfuturedb.sql;
   ```

2. **Using phpMyAdmin:**
   - Open phpMyAdmin in your browser
   - Create a new database named `brightfuturedb`
   - Import the `brightfuturedb.sql` file

### Database Tables

Key tables include:
- `user` - User accounts and authentication
- `center` - Behavioral center information
- `therapist` - Therapist profiles and details
- `appointment` - Appointment records
- `appointment_prices` - Dynamic pricing
- `payment` - Payment transactions
- `subscription` - Subscription plans and records
- `patient_progress` - Patient progress tracking
- `messages` - Chat messages
- `address` - Location information

## ⚙️ Configuration

### Environment Variables (.env)

Create a `.env` file in the project root with the following variables:

```env
# Database Configuration
DB_HOST=127.0.0.1
DB_USER=root
DB_PASS=
DB_NAME=brightfuturedb

# Payment Gateway (PayMongo)
PAYMONGO_SECRET_KEY=sk_test_your_secret_key_here
PAYMONGO_PUBLIC_KEY=pk_test_your_public_key_here

# Email Configuration
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USER=your_email@example.com
MAIL_PASS=your_email_password

# Application Settings
APP_URL=http://localhost/BRIGHTFUTURE
APP_NAME=Bright Future Behavioral Center
```

### Database Connection

Edit `connection/dbconnection.php` to match your database configuration:

```php
$db_server = "127.0.0.1";
$db_user = "root";
$db_pass = "";
$db_name = "brightfuturedb";
```

## 📁 Project Structure

```
behavioral-center-system/
├── components/           # Reusable UI components
│   ├── navbar.php
│   ├── sidebar.php
│   ├── header.php
│   ├── footer.php
│   └── ...
├── connection/           # Database connections
│   └── dbconnection.php
├── controller/           # Business logic and API endpoints
│   ├── login_controller.php
│   ├── payment_controller.php
│   ├── appointment_*.php
│   └── ...
├── pages/                # Frontend pages
│   ├── index.php
│   ├── login.php
│   ├── registration.php
│   ├── admin_dashboard.php
│   ├── center_dashboard.php
│   ├── therapist_session.php
│   ├── guardian_dashboard.php
│   └── ...
├── images/               # Image storage
│   ├── analyst-photos/
│   ├── center-logo/
│   ├── guardians-photos/
│   └── upload-files-verification/
├── css/                  # Stylesheets
│   └── styles.css
├── functions/            # Helper functions
│   ├── alert.js
│   └── email_check.php
├── phpmailer/            # Email library
├── vendor/               # Composer dependencies
├── .env                  # Environment variables
├── .gitignore            # Git ignore rules
├── composer.json         # Composer configuration
├── brightfuturedb.sql    # Database schema
└── README.md             # This file
```

## 👥 User Roles

### Administrator
- Full system access and control
- Manage centers, therapists, guardians
- Monitor subscriptions and payments
- View system analytics
- Access: `/pages/admin_dashboard.php`

### Behavioral Center Staff
- Manage center information and settings
- Add and manage therapists
- View center appointments
- Monitor center employees
- Access: `/pages/center_dashboard.php`

### Therapist
- View assigned sessions
- Track patient progress
- Update session notes
- Communicate with guardians
- View patient profiles
- Access: `/pages/therapist_session.php`

### Guardian
- Book appointments for children
- View appointment history
- Track child progress
- Make payments and manage subscriptions
- Communicate with therapists
- Access: `/pages/guardian_dashboard.php`

### Patient
- View progress tracking
- Session history
- Behavioral insights
- Access: `/pages/patient_progress.php`

## 📱 Usage

### For Guardians: Booking an Appointment

1. Log in to your guardian account
2. Navigate to "Book Appointment"
3. Select a behavioral center
4. Choose appointment type and therapist
5. Select date and time
6. Choose payment method (Cash or E-payment)
7. Confirm booking
8. For e-payment, you'll be redirected to PayMongo checkout

### For Therapists: Tracking Progress

1. Log in to your therapist account
2. View "My Sessions" dashboard
3. Select a session with a patient
4. Update progress notes
5. Record behavioral metrics
6. Save progress report

### For Centers: Managing Therapists

1. Log in to center account
2. Go to "Center Employees"
3. Add new therapist or edit existing
4. Set therapist specializations
5. Manage operating hours
6. Update pricing

### For Administrators: System Management

1. Log in to admin account
2. Access admin dashboard
3. View system analytics
4. Manage all centers and users
5. Monitor payment transactions
6. Handle subscription management

## 💳 Payment Integration

### PayMongo Setup

1. Sign up for a PayMongo account at [paymongo.com](https://paymongo.com)
2. Get your API keys from the dashboard
3. Add keys to `.env` file:
   ```env
   PAYMONGO_SECRET_KEY=sk_test_xxxxx
   PAYMONGO_PUBLIC_KEY=pk_test_xxxxx
   ```

### Payment Flow

1. Guardian selects e-payment option
2. System creates PayMongo checkout session
3. Guardian redirected to PayMongo checkout
4. Payment confirmation updates database
5. Receipt generated and sent via email
6. Appointment confirmed

### Supported Payment Methods

- GCash
- Credit/Debit Card
- PayMaya
- Bank Transfers

## 🔒 Security

### Best Practices Implemented

- **Environment Variables**: Sensitive credentials stored in `.env`
- **Password Hashing**: PHP password_hash() for secure storage
- **SQL Injection Prevention**: Prepared statements with parameterized queries
- **Session Management**: Secure session handling
- **File Upload Validation**: MIME type and size validation
- **HTTPS Ready**: SSL/TLS support for secure communications

### Recommendations

1. **Database Backups**: Regularly backup your database
2. **File Permissions**: Set proper permissions on sensitive directories
3. **HTTPS**: Always use HTTPS in production
4. **Input Validation**: Validate all user inputs server-side
5. **Rate Limiting**: Implement rate limiting on login and payment endpoints
6. **Keep Updated**: Regularly update PHP and dependencies

### Never commit to git:
- `.env` file with sensitive credentials
- Database passwords
- API keys
- Private files

## 🚀 Deployment

### Production Checklist

- [ ] Set up HTTPS with SSL certificate
- [ ] Update `.env` with production credentials
- [ ] Set `display_errors = Off` in php.ini
- [ ] Enable error logging
- [ ] Set up automated database backups
- [ ] Configure firewall rules
- [ ] Set up monitoring and alerts
- [ ] Test payment gateway in production
- [ ] Verify email sending
- [ ] Test all user roles and workflows

## 🆘 Troubleshooting

### Common Issues

**Database Connection Error**
- Verify MySQL server is running
- Check database credentials in `dbconnection.php`
- Ensure database `brightfuturedb` exists

**PayMongo API Errors**
- Verify API keys in `.env`
- Check internet connection
- Review PayMongo API documentation
- Check request payload formatting

**File Upload Issues**
- Verify `images/` directory permissions (755)
- Check file size limits in php.ini
- Validate file types being uploaded

**Email Not Sending**
- Verify PHPMailer installation via Composer
- Check email configuration in `.env`
- Verify SMTP server credentials
- Check server firewall settings

## 📞 Support

For issues, questions, or suggestions:
- Create an issue on GitHub
- Contact the development team
- Check existing documentation

## 📝 License

This project is proprietary software. All rights reserved.

## 👨‍💼 Contributors

- Project Owner: Earltzy
- Repository: [behavioral-center-system](https://github.com/Earltzy/behavioral-center-system)

## 📅 Version History

- **v1.0.0** (Current) - Initial public release
  - Complete appointment management system
  - Payment processing integration
  - Multi-role user system
  - Progress tracking features
  - Messaging system

---

**Last Updated:** April 2026

For the latest version and updates, visit the [GitHub repository](https://github.com/Earltzy/behavioral-center-system).
