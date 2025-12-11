<?php
/**
 * Database management class
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEM_Database {
    
    public static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Custom users table (extends WordPress users)
        $table_users = $wpdb->prefix . 'sem_users';
        $sql_users = "CREATE TABLE IF NOT EXISTS $table_users (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            wp_user_id bigint(20) NOT NULL,
            user_type varchar(20) NOT NULL DEFAULT 'student',
            first_name varchar(100) NOT NULL,
            last_name varchar(100) NOT NULL,
            phone varchar(20),
            address text,
            date_of_birth date,
            employee_id varchar(50),
            department varchar(100),
            position varchar(100),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY wp_user_id (wp_user_id),
            KEY user_type (user_type)
        ) $charset_collate;";
        
        // Attendance table
        $table_attendance = $wpdb->prefix . 'sem_attendance';
        $sql_attendance = "CREATE TABLE IF NOT EXISTS $table_attendance (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            date date NOT NULL,
            check_in time,
            check_out time,
            status varchar(20) DEFAULT 'present',
            notes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY date (date),
            UNIQUE KEY user_date (user_id, date)
        ) $charset_collate;";
        
        // Tasks table
        $table_tasks = $wpdb->prefix . 'sem_tasks';
        $sql_tasks = "CREATE TABLE IF NOT EXISTS $table_tasks (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            title varchar(255) NOT NULL,
            description text,
            assigned_to bigint(20) NOT NULL,
            assigned_by bigint(20) NOT NULL,
            status varchar(20) DEFAULT 'pending',
            priority varchar(20) DEFAULT 'medium',
            due_date date,
            completed_at datetime,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY assigned_to (assigned_to),
            KEY assigned_by (assigned_by),
            KEY status (status)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_users);
        dbDelta($sql_attendance);
        dbDelta($sql_tasks);
    }
    
    public static function get_user_data($wp_user_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'sem_users';
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE wp_user_id = %d",
            $wp_user_id
        ));
    }
    
    public static function save_user_data($wp_user_id, $data) {
        global $wpdb;
        $table = $wpdb->prefix . 'sem_users';
        
        $existing = self::get_user_data($wp_user_id);
        
        if ($existing) {
            return $wpdb->update(
                $table,
                $data,
                array('wp_user_id' => $wp_user_id)
            );
        } else {
            $data['wp_user_id'] = $wp_user_id;
            return $wpdb->insert($table, $data);
        }
    }
}

