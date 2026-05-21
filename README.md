# Sehha+ — Smart Clinic Management System

A web-based clinic queue management system built with React, PHP, and MySQL (XAMPP). Supports three user roles: **Patient**, **Doctor**, and **Manager**.

---

## Features

### Patient
- Register and log in
- Browse doctors and book appointments
- View and manage upcoming appointments (cancel, reschedule, running late)
- Earn loyalty points for attendance
- Google Calendar integration

### Doctor
- View today's schedule with appointment statuses
- Manage patient waitlist
- Add clinical notes to appointments

### Manager
- Network-wide analytics dashboard (no-show rate, slot refill, utilization)
- Per-clinic breakdown (Sweifieh, Khalda, Jubeiha, Marka)
- Loyalty program impact reports

---

## Tech Stack

| Layer    | Technology           |
|----------|----------------------|
| Frontend | React 18 (CDN), Babel, CSS Variables |
| Backend  | PHP 8 (Sessions, PDO) |
| Database | MySQL via XAMPP       |

---

## Project Structure

```
Project/
├── sehha-plus (2).html   # Main React SPA
├── db_config.php          # MySQL PDO connection
├── setup_db.sql           # Database schema
└── auth/
    ├── login.php          # POST — authenticate user
    ├── signup.php         # POST — register new user
    ├── logout.php         # Destroy session
    └── session_check.php  # GET — check active session
```

---

## Setup

### Requirements
- [XAMPP](https://www.apachefriends.org/) with Apache and MySQL running

### Steps

1. **Clone the repo** into your XAMPP htdocs folder:
   ```
   git clone https://github.com/esraaAlkhatib/se7a.git "C:\xampp\htdocs\Project"
   ```

2. **Create the database** — open [http://localhost/phpmyadmin](http://localhost/phpmyadmin), click **Import**, and select `setup_db.sql`. Click **Go**.

3. **Open the app** in your browser:
   ```
   http://localhost/Project/sehha-plus%20(2).html
   ```

4. **Sign up** with your role (Patient, Doctor, or Manager) and log in.

---

## Database Schema

### `users`
| Column        | Type                              |
|---------------|-----------------------------------|
| id            | INT, AUTO_INCREMENT, PRIMARY KEY  |
| name          | VARCHAR(100)                      |
| email         | VARCHAR(150), UNIQUE              |
| password_hash | VARCHAR(255)                      |
| role          | ENUM('patient','doctor','manager')|
| created_at    | TIMESTAMP                         |

### `doctors`
| Column    | Type         |
|-----------|--------------|
| id        | INT          |
| user_id   | FK → users   |
| specialty | VARCHAR(100) |
| clinic    | VARCHAR(100) |

### `patients`
| Column         | Type       |
|----------------|------------|
| id             | INT        |
| user_id        | FK → users |
| phone          | VARCHAR(30)|
| loyalty_points | INT        |

---

## Auth Flow

1. Page loads → calls `auth/session_check.php` (auto-login if session exists)
2. No session → Login / Sign Up form is shown
3. On login → `auth/login.php` verifies credentials, starts PHP session
4. On signup → `auth/signup.php` creates user + role-specific record
5. On logout → `auth/logout.php` destroys session

Passwords are hashed with PHP `password_hash()` (bcrypt).

---

## Clinics

- Sweifieh
- Khalda
- Jubeiha
- Marka
