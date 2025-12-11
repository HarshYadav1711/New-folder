<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap sem-profile">
    <h1><?php _e('Profile Management', 'student-employee-manager'); ?></h1>
    
    <form id="sem-profile-form" class="sem-form">
        <div class="sem-form-section">
            <h2><?php _e('Personal Information', 'student-employee-manager'); ?></h2>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name"><?php _e('First Name', 'student-employee-manager'); ?> *</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo esc_attr($profile['first_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="last_name"><?php _e('Last Name', 'student-employee-manager'); ?> *</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo esc_attr($profile['last_name']); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="email"><?php _e('Email', 'student-employee-manager'); ?> *</label>
                <input type="email" id="email" name="email" value="<?php echo esc_attr($profile['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone"><?php _e('Phone', 'student-employee-manager'); ?></label>
                <input type="tel" id="phone" name="phone" value="<?php echo esc_attr($profile['phone']); ?>">
            </div>
            
            <div class="form-group">
                <label for="date_of_birth"><?php _e('Date of Birth', 'student-employee-manager'); ?></label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo esc_attr($profile['date_of_birth']); ?>">
            </div>
            
            <div class="form-group">
                <label for="address"><?php _e('Address', 'student-employee-manager'); ?></label>
                <textarea id="address" name="address" rows="3"><?php echo esc_textarea($profile['address']); ?></textarea>
            </div>
        </div>
        
        <?php if ($profile['user_type'] === 'employee'): ?>
        <div class="sem-form-section">
            <h2><?php _e('Employee Information', 'student-employee-manager'); ?></h2>
            
            <div class="form-group">
                <label for="employee_id"><?php _e('Employee ID', 'student-employee-manager'); ?></label>
                <input type="text" id="employee_id" name="employee_id" value="<?php echo esc_attr($profile['employee_id']); ?>">
            </div>
            
            <div class="form-group">
                <label for="department"><?php _e('Department', 'student-employee-manager'); ?></label>
                <input type="text" id="department" name="department" value="<?php echo esc_attr($profile['department']); ?>">
            </div>
            
            <div class="form-group">
                <label for="position"><?php _e('Position', 'student-employee-manager'); ?></label>
                <input type="text" id="position" name="position" value="<?php echo esc_attr($profile['position']); ?>">
            </div>
        </div>
        <?php endif; ?>
        
        <div class="form-actions">
            <button type="submit" class="button button-primary"><?php _e('Update Profile', 'student-employee-manager'); ?></button>
        </div>
        
        <div class="sem-message"></div>
    </form>
</div>

