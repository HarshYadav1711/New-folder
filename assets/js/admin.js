jQuery(document).ready(function($) {
    'use strict';
    
    // Profile form submission
    $('#sem-profile-form').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_update_profile',
                nonce: semAjax.nonce,
                ...Object.fromEntries(new URLSearchParams(formData))
            },
            success: function(response) {
                if (response.success) {
                    showMessage('.sem-profile .sem-message', response.data.message, 'success');
                } else {
                    showMessage('.sem-profile .sem-message', response.data.message, 'error');
                }
            },
            error: function() {
                showMessage('.sem-profile .sem-message', 'An error occurred. Please try again.', 'error');
            }
        });
    });
    
    // Check In
    $('#sem-check-in').on('click', function() {
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_check_in',
                nonce: semAjax.nonce
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.data.message);
                }
            }
        });
    });
    
    // Check Out
    $('#sem-check-out').on('click', function() {
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_check_out',
                nonce: semAjax.nonce
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.data.message);
                }
            }
        });
    });
    
    // Load Attendance
    $('#load-attendance').on('click', function() {
        const startDate = $('#attendance-start-date').val();
        const endDate = $('#attendance-end-date').val();
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_get_attendance',
                nonce: semAjax.nonce,
                start_date: startDate,
                end_date: endDate
            },
            success: function(response) {
                if (response.success) {
                    renderAttendanceTable(response.data.attendance);
                } else {
                    $('#attendance-table-body').html('<tr><td colspan="4">' + response.data.message + '</td></tr>');
                }
            }
        });
    });
    
    // Load attendance on page load
    if ($('#load-attendance').length) {
        $('#load-attendance').trigger('click');
    }
    
    function renderAttendanceTable(attendance) {
        let html = '';
        if (attendance.length === 0) {
            html = '<tr><td colspan="4">No attendance records found.</td></tr>';
        } else {
            attendance.forEach(function(record) {
                html += '<tr>';
                html += '<td>' + record.date + '</td>';
                html += '<td>' + (record.check_in || '-') + '</td>';
                html += '<td>' + (record.check_out || '-') + '</td>';
                html += '<td><span class="status-' + record.status + '">' + record.status.charAt(0).toUpperCase() + record.status.slice(1) + '</span></td>';
                html += '</tr>';
            });
        }
        $('#attendance-table-body').html(html);
    }
    
    // Task Modal
    $('#sem-add-task-btn').on('click', function() {
        $('#sem-task-modal').show();
        $('#modal-title').text('Add New Task');
        $('#sem-task-form')[0].reset();
        $('#task-id').val('');
    });
    
    $('.sem-modal-close').on('click', function() {
        $('#sem-task-modal').hide();
    });
    
    $(window).on('click', function(e) {
        if ($(e.target).hasClass('sem-modal')) {
            $('#sem-task-modal').hide();
        }
    });
    
    // Task form submission
    $('#sem-task-form').on('submit', function(e) {
        e.preventDefault();
        const taskId = $('#task-id').val();
        const formData = $(this).serialize();
        const action = taskId ? 'sem_update_task' : 'sem_create_task';
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: action,
                nonce: semAjax.nonce,
                task_id: taskId,
                ...Object.fromEntries(new URLSearchParams(formData))
            },
            success: function(response) {
                if (response.success) {
                    showMessage('#sem-task-form .sem-message', response.data.message, 'success');
                    $('#sem-task-modal').hide();
                    loadTasks();
                } else {
                    showMessage('#sem-task-form .sem-message', response.data.message, 'error');
                }
            }
        });
    });
    
    // Load Tasks
    $('#load-tasks').on('click', function() {
        loadTasks();
    });
    
    function loadTasks() {
        const status = $('#task-status-filter').val();
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_get_tasks',
                nonce: semAjax.nonce,
                status: status
            },
            success: function(response) {
                if (response.success) {
                    renderTasksTable(response.data.tasks);
                }
            }
        });
    }
    
    // Load tasks on page load
    if ($('#load-tasks').length) {
        $('#load-tasks').trigger('click');
    }
    
    function renderTasksTable(tasks) {
        let html = '';
        if (tasks.length === 0) {
            html = '<tr><td colspan="6">No tasks found.</td></tr>';
        } else {
            tasks.forEach(function(task) {
                html += '<tr>';
                html += '<td>' + task.title + '</td>';
                html += '<td>' + (task.description || '-') + '</td>';
                html += '<td><span class="priority-' + task.priority + '">' + task.priority.charAt(0).toUpperCase() + task.priority.slice(1) + '</span></td>';
                html += '<td>' + (task.due_date || '-') + '</td>';
                html += '<td><span class="status-' + task.status + '">' + task.status.charAt(0).toUpperCase() + task.status.slice(1) + '</span></td>';
                html += '<td>';
                if (task.status !== 'completed') {
                    html += '<button class="button button-small complete-task" data-id="' + task.id + '">Complete</button> ';
                }
                html += '<button class="button button-small delete-task" data-id="' + task.id + '">Delete</button>';
                html += '</td>';
                html += '</tr>';
            });
        }
        $('#tasks-table-body').html(html);
    }
    
    // Complete Task
    $(document).on('click', '.complete-task', function() {
        const taskId = $(this).data('id');
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_complete_task',
                nonce: semAjax.nonce,
                task_id: taskId
            },
            success: function(response) {
                if (response.success) {
                    loadTasks();
                } else {
                    alert(response.data.message);
                }
            }
        });
    });
    
    // Delete Task
    $(document).on('click', '.delete-task', function() {
        if (!confirm('Are you sure you want to delete this task?')) {
            return;
        }
        
        const taskId = $(this).data('id');
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_delete_task',
                nonce: semAjax.nonce,
                task_id: taskId
            },
            success: function(response) {
                if (response.success) {
                    loadTasks();
                } else {
                    alert(response.data.message);
                }
            }
        });
    });
    
    // Load Analytics
    $('#load-analytics').on('click', function() {
        const period = $('#analytics-period').val();
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_get_analytics',
                nonce: semAjax.nonce,
                period: period
            },
            success: function(response) {
                if (response.success) {
                    renderAnalytics(response.data);
                }
            }
        });
    });
    
    // Load analytics on page load
    if ($('#load-analytics').length) {
        $('#load-analytics').trigger('click');
    }
    
    function renderAnalytics(data) {
        // Update stats
        $('#total-attendance').text(data.attendance.total);
        $('#present-days').text(data.attendance.present);
        $('#total-tasks').text(data.tasks.total);
        $('#completed-tasks').text(data.tasks.completed);
        
        // Attendance Chart
        const attendanceCtx = document.getElementById('attendance-chart');
        if (attendanceCtx) {
            new Chart(attendanceCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Present', 'Absent'],
                    datasets: [{
                        data: [data.attendance.present, data.attendance.absent],
                        backgroundColor: ['#2271b1', '#dc3232']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true
                }
            });
        }
        
        // Task Status Chart
        const taskStatusCtx = document.getElementById('task-status-chart');
        if (taskStatusCtx) {
            new Chart(taskStatusCtx, {
                type: 'pie',
                data: {
                    labels: ['Completed', 'Pending'],
                    datasets: [{
                        data: [data.tasks.completed, data.tasks.pending],
                        backgroundColor: ['#00a32a', '#f0b849']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true
                }
            });
        }
        
        // Daily Attendance Chart
        const dailyAttendanceCtx = document.getElementById('daily-attendance-chart');
        if (dailyAttendanceCtx && data.daily_attendance) {
            const dates = data.daily_attendance.map(d => d.date);
            const statuses = data.daily_attendance.map(d => d.status === 'present' ? 1 : 0);
            
            new Chart(dailyAttendanceCtx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Attendance',
                        data: statuses,
                        borderColor: '#2271b1',
                        backgroundColor: 'rgba(34, 113, 177, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 1,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
        
        // Task Completion Chart
        const taskCompletionCtx = document.getElementById('task-completion-chart');
        if (taskCompletionCtx && data.task_completion) {
            const dates = data.task_completion.map(d => d.date);
            const counts = data.task_completion.map(d => d.count);
            
            new Chart(taskCompletionCtx, {
                type: 'bar',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Tasks Completed',
                        data: counts,
                        backgroundColor: '#00a32a'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    }
    
    function showMessage(selector, message, type) {
        const $msg = $(selector);
        $msg.removeClass('success error').addClass(type).text(message).show();
        setTimeout(function() {
            $msg.fadeOut();
        }, 5000);
    }
});

