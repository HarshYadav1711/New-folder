<?php
/**
 * Custom authentication class
 */

if (!defined('ABSPATH')) {
    exit;
}

class SEM_Auth {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_ajax_sem_register', array($this, 'handle_registration'));
        add_action('wp_ajax_nopriv_sem_register', array($this, 'handle_registration'));
        add_action('wp_ajax_sem_login', array($this, 'handle_login'));
        add_action('wp_ajax_nopriv_sem_login', array($this, 'handle_login'));
        add_action('wp_ajax_sem_logout', array($this, 'handle_logout'));
        
        add_shortcode('sem_register', array($this, 'render_register_form'));
        add_shortcode('sem_login', array($this, 'render_login_form'));
    }
    
    public function handle_registration() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        $username = sanitize_user($_POST['username'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $first_name = sanitize_text_field($_POST['first_name'] ?? '');
        $last_name = sanitize_text_field($_POST['last_name'] ?? '');
        $user_type = sanitize_text_field($_POST['user_type'] ?? 'student');
        
        if (empty($username) || empty($email) || empty($password)) {
            wp_send_json_error(array('message' => __('All fields are required.', 'student-employee-manager')));
        }
        
        if (username_exists($username)) {
            wp_send_json_error(array('message' => __('Username already exists.', 'student-employee-manager')));
        }
        
        if (email_exists($email)) {
            wp_send_json_error(array('message' => __('Email already exists.', 'student-employee-manager')));
        }
        
        $user_id = wp_create_user($username, $password, $email);
        
        if (is_wp_error($user_id)) {
            wp_send_json_error(array('message' => $user_id->get_error_message()));
        }
        
        // Update user meta
        wp_update_user(array(
            'ID' => $user_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'display_name' => $first_name . ' ' . $last_name
        ));
        
        // Save to custom table
        SEM_Database::save_user_data($user_id, array(
            'user_type' => $user_type,
            'first_name' => $first_name,
            'last_name' => $last_name
        ));
        
        // Auto login
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id);
        
        wp_send_json_success(array(
            'message' => __('Registration successful!', 'student-employee-manager'),
            'redirect' => admin_url('admin.php?page=student-employee-manager')
        ));
    }
    
    public function handle_login() {
        check_ajax_referer('sem_nonce', 'nonce');
        
        $username = sanitize_user($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']) ? true : false;
        
        if (empty($username) || empty($password)) {
            wp_send_json_error(array('message' => __('Username and password are required.', 'student-employee-manager')));
        }
        
        $user = wp_authenticate($username, $password);
        
        if (is_wp_error($user)) {
            wp_send_json_error(array('message' => __('Invalid username or password.', 'student-employee-manager')));
        }
        
        wp_set_current_user($user->ID);
        wp_set_auth_cookie($user->ID, $remember);
        
        wp_send_json_success(array(
            'message' => __('Login successful!', 'student-employee-manager'),
            'redirect' => admin_url('admin.php?page=student-employee-manager')
        ));
    }
    
    public function handle_logout() {
        check_ajax_referer('sem_nonce', 'nonce');
        wp_logout();
        wp_send_json_success(array('message' => __('Logged out successfully.', 'student-employee-manager')));
    }
    
    public function render_register_form($atts) {
        if (is_user_logged_in()) {
            return '<p>' . __('You are already logged in.', 'student-employee-manager') . '</p>';
        }
        
        ob_start();
        ?>
        <div class="sem-auth-form sem-register-form">
            <h2><?php _e('Register', 'student-employee-manager'); ?></h2>
            <form id="sem-register-form">
                <div class="form-group">
                    <label for="reg-username"><?php _e('Username', 'student-employee-manager'); ?> *</label>
                    <input type="text" id="reg-username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="reg-email"><?php _e('Email', 'student-employee-manager'); ?> *</label>
                    <input type="email" id="reg-email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="reg-password"><?php _e('Password', 'student-employee-manager'); ?> *</label>
                    <input type="password" id="reg-password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="reg-first-name"><?php _e('First Name', 'student-employee-manager'); ?> *</label>
                    <input type="text" id="reg-first-name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="reg-last-name"><?php _e('Last Name', 'student-employee-manager'); ?> *</label>
                    <input type="text" id="reg-last-name" name="last_name" required>
                </div>
                <div class="form-group">
                    <label for="reg-user-type"><?php _e('User Type', 'student-employee-manager'); ?> *</label>
                    <select id="reg-user-type" name="user_type" required>
                        <option value="student"><?php _e('Student', 'student-employee-manager'); ?></option>
                        <option value="employee"><?php _e('Employee', 'student-employee-manager'); ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><?php _e('Register', 'student-employee-manager'); ?></button>
                </div>
                <div class="sem-message"></div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
    
    public function render_login_form($atts) {
        if (is_user_logged_in()) {
            return '<p>' . __('You are already logged in.', 'student-employee-manager') . '</p>';
        }
        
        ob_start();
        ?>
        <div class="sem-auth-form sem-login-form">
            <h2><?php _e('Login', 'student-employee-manager'); ?></h2>
            <form id="sem-login-form">
                <div class="form-group">
                    <label for="login-username"><?php _e('Username', 'student-employee-manager'); ?></label>
                    <input type="text" id="login-username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="login-password"><?php _e('Password', 'student-employee-manager'); ?></label>
                    <input type="password" id="login-password" name="password" required>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="remember" value="1">
                        <?php _e('Remember me', 'student-employee-manager'); ?>
                    </label>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><?php _e('Login', 'student-employee-manager'); ?></button>
                </div>
                <div class="sem-message"></div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
}

