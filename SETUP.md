# Quick Setup Guide

## 🚀 Fastest Way to Get Started

### Using Local by Flywheel (Recommended for Beginners)

1. **Download Local by Flywheel**: https://localwp.com/
2. **Install and Create a New Site**:
   - Click "Create a new site"
   - Choose a site name (e.g., "Student Manager")
   - Choose environment: "Preferred" (PHP 7.4+, MySQL 8.0)
   - Create admin user and password
   - Click "Add Site"

3. **Install the Plugin**:
   - Right-click your site → "Open Site Shell"
   - Navigate to plugins: `cd wp-content/plugins`
   - Copy your plugin folder here
   - Or use the file manager in Local

4. **Activate Plugin**:
   - Click "WP Admin" button in Local
   - Go to Plugins → Activate "Student/Employee Management Dashboard"

5. **Create Pages**:
   - Pages → Add New → Title: "Register" → Add `[sem_register]` → Publish
   - Pages → Add New → Title: "Login" → Add `[sem_login]` → Publish

6. **Done!** Visit your registration page and create an account.

---

### Using XAMPP (Windows)

1. **Download XAMPP**: https://www.apachefriends.org/
2. **Install XAMPP** to `C:\xampp`
3. **Start Apache and MySQL** from XAMPP Control Panel
4. **Download WordPress**:
   - Extract to `C:\xampp\htdocs\wordpress`
5. **Create Database**:
   - Open `http://localhost/phpmyadmin`
   - Create database: `wordpress_db`
6. **Install WordPress**:
   - Visit `http://localhost/wordpress`
   - Follow installation wizard
7. **Install Plugin**:
   - Copy plugin folder to `C:\xampp\htdocs\wordpress\wp-content\plugins\student-employee-manager`
   - Activate in WordPress admin
8. **Create Pages** with shortcodes (see above)

---

### Using MAMP (Mac)

1. **Download MAMP**: https://www.mamp.info/
2. **Start MAMP** servers
3. **Download WordPress** and extract to `/Applications/MAMP/htdocs/wordpress`
4. **Create Database** via phpMyAdmin at `http://localhost:8888/phpMyAdmin`
5. **Install WordPress** at `http://localhost:8888/wordpress`
6. **Install Plugin** in `wp-content/plugins/`
7. **Activate and create pages**

---

## 📋 File Structure After Installation

Your WordPress installation should look like this:

```
wordpress/
├── wp-content/
│   └── plugins/
│       └── student-employee-manager/  ← Your plugin folder
│           ├── student-employee-manager.php
│           ├── includes/
│           ├── templates/
│           ├── assets/
│           └── README.md
├── wp-admin/
├── wp-includes/
└── ... (other WordPress files)
```

---

## 🔗 Important URLs

After setup, these URLs will be available:

- **WordPress Admin**: `http://localhost/wordpress/wp-admin`
- **Registration Page**: `http://localhost/wordpress/register` (your page)
- **Login Page**: `http://localhost/wordpress/login` (your page)
- **Dashboard**: `http://localhost/wordpress/wp-admin/admin.php?page=student-employee-manager`

---

## ✅ Verification Steps

1. **Check Plugin Activation**:
   - WordPress Admin → Plugins
   - "Student/Employee Management Dashboard" should show "Active"

2. **Check Database Tables**:
   - Open phpMyAdmin
   - Select your WordPress database
   - Look for tables: `wp_sem_users`, `wp_sem_attendance`, `wp_sem_tasks`

3. **Test Registration**:
   - Visit registration page
   - Fill form and submit
   - Should redirect to dashboard

4. **Test Dashboard**:
   - After login, check admin menu for "SEM Dashboard"
   - All menu items should be visible

---

## 🆘 Common Issues

**"Plugin could not be activated"**
- Check PHP version (needs 7.4+)
- Check WordPress version (needs 5.0+)
- Check file permissions

**"Page not found"**
- Go to Settings → Permalinks → Click "Save Changes"

**"Charts not showing"**
- Check internet connection (Chart.js loads from CDN)
- Check browser console for errors

**"AJAX errors"**
- Ensure you're logged in
- Check that `admin-ajax.php` is accessible

---

## 📞 Need Help?

1. Check WordPress debug log: `wp-content/debug.log`
2. Enable WordPress debugging in `wp-config.php`:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   ```
3. Check browser console (F12) for JavaScript errors

