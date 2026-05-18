![Security Scan](https://github.com/Mwathani/Asset-Maintenance-Tracker/actions/workflows/trivy-scan.yml/badge.svg)

# DLP Asset & Maintenance Tracker 🇰🇪

A Laravel-based solution built during my DLP Internship to digitize the tracking and maintenance of school ICT assets (tablets, laptops, and projectors).

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
  - [Option 1: Docker with Laravel Sail (Recommended)](#option-1-docker-with-laravel-sail-recommended)
  - [Option 2: Traditional Local Setup](#option-2-traditional-local-setup)
  - [Option 3: Docker with Custom Dockerfile](#option-3-docker-with-custom-dockerfile)
- [Configuration](#configuration)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Core Models & Relationships](#core-models--relationships)
- [Database Schema](#database-schema)
- [Routes & Controllers](#routes--controllers)
- [Available Commands](#available-commands)
- [Testing](#testing)
- [Development](#development)
- [Contributing](#contributing)
- [License](#license)

## 📖 Overview

This project digitizes the tracking and maintenance of school ICT assets with a responsive web interface. Built during an internship, it demonstrates full-stack Laravel development with Docker containerization, role-based access control, and real-time event broadcasting via WebSockets.

## ✨ Features

- **Asset Dashboard:** View all school devices and their current status at a glance
- **Device Registration:** Easily add new devices as they arrive from the ICT Authority
- **Maintenance Tracking:** Update device status (Functional/Damaged/Missing) to maintain an audit trail
- **Responsive Design:** Built with Tailwind CSS for seamless use on both laptops and tablets
- **Status Management:** Track device lifecycle and maintenance history with real-time updates
- **Search & Filter:** Find devices quickly with built-in search functionality
- **Role-Based Access Control:** Subcounty admins see all schools; regular users see only their assigned school devices
- **Multi-School Support:** Track assets across multiple schools in a subcounty
- **Real-Time Events:** WebSocket support via Laravel Reverb for instant counter refreshes
- **Docker Support:** Run anywhere with containerized setup and monitoring stack

## 🛠 Tech Stack

| Component | Technology |
|-----------|-----------|
| **Framework** | Laravel 12 |
| **Frontend** | Blade Templates with Tailwind CSS & Alpine.js |
| **Database** | SQLite (default) or MySQL 8.4+ |
| **PHP Version** | 8.2+ (8.3+ for Docker) |
| **Testing** | PHPUnit 11+ |
| **Code Quality** | Laravel Pint |
| **Containerization** | Docker & Docker Compose |
| **Build Tool** | Vite |
| **WebSockets** | Laravel Reverb |
| **Monitoring** | Prometheus & Grafana |
| **Security Scanning** | Trivy |

### Languages Used
- **Blade:** 59.6%
- **PHP:** 39.5%
- **Other:** 0.9%

## 📦 Requirements

### For Local Development
- **PHP:** 8.2 or higher
- **Composer:** Latest version
- **Node.js & npm:** 16+ (for frontend dependencies)
- **SQLite:** For database (built-in with PHP)
- **Git:** For cloning the repository

### For Docker Setup
- **Docker:** Latest version
- **Docker Compose:** Latest version
- **Git:** For cloning the repository

## 🚀 Installation

### Option 1: Docker with Laravel Sail (Recommended)

Laravel Sail provides an excellent local development environment using Docker containers.

#### Prerequisites
- Docker and Docker Compose installed
- Git installed

#### Step 1: Clone the Repository

```bash
git clone https://github.com/Mwathani/Asset-Maintenance-Tracker.git
cd Asset-Maintenance-Tracker
```

#### Step 2: Copy Environment File

```bash
cp .env.example .env
```

#### Step 3: Start Docker Containers

```bash
docker compose up -d
```

This will start:
- Laravel application (PHP 8.5 with Apache)
- MySQL 8.4 database
- Vite development server
- Prometheus monitoring
- Grafana analytics dashboard

#### Step 4: Install Dependencies

```bash
docker compose exec laravel.test composer install
docker compose exec laravel.test npm install
```

#### Step 5: Generate Application Key

```bash
docker compose exec laravel.test php artisan key:generate
```

#### Step 6: Run Database Migrations

```bash
docker compose exec laravel.test php artisan migrate
```

#### Step 7: Build Frontend Assets

```bash
docker compose exec laravel.test npm run build
```

For development with hot reload:

```bash
docker compose exec laravel.test npm run dev
```

#### Access the Application

- **Application URL:** http://localhost
- **MySQL Port:** 3306 (from host)
- **Vite Dev Server:** http://localhost:5173
- **Prometheus:** http://localhost:9090
- **Grafana:** http://localhost:3000 (default password: rooney_secure_pass)

#### Useful Sail Commands

```bash
# View logs
docker compose logs -f laravel.test

# Run artisan commands
docker compose exec laravel.test php artisan [command]

# Access application shell
docker compose exec laravel.test bash

# Stop containers
docker compose down

# Rebuild containers
docker compose build --no-cache
```

### Option 2: Traditional Local Setup

For development without Docker.

#### Step 1: Clone the Repository

```bash
git clone https://github.com/Mwathani/Asset-Maintenance-Tracker.git
cd Asset-Maintenance-Tracker
```

#### Step 2: Install PHP Dependencies

```bash
composer install
```

#### Step 3: Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

#### Step 4: Database Setup

Create SQLite database:

```bash
touch database/database.sqlite
php artisan migrate
```

Or use MySQL - update `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asset_tracker
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then run migrations:

```bash
php artisan migrate
```

#### Step 5: Install Frontend Dependencies

```bash
npm install
npm run build
```

For development with hot reload:

```bash
npm run dev
```

#### Step 6: Run the Application

In a new terminal:

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Option 3: Docker with Custom Dockerfile

Using the provided Dockerfile for production-like setup with Alpine Linux.

#### Step 1: Clone the Repository

```bash
git clone https://github.com/Mwathani/Asset-Maintenance-Tracker.git
cd Asset-Maintenance-Tracker
```

#### Step 2: Build Docker Image

```bash
docker build -t asset-tracker:latest .
```

#### Step 3: Run Container

```bash
docker run -d \
  --name asset-tracker \
  -p 8000:8000 \
  -e DB_CONNECTION=sqlite \
  asset-tracker:latest
```

Access at: http://localhost:8000

**Note:** This Dockerfile uses Alpine Linux (PHP 8.3) for lightweight, secure deployments optimized for 4GB RAM systems.

## ⚙️ Configuration

### Environment Variables

Edit `.env` file to configure:

```dotenv
APP_NAME=Asset-Maintenance-Tracker
APP_ENV=local              # local, testing, production
APP_DEBUG=true             # true for development, false for production
APP_URL=http://localhost

# Database (SQLite or MySQL)
DB_CONNECTION=sqlite       # sqlite or mysql
# For SQLite - no additional config needed
# For MySQL:
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asset_tracker
DB_USERNAME=root
DB_PASSWORD=your_password

# Session & Cache
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

# Broadcasting (WebSockets via Reverb)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=your_app_id
REVERB_APP_KEY=your_app_key

# Mail Configuration
MAIL_MAILER=log           # log, smtp, or other
MAIL_FROM_ADDRESS=hello@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Docker Environment Variables

For Docker Compose, create/update `.env`:

```dotenv
APP_PORT=80
VITE_PORT=5173
FORWARD_DB_PORT=3306
DB_DATABASE=asset_tracker
DB_USERNAME=sail
DB_PASSWORD=password
MYSQL_EXTRA_OPTIONS=--default-authentication-plugin=mysql_native_password
```

## 💡 Usage

### Dashboard Access

1. **Local Setup:** Navigate to `http://localhost:8000`
2. **Docker Setup:** Navigate to `http://localhost`
3. You'll see the landing page with a login/register option
4. After authentication, you'll access the asset dashboard

### Authentication & Role-Based Access

The system supports two types of users:

- **Subcounty Admin:** See all devices from all schools in the subcounty
- **Regular User:** See only devices assigned to their school

### Registering New Assets

1. Click "Register Device" or "Add New Asset" button
2. Fill in device details:
   - **Device Type:** Tablet, Laptop, or Projector
   - **Serial Number:** Unique identifier (e.g., GOK-2026-DLP-001)
   - **Assigned To:** Name/identifier of the assigned person
   - **School:** Select from dropdown of registered schools
   - **Condition:** Select Functional, Damaged, or Missing
3. Submit to add it to the tracking system

### Updating Asset Status

1. Navigate to asset details page
2. Update the device status:
   - ✅ Functional
   - ⚠️ Damaged
   - ❌ Missing
3. Save changes to maintain audit trail

### Quick Status Toggle

Use the toggle button on the dashboard to quickly switch device status between Functional and Faulty during field visits.

## 📁 Project Structure

```
Asset-Maintenance-Tracker/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DeviceController.php     # Core device management logic
│   │   │   └── ProfileController.php    # User profile management
│   │   ├── Middleware/                  # Custom HTTP middleware
│   │   └── Requests/                    # Form request validation
│   ├── Models/
│   │   ├── Device.php                   # Device model with relationships
│   │   ├── School.php                   # School model with relationships
│   │   └── User.php                     # User model (with role support)
│   ├── Events/
│   │   └── DeviceUpdated.php            # WebSocket event for real-time updates
│   ├── Providers/                       # Service providers for bootstrapping
│   └── View/                            # View components
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_03_06_131102_create_devices_table.php
│   │   ├── 2026_05_14_112154_create_schools_table.php
│   │   └── 2026_05_14_112603_create_schools_and_update_tables.php
│   ├── seeders/                         # Database seeders for testing data
│   ├── factories/                       # Model factories for testing
│   └── database.sqlite                  # SQLite database file
├── resources/
│   ├── views/
│   │   ├── auth/                        # Authentication views (login, register, etc.)
│   │   ├── layouts/                     # Master layout templates
│   │   ├── components/                  # Reusable Blade components
│   │   ├── profile/                     # User profile management views
│   │   ├── dashboard.blade.php          # Main device dashboard
│   │   ├── create.blade.php             # Device registration form
│   │   ├── edit.blade.php               # Device edit form
│   │   └── welcome.blade.php            # Landing page
│   ├── css/
│   │   └── app.css                      # Tailwind CSS styles
│   └── js/
│       └── app.js                       # Alpine.js and frontend logic
├── routes/
│   ├── web.php                          # Web application routes
│   ├── auth.php                         # Authentication routes (Breeze scaffolding)
│   ├── api.php                          # API routes (optional)
│   ├── channels.php                     # Broadcasting channels
│   └── console.php                      # Artisan commands
├── config/                              # Configuration files (database, app, queue, etc.)
├── public/                              # Public assets (CSS, JS, images)
├── tests/
│   ├── Feature/                         # Feature tests
│   ├── Unit/                            # Unit tests
│   └── TestCase.php                     # Base test class
├── .github/
│   └── workflows/
│       ├── main.yml                     # CI/CD pipeline for testing
│       └── trivy-scan.yml               # Security vulnerability scanning
├── bootstrap/                           # Application bootstrap files
├── storage/                             # Logs, cache, and session files
├── Dockerfile                           # Production Docker image (Alpine Linux)
├── compose.yaml                         # Docker Compose configuration
├── composer.json                        # PHP dependencies
├── package.json                         # Frontend dependencies
├── phpunit.xml                          # PHPUnit configuration
├── tailwind.config.js                   # Tailwind CSS configuration
├── vite.config.js                       # Vite bundler configuration
├── postcss.config.js                    # PostCSS configuration
├── prometheus.yml                       # Prometheus monitoring configuration
├── LARAVELNOTES.md                      # Detailed Laravel documentation
├── .env.example                         # Environment template
└── README.md                            # This file
```

## 🗄️ Core Models & Relationships

### Device Model (`app/Models/Device.php`)

Represents an ICT asset (tablet, laptop, projector).

**Attributes:**
- `id` - Primary key
- `serial_number` - Unique device identifier (e.g., GOK-2026-DLP-001)
- `type` - Device type (Tablet, Laptop, Projector)
- `assigned_to` - Person or department assigned the device
- `status` - Current status (functional, faulty, missing)
- `school_id` - Foreign key to School
- `created_at` / `updated_at` - Timestamps

**Key Features:**
- Global scope filters: Non-admin users see only their school's devices
- Relationship: `belongsTo(School)`

### School Model (`app/Models/School.php`)

Represents a school in the subcounty.

**Attributes:**
- `id` - Primary key
- `name` - School name
- `code` - School code (e.g., GOK123)
- `level` - School level (Primary, Secondary)
- `ward` - Administrative ward
- `created_at` / `updated_at` - Timestamps

**Relationships:**
- `hasMany(Device)` - School has many devices
- `hasMany(User)` - School has many staff users

### User Model (`app/Models/User.php`)

Represents an authenticated user (admin or staff).

**Attributes:**
- `id` - Primary key
- `name` - User full name
- `email` - Email address
- `password` - Hashed password
- `is_subcounty_admin` - Boolean flag for admin access (default: false)
- `school_id` - Foreign key to School (nullable for admins)
- `email_verified_at` - Email verification timestamp
- `created_at` / `updated_at` - Timestamps

**Features:**
- Role-based access control via `is_subcounty_admin` flag
- Relationship: `belongsTo(School)` - optional for admins

## 💾 Database Schema

### Devices Table

```sql
CREATE TABLE devices (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    serial_number VARCHAR(24) UNIQUE NOT NULL,
    type VARCHAR(50) NOT NULL,
    assigned_to VARCHAR(255) NOT NULL,
    status VARCHAR(50) DEFAULT 'functional',
    school_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id)
);
```

### Schools Table

```sql
CREATE TABLE schools (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(10) UNIQUE,
    level VARCHAR(50),
    ward VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Users Table

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    is_subcounty_admin BOOLEAN DEFAULT FALSE,
    school_id BIGINT UNSIGNED NULLABLE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id)
);
```

## 🛣️ Routes & Controllers

### Web Routes (`routes/web.php`)

**Public Routes:**
- `GET /` - Landing page (welcome view)
- `GET /health` - Docker health check endpoint

**Protected Routes (Authenticated):**
- `GET /dashboard` - Device listing with search (DeviceController@index)
- `GET /devices/create` - Device creation form (DeviceController@create)
- `POST /devices` - Store new device (DeviceController@store)
- `GET /devices/{device}/edit` - Edit device form (DeviceController@edit)
- `PATCH /devices/{device}` - Update device (DeviceController@update)
- `DELETE /devices/{device}` - Delete device (DeviceController@destroy)
- `PATCH /devices/{device}/toggle-status` - Quick status toggle (DeviceController@toggleStatus)
- `GET /profile` - User profile edit (ProfileController@edit)
- `PATCH /profile` - Update profile (ProfileController@update)
- `DELETE /profile` - Delete account (ProfileController@destroy)

### DeviceController Logic

**Key Methods:**

1. **index(Request $request)** - Displays devices with real-time search
   - Filters by serial number or device type
   - Eager loads school relationship to prevent N+1 queries
   - Respects role-based access control via global scope

2. **store(Request $request)** - Creates new device
   - Validates serial number (unique, regex pattern)
   - Broadcasts DeviceUpdated event for WebSocket updates
   - Redirects to dashboard with success message

3. **toggleStatus(Device $device)** - Quick status toggle
   - Switches between 'functional' and 'faulty'
   - Optimized for field visits

4. **update(Request $request, Device $device)** - Updates device attributes
   - Custom validation messages for better UX
   - Unique constraint ignores current record

5. **destroy(Device $device)** - Hard deletes device
   - Removes record completely from system

## 🎯 Available Commands

### Laravel Commands

| Command | Description |
|---------|------------|
| `php artisan serve` | Start development server (local setup) |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:refresh` | Reset and re-run migrations |
| `php artisan tinker` | Interactive shell for testing |
| `php artisan test` | Run PHPUnit tests |
| `php artisan about` | Display app configuration overview |
| `php artisan queue:listen` | Listen for queued jobs |

### Frontend Commands

| Command | Description |
|---------|------------|
| `npm run build` | Build production assets |
| `npm run dev` | Start Vite dev server with hot reload |

### Docker Commands

| Command | Description |
|---------|------------|
| `docker compose up -d` | Start containers in background |
| `docker compose down` | Stop and remove containers |
| `docker compose logs -f laravel.test` | View live logs |
| `docker compose exec laravel.test bash` | Access container shell |
| `docker compose exec laravel.test php artisan [cmd]` | Run artisan commands |

### Composer Scripts

| Command | Description |
|---------|------------|
| `composer run-script setup` | Complete setup (install + migrations) |
| `composer run-script dev` | Start all dev services (concurrent) |
| `composer run-script test` | Run tests |

## 🧪 Testing

### Run All Tests

```bash
php artisan test
```

### Run Specific Test

```bash
php artisan test tests/Feature/DeviceControllerTest.php
```

### Run with Coverage

```bash
php artisan test --coverage
```

### In Docker

```bash
docker compose exec laravel.test php artisan test
```

## 🛠 Development

### Code Quality

Format code using Laravel Pint:

```bash
./vendor/bin/pint
```

### Database Migrations

Create a new migration:

```bash
php artisan make:migration create_[table]_table
```

Run migrations:

```bash
php artisan migrate
```

Rollback last migration:

```bash
php artisan migrate:rollback
```

### Creating Models

```bash
php artisan make:model Device
```

### Creating Controllers

```bash
php artisan make:controller DeviceController
```

### Hot Reload Development

For local setup:

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

For Docker setup:

```bash
docker compose up -d
docker compose exec laravel.test npm run dev
```

## 📚 Laravel Notes

This project includes detailed Laravel documentation in `LARAVELNOTES.md` covering:

- Laravel Framework features and benefits
- Request lifecycle and architecture
- Configuration management
- Directory structure overview
- Service providers and routing
- Best practices for AI-assisted development

Review `LARAVELNOTES.md` for deeper understanding of the framework.

## 🛡️ DevSecOps & Infrastructure Optimization

This project implements a **Security-First** approach to ensure that sensitive institutional data and government asset records are protected through modern container hardening techniques.

### 1. Automated Vulnerability Scanning

I have integrated **Trivy** for continuous security auditing across the development lifecycle:

- **Static Analysis**: Regular scans of the filesystem (`trivy fs`) to detect dependency vulnerabilities in the PHP (Laravel) and Python (FastAPI) stacks.
- **Container Auditing**: Automated image scanning (`trivy image`) to identify and mitigate OS-level CVEs (Common Vulnerabilities and Exposures).

### 2. Container Hardening & Efficiency

To optimize for resource-constrained environments (e.g., **4GB RAM** systems) and reduce the attack surface, the project migrated from standard Debian-based images to a hardened **Alpine Linux** distribution.

| Metric | Standard Image (Debian) | Hardened Image (Alpine) | Improvement |
| :--- | :--- | :--- | :--- |
| **Image Size** | 1.2 GB | **444 MB** | **~63% Reduction** |
| **Vulnerabilities** | 1,043 | **Minimal** | **~98% Hardened** |
| **Performance** | High Overhead | **Lightweight/Fast** | **Optimized for 4GB RAM** |

### 3. Secret Management & Compliance

- **Zero-Exposure Policy**: All sensitive credentials (API keys, DB passwords, M-Pesa credentials) are excluded from the codebase.
- **Environment Injection**: Secure configuration is handled via **GitHub Secrets** and injected at runtime, preventing accidental leaks in public repositories.
- **Institutional Alignment**: The security architecture is designed to meet the integrity standards required for **Ministry of Education** digital literacy projects.

## 🏗️ Monitoring & Observability Architecture

To ensure high availability for the **Asset Maintenance Tracker**, I implemented a containerized monitoring stack that follows **SRE (Site Reliability Engineering)** principles for observability and alerting.

![Monitoring Stack Architecture](watermarked_img_14534035129135152751.png)

### 🧩 Core Components

- **Data Ingestion (Prometheus)**: Functions as the time-series database engine, configured to pull health metrics from the backend using PromQL queries such as `up == 0`.
- **Orchestration (Docker Compose)**: The entire stack is containerized to ensure consistent environment behavior. Custom `compose.yaml` configurations optimize resource usage for 4GB RAM systems.
- **Visualization & Alerting (Grafana)**:
  - **Reduce Logic**: Converts raw time-series data into actionable status points.
  - **Threshold Triggers**: Implements critical alerting logic (`IS BELOW 1`) to detect system downtime instantly.
  - **Notification Pipeline**: Designed for real-time updates via Telegram or Email to ensure rapid incident response.

### 🛡️ Resilience & Scaling

This architecture was specifically designed to solve institutional gaps in system uptime monitoring within educational environments. By decoupling the monitoring logic from the application layer, the system remains operational even during application maintenance.

## 🐳 Docker Details

### Dockerfile (Production Build)

- **Base Image:** PHP 8.3-Alpine (lightweight, secure)
- **Extensions:** GD, PDO MySQL, Intl, BCMath, OPcache
- **Features:** Optimized for production deployments with minimal footprint
- **Size:** ~444 MB (compared to 1.2 GB with standard images)
- **Security:** Alpine Linux reduces CVEs by ~98%

### Docker Compose (Development)

**Services:**
- **laravel.test**: PHP 8.5 with Apache from Laravel Sail
- **mysql**: MySQL 8.4 with persistent volumes
- **prometheus**: Metrics collection and time-series database
- **grafana**: Analytics and alerting dashboard

**Features:**
- Isolated sail network for inter-service communication
- Health checks for database connectivity
- Volume persistence for data across container restarts
- Port mappings for local development access

## 🔄 Key Dependencies

### Production Dependencies
- `laravel/framework` ^12.0 - Core framework
- `laravel/reverb` ^1.0 - WebSocket server for real-time updates
- `laravel/tinker` ^2.10.1 - Interactive shell

### Development Dependencies
- `laravel/breeze` ^2.3 - Authentication scaffolding
- `laravel/pail` ^1.2.2 - Log viewer
- `laravel/pint` ^1.29 - Code formatter
- `laravel/sail` ^1.41 - Docker development environment
- `phpunit/phpunit` ^11.5.3 - Testing framework
- `mockery/mockery` ^1.6 - Mocking library
- `nunomaduro/collision` ^8.6 - Error handling

### Frontend Dependencies
- `tailwindcss` ^3.1.0 - Utility-first CSS
- `alpinejs` ^3.4.2 - Lightweight JavaScript framework
- `vite` ^7.0.7 - Next-gen build tool
- `laravel-vite-plugin` ^2.0.0 - Vite integration for Laravel
- `laravel-echo` ^2.3.4 - WebSocket client
- `pusher-js` ^8.5.0 - Broadcasting library

## 🤝 Contributing

Contributions are welcome! To contribute:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please ensure your code passes all tests and adheres to Laravel Pint standards.

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 📞 Support

For issues, questions, or suggestions, please open an issue on the [GitHub repository](https://github.com/Mwathani/Asset-Maintenance-Tracker).

## 🎓 About

Built during DLP Internship as a solution to digitize asset tracking for school ICT departments in Kenya. This project demonstrates modern web development practices including security-first design, containerization, monitoring, and real-time data synchronization.

---

**Last Updated:** May 18, 2026  
**Repository:** [Mwathani/Asset-Maintenance-Tracker](https://github.com/Mwathani/Asset-Maintenance-Tracker)  

[![Laravel CI-CD Pipeline](https://github.com/Mwathani/Asset-Maintenance-Tracker/actions/workflows/main.yml/badge.svg)](https://github.com/Mwathani/Asset-Maintenance-Tracker/actions/workflows/main.yml)

**Framework Version:** Laravel 12  
**PHP Version:** 8.2+ (8.3+ for Docker)  
**Status:** Active Development
