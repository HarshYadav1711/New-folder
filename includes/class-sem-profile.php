<?php
/**
 * Profile management class
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEM_Profile {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_ajax_sem_update_profile', array($this, 'handle_update_profile'));
    }
    
    public function handle_update_profile() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('You must be logged in.', 'student-employee-manager')));
        }
        
        $user_id = get_current_user_id();
        $data = array();
        
        if (isset($_POST['first_name'])) {
            $data['first_name'] = sanitize_text_field($_POST['first_name']);
            wp_update_user(array('ID' => $user_id, 'first_name' => $data['first_name']));
        }
        
        if (isset($_POST['last_name'])) {
            $data['last_name'] = sanitize_text_field($_POST['last_name']);
            wp_update_user(array('ID' => $user_id, 'last_name' => $data['last_name']));
        }
        
        if (isset($_POST['phone'])) {
            $data['phone'] = sanitize_text_field($_POST['phone']);
        }
        
        if (isset($_POST['address'])) {
            $data['address'] = sanitize_textarea_field($_POST['address']);
        }
        
        if (isset($_POST['date_of_birth'])) {
            $data['date_of_birth'] = sanitize_text_field($_POST['date_of_birth']);
        }
        
        if (isset($_POST['employee_id'])) {
            $data['employee_id'] = sanitize_text_field($_POST['employee_id']);
        }
        
        if (isset($_POST['department'])) {
            $data['department'] = sanitize_text_field($_POST['department']);
        }
        
        if (isset($_POST['position'])) {
            $data['position'] = sanitize_text_field($_POST['position']);
        }
        
        if (isset($_POST['email'])) {
            wp_update_user(array('ID' => $user_id, 'user_email' => sanitize_email($_POST['email'])));
        }
        
        SEM_Database::save_user_data($user_id, $data);
        
        wp_send_json_success(array('message' => __('Profile updated successfully.', 'student-employee-manager')));
    }
    
    public function get_profile_data($user_id = null) {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        
        $user_data = SEM_Database::get_user_data($user_id);
        $wp_user = get_userdata($user_id);
        
        return array(
            'wp_user_id' => $user_id,
            'username' => $wp_user->user_login,
            'email' => $wp_user->user_email,
            'first_name' => $user_data->first_name ?? $wp_user->first_name ?? '',
            'last_name' => $user_data->last_name ?? $wp_user->last_name ?? '',
            'phone' => $user_data->phone ?? '',
            'address' => $user_data->address ?? '',
            'date_of_birth' => $user_data->date_of_birth ?? '',
            'user_type' => $user_data->user_type ?? 'student',
            'employee_id' => $user_data->employee_id ?? '',
            'department' => $user_data->department ?? '',
            'position' => $user_data->position ?? ''
        );
    }
}

