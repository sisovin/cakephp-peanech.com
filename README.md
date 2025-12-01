# 🏠 Peanech Real Estate Platform

[![PHP Version](https://img.shields.io/badge/PHP-8.1+-blue.svg)](https://php.net)
[![CakePHP](https://img.shields.io/badge/CakePHP-5.x-orange.svg)](https://cakephp.org)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-blue.svg)](https://mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-38B2AC.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A modern, full-stack real estate platform built with CakePHP, PDO MySQL, and Tailwind CSS v4. Experience Cambodia's premier property marketplace with advanced search, agent management, and comprehensive admin tools.

![Peanech Real Estate Homepage](./templates/images/HomePage.png)

## ✨ Features

### 🏡 Frontend Website
- **Property Listings** - Advanced search and filtering system
- **Property Details** - Image galleries, virtual tours, and agent contact
- **User Dashboard** - Favorites, saved searches, and profile management
- **Responsive Design** - Mobile-first approach with Tailwind CSS v4
- **Real Estate News** - Market insights and property guides
- **Partner Network** - Featured agency logos and partnerships

### 👨‍💼 Admin Panel
- **Analytics Dashboard** - Real-time metrics and performance insights
- **User Management** - Complete CRUD operations with role-based access
- **Property Management** - Listing approval, editing, and moderation
- **Agent Management** - Agency profiles, licensing, and performance tracking
- **Content Management** - CMS for news, guides, and marketing content
- **Communication Tools** - Message center and inquiry management
- **Financial Dashboard** - Billing, payments, and revenue analytics
- **Media Library** - Centralized image and document management

### 🔧 Technical Features
- **REST API** - JWT-secured endpoints for mobile app integration
- **Payment Integration** - ABA PayWay support (Card, Cash, QR)
- **Media Management** - Image upload, optimization, and galleries
- **Authentication** - Secure login with role-based authorization
- **Database Migrations** - Version-controlled schema management
- **Seed Data** - Sample properties, users, and agents for development

## 🛠️ Technology Stack

| Component | Technology | Version |
|-----------|------------|---------|
| **Framework** | CakePHP | 5.x |
| **Database** | MySQL | 8.0+ |
| **Frontend** | HTML5, JavaScript | ES6+ |
| **Styling** | Tailwind CSS | v4 |
| **Authentication** | CakePHP AuthComponent | - |
| **API** | REST with JWT | - |
| **Payments** | ABA PayWay | - |

## 📊 Database Schema

```sql
-- Core Tables
users (id, username, email, password_hash, role, timestamps)
properties (id, title, description, price, location, type, bedrooms, bathrooms, area, agent_id, status, timestamps)
agents (id, user_id, agency_name, phone, license_number, timestamps)
images (id, property_id, filename, path, alt_text, timestamps)
favorites (id, user_id, property_id, timestamps)
messages (id, sender_id, receiver_id, subject, message, timestamps)
payments (id, user_id, property_id, amount, payment_method, transaction_id, status, timestamps)
```

## 🎨 Design System

### Color Palette
- **Primary**: `#2563eb` (Blue-600)
- **Primary Dark**: `#1d4ed8` (Blue-700)
- **Secondary**: `#059669` (Emerald-600)
- **Light**: `#f8fafc` (Slate-50)
- **Dark**: `#1e293b` (Slate-800)
- **Gray**: `#64748b` (Slate-500)
- **Border**: `#e2e8f0` (Slate-200)

### Typography
- **Primary Font**: Inter (Google Fonts)
- **Fallback**: System UI fonts

## 🚀 Quick Start

### Prerequisites
- PHP 8.1 or higher
- MySQL 8.0 or higher
- Composer
- Node.js & npm (for Tailwind CSS)
- Git

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/sisovin/cakephp-peanech.com.git
   cd cakephp-peanech.com
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Database Setup**
   ```bash
   # Create database
   mysql -u root -p -e "CREATE DATABASE peanech_real_estate;"

   # Configure database connection in config/app_local.php
   # Update host, username, password, and database name
   ```

5. **Run Migrations & Seeds**
   ```bash
   # Run database migrations
   php bin/cake.php migrations migrate

   # Seed sample data
   php bin/cake.php migrations seed --seed PropertiesSeed
   php bin/cake.php migrations seed --seed UsersSeed
   php bin/cake.php migrations seed --seed AgentsSeed
   ```

6. **Build Assets**
   ```bash
   # Compile Tailwind CSS
   npm run build

   # For development with watch mode
   npm run dev
   ```

7. **Start Development Server**
   ```bash
   # Using CakePHP built-in server
   php bin/cake.php server

   # Or configure Apache/Nginx to serve from public/ directory
   ```

8. **Access the Application**
   - Frontend: `http://localhost:8765/`
   - Admin Panel: `http://localhost:8765/admin`

## 📁 Project Structure

```
cakephp-peanech.com/
├── config/                 # Application configuration
│   ├── app.php            # Main app config
│   ├── app_local.php      # Local environment config
│   ├── bootstrap.php      # Bootstrap file
│   └── routes.php         # Route definitions
├── src/                   # Application source code
│   ├── Controller/        # MVC Controllers
│   ├── Model/            # Entities and Tables
│   ├── Service/          # Business logic services
│   ├── Utility/          # Helper utilities
│   └── View/             # View templates
├── templates/            # Twig templates
│   ├── layout/           # Base layouts
│   ├── element/          # Reusable elements
│   ├── Pages/            # Static pages
│   ├── Properties/       # Property templates
│   └── Admin/            # Admin panel templates
├── public/               # Web root directory
│   ├── index.php         # Entry point
│   └── assets/           # Compiled assets
├── assets/               # Source assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   └── images/           # Static images
├── database/             # Database files
│   ├── migrations/       # Schema migrations
│   └── seeds/            # Sample data
├── vendor/               # Composer dependencies
├── node_modules/         # Node.js dependencies
├── config/               # CakePHP config
├── logs/                 # Application logs
├── tmp/                  # Temporary files
├── tests/                # Test files
├── composer.json         # PHP dependencies
├── package.json          # Node.js dependencies
├── tailwind.config.js    # Tailwind configuration
└── README.md            # This file
```

## 🔐 Authentication & Security

- **Password Hashing**: Bcrypt with secure salt
- **Session Management**: Secure HTTP-only cookies
- **CSRF Protection**: Built-in CakePHP security
- **Input Validation**: Comprehensive server-side validation
- **SQL Injection Prevention**: PDO prepared statements
- **XSS Protection**: Context-aware output escaping

## 📱 API Endpoints

### Authentication
```
POST /api/auth/login
POST /api/auth/register
POST /api/auth/logout
```

### Properties
```
GET    /api/properties
GET    /api/properties/{id}
POST   /api/properties (Admin only)
PUT    /api/properties/{id} (Admin only)
DELETE /api/properties/{id} (Admin only)
```

### User Management
```
GET    /api/users/profile
PUT    /api/users/profile
GET    /api/users/favorites
POST   /api/users/favorites
DELETE /api/users/favorites/{id}
```

## 💳 Payment Integration

### ABA PayWay
- **Card Payments**: Visa, Mastercard support
- **Cash Payments**: ABA bank branches
- **QR Payments**: Mobile wallet integration
- **Transaction Logging**: Complete audit trail

## 🧪 Testing

```bash
# Run PHP tests
vendor/bin/phpunit

# Run with coverage
vendor/bin/phpunit --coverage-html coverage/

# Run specific test suite
vendor/bin/phpunit tests/TestCase/Controller/
```

## 🚀 Deployment

### Production Setup
1. **Web Server Configuration**
   ```apache
   # Apache .htaccess
   <IfModule mod_rewrite.c>
     RewriteEngine On
     RewriteRule ^(.*)$ public/index.php [QSA,L]
   </IfModule>
   ```

2. **Environment Variables**
   ```bash
   # Set production environment
   export APP_ENV=production
   export DEBUG=false
   ```

3. **Asset Optimization**
   ```bash
   # Build production assets
   npm run build
   ```

4. **Database Migration**
   ```bash
   php bin/cake.php migrations migrate
   ```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Write comprehensive tests for new features
- Update documentation for API changes
- Ensure responsive design for all new components
- Validate all user inputs
- Use meaningful commit messages

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- [CakePHP](https://cakephp.org/) - The rapid development PHP framework
- [Tailwind CSS](https://tailwindcss.com/) - A utility-first CSS framework
- [Font Awesome](https://fontawesome.com/) - The iconic SVG, font, and CSS toolkit
- [ABA PayWay](https://payway.com.kh/) - Cambodia's leading payment gateway

## 📞 Support

For support, email info@peanech.com or join our Discord community.

---

**Built with ❤️ in Cambodia for the Cambodian real estate market**
