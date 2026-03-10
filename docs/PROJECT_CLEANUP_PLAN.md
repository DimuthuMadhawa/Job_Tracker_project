# 📁 PROJECT CLEANUP & ORGANIZATION PLAN

**Date:** March 5, 2026  
**Action:** Remove unnecessary files & organize project structure  
**Note:** NO CODE CHANGES - Only file organization

---

## 🗑️ FILES TO DELETE (Unnecessary/Duplicates)

### **Documentation Files (Keep Only Essential)**
❌ DELETE - Redundant/Old Documentation:
- 404_FIX_GUIDE.md (old fix)
- ADMIN_CREDENTIALS.md (duplicate info)
- ADMIN_SETUP.md (duplicate)
- ALL_PAGES_UI_ENHANCED.md (old)
- ANALYTICS_FIXED.md (old fix)
- ANALYTICS_SETUP.md (duplicate)
- ANIMATED_HERO_BACKGROUND.md (old)
- ANIMATED_HERO_QUICK_GUIDE.md (duplicate)
- APPLY_DETAILS_BUTTONS_FIXED.md (old fix)
- AUTH_SYSTEM_COMPLETE.md (old)
- COLUMN_NAMES_FIXED.md (old fix)
- CSS_IMPROVEMENTS.md (old)
- DARK_MODE_FIXED.md (duplicate)
- DARK_MODE_IMPLEMENTATION.md (duplicate)
- DARK_MODE_TEXT_FIXED.md (old fix)
- DARK_MODE_TROUBLESHOOTING.md (old)
- FINAL_HERO_FIX.md (old fix)
- FIX_REGISTRATION_ERROR.md (old fix)
- HERO_GOLD_COLOR.md (old)
- HERO_SECTION_TEXT_FIX.md (old fix)
- HOW_TO_LOGIN_ADMIN.md (duplicate)
- IMPLEMENTATION_SUMMARY.md (old)
- LIGHT_DARK_MODE_COMPLETE_FIX.md (duplicate)
- LOGIN_404_FIXED.md (old fix)
- LOGIN_MODIFICATION_SUMMARY.md (old)
- LOGIN_READY.md (duplicate)
- MOBILE_IMPLEMENTATION_SUMMARY.md (duplicate)
- MOBILE_RESPONSIVE.md (duplicate)
- MOBILE_TEST_GUIDE.md (duplicate)
- OLD_FILES_CLEANED.md (ironic)
- PROJECT_REQUIREMENTS_IMPLEMENTATION.md (old)
- QUICK_FIX_GUIDE.md (if exists)
- QUICK_START.md (duplicate)
- QUICK_TEST_GUIDE.md (duplicate)
- QUICK_TEST_LIGHT_DARK.md (duplicate)
- SETUP_GUIDE.md (duplicate)
- STICKY_HEADER_COMPLETE.md (duplicate)
- TEST_CHECKLIST.md (duplicate)
- UI_QUICK_REFERENCE.md (old)
- UI_VISUAL_COMPARISON.md (old)
- USER_DETAILS_FIXED.md (old fix)
- USER_SCOPING_COMPLETE.md (old)
- WEBSITE_NAME_SUGGESTIONS.md (not needed)
- WHITE_SCREEN_FIXED.md (old fix)

✅ KEEP - Essential Documentation:
- DO_THIS_NOW.md (Main setup guide)
- README.md (Project overview)
- EDGE_COMPATIBILITY_FIXED.md (Current fix)
- EDGE_IMPLEMENTATION_SUMMARY.md (Important)
- EDGE_TEST_GUIDE.md (Testing)
- MOBILE_HEADER_FIXED.md (Current fix)
- STICKY_HEADER_FIXED.md (Current fix)

### **Test Files**
❌ DELETE - Test/Debug Files:
- test_darkmode.html
- test_database.php (maybe keep for debugging)
- test_light_dark_mode.html
- test_sticky_header.html
- info.php (phpinfo - security risk)
- check_database.php (duplicate of test_database.php)
- system_status.php (debug file)

✅ KEEP:
- test_database.php (useful for debugging)

### **SQL Files**
❌ DELETE - Old/Partial SQL:
- add_admin_column.sql (old migration)
- database_schema.sql (old/incomplete)
- fix_admin_password.sql (one-time fix)
- quick_fix_add_column.sql (old fix)

