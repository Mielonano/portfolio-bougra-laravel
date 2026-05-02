# Mohammed Bougra — Portfolio Setup Guide

A complete Laravel 11 portfolio with Skills & Certifications CRUD system.

---

## Requirements

| Tool     | Version  |
|----------|----------|
| PHP      | >= 8.2   |
| Composer | Latest   |
| MySQL    | 8+ or MariaDB |
| Node.js  | Optional (no build step — uses CDN) |

---

## Installation Steps

### 1. Create a fresh Laravel 11 project

```bash
composer create-project laravel/laravel portfolio-bougra
cd portfolio-bougra
```

### 2. Copy all these files into the project folder

Replace the auto-generated files with the ones from this folder.

### 3. Configure the .env file

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database:

```env
DB_DATABASE=portfolio_bougra
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create the MySQL database

```sql
CREATE DATABASE portfolio_bougra
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

### 5. Run migrations

```bash
php artisan migrate
```

This creates 4 tables:
- `users` — portfolio owner account
- `sessions` — login sessions
- `skills` — skills with level 1–5
- `certifications` — professional certifications

### 6. Seed demo data

```bash
php artisan db:seed
```

This creates:
- 1 admin account (Mohammed Bougra)
- 14 skills with realistic levels
- 6 professional certifications

### 7. Start the server

```bash
php artisan serve
```

Open: **http://localhost:8000**

---

## Quick Start (all in one)

```bash
composer create-project laravel/laravel portfolio-bougra
cd portfolio-bougra
# Copy all project files here
cp .env.example .env
php artisan key:generate
# Edit .env with DB credentials, then:
php artisan migrate --seed
php artisan serve
```

---

## Login Credentials

| Field    | Value                      |
|----------|----------------------------|
| Email    | webessaouira6@gmail.com    |
| Password | password                   |
| URL      | http://localhost:8000/login |

---

## Portfolio URLs

| Page            | URL                                    |
|-----------------|----------------------------------------|
| Home            | http://localhost:8000/                 |
| About           | http://localhost:8000/about            |
| Projects        | http://localhost:8000/projects         |
| Skills          | http://localhost:8000/skills           |
| Certifications  | http://localhost:8000/certifications   |
| Contact         | http://localhost:8000/contact          |
| **Admin Login** | http://localhost:8000/login            |
| **Dashboard**   | http://localhost:8000/dashboard        |

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php           # Login / Logout
│   │   ├── PortfolioController.php      # Public portfolio pages
│   │   ├── DashboardController.php      # Admin overview
│   │   ├── SkillController.php          # Skills CRUD
│   │   └── CertificationController.php  # Certifications CRUD
│   └── Requests/
│       ├── StoreSkillRequest.php        # Validates skills
│       └── StoreCertificationRequest.php # Validates certifications
│
├── Models/
│   ├── User.php                         # Has many Skills & Certifications
│   ├── Skill.php                        # Level 1–5, name normalized
│   └── Certification.php                # Year + optional URL
│
database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_skills_table.php
│   └── create_certifications_table.php
└── seeders/
    ├── UserSeeder.php                   # Creates owner account
    ├── SkillSeeder.php                  # 14 skills
    └── CertificationSeeder.php          # 6 certifications
│
resources/views/
├── layouts/
│   ├── portfolio.blade.php              # Public portfolio layout (dark)
│   └── dashboard.blade.php             # Admin dashboard layout
├── portfolio/
│   ├── home.blade.php                   # Hero, skills preview
│   ├── about.blade.php                  # Education + experience
│   ├── projects.blade.php              # 4 IT projects
│   ├── skills.blade.php                 # Progress bars
│   ├── certifications.blade.php        # Cert cards
│   └── contact.blade.php               # Contact info + form
├── dashboard/
│   ├── index.blade.php                  # Overview with stats
│   ├── skills/
│   │   ├── index.blade.php              # Table with search/filter
│   │   ├── create.blade.php             # Add skill form
│   │   └── edit.blade.php              # Edit + delete
│   └── certifications/
│       ├── index.blade.php              # Grid with search
│       ├── create.blade.php             # Add certification form
│       └── edit.blade.php              # Edit + delete
└── auth/
    └── login.blade.php                  # Admin login page
│
routes/
└── web.php                              # All routes
```

---

## API Routes (RESTful)

### Skills

| Method | URL                             | Description          |
|--------|---------------------------------|----------------------|
| GET    | /dashboard/skills               | List with search     |
| GET    | /dashboard/skills/create        | Create form          |
| POST   | /skills                         | Store new skill      |
| GET    | /dashboard/skills/{id}/edit     | Edit form            |
| PUT    | /skills/{id}                    | Update skill         |
| DELETE | /skills/{id}                    | Delete skill         |

### Certifications

| Method | URL                                     | Description          |
|--------|-----------------------------------------|----------------------|
| GET    | /dashboard/certifications               | List with search     |
| GET    | /dashboard/certifications/create        | Create form          |
| POST   | /certifications                         | Store new cert       |
| GET    | /dashboard/certifications/{id}/edit     | Edit form            |
| PUT    | /certifications/{id}                    | Update cert          |
| DELETE | /certifications/{id}                    | Delete cert          |

---

## Business Rules Enforced

### Skills
- Name required, 2–100 characters
- Names normalized to lowercase before saving (WordPress = wordpress)
- Duplicate names per user are rejected (DB unique constraint + validation)
- Level must be integer 1–5 (1=Beginner → 5=Expert)

### Certifications
- Title required, 3–200 characters
- Organization required, 2–150 characters
- Year must be between 1990 and current year
- `credential_url` is optional but must be a valid URL if provided

---

## Troubleshooting

**"Class not found" or autoload errors:**
```bash
composer dump-autoload
```

**Session table missing:**
```bash
php artisan session:table
php artisan migrate
```

**Clear all caches:**
```bash
php artisan optimize:clear
```

**Reset and re-seed:**
```bash
php artisan migrate:fresh --seed
```
