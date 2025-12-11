# Student/Employee Management Dashboard - WordPress Plugin

A comprehensive WordPress plugin for managing students and employees with attendance tracking, task management, and analytics.

## Features

⭐ **Custom Authentication**
- Registration system with user type selection (Student/Employee)
- Custom login functionality
- Secure authentication using WordPress nonces

⭐ **Profile Management**
- Personal information management
- Employee-specific fields (Employee ID, Department, Position)
- Real-time profile updates

⭐ **Attendance Tracker**
- Check-in/Check-out functionality
- Attendance history with date range filtering
- Daily attendance status tracking

⭐ **Task Management**
- Create, update, and delete tasks
- Task assignment to users
- Priority levels (Low, Medium, High)
- Due date tracking
- Task completion status

⭐ **Analytics Dashboard**
- Chart.js integration for visual analytics
- Attendance overview charts
- Task completion statistics
- Daily attendance trends
- Task status distribution

## Prerequisites

Before running this plugin, ensure you have:

- **WordPress** 5.0 or higher installed
- **PHP** 7.4 or higher
- **MySQL** 5.6 or higher (or MariaDB equivalent)
- A web server (Apache/Nginx) or local development environment (XAMPP, WAMP, MAMP, or Local by Flywheel)

## How to Run the Project

### Option 1: Using Local WordPress Installation

#### Step 1: Set Up WordPress