✅ KEEP:
- complete_database_schema.sql (Current schema)

### **PHP Utility Files**
❌ DELETE - Temporary/Debug:
- generate_hash.php (one-time use)
- reset_admin_password.php (one-time use)

### **Old/Unused PHP Files**
❌ DELETE IF UNUSED:
- dashboard.php (check if used or replaced by user_dashboard.php)
- jobs.php (check if used or replaced by home.php)

### **CSS Files**
❌ DELETE:
- css/back-to-top.css (merged into style.css)

✅ KEEP:
- css/style.css (main stylesheet)

### **Vendor/Dependencies**
✅ KEEP:
- vendor/ (Composer dependencies)
- composer.json
- composer.lock

### **Folders to Check**
- admin/ (check if used)
- api/ (check if used)

---

## 📂 RECOMMENDED PROJECT STRUCTURE

```
job tracker/
│
├── 📁 config/               ← Configuration
│   └── db.php              (Database connection)
│
├── 📁 includes/             ← Shared components
│   ├── header.php          (Site header)
│   ├── footer.php          (Site footer)
│   └── auth.php            (Authentication helpers)
│
├── 📁 css/                  ← Stylesheets
│   └── style.css           (Main styles)
│
├── 📁 public/               ← PUBLIC PAGES (New folder)
│   ├── index.php           (Entry point)
│   ├── home.php            (Job listings)
│   ├── login.php           (Login page)
│   ├── register.php        (Registration)
│   ├── view_job.php        (Job details)
│   └── logout.php          (Logout)
│
├── 📁 user/                 ← USER PAGES (New folder)
│   ├── user_dashboard.php  (User dashboard)
│   ├── apply_job.php       (Apply for job)
│   ├── view_application.php (View application)
│   ├── edit_application.php (Edit application)
│   ├── delete_application.php (Delete application)
│   ├── analytics.php       (User analytics)
│   ├── export_csv.php      (Export data)
│   └── export_pdf.php      (Export PDF)
│
├── 📁 admin/                ← ADMIN PAGES
│   ├── admin_dashboard.php (Admin dashboard)
│   ├── admin_add_job.php   (Add job)
│   ├── admin_edit_job.php  (Edit job)
│   ├── admin_manage_jobs.php (Manage jobs)
│   ├── admin_manage_applications.php (Manage applications)
│   ├── admin_view_application.php (View application)
│   ├── admin_users.php     (Manage users)
│   ├── admin_user_details.php (User details)
│   └── admin_analytics.php (Analytics)
│
├── 📁 legacy/               ← OLD FILES (New folder - archive)
│   ├── add.php             (Old add - check if used)
│   ├── edit.php            (Old edit - check if used)
│   ├── delete.php          (Old delete - check if used)
│   ├── dashboard.php       (Old dashboard)
│   └── jobs.php            (Old jobs)
│
├── 📁 database/             ← DATABASE FILES (New folder)
│   └── complete_database_schema.sql
│
├── 📁 docs/                 ← DOCUMENTATION (New folder)
│   ├── README.md           (Main readme)
│   ├── DO_THIS_NOW.md      (Setup guide)
│   ├── EDGE_COMPATIBILITY_FIXED.md
│   ├── EDGE_IMPLEMENTATION_SUMMARY.md
│   ├── EDGE_TEST_GUIDE.md
│   ├── MOBILE_HEADER_FIXED.md
│   └── STICKY_HEADER_FIXED.md
│
├── 📁 utils/                ← UTILITIES (New folder)
│   └── test_database.php   (Database testing)
│
├── 📁 vendor/               ← Dependencies (Composer)
│   └── ...
│
├── composer.json
├── composer.lock
└── .htaccess               (If needed)
```

---

## 🎯 CATEGORIZED FILE LIST (Current Location)

### **CORE APPLICATION FILES**

**Entry Points:**
- index.php (Main entry)
- home.php (Public job listing)

**Authentication:**
- login.php (Login page)
- register.php (Registration)
- logout.php (Logout)

**User Features:**
- user_dashboard.php (User dashboard)
- apply_job.php (Apply for jobs)
- view_application.php (View applications)
- edit_application.php (Edit application)
- delete_application.php (Delete application)
- view_job.php (View job details)
- job_details.php (Alternative job details)
- analytics.php (User analytics)
- export_csv.php (Export CSV)
- export_pdf.php (Export PDF)

