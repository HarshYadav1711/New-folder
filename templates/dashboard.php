<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap sem-dashboard">
    <h1><?php _e('Dashboard', 'student-employee-manager'); ?></h1>
    
    <div class="sem-welcome">
        <h2><?php printf(__('Welcome, %s!', 'student-employee-manager'), esc_html($profile['first_name'] . ' ' . $profile['last_name'])); ?></h2>
        <p><?php printf(__('User Type: %s', 'student-employee-manager'), esc_html(ucfirst($profile['user_type']))); ?></p>
    </div>
    
    <div class="sem-stats-grid">
        <div class="sem-stat-card">
            <h3><?php _e('Today\'s Attendance', 'student-employee-manager'); ?></h3>
            <?php if ($today_attendance): ?>
                <div class="stat-value">
                    <p><strong><?php _e('Status:', 'student-employee-manager'); ?></strong> <?php echo esc_html(ucfirst($today_attendance->status)); ?></p>
                    <?php if ($today_attendance->check_in): ?>
                        <p><strong><?php _e('Check In:', 'student-employee-manager'); ?></strong> <?php echo esc_html($today_attendance->check_in); ?></p>
                    <?php endif; ?>
                    <?php if ($today_attendance->check_out): ?>
                        <p><strong><?php _e('Check Out:', 'student-employee-manager'); ?></strong> <?php echo esc_html($today_attendance->check_out); ?></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p><?php _e('Not checked in today', 'student-employee-manager'); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="sem-stat-card">
            <h3><?php _e('Attendance (Last 30 Days)', 'student-employee-manager'); ?></h3>
            <div class="stat-value">
                <p><strong><?php _e('Present:', 'student-employee-manager'); ?></strong> <?php echo esc_html($attendance_stats['present']); ?></p>
                <p><strong><?php _e('Total Days:', 'student-employee-manager'); ?></strong> <?php echo esc_html($attendance_stats['total']); ?></p>
            </div>
        </div>
        
        <div class="sem-stat-card">
            <h3><?php _e('Tasks', 'student-employee-manager'); ?></h3>
            <div class="stat-value">
                <p><strong><?php _e('Total:', 'student-employee-manager'); ?></strong> <?php echo esc_html($task_stats['total']); ?></p>
                <p><strong><?php _e('Completed:', 'student-employee-manager'); ?></strong> <?php echo esc_html($task_stats['completed']); ?></p>
                <p><strong><?php _e('Pending:', 'student-employee-manager'); ?></strong> <?php echo esc_html($task_stats['pending']); ?></p>
            </div>
        </div>
    </div>
    
    <div class="sem-quick-actions">
        <h2><?php _e('Quick Actions', 'student-employee-manager'); ?></h2>
        <div class="action-buttons">
            <a href="<?php echo admin_url('admin.php?page=sem-attendance'); ?>" class="button button-primary">
                <?php _e('View Attendance', 'student-employee-manager'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=sem-tasks'); ?>" class="button button-primary">
                <?php _e('View Tasks', 'student-employee-manager'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=sem-analytics'); ?>" class="button button-primary">
                <?php _e('View Analytics', 'student-employee-manager'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=sem-profile'); ?>" class="button">
                <?php _e('Edit Profile', 'student-employee-manager'); ?>
            </a>
        </div>
    </div>
</div>

