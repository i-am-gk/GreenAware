# GreenAware — A Community Environmental Engagement Platform

> **Connecting citizens and sustainability administrators in one unified, gamified platform for local eco-action, environmental issue reporting, and measurable community impact.**

![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL / MariaDB](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-InnoDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![amCharts 5](https://img.shields.io/badge/amCharts-5-2EB82E?style=for-the-badge)
![Docker Ready](https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)
![Competition-Winning Project](https://img.shields.io/badge/Award-Competition--Winning%20Project-F29900?style=for-the-badge)

---

## 1. Problem Statement & Motivation

Environmental challenges at the community level—such as illegal waste dumping, overflowing recycling stations, water leaks, deforestation, and poorly coordinated clean-up drives—persist not because citizens do not care, but because **local communities lack a unified, accessible digital platform** to organize action and maintain accountability.

In analyzing how civic environmental efforts typically operate, we identified three recurring gaps:

1. **Fragmented Communication:** Clean-up drives, tree plantation events, and sustainability initiatives are scattered across informal channels, making it hard for residents to discover and join them.
2. **Zero Accountability on Reported Issues:** Citizens have no transparent way to report local environmental hazards and track whether municipal or community organizers are acting on them.
3. **Low Sustained Participation:** Without measurable progress tracking or community recognition, initial enthusiasm quickly fades after one-off awareness campaigns.

**GreenAware** addresses these gaps through a complete full-stack web application that bridges community members and sustainability administrators in a single centralized ecosystem—combining real-time issue tracking, structured eco-activities and challenges, event coordination, live data visualizations, and a gamified Eco-Rewards system.

---

## 2. Screenshots (Visual Walkthrough)

### Landing Page & Authentication Portal
![GreenAware Landing Page & Authentication Portal](docs/screenshots/landing.png)
*Responsive full-bleed landing page featuring instant access to the unified Login and Sign-Up authentication modal.*

### Member Portal & Live Eco-Analytics
![GreenAware Member Portal & Live Eco-Analytics](docs/screenshots/user-dashboard.png)
*Member dashboard displaying live personal KPIs (Eco-Points, Activities, Challenges, Unlocked Rewards, Unread Alerts), interactive 3D Earth globe, Global Sustainability Focus Map, and a live Community Eco-Leaderboard.*

### Admin Control Panel & Contributor Analytics
![GreenAware Admin Control Panel & Contributor Analytics](docs/screenshots/admin-dashboard.png)
*Role-protected operations dashboard powered by live database queries (`admin/api_stats.php`) showing platform-wide KPIs and real-time Top Eco-Contributor rankings.*

---

## 3. Core Capabilities (User vs. Admin)

### Member Portal (`user/`) — What Users Can Do
- **Account & Session Management:** Secure registration, bcrypt-authenticated login, session management, CSRF-protected logout, and self-service profile & password editing.
- **Interactive Personal Dashboard:** Live KPI cards tracking *My Eco-Points*, *Activities Joined*, *Challenges Joined*, *Rewards Unlocked*, and *Unread Alerts*, paired with an amCharts 5 3D rotating Earth globe, Global Focus Map, and live Community Eco-Leaderboard (`user/api_stats.php`).
- **Eco-Activities, Challenges & Events:** Browse curated sustainability activities, time-bound environmental challenges, and community events; register with one click backed by duplicate-join protection.
- **Gamified Eco-Rewards System:** Automatically aggregates points earned across completed activities and joined challenges to unlock reward tiers in real time and show progress toward upcoming milestones.
- **Environmental Issue Reporting:** Submit local environmental issues (illegal dumping, recycling overflow, water leaks, green space proposals) directly to administrators and monitor live status updates (`Pending` → `In Progress` → `Resolved`).
- **Notifications Center:** View targeted or broadcast announcements from administrators and mark notifications as read.

### Admin Control Panel (`admin/`) — What Administrators Can Do
- **Live Operations Dashboard:** Role-protected overview powered by live MySQL queries (`admin/api_stats.php`) displaying *Community Members*, *Eco-Activities*, *Scheduled Events*, *Eco-Points Awarded*, *Open Issue Reports*, and a live *Top Eco-Contributors* bar chart.
- **Full CRUD Management:** Create, view, update, and delete **Eco-Activities**, **Environmental Challenges** (including dates and point values), **Community Events**, **Rewards**, and **Community Members** (with role assignment and safe password resets).
- **Participation & Engagement Monitoring:** Inspect member participation across activities (`monitor_activities.php`) and events (`monitor_events.php`), view itemized points distribution (`points_distribution.php`), and track the active-users leaderboard (`active_users.php`).
- **Issue Triage Workflow:** Review user-submitted environmental issue reports (`reports.php`) and update resolution statuses inline.
- **Targeted & Broadcast Announcements:** Deliver notifications to individual members or broadcast platform-wide announcements to the entire community (`make_announcement.php`), and manage sent notifications (`notifications.php`).

---

## 4. Engineering & Security Architecture

### Tech Stack
| Layer | Technology |
|---|---|
| **Backend** | Vanilla PHP (`8.2+`, verified clean on PHP `8.3.14` & `8.4.0`), `mysqli` extension, PHP Sessions |
| **Database** | MySQL `8.0` / MariaDB `10.4+` (10-table normalized InnoDB schema) |
| **Frontend** | Semantic HTML5, unified responsive CSS3, Vanilla JavaScript (live table/card search, modal & accordion state) |
| **Data Visualization** | amCharts 5 (`geoOrthographic` 3D Earth globe, `geoNaturalEarth1` bubble map, live JSON-fed XY bar charts) |
| **Infrastructure** | Apache HTTP Server (`.htaccess` hardening) + Docker & Docker Compose |

### Security & Engineering Practices
- **Role-Based Access Control (RBAC):** Centralized `require_login()` and `require_admin()` middleware in `includes/auth.php` enforce access rules across every portal page and JSON API endpoint (`admin/api_stats.php`, `user/api_stats.php`).
- **Secure Password Hashing:** Uses PHP `password_hash(..., PASSWORD_DEFAULT)` (bcrypt) and `password_verify()` with `session_regenerate_id(true)` on login; plaintext passwords are never stored or rendered.
- **SQL Injection Prevention:** Parameterized MySQLi prepared statements (`prepare()` + `bind_param()`) across all queries accepting user or request input.
- **CSRF Protection:** Per-session cryptographic tokens (`csrf_field()` + `verify_csrf()`) protect login, signup, logout, profile updates, activity/challenge/event signups, report status updates, and all delete actions (zero `GET`-based destructive endpoints).
- **XSS Prevention:** All dynamic HTML output is escaped through a centralized `e()` helper (`htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`).
- **Server-Level Directory Hardening:** Dedicated `.htaccess` rules (`Require all denied`) block direct HTTP access to `config/`, `includes/`, `database/`, and `.env`.
- **Normalized Relational Schema:** 10 InnoDB tables with `UNIQUE` email constraints, composite primary keys preventing duplicate participation, and `ON DELETE CASCADE` foreign keys preserving referential integrity.
- **Zero Hardcoded Paths:** Dynamic `BASE_URL` calculation in `config/app.php` enables seamless deployment under WAMP/XAMPP subdirectories, PHP's built-in server, or Docker root paths without editing source files.

### Database Schema (ER Diagram)

```mermaid
erDiagram
    users ||--o{ user_activities : participates
    activities ||--o{ user_activities : includes
    users ||--o{ user_challenges : joins
    challenges ||--o{ user_challenges : includes
    users ||--o{ user_events : registers
    events ||--o{ user_events : hosts
    users ||--o{ reports : submits
    users ||--o{ notifications : receives

    users {
        int id PK
        varchar full_name
        varchar email UK
        varchar password_hash
        enum role
        timestamp created_at
    }
    activities {
        int activity_id PK
        varchar activity_name
        text description
        int points
        timestamp created_at
    }
    user_activities {
        int user_id PK,FK
        int activity_id PK,FK
        timestamp joined_at
    }
    challenges {
        int challenge_id PK
        varchar challenge_name
        text description
        date start_date
        date end_date
        int points_required
        timestamp created_at
    }
    user_challenges {
        int user_id PK,FK
        int challenge_id PK,FK
        timestamp joined_at
    }
    events {
        int event_id PK
        varchar event_name
        date event_date
        text event_description
        timestamp created_at
    }
    user_events {
        int user_id PK,FK
        int event_id PK,FK
        timestamp registered_at
    }
    rewards {
        int reward_id PK
        varchar reward_name
        int points_needed
        text description
        timestamp created_at
    }
    reports {
        int report_id PK
        int user_id FK
        varchar report_type
        text description
        timestamp report_date
        enum status
    }
    notifications {
        int notification_id PK
        int user_id FK
        text message
        tinyint is_read
        timestamp created_at
    }
```

### Project Directory Structure

```text
GreenAware/
├── index.php                     # Landing page + Login/Signup modal
├── signup.php                    # Account registration handler (CSRF + bcrypt)
├── logout.php                    # Secure POST session termination
├── config/
│   ├── app.php                   # .env loader & dynamic BASE_URL / url() / asset()
│   ├── db.php                    # Centralized MySQLi connection
│   ├── db.example.php            # Reference DB config
│   └── .htaccess                 # Denies direct HTTP access
├── includes/
│   ├── auth.php                  # Session, RBAC, CSRF, XSS e(), flash helpers
│   ├── admin_layout.php          # Shared Admin sidebar, topbar & template
│   ├── user_layout.php           # Shared Member sidebar, topbar & template
│   └── .htaccess                 # Denies direct HTTP access
├── admin/                        # Role-protected Admin Portal (29 PHP modules + api_stats.php)
├── user/                         # Login-protected Member Portal (19 PHP modules + api_stats.php)
├── assets/
│   ├── css/                      # Unified landing.css & dashboard.css
│   ├── js/                       # Modal controls, live search filter & amCharts 5
│   └── images/                   # Optimized web assets
├── database/
│   ├── schema_and_seed.sql       # 10-table InnoDB schema + realistic demo seed data
│   └── .htaccess                 # Denies direct HTTP access
├── docs/screenshots/             # Verified application screenshots
├── Dockerfile                    # PHP 8.2-Apache container with mysqli & mod_rewrite
├── docker-compose.yml            # One-command PHP-Apache + MySQL 8.0 stack
├── .env.example                  # Environment configuration template
├── .htaccess                     # Root Apache hardening (Options -Indexes, .env deny)
└── LICENSE                       # MIT License
```

---

## 5. Installation & Running Locally

### Step 1: Clone the Repository
```bash
git clone https://github.com/i-am-gk/GreenAware.git
cd GreenAware
```

### Option A — WAMP / XAMPP (Recommended for Local Windows / macOS / Linux)
1. Place the cloned `GreenAware` folder inside your server web root:
   - **WAMP:** `F:\WAMP\www\GreenAware` (or `C:\wamp64\www\GreenAware`)
   - **XAMPP:** `C:\xampp\htdocs\GreenAware`
2. Start **Apache** and **MySQL / MariaDB** from your WAMP or XAMPP Control Panel.
3. Open **phpMyAdmin** at `http://localhost/phpmyadmin`, navigate to the **Import** tab, select `database/schema_and_seed.sql`, and click **Import**. This creates `greenaware_db` with all 10 tables and ready-to-test demo records.
4. Copy `.env.example` to `.env` in the project root and verify your database settings:
   ```dotenv
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=greenaware_db
   DB_USER=root
   DB_PASS=
   ```
   > **WAMP MariaDB Port Note:** If your WAMP installation runs MariaDB on port `3307` instead of `3306`, set `DB_PORT=3307` in your local `.env` file.
5. Open **`http://localhost/GreenAware/`** in your browser.

### Option B — Docker (One-Command Setup)
Requires [Docker Desktop](https://www.docker.com/products/docker-desktop/) (no local PHP or MySQL installation needed):
```bash
docker compose up --build
```
Docker automatically builds the PHP-Apache container, launches MySQL 8.0, imports `database/schema_and_seed.sql` on first boot, and serves the application at **`http://localhost:8080`**.

### Pre-Seeded Demo Credentials

| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@greenaware.local` | `Admin@123` |
| **Member (Demo User)** | `user@greenaware.local` | `User@123` |
| **Additional Seeded Members** | `aisha.patel@greenaware.local`, `liam.carter@greenaware.local`, etc. | `Green@123` |

---

## 6. Team & Work Division

| Team Member | Key Responsibilities & Contributions |
|---|---|
| **Ghani Abdul Rehman Khan** | Admin Dashboard & Control Panel, Live Analytics & API Endpoints (`api_stats.php` & amCharts 5 data integration), Authentication / RBAC & Security Architecture, System Integration |
| **Mahnoor Kalsoom** | User Dashboard & Member Portal Workflows, MySQL Relational Database Design, Schema Normalization & Seed Data, Member-Side CRUD & Gamified Eco-Rewards Logic |

---

## 7. Credits & Academic Context

- **Made by:** Ghani Abdul Rehman Khan and Mahnoor Kalsoom
- **Academic Project:** 5th Semester Project *(Competition-Winning Project)* — **COMSATS University Islamabad, Abbottabad Campus**
- **License:** Distributed under the [MIT License](LICENSE).
