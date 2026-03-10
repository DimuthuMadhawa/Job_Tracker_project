# 🚀 JOB TRACKER - COMPLETE SETUP GUIDE

**Project:** Job Application Tracker  
**Stack:** PHP 8.2.12 + MySQL + Bootstrap 5.3.0  
**Status:** ✅ Fully Functional

---

## 📋 QUICK START (5 Minutes)

### **1. Start XAMPP**
```
1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL
```

### **2. Import Database**
```
1. Open: http://localhost/phpmyadmin
2. Create database: job_tracker
3. Import: database/complete_database_schema.sql
```

### **3. Access Website**
```
Main URL: http://localhost/projects/job%20tracker/public/index.php
```

### **4. Login Credentials**

**Admin:**
- Email: `admin@jobtracker.com`
- Password: `admin123`

**Test User:**
- Email: `user@example.com`
- Password: `user123`

---

## 📁 PROJECT STRUCTURE

```
job-tracker/
│
├── public/              → Entry & Authentication
│   ├── index.php       (Main entry point)
│   ├── home.php        (Public job listings)
│   ├── login.php       (Login page)
│   ├── register.php    (User registration)
│   └── logout.php      (Logout)
│
├── user/               → User Features
│   ├── user_dashboard.php
│   ├── apply_job.php
│   ├── view_application.php
│   ├── edit_application.php
│   ├── delete_application.php
│   ├── view_job.php
│   ├── analytics.php
│   ├── export_csv.php
│   └── export_pdf.php
│
├── admin_pages/        → Admin Features
│   ├── admin_dashboard.php
│   ├── admin_add_job.php
│   ├── admin_edit_job.php
│   ├── admin_manage_jobs.php
│   ├── admin_manage_applications.php
│   ├── admin_users.php
│   └── admin_analytics.php
│
├── config/             → Configuration
│   └── db.php         (Database connection)
│
├── includes/           → Shared Components
│   ├── header.php     (Site header + navigation)
│   ├── footer.php     (Site footer + scripts)
│   └── auth.php       (Authentication helpers)
│
├── css/                → Stylesheets
│   └── style.css      (All styles - 1700+ lines)
│
├── database/           → Database Schema
│   └── complete_database_schema.sql
│
└── docs/               → Documentation
    └── (This file and others)
```

---

## 🎨 FEATURES INCLUDED

### **✅ User Features**
- User registration & login
- Browse job postings
- Apply for jobs
- View/Edit/Delete applications
- User analytics dashboard
- Export applications (CSV/PDF)
- Dark/Light mode toggle

### **✅ Admin Features**
- Admin dashboard with statistics
- Add/Edit/Delete job postings
- Manage all applications
- View user details
- Admin analytics
- User management

### **✅ UI/UX Features**
- 🌓 Dark mode / Light mode
- 📱 Mobile responsive (320px - 2560px+)
- 📌 Sticky header
- ⬆️ Back-to-top button
- 🎨 Bootstrap 5.3.0 design
- 🌐 Cross-browser compatible (Chrome, Edge, Firefox)
- ⚡ Fast and smooth animations

---

## 🔧 DATABASE CONFIGURATION

**File:** `config/db.php`

```php
$host = 'localhost';
$dbname = 'job_tracker';
$username = 'root';
$password = '';
$port = 3307;  // Your MySQL port
```

**Tables:**
- `users` - User accounts (email, password, role)
- `jobs` - Job postings
- `applications` - Job applications

---

## 🌐 ACCESS URLS

### **Public Pages:**
```
Home:     http://localhost/projects/job%20tracker/public/home.php
Login:    http://localhost/projects/job%20tracker/public/login.php
Register: http://localhost/projects/job%20tracker/public/register.php
```

### **User Pages (After Login):**
```
Dashboard: http://localhost/projects/job%20tracker/user/user_dashboard.php
Apply:     http://localhost/projects/job%20tracker/user/apply_job.php
Analytics: http://localhost/projects/job%20tracker/user/analytics.php
```

### **Admin Pages (After Admin Login):**
```
Dashboard:   http://localhost/projects/job%20tracker/admin_pages/admin_dashboard.php
Add Job:     http://localhost/projects/job%20tracker/admin_pages/admin_add_job.php
Manage Jobs: http://localhost/projects/job%20tracker/admin_pages/admin_manage_jobs.php
Users:       http://localhost/projects/job%20tracker/admin_pages/admin_users.php
```

---

## 🧪 TESTING THE WEBSITE

### **Test 1: Database Connection**
```
Open: http://localhost/projects/job%20tracker/diagnostic.php
Should show: ✅ Database connection successful
```

### **Test 2: Public Access**
```
1. Open: http://localhost/projects/job%20tracker/public/home.php
2. Should see: Job listings
3. Test: Dark mode toggle (top right)
4. Test: Mobile responsive (resize browser)
```

### **Test 3: User Registration**
```
1. Open: http://localhost/projects/job%20tracker/public/register.php
2. Register new account
3. Should redirect to user dashboard
```

