<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap sem-attendance">
    <h1><?php _e('Attendance Tracker', 'student-employee-manager'); ?></h1>
    
    <div class="sem-attendance-actions">
        <div class="check-in-out">
            <?php if (!$today_attendance): ?>
                <button id="sem-check-in" class="button button-primary button-large">
                    <?php _e('Check In', 'student-employee-manager'); ?>
                </button>
            <?php elseif ($today_attendance && !$today_attendance->check_out): ?>
                <button id="sem-check-out" class="button button-primary button-large">
                    <?php _e('Check Out', 'student-employee-manager'); ?>
                </button>
                <p class="check-in-time">
                    <?php printf(__('Checked in at: %s', 'student-employee-manager'), esc_html($today_attendance->check_in)); ?>
                </p>
            <?php else: ?>
                <div class="attendance-complete">
                    <p><?php _e('Attendance completed for today', 'student-employee-manager'); ?></p>
                    <p><strong><?php _e('Check In:', 'student-employee-manager'); ?></strong> <?php echo esc_html($today_attendance->check_in); ?></p>
                    <p><strong><?php _e('Check Out:', 'student-employee-manager'); ?></strong> <?php echo esc_html($today_attendance->check_out); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="sem-attendance-filters">
        <h2><?php _e('Attendance History', 'student-employee-manager'); ?></h2>
        <div class="filter-controls">
            <label for="attendance-start-date"><?php _e('Start Date:', 'student-employee-manager'); ?></label>
            <input type="date" id="attendance-start-date" value="<?php echo date('Y-m-d', strtotime('-30 days')); ?>">
            
            <label for="attendance-end-date"><?php _e('End Date:', 'student-employee-manager'); ?></label>
            <input type="date" id="attendance-end-date" value="<?php echo current_time('Y-m-d'); ?>">
            
            <button id="load-attendance" class="button"><?php _e('Load Attendance', 'student-employee-manager'); ?></button>
        </div>
    </div>
    
    <div class="sem-attendance-table-container">
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php _e('Date', 'student-employee-manager'); ?></th>
                    <th><?php _e('Check In', 'student-employee-manager'); ?></th>
                    <th><?php _e('Check Out', 'student-employee-manager'); ?></th>
                    <th><?php _e('Status', 'student-employee-manager'); ?></th>
                </tr>
            </thead>
            <tbody id="attendance-table-body">
                <tr>
                    <td colspan="4" class="loading"><?php _e('Loading...', 'student-employee-manager'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

