# 🏗️ KamgarSetu – Local Job Portal
## Setup Guide for XAMPP

---

## ✅ STEP 1 — Copy Project to XAMPP
Copy the `kamgarsetu` folder to:
```
C:/xampp/htdocs/kamgarsetu/
```

---

## ✅ STEP 2 — Import Database
1. Open XAMPP → Start **Apache** and **MySQL**
2. Open browser → go to: `http://localhost/phpmyadmin`
3. Click **"New"** → Create database named `kamgarsetu`
4. Click **"Import"** tab
5. Choose file: `kamgarsetu/database.sql`
6. Click **"Go"** ✅

---

## ✅ STEP 3 — Open the Portal
Go to: `http://localhost/kamgarsetu/`

---

## 🔐 Default Login Credentials

### Admin Login
- Username: `admin`
- Password: `Admin@123`
- URL: `http://localhost/kamgarsetu/` → Admin tab

### Sample Worker (after importing database.sql)
- Mobile: `9876543210`
- Password: (use registration to create new)

### Sample Contractor
- Email: `anil@email.com`
- Password: (use registration to create new)

> **Note:** Sample data workers have hashed passwords. 
> Use the **Register** form on the homepage to create fresh accounts for testing.

---

## 📁 Project Structure
```
kamgarsetu/
├── index.php              ← Main login/home page
├── database.sql           ← Import this in phpMyAdmin
├── css/
│   └── style.css          ← All styling
├── includes/
│   └── config.php         ← DB connection + helpers
├── worker/
│   ├── dashboard.php      ← Worker home
│   ├── browse_jobs.php    ← Browse & apply for jobs
│   ├── my_applications.php
│   ├── profile.php
│   └── logout.php
├── contractor/
│   ├── dashboard.php      ← Contractor home
│   ├── post_job.php       ← Post new job
│   ├── my_jobs.php
│   ├── applications.php   ← View & manage applicants
│   ├── profile.php
│   └── logout.php
├── admin/
│   ├── dashboard.php      ← Admin overview
│   ├── manage_workers.php ← Verify/block workers
│   ├── manage_contractors.php
│   ├── manage_jobs.php    ← Approve/reject jobs
│   ├── manage_applications.php
│   ├── reports.php
│   └── logout.php
└── uploads/
    └── profiles/          ← Profile pictures stored here
```

---

## 🗄️ Database Tables
| Table | Purpose |
|-------|---------|
| `workers` | All worker accounts |
| `contractors` | All contractor accounts |
| `admins` | Admin users |
| `jobs` | Job postings |
| `applications` | Worker applications to jobs |
| `reviews` | Ratings after job completion |
| `notifications` | In-app notifications |
| `contacts` | Contact form messages |

---

## 🚀 Features Built
- ✅ 3-role login (Worker / Contractor / Admin)
- ✅ Worker registration with trade selection
- ✅ Contractor registration
- ✅ Browse & apply for jobs
- ✅ Post new jobs (Contractor)
- ✅ Admin approve/reject jobs
- ✅ Admin verify workers & contractors
- ✅ Stats dashboard for all 3 roles
- ✅ Notifications system
- ✅ Responsive design

---

Made with ❤️ for KamgarSetu Mega Project