**Admin Features:**
- admin_dashboard.php (Admin dashboard)
- admin_add_job.php (Add jobs)
- admin_edit_job.php (Edit jobs)
- admin_manage_jobs.php (Manage all jobs)
- admin_manage_applications.php (Manage applications)
- admin_view_application.php (View applications)
- admin_users.php (Manage users)
- admin_user_details.php (User details)
- admin_analytics.php (Admin analytics)

**Legacy/Check if Used:**
- add.php (Old - redirects to admin?)
- edit.php (Old - redirects to admin?)
- delete.php (Old - redirects to admin?)
- dashboard.php (Old - replaced?)
- jobs.php (Old - replaced by home.php?)

### **CONFIGURATION & INCLUDES**

**Config:**
- config/db.php (Database connection)

**Includes:**
- includes/header.php (Site header)
- includes/footer.php (Site footer)
- includes/auth.php (Authentication)

### **ASSETS**

**CSS:**
- css/style.css (Main stylesheet)
- css/back-to-top.css (DELETE - merged)

### **DATABASE**

**SQL Files:**
- complete_database_schema.sql ✅ KEEP
- database_schema.sql ❌ DELETE (old)
- add_admin_column.sql ❌ DELETE (old)
- fix_admin_password.sql ❌ DELETE (old)
- quick_fix_add_column.sql ❌ DELETE (old)

### **UTILITIES & TESTING**

**Keep:**
- test_database.php (Database testing)

**Delete:**
- test_darkmode.html
- test_light_dark_mode.html
- test_sticky_header.html
- check_database.php
- info.php
- system_status.php
- generate_hash.php
- reset_admin_password.php

### **DEPENDENCIES**

**Composer:**
- composer.json ✅
- composer.lock ✅
- vendor/ ✅

### **DOCUMENTATION**

**Essential (Keep):**
- README.md
- DO_THIS_NOW.md
- EDGE_COMPATIBILITY_FIXED.md
- EDGE_IMPLEMENTATION_SUMMARY.md
- EDGE_TEST_GUIDE.md
- MOBILE_HEADER_FIXED.md
- STICKY_HEADER_FIXED.md

**Delete (40+ files):**
- All other .md files listed above

### **FOLDERS TO CHECK**

**Unknown:**
- admin/ folder (check contents)
- api/ folder (check if used)

---

## 🚀 CLEANUP ACTION PLAN

### **Phase 1: Backup**
1. Create backup of entire project
2. Save to: `job tracker - backup - [date]`

### **Phase 2: Delete Unnecessary Files**
1. Delete 40+ old documentation files
2. Delete test HTML files
3. Delete old SQL migration files
4. Delete temporary PHP utilities
5. Delete css/back-to-top.css

### **Phase 3: Organize (Optional)**
1. Create folder structure (public/, user/, admin/, docs/, database/, utils/)
2. Move files to appropriate folders
3. Update require/include paths in PHP files

### **Phase 4: Create Master Index**
1. Document final structure
2. Create FILE_INDEX.md
3. Create FOLDER_STRUCTURE.md

---

## 📊 CLEANUP SUMMARY

**Files to Delete:**
- ~50 documentation files
- ~8 test/debug files
- ~4 old SQL files
- ~2 utility PHP files
- ~1 CSS file
- Total: ~65 files to delete

**Files to Keep:**
- ~30 PHP application files
- ~7 essential documentation files
- ~1 SQL schema file
- ~3 config/include files
- ~1 CSS file
- composer files
- vendor folder

**Result:**
- Cleaner project structure
- Easier navigation
- Clear organization
- No code changes

---

## ⚠️ IMPORTANT NOTES

1. **NO CODE CHANGES** - Only file organization
2. **Backup first** - Before deleting anything
3. **Test after** - Verify site still works
4. **Check legacy files** - Verify add.php, edit.php, delete.php, dashboard.php, jobs.php not used
5. **Update paths** - If moving files to folders, update require/include statements

---

**Ready to proceed?**
- Confirm which files to delete
- Confirm if you want folder reorganization
- Will create detailed FILE_INDEX.md after cleanup
