<?php
/**
 * Analytics class
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEM_Analytics {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_ajax_sem_get_analytics', array($this, 'get_analytics_data'));
    }
    
    public function get_analytics_data() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : get_current_user_id();
        $period = isset($_POST['period']) ? sanitize_text_field($_POST['period']) : '30';
        
        $start_date = date('Y-m-d', strtotime("-{$period} days"));
        $end_date = current_time('Y-m-d');
        
        // Attendance data
        $attendance_stats = SEM_Attendance::get_instance()->get_attendance_stats($user_id, $start_date, $end_date);
        
        // Task data
        $task_stats = SEM_Tasks::get_instance()->get_task_stats($user_id);
        
        // Daily attendance chart data
        $daily_attendance = $this->get_daily_attendance_data($user_id, $start_date, $end_date);
        
        // Task completion over time
        $task_completion = $this->get_task_completion_data($user_id, $start_date, $end_date);
        
        wp_send_json_success(array(
            'attendance' => $attendance_stats,
            'tasks' => $task_stats,
            'daily_attendance' => $daily_attendance,
            'task_completion' => $task_completion
        ));
    }
    
    private function get_daily_attendance_data($user_id, $start_date, $end_date) {
        global $wpdb;
        $table = $wpdb->prefix . 'sem_attendance';
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT date, status FROM $table WHERE user_id = %d AND date BETWEEN %s AND %s ORDER BY date ASC",
            $user_id,
            $start_date,
            $end_date
        ));
        
        $data = array();
        foreach ($results as $row) {
            $data[] = array(
                'date' => $row->date,
                'status' => $row->status
            );
        }
        
        return $data;
    }
    
    private function get_task_completion_data($user_id, $start_date, $end_date) {
        global $wpdb;
        $table = $wpdb->prefix . 'sem_tasks';
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT DATE(completed_at) as date, COUNT(*) as count FROM $table 
             WHERE assigned_to = %d AND status = 'completed' 
             AND completed_at BETWEEN %s AND %s 
             GROUP BY DATE(completed_at) ORDER BY date ASC",
            $user_id,
            $start_date . ' 00:00:00',
            $end_date . ' 23:59:59'
        ));
        
        $data = array();
        foreach ($results as $row) {
            $data[] = array(
                'date' => $row->date,
                'count' => intval($row->count)
            );
        }
        
        return $data;
    }
}

