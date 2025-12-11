<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap sem-analytics">
    <h1><?php _e('Analytics Dashboard', 'student-employee-manager'); ?></h1>
    
    <div class="sem-analytics-filters">
        <label for="analytics-period"><?php _e('Period:', 'student-employee-manager'); ?></label>
        <select id="analytics-period">
            <option value="7"><?php _e('Last 7 Days', 'student-employee-manager'); ?></option>
            <option value="30" selected><?php _e('Last 30 Days', 'student-employee-manager'); ?></option>
            <option value="90"><?php _e('Last 90 Days', 'student-employee-manager'); ?></option>
            <option value="365"><?php _e('Last Year', 'student-employee-manager'); ?></option>
        </select>
        <button id="load-analytics" class="button button-primary"><?php _e('Load Analytics', 'student-employee-manager'); ?></button>
    </div>
    
    <div class="sem-analytics-grid">
        <div class="sem-analytics-card">
            <h2><?php _e('Attendance Overview', 'student-employee-manager'); ?></h2>
            <canvas id="attendance-chart"></canvas>
        </div>
        
        <div class="sem-analytics-card">
            <h2><?php _e('Task Completion', 'student-employee-manager'); ?></h2>
            <canvas id="task-completion-chart"></canvas>
        </div>
        
        <div class="sem-analytics-card">
            <h2><?php _e('Daily Attendance Trend', 'student-employee-manager'); ?></h2>
            <canvas id="daily-attendance-chart"></canvas>
        </div>
        
        <div class="sem-analytics-card">
            <h2><?php _e('Task Status Distribution', 'student-employee-manager'); ?></h2>
            <canvas id="task-status-chart"></canvas>
        </div>
    </div>
    
    <div class="sem-analytics-stats">
        <div class="stat-box">
            <h3><?php _e('Total Attendance Days', 'student-employee-manager'); ?></h3>
            <p class="stat-number" id="total-attendance">-</p>
        </div>
        <div class="stat-box">
            <h3><?php _e('Present Days', 'student-employee-manager'); ?></h3>
            <p class="stat-number" id="present-days">-</p>
        </div>
        <div class="stat-box">
            <h3><?php _e('Total Tasks', 'student-employee-manager'); ?></h3>
            <p class="stat-number" id="total-tasks">-</p>
        </div>
        <div class="stat-box">
            <h3><?php _e('Completed Tasks', 'student-employee-manager'); ?></h3>
            <p class="stat-number" id="completed-tasks">-</p>
        </div>
    </div>
</div>

