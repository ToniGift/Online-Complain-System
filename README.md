# Online Complaint System

A multilingual web-based complaint management system for educational institutions. Built for University of Economy Bydgoszcz (WSG) with support for students, staff, and administrators.

![PHP](https://img.shields.io/badge/PHP-7.x-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-3.x-563D7C?logo=bootstrap)

![Front page](images/screenshot-front.png)

## Features

- **Multi-language support** — English, Polish (Polski), Ukrainian (Українська)
- **Guest contact form** — Visitors can submit enquiries without logging in
- **Student portal** — Students can log complaints and track status
- **Staff dashboard** — Manage complaints, reply, and assign to departments
- **Admin panel** — Full system control; add students, staff, departments; assign complaints
- **Responsive design** — Works on desktop and mobile devices

## Requirements

- **PHP** 7.0 or higher
- **MySQL** 5.7 or higher
- **Apache** (XAMPP, WAMP, or similar)
- **Web browser** (Chrome, Firefox, Edge, Safari)

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/ToniGift/Online-Complain-System.git
cd Online-Complain-System
```

### 2. Set up the database

1. Start Apache and MySQL (e.g., via XAMPP Control Panel)
2. Create a database named `sfs` in phpMyAdmin or MySQL
3. Import the schema and data:

```bash
mysql -u root -p sfs < db/sfs.sql
```

Or use phpMyAdmin: Import → `db/sfs.sql`

### 3. Configure database connection

Edit `db/conn.php` if your MySQL credentials differ:

```php
$server = 'localhost';
$user   = 'root';
$pass   = '';      // your MySQL password
$db     = 'sfs';
```

### 4. Run locally

- **XAMPP:** Place the project in `htdocs/` and open `http://localhost/Online-Complain-System/` (or your folder name)
- **PHP built-in server:** `php -S localhost:8000` (requires MySQL running separately)

## Project Structure

```
├── admin/          # Admin panel (add students, staff, assign complaints)
├── login/          # Student & Staff login
├── user/           # Student dashboard (view complaints)
├── staff/          # Staff dashboard (reply, manage complaints)
├── db/             # Database connection & SQL files
│   ├── conn.php    # MySQL connection
│   └── sfs.sql     # Database schema & seed data
├── css/            # Stylesheets
├── js/             # JavaScript
├── images/         # Images & assets
├── alertify/       # Alert notifications
└── index.php       # Landing page
```

## Default Credentials

| Role    | Username | Password |
|---------|----------|----------|
| Admin   | admin    | admin    |
| Admin   | adder    | admin    |
| Student | 035891  | 1234567 |
| Staff   | CS/L2/212 | john |

## URLs

| Page    | URL |
|---------|-----|
| Home    | `/` or `/index.php` |
| Login   | `/login/` |
| Admin   | `/admin/` |
| Staff   | `/staff/` |
| Student | `/user/` |

## Database Schema

- **admin_user** — Admin accounts
- **student** — Student records (ID, name, department, password)
- **staff** — Staff records (ID, name, department, category)
- **dept** — Departments (HOD, department name)
- **complaint_log** — Complaints (title, type, body, status, reply, assignment)
- **guest** — Guest contact form submissions
- **tbl_assign** — Complaint-to-staff assignments

## License

Creative Commons Attribution 3.0 Unported
Design by [W3layouts](http://w3layouts.com) | ToniDev

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request
