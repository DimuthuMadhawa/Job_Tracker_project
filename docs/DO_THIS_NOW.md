# ⚠️ IMPORTANT: YOU MUST DO THIS NOW! ⚠️

## Step 1: Import the Database Schema (REQUIRED!)

Your database is using the **OLD structure**. You MUST import the new schema:

### How to Import:

1. **Open phpMyAdmin:**
   - Go to: http://localhost/phpmyadmin (or port 3307 if you changed it)

2. **Drop old database (if exists):**
   - Click on `job_tracker` database
   - Click "Operations" tab
   - Scroll down, click "Drop the database (DROP)"
   - Confirm

3. **Create new database:**
   - Click "New" in left sidebar
   - Database name: `job_tracker`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

4. **Import schema:**
   - Select `job_tracker` database
   - Click "Import" tab
   - Click "Choose File"
   - Select: `complete_database_schema.sql`
   - Click "Go" at the bottom
   - Wait for "Import has been successfully finished"

## Step 2: Test Your Site

After importing, test everything:

### Test 1: Home Page
- Visit: http://localhost/projects/job%20tracker/
- Should show: Home page with 5 sample jobs
- ✓ No errors

### Test 2: Admin Login
- Click "Sign In"
- Email: `admin@jobtracker.com`
- Password: `Admin@123`
- Should redirect to: Admin Dashboard
- ✓ Should see statistics and posted jobs

### Test 3: User Registration
- Logout (if logged in)
- Click "Sign In" → "Register as User"
- Fill in your details
- Should create account and redirect to User Dashboard
- ✓ Should see job listings

### Test 4: User Login
- Logout
- Login with your user credentials
- Should see: User Dashboard
- ✓ Should see available jobs

## Step 3: Verify Database Structure

Visit: http://localhost/projects/job%20tracker/test_database.php

Should show:
- ✓ Users table exists with `is_admin` column
- ✓ Admin user exists (admin@jobtracker.com)
- ✓ job_vacancies table exists
- ✓ job_applications table exists
- ✓ 5 jobs in database

## What's Included in the Database

### Admin Account (Pre-created)
- **Email:** admin@jobtracker.com
- **Password:** Admin@123
- **Type:** Administrator

### Sample Jobs (5 jobs)
1. Senior PHP Developer @ Tech Solutions Inc.
2. Frontend Developer (React) @ Creative Agency
3. Full Stack Developer @ StartupXYZ
4. DevOps Engineer @ Cloud Services Ltd.
5. UI/UX Designer @ Design Studio

## Common Issues

### Issue 1: "Table doesn't exist"
**Solution:** You didn't import the schema. Go back to Step 1.

### Issue 2: "Column not found: is_admin"
**Solution:** You have old database. Drop it and import fresh schema (Step 1).

### Issue 3: "Wrong email or password" for admin
**Solution:** Import the schema which creates the admin account (Step 1).

### Issue 4: Pages show blank or redirect loop
**Solution:** Clear browser cache, check if sessions are enabled in PHP.

## Files That Now Work

After importing the database, these will work without errors:

✅ index.php - Smart redirect
✅ home.php - Public job listings
✅ login.php - Universal login
✅ register.php - User registration
✅ user_dashboard.php - User dashboard
✅ admin_dashboard.php - Admin dashboard
✅ add.php - Redirects properly
✅ edit.php - Redirects properly
✅ delete.php - Redirects properly
✅ test_database.php - Database verification

## After Database Import Works

You can then create these additional features:

### Priority 1 (Users can't apply without these):
- apply_job.php
- view_application.php

### Priority 2 (Admin can't manage without these):
- admin_add_job.php
- admin_view_application.php
- admin_manage_applications.php

### Priority 3 (Nice to have):
- job_details.php
- admin_edit_job.php
- admin_users.php
- admin_analytics.php

---

## 🚨 DO THIS NOW! 🚨

1. ✅ Open phpMyAdmin
2. ✅ Import `complete_database_schema.sql`
3. ✅ Test login: admin@jobtracker.com / Admin@123
4. ✅ Register a test user
5. ✅ Confirm no errors

**Then tell me it worked, and I'll help you create the remaining features!**
