# Plugin Location & Structure Guide

## 📍 Current Location

Your plugin is currently located at:
```
D:\Fun\New folder\
```

This entire folder **IS** the WordPress plugin!

## 📦 What is This Plugin?

This is a **WordPress Plugin** called **"Student/Employee Management Dashboard"**. 

It's a complete system that adds:
- User registration and login
- Profile management
- Attendance tracking
- Task management
- Analytics dashboard

to any WordPress website.

## 🗂️ Plugin Structure

Here's what's inside your plugin folder:

```
D:\Fun\New folder\                    ← THIS IS THE PLUGIN FOLDER
│
├── student-employee-manager.php      ← MAIN PLUGIN FILE (WordPress reads this first)
│
├── includes\                         ← Core functionality classes
│   ├── class-sem-database.php        (Database operations)
│   ├── class-sem-auth.php            (Login/Registration)
│   ├── class-sem-profile.php         (Profile management)
│   ├── class-sem-attendance.php      (Attendance tracking)
│   ├── class-sem-tasks.php           (Task management)
│   ├── class-sem-analytics.php       (Analytics data)
│   └── class-sem-admin.php           (Admin dashboard)
│
├── templates\                        ← Dashboard page templates
│   ├── dashboard.php                 (Main dashboard)
│   ├── profile.php                   (Profile page)
│   ├── attendance.php                (Attendance page)
│   ├── tasks.php                     (Tasks page)
│   └── analytics.php                 (Analytics page)
│
├── assets\                           ← CSS and JavaScript files
│   ├── css\
│   │   ├── admin.css                (Admin dashboard styles)
│   │   └── frontend.css              (Login/Register form styles)
│   └── js\
│       ├── admin.js                  (Dashboard functionality)
│       └── frontend.js              (Login/Register functionality)
│
├── README.md                         ← Documentation
├── SETUP.md                          ← Setup instructions
└── PLUGIN_LOCATION.md               ← This file
```

## 🎯 Where Does It Need to Go?

To use this plugin, you need to **copy the entire folder** to your WordPress installation:

### WordPress Installation Path:
```
wp-content/
└── plugins/
    └── student-employee-manager/     ← Copy your entire folder here
        ├── student-employee-manager.php
        ├── includes/
        ├── templates/
        ├── assets/
        └── ...
```

### Example Full Paths:

**If using XAMPP:**
```
C:\xampp\htdocs\wordpress\wp-content\plugins\student-employee-manager\
```

**If using Local by Flywheel:**
```
C:\Users\YourName\Local Sites\yoursite\app\public\wp-content\plugins\student-employee-manager\
```

**If using MAMP (Mac):**
```
/Applications/MAMP/htdocs/wordpress/wp-content/plugins/student-employee-manager/
```

## 📋 Step-by-Step: Moving the Plugin

### Option 1: Manual Copy (Easiest)

1. **Navigate to your WordPress plugins folder:**
   - Open File Explorer
   - Go to: `C:\xampp\htdocs\wordpress\wp-content\plugins\` (or your WordPress path)

2. **Copy the entire folder:**
   - Copy the folder `D:\Fun\New folder\`
   - Paste it into the plugins directory
   - **Rename it** to `student-employee-manager` (remove spaces, easier to work with)

3. **Result:**
   ```
   wp-content/plugins/student-employee-manager/
   ```

### Option 2: Rename First, Then Copy

1. **Rename the current folder:**
   - Right-click `D:\Fun\New folder\`
   - Rename to `student-employee-manager`

2. **Copy to WordPress:**
   - Copy `D:\Fun\New folder\student-employee-manager\`
   - Paste to `wp-content/plugins/`

## ✅ Verification

After copying, your WordPress should have:

```
wordpress/
├── wp-content/
│   └── plugins/
│       └── student-employee-manager/  ← Your plugin (should match this structure)
│           ├── student-employee-manager.php  ← Must exist!
│           ├── includes/
│           ├── templates/
│           └── assets/
```

## 🔍 How WordPress Recognizes It

WordPress identifies this as a plugin because of the **main plugin file**:
- **File:** `student-employee-manager.php`
- **Contains:** Plugin header with name, version, description
- **Location:** Must be in the root of the plugin folder

When WordPress scans the `plugins/` folder, it reads this file and shows:
- **Plugin Name:** "Student/Employee Management Dashboard"
- **Description:** "A comprehensive admin dashboard..."
- **Version:** 1.0.0

## 🚀 Quick Checklist

- [ ] Plugin folder is in `wp-content/plugins/`
- [ ] Folder is named `student-employee-manager` (or any name, but no spaces recommended)
- [ ] `student-employee-manager.php` exists in the root of the folder
- [ ] All subfolders (`includes/`, `templates/`, `assets/`) are present
- [ ] WordPress is installed and running
- [ ] You can see the plugin in WordPress Admin → Plugins

## 💡 Important Notes

1. **The entire folder is the plugin** - Don't just copy individual files
2. **Keep the folder structure** - WordPress expects files in specific locations
3. **Main file must be in root** - `student-employee-manager.php` must be directly in the plugin folder
4. **Folder name can be anything** - But `student-employee-manager` is recommended

## 🆘 Troubleshooting

**"Plugin doesn't appear in WordPress"**
- Check folder is in `wp-content/plugins/`
- Verify `student-employee-manager.php` exists in the folder root
- Check file permissions

**"Plugin shows errors"**
- Ensure all subfolders (`includes/`, `templates/`, `assets/`) are copied
- Check WordPress error log

**"Can't find wp-content folder"**
- You need to install WordPress first
- See SETUP.md for WordPress installation instructions

