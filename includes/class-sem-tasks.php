<?php
/**
 * Task management class
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEM_Tasks {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_ajax_sem_create_task', array($this, 'handle_create_task'));
        add_action('wp_ajax_sem_update_task', array($this, 'handle_update_task'));
        add_action('wp_ajax_sem_delete_task', array($this, 'handle_delete_task'));
        add_action('wp_ajax_sem_get_tasks', array($this, 'get_tasks'));
        add_action('wp_ajax_sem_complete_task', array($this, 'handle_complete_task'));
    }
    
    public function handle_create_task() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        $title = sanitize_text_field($_POST['title'] ?? '');
        $description = sanitize_textarea_field($_POST['description'] ?? '');
        $assigned_to = intval($_POST['assigned_to'] ?? get_current_user_id());
        $priority = sanitize_text_field($_POST['priority'] ?? 'medium');
        $due_date = sanitize_text_field($_POST['due_date'] ?? '');
        
        if (empty($title)) {
            wp_send_json_error(array('message' => __('Title is required.', 'student-employee-manager')));
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'sem_tasks';
        
        $result = $wpdb->insert(
            $table,
            array(
                'title' => $title,
                'description' => $description,
                'assigned_to' => $assigned_to,
                'assigned_by' => get_current_user_id(),
                'priority' => $priority,
                'due_date' => $due_date ? $due_date : null,
                'status' => 'pending'
            ),
            array('%s', '%s', '%d', '%d', '%s', '%s', '%s')
        );
        
        if ($result) {
            wp_send_json_success(array('message' => __('Task created successfully.', 'student-employee-manager')));
        } else {
            wp_send_json_error(array('message' => __('Failed to create task.', 'student-employee-manager')));
        }
    }
    
    public function handle_update_task() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        $task_id = intval($_POST['task_id'] ?? 0);
        $title = sanitize_text_field($_POST['title'] ?? '');
        $description = sanitize_textarea_field($_POST['description'] ?? '');
        $priority = sanitize_text_field($_POST['priority'] ?? 'medium');
        $due_date = sanitize_text_field($_POST['due_date'] ?? '');
        $status = sanitize_text_field($_POST['status'] ?? 'pending');
        
        if (empty($task_id)) {
            wp_send_json_error(array('message' => __('Task ID is required.', 'student-employee-manager')));
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'sem_tasks';
        
        $data = array();
        if (!empty($title)) $data['title'] = $title;
        if (isset($_POST['description'])) $data['description'] = $description;
        if (!empty($priority)) $data['priority'] = $priority;
        if (isset($_POST['due_date'])) $data['due_date'] = $due_date ? $due_date : null;
        if (!empty($status)) $data['status'] = $status;
        
        $result = $wpdb->update(
            $table,
            $data,
            array('id' => $task_id),
            null,
            array('%d')
        );
        
        if ($result !== false) {
            wp_send_json_success(array('message' => __('Task updated successfully.', 'student-employee-manager')));
        } else {
            wp_send_json_error(array('message' => __('Failed to update task.', 'student-employee-manager')));
        }
    }
    
    public function handle_complete_task() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        $task_id = intval($_POST['task_id'] ?? 0);
        
        if (empty($task_id)) {
            wp_send_json_error(array('message' => __('Task ID is required.', 'student-employee-manager')));
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'sem_tasks';
        
        $result = $wpdb->update(
            $table,
            array(
                'status' => 'completed',
                'completed_at' => current_time('mysql')
            ),
            array('id' => $task_id),
            array('%s', '%s'),
            array('%d')
        );
        
        if ($result !== false) {
            wp_send_json_success(array('message' => __('Task marked as completed.', 'student-employee-manager')));
        } else {
            wp_send_json_error(array('message' => __('Failed to complete task.', 'student-employee-manager')));
        }
    }
    
    public function handle_delete_task() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        $task_id = intval($_POST['task_id'] ?? 0);
        
        if (empty($task_id)) {
            wp_send_json_error(array('message' => __('Task ID is required.', 'student-employee-manager')));
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'sem_tasks';
        
        $result = $wpdb->delete($table, array('id' => $task_id), array('%d'));
        
        if ($result) {
            wp_send_json_success(array('message' => __('Task deleted successfully.', 'student-employee-manager')));
        } else {
            wp_send_json_error(array('message' => __('Failed to delete task.', 'student-employee-manager')));
        }
    }
    
    public function get_tasks() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        global $wpdb;
        $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : get_current_user_id();
        $status = isset($_POST['status']) ? sanitize_text_field($_POST['status']) : '';
        
        $table = $wpdb->prefix . 'sem_tasks';
        
        $where = array('assigned_to' => $user_id);
        if (!empty($status)) {
            $where['status'] = $status;
        }
        
        $query = "SELECT * FROM $table WHERE assigned_to = %d";
        $params = array($user_id);
        
        if (!empty($status)) {
            $query .= " AND status = %s";
            $params[] = $status;
        }
        
        $query .= " ORDER BY created_at DESC";
        
        $results = $wpdb->get_results($wpdb->prepare($query, $params));
        
        wp_send_json_success(array('tasks' => $results));
    }
    
    public function get_task_stats($user_id = null) {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        
        global $wpdb;
        $table = $wpdb->prefix . 'sem_tasks';
        
        $total = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE assigned_to = %d",
            $user_id
        ));
        
        $completed = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE assigned_to = %d AND status = 'completed'",
            $user_id
        ));
        
        $pending = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE assigned_to = %d AND status = 'pending'",
            $user_id
        ));
        
        return array(
            'total' => intval($total),
            'completed' => intval($completed),
            'pending' => intval($pending)
        );
    }
}

