<?php
/**
 * Admin dashboard class
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEM_Admin {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            __('Student/Employee Manager', 'student-employee-manager'),
            __('SEM Dashboard', 'student-employee-manager'),
            'read',
            'student-employee-manager',
            array($this, 'render_dashboard'),
            'dashicons-groups',
            30
        );
        
        add_submenu_page(
            'student-employee-manager',
            __('Profile', 'student-employee-manager'),
            __('Profile', 'student-employee-manager'),
            'read',
            'sem-profile',
            array($this, 'render_profile')
        );
        
        add_submenu_page(
            'student-employee-manager',
            __('Attendance', 'student-employee-manager'),
            __('Attendance', 'student-employee-manager'),
            'read',
            'sem-attendance',
            array($this, 'render_attendance')
        );
        
        add_submenu_page(
            'student-employee-manager',
            __('Tasks', 'student-employee-manager'),
            __('Tasks', 'student-employee-manager'),
            'read',
            'sem-tasks',
            array($this, 'render_tasks')
        );
        
        add_submenu_page(
            'student-employee-manager',
            __('Analytics', 'student-employee-manager'),
            __('Analytics', 'student-employee-manager'),
            'read',
            'sem-analytics',
            array($this, 'render_analytics')
        );
    }
    
    public function render_dashboard() {
        $profile = SEM_Profile::get_instance()->get_profile_data();
        $today_attendance = SEM_Attendance::get_instance()->get_today_attendance();
        $task_stats = SEM_Tasks::get_instance()->get_task_stats();
        $attendance_stats = SEM_Attendance::get_instance()->get_attendance_stats();
        
        include SEM_PLUGIN_DIR . 'templates/dashboard.php';
    }
    
    public function render_profile() {
        $profile = SEM_Profile::get_instance()->get_profile_data();
        include SEM_PLUGIN_DIR . 'templates/profile.php';
    }
    
    public function render_attendance() {
        $today_attendance = SEM_Attendance::get_instance()->get_today_attendance();
        include SEM_PLUGIN_DIR . 'templates/attendance.php';
    }
    
    public function render_tasks() {
        include SEM_PLUGIN_DIR . 'templates/tasks.php';
    }
    
    public function render_analytics() {
        include SEM_PLUGIN_DIR . 'templates/analytics.php';
    }
}

