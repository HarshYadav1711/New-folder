<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap sem-tasks">
    <h1><?php _e('Task Management', 'student-employee-manager'); ?></h1>
    
    <div class="sem-tasks-header">
        <button id="sem-add-task-btn" class="button button-primary">
            <?php _e('Add New Task', 'student-employee-manager'); ?>
        </button>
        
        <div class="task-filters">
            <select id="task-status-filter">
                <option value=""><?php _e('All Tasks', 'student-employee-manager'); ?></option>
                <option value="pending"><?php _e('Pending', 'student-employee-manager'); ?></option>
                <option value="in_progress"><?php _e('In Progress', 'student-employee-manager'); ?></option>
                <option value="completed"><?php _e('Completed', 'student-employee-manager'); ?></option>
            </select>
            <button id="load-tasks" class="button"><?php _e('Load Tasks', 'student-employee-manager'); ?></button>
        </div>
    </div>
    
    <div id="sem-task-modal" class="sem-modal" style="display: none;">
        <div class="sem-modal-content">
            <span class="sem-modal-close">&times;</span>
            <h2 id="modal-title"><?php _e('Add New Task', 'student-employee-manager'); ?></h2>
            <form id="sem-task-form">
                <input type="hidden" id="task-id" name="task_id" value="">
                
                <div class="form-group">
                    <label for="task-title"><?php _e('Title', 'student-employee-manager'); ?> *</label>
                    <input type="text" id="task-title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="task-description"><?php _e('Description', 'student-employee-manager'); ?></label>
                    <textarea id="task-description" name="description" rows="4"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="task-priority"><?php _e('Priority', 'student-employee-manager'); ?></label>
                        <select id="task-priority" name="priority">
                            <option value="low"><?php _e('Low', 'student-employee-manager'); ?></option>
                            <option value="medium" selected><?php _e('Medium', 'student-employee-manager'); ?></option>
                            <option value="high"><?php _e('High', 'student-employee-manager'); ?></option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="task-due-date"><?php _e('Due Date', 'student-employee-manager'); ?></label>
                        <input type="date" id="task-due-date" name="due_date">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="button button-primary"><?php _e('Save Task', 'student-employee-manager'); ?></button>
                    <button type="button" class="button sem-modal-close"><?php _e('Cancel', 'student-employee-manager'); ?></button>
                </div>
                
                <div class="sem-message"></div>
            </form>
        </div>
    </div>
    
    <div class="sem-tasks-list">
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php _e('Title', 'student-employee-manager'); ?></th>
                    <th><?php _e('Description', 'student-employee-manager'); ?></th>
                    <th><?php _e('Priority', 'student-employee-manager'); ?></th>
                    <th><?php _e('Due Date', 'student-employee-manager'); ?></th>
                    <th><?php _e('Status', 'student-employee-manager'); ?></th>
                    <th><?php _e('Actions', 'student-employee-manager'); ?></th>
                </tr>
            </thead>
            <tbody id="tasks-table-body">
                <tr>
                    <td colspan="6" class="loading"><?php _e('Loading...', 'student-employee-manager'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

