# Marketing Management System (MMS)

A comprehensive web-based marketing management application built with Laravel, designed to help organizations efficiently manage products, campaigns, leads, and track marketing performance.

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql)

## 📋 Table of Contents

- [Features](#features)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Usage](#usage)
- [User Roles](#user-roles)
- [Screenshots](#screenshots)
- [Technology Stack](#technology-stack)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### Core Functionality
- **User Management** - Role-based access control (Admin & Marketing Staff)
- **Product Management** - Complete CRUD operations for products
- **Campaign Management** - Create, track, and manage marketing campaigns
- **Lead Management** - Capture and nurture leads from campaigns
- **Reporting & Analytics** - Comprehensive dashboards and performance reports

### Key Capabilities
- ✅ User authentication and authorization
- ✅ Product catalog with categories and pricing
- ✅ Campaign creation with budget tracking
- ✅ Lead scoring and assignment
- ✅ Performance metrics and KPIs
- ✅ Campaign-to-lead tracking
- ✅ Real-time dashboard statistics
- ✅ Search and filter functionality
- ✅ Responsive Bootstrap UI
- ✅ Role-based permissions

## 🔧 System Requirements

- **PHP:** 8.2 or higher
- **Composer:** 2.x
- **Database:** MySQL 8.0+ or MariaDB 10.3+
- **Web Server:** Apache or Nginx
- **Node.js:** 18.x or higher (for asset compilation)
- **NPM:** 9.x or higher


## 🚀 Usage

### Default Login Credentials

After seeding the database, use these credentials:

**Admin Account:**
- Email: `admin@marketing.com`
- Password: `password`

**Marketing Staff Account:**
- Email: `marketing@marketing.com`
- Password: `password`

### Getting Started

1. **Login** with your credentials
2. **Dashboard** - View overall statistics and recent activity
3. **Products** (Admin only) - Add products to your catalog
4. **Campaigns** - Create marketing campaigns
5. **Leads** - Add and manage leads from campaigns
6. **Reports** - Analyze performance and metrics

## 👥 User Roles

### Admin
- Full system access
- Manage users
- Manage products
- Manage all campaigns
- View all leads
- Access all reports
- User management

### Marketing Staff
- Manage own campaigns
- Manage leads from their campaigns
- View assigned leads
- Access performance reports
- Limited to own data

## 📊 Screenshots

### Dashboard
The main dashboard provides an overview of key metrics:
- Total campaigns and active campaigns
- Lead statistics and conversion rates
- Recent activity feed
- Campaign performance tables

### Campaign Management
- Create and edit campaigns
- Set budgets and target audiences
- Track campaign status
- View associated leads

### Lead Management
- Add leads to campaigns
- Assign leads to team members
- Track lead status and scores
- Add notes and follow-ups

### Reports & Analytics
- Campaign performance reports
- Lead conversion analytics
- ROI calculations
- Performance trends

## 🛠️ Technology Stack

### Backend
- **Framework:** Laravel 11.x
- **Language:** PHP 8.2+
- **Database:** MySQL 8.0
- **Authentication:** Laravel Sanctum

### Frontend
- **Templating:** Blade
- **CSS Framework:** Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **JavaScript:** Vanilla JS

### Development Tools
- **Dependency Manager:** Composer
- **Asset Bundler:** Vite
- **Version Control:** Git

## 📁 Project Structure

```
marketing-management/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Application controllers
│   │   └── Middleware/       # Custom middleware
│   └── Models/               # Eloquent models
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/             # Database seeders
├── resources/
│   └── views/               # Blade templates
├── routes/
│   └── web.php              # Web routes
└── public/                  # Public assets
```

## 🔐 Security Features

- Password hashing using bcrypt
- CSRF protection on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection in Blade templates
- Role-based authorization
- Active session management

## 📝 API Endpoints (Future)

API endpoints can be added for:
- Campaign data export
- Lead import/export
- Performance metrics API
- Third-party integrations

## 🧪 Testing

Run the test suite (when available):

```bash
php artisan test
```

## 🚧 Troubleshooting

### Common Issues

**Issue:** Migration errors
```bash
# Solution: Fresh migration
php artisan migrate:fresh --seed
```

**Issue:** Permission denied errors
```bash
# Solution: Set proper permissions
chmod -R 775 storage bootstrap/cache
```

**Issue:** 500 Internal Server Error
```bash
# Solution: Check logs
tail -f storage/logs/laravel.log
```

## 📈 Future Enhancements

- [ ] Email campaign integration
- [ ] Advanced analytics dashboards
- [ ] Export reports to PDF/Excel
- [ ] API for third-party integrations
- [ ] Multi-language support
- [ ] Advanced lead scoring algorithms
- [ ] Campaign templates
- [ ] Automated lead nurturing

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

