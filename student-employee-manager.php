<?php
/**
 * Plugin Name: Student/Employee Management Dashboard
 * Plugin URI: https://example.com/student-employee-manager
 * Description: A comprehensive admin dashboard for managing students and employees with attendance tracking, task management, and analytics.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * Text Domain: student-employee-manager
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SEM_VERSION', '1.0.0');
define('SEM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SEM_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once SEM_PLUGIN_DIR . 'includes/class-sem-database.php';
require_once SEM_PLUGIN_DIR . 'includes/class-sem-auth.php';
require_once SEM_PLUGIN_DIR . 'includes/class-sem-profile.php';
require_once SEM_PLUGIN_DIR . 'includes/class-sem-attendance.php';
require_once SEM_PLUGIN_DIR . 'includes/class-sem-tasks.php';
require_once SEM_PLUGIN_DIR . 'includes/class-sem-analytics.php';
require_once SEM_PLUGIN_DIR . 'includes/class-sem-admin.php';

// Main plugin class
class Student_Employee_Manager {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        register_activation_hook(__FILE__, array('SEM_Database', 'create_tables'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }
    
    public function load_textdomain() {
        load_plugin_textdomain('student-employee-manager', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function init() {
        // Initialize components
        SEM_Auth::get_instance();
        SEM_Profile::get_instance();
        SEM_Attendance::get_instance();
        SEM_Tasks::get_instance();
        SEM_Analytics::get_instance();
        SEM_Admin::get_instance();
    }
    
    public function enqueue_scripts() {
        wp_enqueue_style('sem-frontend-style', SEM_PLUGIN_URL . 'assets/css/frontend.css', array(), SEM_VERSION);
        wp_enqueue_script('sem-frontend-script', SEM_PLUGIN_URL . 'assets/js/frontend.js', array('jquery'), SEM_VERSION, true);
        wp_localize_script('sem-frontend-script', 'semAjax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('sem_nonce')
        ));
    }
    
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'student-employee-manager') !== false) {
            wp_enqueue_style('sem-admin-style', SEM_PLUGIN_URL . 'assets/css/admin.css', array(), SEM_VERSION);
            wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js', array(), '4.4.0', true);
            wp_enqueue_script('sem-admin-script', SEM_PLUGIN_URL . 'assets/js/admin.js', array('jquery', 'chart-js'), SEM_VERSION, true);
            wp_localize_script('sem-admin-script', 'semAjax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('sem_nonce')
            ));
        }
    }
    
    public function deactivate() {
        // Cleanup if needed
    }
}

// Initialize the plugin
Student_Employee_Manager::get_instance();