1. **Download WordPress** from [wordpress.org](https://wordpress.org/download/)
2. **Extract WordPress** to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\`
   - **WAMP**: `C:\wamp64\www\`
   - **MAMP**: `/Applications/MAMP/htdocs/`
   - **Local by Flywheel**: Automatically managed

3. **Create a Database**:
   - Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
   - Create a new database (e.g., `wordpress_db`)
   - Note the database name, username, and password

4. **Install WordPress**:
   - Navigate to `http://localhost/your-wordpress-folder` in your browser
   - Follow the WordPress installation wizard
   - Enter your database credentials
   - Complete the installation

#### Step 2: Install the Plugin

1. **Copy the Plugin Folder**:
   - Navigate to your WordPress installation directory
   - Go to `wp-content/plugins/`
   - Copy the entire `student-employee-manager` folder (or the folder containing all plugin files) to this location
   - The path should be: `wp-content/plugins/student-employee-manager/`

2. **Activate the Plugin**:
   - Log in to WordPress Admin (`http://localhost/your-wordpress-folder/wp-admin`)
   - Go to **Plugins** → **Installed Plugins**
   - Find "Student/Employee Management Dashboard"
   - Click **Activate**
   - The plugin will automatically create the required database tables

#### Step 3: Set Up Registration and Login Pages

1. **Create Registration Page**:
   - Go to **Pages** → **Add New**
   - Title: "Register" or "Sign Up"
   - Add shortcode: `[sem_register]`
   - Click **Publish**

2. **Create Login Page**:
   - Go to **Pages** → **Add New**
   - Title: "Login" or "Sign In"
   - Add shortcode: `[sem_login]`
   - Click **Publish**

3. **Optional: Create a Home/Dashboard Page**:
   - You can link to the dashboard or set up a redirect after login

#### Step 4: Access the Dashboard

1. **Register a New User**:
   - Visit your registration page
   - Fill in the form (Username, Email, Password, Name, User Type)
   - Click Register
   - You'll be automatically logged in and redirected to the dashboard

2. **Or Login**:
   - Visit your login page
   - Enter credentials
   - Click Login

3. **Access Dashboard**:
   - Once logged in, go to WordPress Admin
   - Look for **"SEM Dashboard"** in the left sidebar menu
   - Or directly visit: `http://localhost/your-wordpress-folder/wp-admin/admin.php?page=student-employee-manager`

### Option 2: Using Existing WordPress Site

If you already have a WordPress site:

1. **Upload Plugin via FTP**:
   - Connect to your server via FTP
   - Navigate to `wp-content/plugins/`
   - Upload the `student-employee-manager` folder

2. **Or Upload via WordPress Admin**:
   - Go to **Plugins** → **Add New** → **Upload Plugin**
   - Select the plugin zip file (if you zip the folder)
   - Click **Install Now** → **Activate**

3. Follow **Step 3** and **Step 4** from Option 1

### Option 3: Using WordPress CLI (Advanced)

```bash
# Navigate to WordPress directory
cd /path/to/wordpress

# Copy plugin to plugins directory
cp -r student-employee-manager wp-content/plugins/

# Activate plugin
wp plugin activate student-employee-manager
```

## Testing the Plugin

After installation, test each feature:

1. **Registration & Login**:
   - Visit registration page
   - Create a test account (try both Student and Employee types)
   - Log out and log back in

2. **Profile Management**:
   - Go to **SEM Dashboard** → **Profile**
   - Update your information
   - Save and verify changes

3. **Attendance**:
   - Go to **SEM Dashboard** → **Attendance**
   - Click **Check In**
   - Later, click **Check Out**
   - View attendance history

4. **Tasks**:
   - Go to **SEM Dashboard** → **Tasks**
   - Click **Add New Task**
   - Create a task with priority and due date
   - Mark it as completed
   - Delete a task

5. **Analytics**:
   - Go to **SEM Dashboard** → **Analytics**
   - View charts and statistics
   - Change the time period filter

## Troubleshooting

### Plugin Not Appearing in Admin Menu
- Ensure you're logged in as a user (not just administrator)
- Check if the plugin is activated
- Clear browser cache

### Database Tables Not Created
- Deactivate and reactivate the plugin
- Check WordPress error logs
- Verify database permissions

### AJAX Errors
- Ensure you're logged in
- Check browser console for JavaScript errors
- Verify `admin-ajax.php` is accessible

### Charts Not Displaying
- Check internet connection (Chart.js loads from CDN)
- Verify JavaScript is enabled in browser
- Check browser console for errors

## Quick Start Checklist

- [ ] WordPress installed and running
- [ ] Plugin folder copied to `wp-content/plugins/`
- [ ] Plugin activated in WordPress admin
- [ ] Registration page created with `[sem_register]` shortcode
- [ ] Login page created with `[sem_login]` shortcode
- [ ] Test user account created
- [ ] Dashboard accessible via admin menu
- [ ] All features tested and working

## Usage

### Registration & Login

Use the following shortcodes on any page:

```
[sem_register] - Display registration form
[sem_login] - Display login form
```

### Dashboard Access

Once logged in, users can access the dashboard via:
- WordPress Admin Menu → SEM Dashboard
- Direct URL: `/wp-admin/admin.php?page=student-employee-manager`

### Dashboard Sections

1. **Dashboard** - Overview with quick stats and actions
2. **Profile** - Manage personal and employee information
3. **Attendance** - Check in/out and view attendance history
4. **Tasks** - Create and manage tasks
5. **Analytics** - View charts and statistics

## Database Tables

The plugin creates three custom tables:

1. `wp_sem_users` - Extended user information
2. `wp_sem_attendance` - Attendance records
3. `wp_sem_tasks` - Task assignments and tracking

## Technical Details

- **PHP Version**: 7.4+
- **WordPress Version**: 5.0+
- **Dependencies**: Chart.js 4.4.0 (loaded via CDN)
- **AJAX**: All interactions use WordPress AJAX API
- **Security**: WordPress nonces for all AJAX requests

## File Structure

```
student-employee-manager/
├── student-employee-manager.php (Main plugin file)
├── includes/
│   ├── class-sem-database.php
│   ├── class-sem-auth.php
│   ├── class-sem-profile.php
│   ├── class-sem-attendance.php
│   ├── class-sem-tasks.php
│   ├── class-sem-analytics.php
│   └── class-sem-admin.php
├── templates/
│   ├── dashboard.php
│   ├── profile.php
│   ├── attendance.php
│   ├── tasks.php
│   └── analytics.php
├── assets/
│   ├── css/
│   │   ├── admin.css
│   │   └── frontend.css
│   └── js/
│       ├── admin.js
│       └── frontend.js
└── README.md
```

## Customization

All styles can be customized by modifying the CSS files in the `assets/css/` directory. The plugin uses WordPress admin color scheme for consistency.

## Security

- All user inputs are sanitized
- WordPress nonces for CSRF protection
- Capability checks for user permissions
- Prepared statements for database queries

## Support

For issues or feature requests, please contact the plugin developer.

## License

GPL v2 or later

