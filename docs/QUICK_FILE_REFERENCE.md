# 🎯 QUICK REFERENCE - JOB TRACKER FILES

## 📱 FIND FILES INSTANTLY

### **🏠 PUBLIC PAGES**
```
index.php          → Main entry (smart redirect)
home.php           → Job listings (public)
login.php          → Login page
register.php       → User registration
logout.php         → Logout
```

### **👤 USER FEATURES**
```
user_dashboard.php      → User dashboard
apply_job.php           → Apply for jobs
view_application.php    → View my applications
edit_application.php    → Edit application
delete_application.php  → Delete application
view_job.php            → Job details
analytics.php           → My analytics
export_csv.php          → Export CSV
export_pdf.php          → Export PDF
```

### **👨‍💼 ADMIN FEATURES**
```
admin_dashboard.php            → Admin dashboard
admin_add_job.php              → Add new job
admin_edit_job.php             → Edit job
admin_manage_jobs.php          → Manage all jobs
admin_manage_applications.php  → Manage applications
admin_view_application.php     → View application
admin_users.php                → Manage users
admin_user_details.php         → User details
admin_analytics.php            → Analytics
```

### **⚙️ CONFIGURATION**
```
config/db.php      → Database connection
```

### **🔧 INCLUDES**
```
includes/header.php → Site header + nav
includes/footer.php → Site footer + scripts
includes/auth.php   → Authentication
```

### **🎨 STYLES**
```
css/style.css → Main stylesheet (1700+ lines)
```

### **💾 DATABASE**
```
complete_database_schema.sql → Full schema + data
```

### **🧪 TESTING**
```
test_database.php → Test DB connection
```

### **📚 DOCUMENTATION**
```
README.md                          → Project overview
DO_THIS_NOW.md                     → Setup guide ⭐
FILE_INDEX.md                      → Complete file catalog ⭐
EDGE_COMPATIBILITY_FIXED.md        → Edge browser fixes
MOBILE_HEADER_FIXED.md             → Mobile responsive fixes
STICKY_HEADER_FIXED.md             → Sticky header fixes
PROJECT_CLEANUP_PLAN.md            → Cleanup instructions
PROJECT_ORGANIZATION_SUMMARY.md    → Organization summary
```

---

## 🎯 CATEGORIES AT A GLANCE

| Category | Count | Location |
|----------|-------|----------|
| **Entry Points** | 2 | Root |
| **Authentication** | 3 | Root |
| **User Features** | 8 | Root |
| **Admin Features** | 9 | Root |
| **Job Viewing** | 2 | Root |
| **Configuration** | 1 | config/ |
| **Includes** | 3 | includes/ |
| **Stylesheets** | 1 | css/ |
| **Database** | 1 | Root |
| **Testing** | 1 | Root |
| **Essential Docs** | 7 | Root |
| **Dependencies** | 3 | Root + vendor/ |

**Total Active Files:** ~50  
**Total to Delete:** ~65

---

## ⚡ COMMON TASKS

### **Need to add a feature?**
```
User feature  → Create in user/ folder
Admin feature → Create in admin/ folder  
Public page   → Create in public/ folder
```

### **Need to modify styles?**
```
Edit: css/style.css
```

### **Need to change database?**
```
Edit: config/db.php
Import: complete_database_schema.sql
```

### **Need to modify header/footer?**
```
Header: includes/header.php
Footer: includes/footer.php
```

### **Need to check authentication?**
```
Auth logic: includes/auth.php
Login page: login.php
```

---

## 📊 PROJECT STATS

```
PHP Files:     ~30
Config Files:  ~4  
CSS Files:     ~1
SQL Files:     ~1
Docs:          ~7
Test Files:    ~1
Dependencies:  ~3
```

---

## 🗂️ FOLDER BREAKDOWN

```
Root Directory:
├── PHP files (30 files)
├── Docs (7 files)  
├── SQL (1 file)
├── Test (1 file)
└── Config files (2 files)

config/
└── db.php

includes/
├── header.php
├── footer.php
└── auth.php

css/
└── style.css

vendor/
└── (packages)
```

---

## ⚠️ CHECK BEFORE DELETING

```
add.php       → Check if redirects to admin
edit.php      → Check if redirects to admin
delete.php    → Check if redirects to admin
dashboard.php → Check if replaced
jobs.php      → Check if replaced
```

---

**Last Updated:** March 5, 2026  
**For Full Details:** See FILE_INDEX.md ⭐
