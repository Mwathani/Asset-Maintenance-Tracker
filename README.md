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
- [Available Commands](#available-commands)
- [Testing](#testing)
- [Development](#development)
- [Contributing](#contributing)
- [License](#license)

## 📖 Overview

This project digitizes the tracking and maintenance of school ICT assets with a responsive web interface. Built during an internship, it demonstrates full-stack Laravel development with Docker containerization support.

## ✨ Features

- **Asset Dashboard:** View all school devices and their current status at a glance
- **Device Registration:** Easily add new devices as they arrive from the ICT Authority
- **Maintenance Tracking:** Update device status (Functional/Damaged/Missing) to maintain an audit trail
- **Responsive Design:** Built with Tailwind CSS for seamless use on both laptops and tablets
- **Status Management:** Track device lifecycle and maintenance history
- **Search & Filter:** Find devices quickly with built-in search functionality
- **Docker Support:** Run anywhere with containerized setup

## 🛠 Tech Stack

| Component | Technology |
|-----------|-----------|
| **Framework** | Laravel 12 |
| **Frontend** | Blade Templates with Tailwind CSS |
| **Database** | SQLite (default) or MySQL 8.4+ |
| **PHP Version** | 8.2+ (8.3+ for Docker) |
| **Testing** | PHPUnit 11+ |
| **Code Quality** | Laravel Pint |
| **Containerization** | Docker & Docker Compose |
| **Build Tool** | Vite |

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

Using the provided Dockerfile for production-like setup.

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
  -p 8000:80 \
  -e DB_CONNECTION=sqlite \
  asset-tracker:latest
```

Access at: http://localhost:8000

**Note:** This Dockerfile uses Apache and is optimized for production deployments.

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
3. You'll see the asset dashboard

### Registering New Assets

1. Click "Register Device" or "Add New Asset" button
2. Fill in device details:
   - Device type (Tablet, Laptop, Projector)
   - Serial number
   - Date acquired
   - Current condition
3. Submit to add it to the tracking system

### Updating Asset Status

1. Navigate to asset details page
2. Update the device status:
   - ✅ Functional
   - ⚠️ Damaged
   - ❌ Missing
3. Save changes to maintain audit trail

## 📁 Project Structure

```
Asset-Maintenance-Tracker/
├── app/                          # Application code
│   ├── Http/
│   │   └── Controllers/          # Route controllers
│   ├── Models/                   # Eloquent models
│   └── ...
├── database/
│   ├── migrations/               # Database migrations
│   ├── seeders/                  # Data seeders
│   └── database.sqlite           # SQLite database file
├── resources/
│   ├── views/                    # Blade templates
│   ├── css/                      # Tailwind CSS styles
│   └── js/                       # Frontend scripts
├── routes/
│   ├── web.php                   # Web routes
│   └── api.php                   # API routes
├── config/                       # Configuration files
├── public/                       # Public assets (CSS, JS, images)
├── tests/                        # Unit & feature tests
├── Dockerfile                    # Production Docker image
├── compose.yaml                  # Docker Compose configuration
├── .env.example                  # Environment template
├── composer.json                 # PHP dependencies
├── package.json                  # Frontend dependencies
└── README.md                     # This file
```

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
php artisan test tests/Feature/AssetTest.php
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
php artisan make:migration create_assets_table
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
php artisan make:model Asset
```

### Creating Controllers

```bash
php artisan make:controller AssetController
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
*   **Static Analysis**: Regular scans of the filesystem (`trivy fs`) to detect dependency vulnerabilities in the PHP (Laravel) and Python (FastAPI) stacks.
*   **Container Auditing**: Automated image scanning (`trivy image`) to identify and mitigate OS-level CVEs (Common Vulnerabilities and Exposures).

### 2. Container Hardening & Efficiency
To optimize for resource-constrained environments (e.g., **4GB RAM** systems) and reduce the attack surface, the project migrated from standard Debian-based images to a hardened **Alpine Linux** distribution.

| Metric | Standard Image (Debian) | Hardened Image (Alpine) | Improvement |
| :--- | :--- | :--- | :--- |
| **Image Size** | 1.2 GB | **444 MB** | **~63% Reduction** |
| **Vulnerabilities** | 1,043 | **Minimal** | **~98% Hardened** |
| **Performance** | High Overhead | **Lightweight/Fast** | **Optimized for 4GB RAM** |

### 3. Secret Management & Compliance
*   **Zero-Exposure Policy**: All sensitive credentials (API keys, DB passwords, and M-Pesa credentials) are excluded from the codebase.
*   **Environment Injection**: Secure configuration is handled via **GitHub Secrets** and injected at runtime, preventing accidental leaks in public repositories.
*   **Institutional Alignment**: The security architecture is designed to meet the integrity standards required for **Ministry of Education** digital literacy projects.
## 🏗️ Monitoring & Observability Architecture

To ensure high availability for the **Asset Maintenance Tracker**, I implemented a containerized monitoring stack that follows **SRE (Site Reliability Engineering)** principles for observability and automated alerting.

![Monitoring Stack Architecture](watermarked_img_14534035129135152751.png)

### 🧩 Core Components
*   **Data Ingestion (Prometheus)**: Functions as the time-series database engine, configured to pull health metrics from the backend using PromQL queries such as `up == 0`.
*   **Orchestration (Docker Compose)**: The entire stack is containerized to ensure consistent environment behavior. I utilized custom `compose.yaml` configurations to optimize resource usage for 4GB RAM environments.
*   **Visualization & Alerting (Grafana)**:
    *   **Reduce Logic**: Converts raw time-series data into actionable status points.
    *   **Threshold Triggers**: Implements critical alerting logic (`IS BELOW 1`) to detect system downtime instantly.
    *   **Notification Pipeline**: Designed for real-time updates via Telegram or Email to ensure rapid incident response.

### 🛡️ Resilience & Scaling
This architecture was specifically designed to solve institutional gaps in system uptime monitoring within educational environments. By decoupling the monitoring logic from the application layer, the system provides a fail-safe "Heartbeat" that remains active even if the main application services encounter a deadlock.

## 🐳 Docker Details

### Dockerfile (Production Build)

- **Base Image:** PHP 8.3 with Apache
- **Extensions:** GD, PDO MySQL, Intl
- **Features:** Apache mod_rewrite enabled for Laravel routing
- **Size:** Optimized for production deployments

### Docker Compose (Development)

- **PHP Service:** Laravel Sail with 8.5 runtime
- **MySQL Service:** MySQL 8.4 with persistent volume
- **Networks:** Isolated sail network
- **Volumes:** Application files synced to container
- **Health Checks:** MySQL health monitoring

## 🔄 Key Dependencies

### Production Dependencies
- `laravel/framework` ^12.0 - Core framework
- `laravel/tinker` ^2.10.1 - Interactive shell

### Development Dependencies
- `laravel/breeze` ^2.3 - Authentication scaffolding
- `laravel/pail` ^1.2.2 - Log viewer
- `laravel/pint` ^1.29 - Code formatter
- `laravel/sail` ^1.41 - Docker support
- `phpunit/phpunit` ^11.5.3 - Testing framework

## 🤝 Contributing

Contributions are welcome! To contribute:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 📞 Support

For issues, questions, or suggestions, please open an issue on the [GitHub repository](https://github.com/Mwathani/Asset-Maintenance-Tracker).

## 🎓 About

Built during DLP Internship as a solution to digitize asset tracking for school ICT departments in Kenya.

---

**Last Updated:** May 12, 2026  
**Repository:** [Mwathani/Asset-Maintenance-Tracker](https://github.com/Mwathani/Asset-Maintenance-Tracker)  

[![Laravel CI-CD Pipeline](https://github.com/Mwathani/Asset-Maintenance-Tracker/actions/workflows/main.yml/badge.svg)](https://github.com/Mwathani/Asset-Maintenance-Tracker/actions/workflows/main.yml)
**Framework Version:** Laravel 12  
**PHP Version:** 8.2+