### **Test 4: User Features**
```
1. Login as user
2. View dashboard
3. Apply for a job
4. View applications
5. Export to CSV/PDF
```

### **Test 5: Admin Features**
```
1. Login as admin (admin@jobtracker.com / admin123)
2. View admin dashboard
3. Add new job posting
4. View applications
5. Manage users
```

---

## 🎨 CUSTOMIZATION GUIDE

### **Change Colors:**
Edit `css/style.css` - CSS Variables section:
```css
:root {
  --primary-color: #007bff;    /* Main color */
  --secondary-color: #6c757d;  /* Secondary color */
  --success-color: #28a745;    /* Success color */
  --danger-color: #dc3545;     /* Danger color */
}
```

### **Change Database:**
Edit `config/db.php`:
```php
$host = 'localhost';      // Your database host
$dbname = 'job_tracker';  // Your database name
$username = 'root';       // Your database username
$password = '';           // Your database password
$port = 3307;            // Your MySQL port
```

### **Add New Pages:**

**User Page:**
1. Create in `user/` folder
2. Add `require_once '../config/db.php';`
3. Add `require_once '../includes/header.php';`
4. Add your content
5. Add `require_once '../includes/footer.php';`

**Admin Page:**
1. Create in `admin_pages/` folder
2. Follow same structure as user page

---

## 🐛 TROUBLESHOOTING

### **Problem: 404 Not Found**
**Solution:** Use correct URL
```
❌ Wrong: http://localhost/projects/job%20tracker/index.php
✅ Right: http://localhost/projects/job%20tracker/public/index.php
```

### **Problem: Database Connection Failed**
**Solution:** Check XAMPP MySQL is running and port is correct
```
1. Open XAMPP Control Panel
2. Start MySQL
3. Check port in config/db.php matches MySQL port
```

### **Problem: CSS Not Loading**
**Solution:** Check file path
```
File should be at: css/style.css
Check in HTML: href="../css/style.css"
```

### **Problem: Page is Blank**
**Solution:** Enable error reporting
```php
// Add to top of PHP file
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

---

## 📊 PROJECT STATISTICS

- **Total Files:** ~50
- **PHP Files:** 24
- **Lines of CSS:** 1700+
- **Features:** 20+
- **Database Tables:** 3
- **Documentation Files:** 16

---

## 🎯 DEVELOPMENT WORKFLOW

### **Adding New Feature:**

1. **Create PHP file** in appropriate folder (public/, user/, or admin_pages/)
2. **Add database code** (connect, query)
3. **Add HTML/CSS** (use Bootstrap classes)
4. **Test functionality**
5. **Test dark mode**
6. **Test mobile responsive**

### **Updating Database:**

1. **Modify** `database/complete_database_schema.sql`
2. **Re-import** in phpMyAdmin
3. **Update PHP queries** as needed

### **Updating Styles:**

1. **Edit** `css/style.css`
2. **Test both light and dark modes**
3. **Test mobile responsive**
4. **Test cross-browser**

---

## ✅ CHECKLIST BEFORE DEPLOYMENT

- [ ] All features tested
- [ ] Dark mode works everywhere
- [ ] Mobile responsive on all pages
- [ ] Cross-browser tested (Chrome, Edge, Firefox)
- [ ] Database credentials updated
- [ ] Error reporting disabled in production
- [ ] Security: SQL injection prevention (using PDO)
- [ ] Security: Password hashing (using password_hash)
- [ ] Security: Session management
- [ ] Backup database

---

## 🔐 SECURITY FEATURES

✅ **Password Hashing:** Using `password_hash()` and `password_verify()`  
✅ **SQL Injection Prevention:** Using PDO prepared statements  
✅ **XSS Prevention:** Using `htmlspecialchars()`  
✅ **Session Management:** Secure session handling  
✅ **CSRF Protection:** Session-based verification  
✅ **Role-based Access:** Admin vs User separation  

---

## 📞 SUPPORT

If you need help:

1. **Check diagnostic page:** `http://localhost/projects/job%20tracker/diagnostic.php`
2. **Check documentation:** `docs/` folder
3. **Check error logs:** XAMPP logs
4. **Check browser console:** F12 Developer Tools

---

## 🚀 QUICK COMMANDS

### **Start Website:**
```powershell
# Open XAMPP Control Panel
# Start Apache and MySQL
# Open browser to: http://localhost/projects/job%20tracker/public/index.php
```

### **Test Database:**
```powershell
cd "c:\xampp\htdocs\projects\job tracker"
php utils/test_database.php
```

### **View Project Files:**
```powershell
cd "c:\xampp\htdocs\projects\job tracker"
dir
```

---

## 📝 NOTES

- ✅ All features working
- ✅ Dark mode implemented
- ✅ Mobile responsive
- ✅ Cross-browser compatible
- ✅ Professionally organized
- ✅ Ready for production

---

**Last Updated:** March 5, 2026  
**Version:** 2.0 (Reorganized Structure)  
**Status:** Production Ready ✅

