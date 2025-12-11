jQuery(document).ready(function($) {
    'use strict';
    
    // Registration form
    $('#sem-register-form').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_register',
                nonce: semAjax.nonce,
                ...Object.fromEntries(new URLSearchParams(formData))
            },
            success: function(response) {
                const $msg = $('.sem-register-form .sem-message');
                if (response.success) {
                    $msg.removeClass('error').addClass('success').text(response.data.message).show();
                    if (response.data.redirect) {
                        setTimeout(function() {
                            window.location.href = response.data.redirect;
                        }, 1500);
                    }
                } else {
                    $msg.removeClass('success').addClass('error').text(response.data.message).show();
                }
            },
            error: function() {
                $('.sem-register-form .sem-message').removeClass('success').addClass('error')
                    .text('An error occurred. Please try again.').show();
            }
        });
    });
    
    // Login form
    $('#sem-login-form').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        
        $.ajax({
            url: semAjax.ajax_url,
            type: 'POST',
            data: {
                action: 'sem_login',
                nonce: semAjax.nonce,
                ...Object.fromEntries(new URLSearchParams(formData))
            },
            success: function(response) {
                const $msg = $('.sem-login-form .sem-message');
                if (response.success) {
                    $msg.removeClass('error').addClass('success').text(response.data.message).show();
                    if (response.data.redirect) {
                        setTimeout(function() {
                            window.location.href = response.data.redirect;
                        }, 1500);
                    }
                } else {
                    $msg.removeClass('success').addClass('error').text(response.data.message).show();
                }
            },
            error: function() {
                $('.sem-login-form .sem-message').removeClass('success').addClass('error')
                    .text('An error occurred. Please try again.').show();
            }
        });
    });
});

