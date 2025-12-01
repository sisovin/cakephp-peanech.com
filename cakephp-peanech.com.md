
# Peanech Real Estate Project Document (CakePHP + PDO MySQL + Tailwind CSS v4)

## Project Overview
**Project Name:** Peanech Real Estate (Cambodia PEANECH Estate)  
**Description:** A full-stack real estate platform built with CakePHP, PDO MySQL, and Tailwind CSS v4. The system provides a modern public-facing website, a robust admin panel, and optional integrations for payments and mobile APIs. It enables property browsing, listing management, agent/agency workflows, and administrative oversight with analytics and reporting.

**Key Features:**
- Modern frontend website with responsive UI/UX
- Admin panel with comprehensive management tools
- Database migrations and seed data
- Media library for property images
- Authentication and role-based authorization
- Tailwind CSS v4 styling for consistency and accessibility
- Optional ABA PayWay integration
- REST API for mobile app support

---

## Technology Stack
- **Framework:** CakePHP (latest stable version)
- **Database:** MySQL with PDO connections
- **Frontend:** HTML5, JavaScript (ES6+), Tailwind CSS v4
- **Version Control:** Git + GitHub repository
- **Optional Integrations:** ABA PayWay (Card, Cash, QR), REST API with JWT

---

## Project Structure
CakePHP enforces a convention-over-configuration structure. The project is organized into MVC layers with modular separation for frontend, admin, and API.

### Directory Layout
```
cakephp-peanech.com/
├── config/                 # Configuration files (database, app, auth, mail)
├── src/                    # Application source code
│   ├── Controller/         # Controllers (Frontend, Admin, API)
│   ├── Model/              # Entities and Tables
│   ├── Service/            # Business logic (Auth, Media, Payments)
│   ├── Utility/            # Helpers (Email, Pagination, ImageUpload)
│   └── View/               # Templates (Frontend + Admin)
├── templates/              # Shared view templates
├── public/                 # Public entry point (index.php, assets)
├── assets/                 # Static assets (CSS, JS, images)
├── database/               # Migrations and seeds
├── vendor/                 # Composer dependencies
├── package.json            # Tailwind build setup
├── tailwind.config.js      # Tailwind v4 configuration
├── README.md
└── PROJECT-DOCUMENT.md     # This document
```

---

## Features by Module

### Frontend Website
- Property listings with advanced search and filters
- Property details with image galleries and agent contact
- User dashboard (favorites, profile management)
- Responsive design with Tailwind v4
- Contact and About pages
- Real estate news and guides
- Partner agency logos

### Admin Panel
- Dashboard with analytics and metrics
- User management (CRUD, roles)
- Property listings management
- Agent and agency management
- Content management system (CMS)
- Communication tools (messages, inquiries)
- Finance and billing management
- Reports and analytics
- Settings configuration
- Media library for image management

### REST API (Optional)
- Endpoints for properties, users, favorites
- JWT authentication
- Mobile-ready integration

---

## Database Design
Tables are managed via CakePHP migrations with PDO for secure queries.

1. **users**  
   - id (PK), username, email, password_hash, role, created_at, updated_at  

2. **properties**  
   - id (PK), title, description, price, location, type, bedrooms, bathrooms, area, agent_id (FK), status, created_at, updated_at  

3. **agents**  
   - id (PK), user_id (FK), agency_name, phone, license_number, created_at  

4. **images**  
   - id (PK), property_id (FK), filename, path, alt_text, created_at  

5. **favorites**  
   - id (PK), user_id (FK), property_id (FK), created_at  

6. **messages**  
   - id (PK), sender_id (FK), receiver_id (FK), subject, message, created_at  

7. **payments** (optional)  
   - id (PK), user_id (FK), property_id (FK), amount, payment_method, transaction_id, status, created_at  

---

## Authentication & Authorization
- **Login system:** Email/password with CakePHP AuthComponent
- **Roles:** User, Agent, Admin
- **Password security:** Bcrypt hashing
- **Authorization:** Role-based access filters
- **Session management:** Secure cookies and CakePHP session handling

---

## UI/UX Design with Tailwind v4
**Color Scheme:**
- Primary: #2563eb  
- Primary Dark: #1d4ed8  
- Secondary: #059669  
- Light: #f8fafc  
- Dark: #1e293b  
- Gray: #64748b  
- Border: #e2e8f0  

**Designed Pages:**
- Home Page: Hero search, featured properties, hot developments, location filters, CTA, news, partners  
- User Dashboard: Widgets, tabs, performance metrics, featured properties  
- Admin Dashboard: Analytics widgets, quick actions, system status  
- Property Details: Gallery, info, agent contact, similar properties  
- Search Results: Filter sidebar, property grid, pagination, sort options  

---

## Optional Integrations
- **ABA PayWay:** Card, cash, QR payments with transaction logging  
- **REST API:** JWT-secured endpoints for mobile apps  

---

## Deployment & Setup
1. **Environment:** PHP 8.x, MySQL, Composer, Node.js (Tailwind v4)  
2. **Installation:**  
   - Clone repo  
   - Run `composer install`  
   - Run `npm install` for Tailwind  
   - Configure `.env` for database and app settings  
   - Run migrations and seeds  
   - Compile Tailwind CSS  
   - Configure Apache/Nginx with `public/` as web root  
3. **Version Control:** GitHub repository with optional CI/CD pipeline  

---

## Development Guidelines
- Follow PSR-12 coding standards  
- Use PDO with prepared statements  
- Validate all inputs  
- Implement error handling and logging  
- Maintain responsive design principles  
- Optimize images and assets  
- Enable caching for performance  

---

## Conclusion
This document provides a complete specification for the Peanech Real Estate project using CakePHP, PDO MySQL, and Tailwind CSS v4. The modular MVC architecture ensures scalability, maintainability, and onboarding clarity. Teams can proceed with development focusing on clean code, security, accessibility, and user experience.

---