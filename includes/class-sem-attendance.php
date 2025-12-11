<?php
/**
 * Attendance tracking class
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEM_Attendance {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_ajax_sem_check_in', array($this, 'handle_check_in'));
        add_action('wp_ajax_sem_check_out', array($this, 'handle_check_out'));
        add_action('wp_ajax_sem_get_attendance', array($this, 'get_attendance'));
    }
    
    public function handle_check_in() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        global $wpdb;
        $user_id = get_current_user_id();
        $date = current_time('Y-m-d');
        $check_in_time = current_time('H:i:s');
        
        $table = $wpdb->prefix . 'sem_attendance';
        
        // Check if already checked in today
        $existing = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE user_id = %d AND date = %s",
            $user_id,
            $date
        ));
        
        if ($existing) {
            wp_send_json_error(array('message' => __('You have already checked in today.', 'student-employee-manager')));
        }
        
        $result = $wpdb->insert(
            $table,
            array(
                'user_id' => $user_id,
                'date' => $date,
                'check_in' => $check_in_time,
                'status' => 'present'
            ),
            array('%d', '%s', '%s', '%s')
        );
        
        if ($result) {
            wp_send_json_success(array(
                'message' => __('Checked in successfully.', 'student-employee-manager'),
                'check_in_time' => $check_in_time
            ));
        } else {
            wp_send_json_error(array('message' => __('Failed to check in.', 'student-employee-manager')));
        }
    }
    
    public function handle_check_out() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        global $wpdb;
        $user_id = get_current_user_id();
        $date = current_time('Y-m-d');
        $check_out_time = current_time('H:i:s');
        
        $table = $wpdb->prefix . 'sem_attendance';
        
        $result = $wpdb->update(
            $table,
            array('check_out' => $check_out_time),
            array('user_id' => $user_id, 'date' => $date),
            array('%s'),
            array('%d', '%s')
        );
        
        if ($result !== false) {
            wp_send_json_success(array(
                'message' => __('Checked out successfully.', 'student-employee-manager'),
                'check_out_time' => $check_out_time
            ));
        } else {
            wp_send_json_error(array('message' => __('Failed to check out. Make sure you have checked in first.', 'student-employee-manager')));
        }
    }
    
    public function get_attendance() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        global $wpdb;
        $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : get_current_user_id();
        $start_date = isset($_POST['start_date']) ? sanitize_text_field($_POST['start_date']) : date('Y-m-d', strtotime('-30 days'));
        $end_date = isset($_POST['end_date']) ? sanitize_text_field($_POST['end_date']) : current_time('Y-m-d');
        
        $table = $wpdb->prefix . 'sem_attendance';
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table WHERE user_id = %d AND date BETWEEN %s AND %s ORDER BY date DESC",
            $user_id,
            $start_date,
            $end_date
        ));
        
        wp_send_json_success(array('attendance' => $results));
    }
    
    public function get_today_attendance($user_id = null) {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'sem_attendance';
        $date = current_time('Y-m-d');
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE user_id = %d AND date = %s",
            $user_id,
            $date
        ));
    }
    
    public function get_attendance_stats($user_id = null, $start_date = null, $end_date = null) {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        
        if (!$start_date) {
            $start_date = date('Y-m-d', strtotime('-30 days'));
        }
        
        if (!$end_date) {
            $end_date = current_time('Y-m-d');
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'sem_attendance';
        
        $total = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE user_id = %d AND date BETWEEN %s AND %s",
            $user_id,
            $start_date,
            $end_date
        ));
        
        $present = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE user_id = %d AND date BETWEEN %s AND %s AND status = 'present'",
            $user_id,
            $start_date,
            $end_date
        ));
        
        return array(
            'total' => intval($total),
            'present' => intval($present),
            'absent' => intval($total) - intval($present)
        );
    }
}

