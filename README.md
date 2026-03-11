# Xclusive IT CRM Dashboard

A PHP/MySQL CRM dashboard for managing employees, users, clients, leads, projects and billing — with authentication, role management, and a fully responsive UI.

---

## Table of Contents

1. [Requirements](#requirements)
2. [Quick Setup](#quick-setup)
3. [How It Works](#how-it-works)
4. [Project Structure](#project-structure)
5. [Users & Employees on the Dashboard](#users--employees-on-the-dashboard)
6. [Responsive Design](#responsive-design)
7. [Troubleshooting](#troubleshooting)

---

## Requirements

| Requirement | Version |
|-------------|---------|
| PHP | 7.4 or higher |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Web server | Apache (with `mod_rewrite`) or Nginx |
| Browser | Any modern browser (Chrome, Firefox, Safari, Edge) |

---

## Quick Setup

### Step 1 — Copy files to your web server root

```bash
# Apache example (Linux/macOS)
cp -r dashboardCRM/ /var/www/html/dashboardCRM

# XAMPP on Windows
# Copy the folder to: C:\xampp\htdocs\dashboardCRM
```

### Step 2 — Import the database

The project includes a ready-to-use SQL dump in the **`database/`** folder:

```
dashboardCRM/
└── database/
    └── xclusive_crm.sql   ← exported database (tables + structure + any seed data)
```

**Option A — Import via phpMyAdmin (recommended for XAMPP/WAMP)**

1. Open phpMyAdmin → `http://localhost/phpmyadmin`
2. Click **New** in the left sidebar, name the database `xclusive_crm`, and click **Create**.
3. Select the new database, then open the **Import** tab.
4. Click **Choose File**, select `database/xclusive_crm.sql`, and click **Go**.

**Option B — Import via MySQL command line**

```bash
# Create the database
mysql -u root -p -e "CREATE DATABASE xclusive_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import the SQL file
mysql -u root -p xclusive_crm < database/xclusive_crm.sql
```

> **The SQL file creates:** the `employees`, `users`, and `contacts` tables (plus any existing data that was in the database at export time). If you prefer to start with an empty database instead, you can run `setup_database.php` in your browser — it creates the same table structure without any data.

### Step 3 — Configure the database connection

Open **`config.php`** and update the four constants to match your environment:

```php
$DB_HOST = '127.0.0.1';   // Database host (usually 127.0.0.1 or localhost)
$DB_NAME = 'xclusive_crm'; // Database name you created above
$DB_USER = 'root';         // MySQL username
$DB_PASS = '';             // MySQL password (empty for local XAMPP defaults)
```

> **Note:** `db.php` also holds a legacy `mysqli` connection used by some older scripts. Update it with the same credentials if needed.

### Step 4 — Register your first admin account (if database was empty)

Go to:
```
http://localhost/dashboardCRM/register.php
```

Fill in the form, select **Admin** as the role, then submit. You will be redirected to the login page.

### Step 5 — Log in

Go to:
```
http://localhost/dashboardCRM/login.php
```

Use the email and password you just registered with. On success you land on the main dashboard.

---

## How It Works

### Authentication flow

1. Every protected page starts with `require 'auth_check.php'`.
2. `auth_check.php` checks for `$_SESSION['user_id']`. If absent, it redirects to `login.php`.
3. `login.php` queries the `employees` table, verifies the password with `password_verify()`, regenerates the session ID (security), and sets `$_SESSION['user_id']` and `$_SESSION['user_name']`.
4. `logout.php` destroys the session and redirects to `login.php`.

### Database connection

`config.php` creates a **PDO** connection stored in `$pdo`. Every PHP page that needs the database includes this file. `db.php` provides a secondary `$conn` (MySQLi) used by a few legacy files (`insert.php`, `update.php`, `add.php`).

### User / Employee management

| File | Purpose |
|------|---------|
| `register.php` | Public registration form. Inserts into `employees`. |
| `login.php` | Authenticates against `employees`. |
| `users_list.php` | Lists all users with Edit / Delete actions. |
| `user_add.php` | Admin form to add a new user (name, email, password, phone, address, role). |
| `user_edit.php` | Edit an existing user by `?id=`. Password change is optional. |
| `user_delete.php` | Deletes a user by `?id=`, redirects back to `users_list.php`. |

### Dashboard (`index.php`)

The dashboard is the main page after login. It now:

- Queries all rows from `employees` at page load.
- Displays **stat cards** showing total users, admin count, employee count, and active projects.
- Renders a **live-searchable table** of every user/employee with their name, email, phone, role badge, and Edit / Delete buttons.
- Stats and table update automatically when users are added or removed — no manual refresh needed.

---

## Project Structure

```
dashboardCRM/
│
├── database/
│   └── xclusive_crm.sql  ← Full SQL dump — import this to set up the database
│
├── index.php             ← Main dashboard (shows all users + stat cards)
├── login.php             ← Login page
├── register.php          ← Account registration
├── logout.php            ← Destroys session, redirects to login
│
├── config.php            ← PDO database connection + session start
├── db.php                ← Legacy MySQLi connection
├── auth_check.php        ← Session guard (redirect if not logged in)
├── setup_database.php    ← One-time DB + table creation script
│
├── users_list.php        ← Full user list page (CRUD table)
├── user_add.php          ← Add new user/employee form
├── user_edit.php         ← Edit existing user form
├── user_delete.php       ← Delete user (GET request with ID)
│
├── header.php            ← Shared HTML header / navbar include
├── footer.php            ← Shared HTML footer include
│
├── add.php               ← Legacy add record (MySQLi)
├── edit.php              ← Legacy edit record (MySQLi)
├── insert.php            ← Legacy insert handler
├── update.php            ← Legacy update handler
│
├── assets/
│   ├── css/
│   │   └── style.css     ← Main compiled CSS (Bootstrap-based theme)
│   ├── js/
│   │   ├── dashboard.js  ← Dashboard chart/widget scripts
│   │   ├── misc.js       ← General UI helpers
│   │   └── off-canvas.js ← Mobile sidebar toggle
│   ├── fonts/rubik/      ← Rubik font files (woff, woff2, ttf, eot)
│   ├── images/
│   │   ├── faces/        ← Avatar placeholder images
│   │   ├── dashboard/    ← Dashboard illustration images
│   │   └── auth/         ← Auth page background images
│   └── vendors/          ← Third-party libraries (Bootstrap, Chart.js, etc.)
│
└── pages/
    ├── charts/           ← Chart.js demo page
    ├── forms/            ← Form elements demo
    ├── icons/            ← MDI icon reference
    └── tables/           ← Table demo
```

---

## Users & Employees on the Dashboard

Any user added via **Add User** (`user_add.php`) or the public **Register** page (`register.php`) is immediately visible on the main dashboard (`index.php`) because the page queries the `employees` table on every load.

### Adding a user

1. Click **"Add User"** from the dashboard header or the sidebar **Users / Employees** link.
2. Fill in the form: Name, Email, Password (min 6 chars), Phone, Address, Role.
3. Submit — you are redirected to `users_list.php` with the new user visible.
4. Return to the dashboard — the stat cards and table now reflect the new user.

### Editing a user

1. In the dashboard table or `users_list.php`, click **Edit** next to a user.
2. Modify any field. Leave the password blank to keep the existing one.
3. Click **Update User**.

### Deleting a user

1. Click **Delete** next to a user and confirm the dialog.
2. The user is removed from the database immediately.

### Live search

The dashboard table has a **search box** — type a name or email to instantly filter the visible rows without a page reload.

---

## Responsive Design

The dashboard adapts to all screen sizes using Bootstrap's grid and custom breakpoints:

| Breakpoint | Behaviour |
|-----------|-----------|
| Desktop (≥ 992px) | Full sidebar visible, all table columns shown |
| Tablet (768–991px) | Sidebar collapses, toggled via hamburger menu |
| Mobile (< 768px) | Stat cards stack to 2 per row, page header wraps |
| Small mobile (< 576px) | Stat cards go full-width, action buttons show icon only |

The table hides the **Email** column on extra-small screens and the **Phone** column on small screens so the most important information (name, role, actions) always fits.

---

## Troubleshooting

**"Database connection failed"**
Check that MySQL is running, and that the credentials in `config.php` match your MySQL user.

**Blank page after login**
Enable PHP error reporting temporarily by adding to the top of `index.php`:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

**"Table 'employees' does not exist"**
Run `setup_database.php` again in the browser.

**Sidebar does not open on mobile**
Make sure `vendor.bundle.base.js` and `off-canvas.js` are loading (check browser DevTools → Network tab for 404 errors on asset paths).

**Style broken / 404 on assets**
Ensure the project root URL matches the path in your web server config. All asset paths are relative, so the project must be served from its own document root (e.g. `http://localhost/dashboardCRM/` not a subdirectory one level deeper).
