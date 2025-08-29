jQuery(document).ready(function($) {
    'use strict';

    // Cache DOM elements
    const $form = $('#ai-blog-writer-form');
    const $generateBtn = $('#generate-btn');
    const $generatedContent = $('#generated-content');
    const $errorMessage = $('#error-message');
    const $successMessage = $('#success-message');
    const $savePostBtn = $('#save-post-btn');
    const $regenerateBtn = $('#regenerate-btn');
    const $copyContentBtn = $('#copy-content-btn');
    const $savePostForm = $('#save-post-form');

    // Store generated content for regeneration
    let lastGeneratedData = null;

    // Form submission handler
    $form.on('submit', function(e) {
        e.preventDefault();
        generatePost();
    });

    // Generate post function
    function generatePost() {
        const formData = new FormData($form[0]);
        formData.append('action', 'generate_post');
        formData.append('nonce', ai_blog_writer_ajax.nonce);

        // Show loading state
        setLoadingState(true);
        hideMessages();

        // Animate form submission
        $form.addClass('submitting');
        
        $.ajax({
            url: ai_blog_writer_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    displayGeneratedContent(response.data);
                    lastGeneratedData = {
                        topic: $('#topic').val(),
                        tone: $('#tone').val(),
                        length: $('#length').val(),
                        keywords: $('#keywords').val()
                    };
                } else {
                    showError(response.data || ai_blog_writer_ajax.strings.error);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                showError(ai_blog_writer_ajax.strings.error);
            },
            complete: function() {
                setLoadingState(false);
                $form.removeClass('submitting');
            }
        });
    }

    // Display generated content
    function displayGeneratedContent(data) {
        // Populate content sections
        $('#generated-title').html(data.title || '');
        $('#generated-excerpt').html(data.excerpt || '');
        $('#generated-body').html(data.content || '');
        $('#generated-meta').html(data.meta_description || '');

        // Populate hidden form for saving
        $('#save-title').val(data.title || '');
        $('#save-content').val(data.content || '');
        $('#save-excerpt').val(data.excerpt || '');

        // Show content with animation
        $generatedContent.fadeOut(200, function() {
            $(this).show().addClass('content-visible');
            $(this).find('.preview-section').each(function(index) {
                $(this).delay(index * 100).animate({
                    opacity: 1,
                    transform: 'translateY(0)'
                }, 300);
            });
        });

        // Scroll to content
        $('html, body').animate({
            scrollTop: $generatedContent.offset().top - 50
        }, 500);
    }

    // Save post handler
    $savePostBtn.on('click', function() {
        const formData = new FormData($savePostForm[0]);
        formData.append('action', 'save_post');
        formData.append('nonce', ai_blog_writer_ajax.nonce);

        // Show loading state
        $(this).prop('disabled', true).text('Saving...');

        $.ajax({
            url: ai_blog_writer_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showSuccess(response.data.message, response.data.edit_url);
                } else {
                    showError(response.data || 'Failed to save post');
                }
            },
            error: function(xhr, status, error) {
                console.error('Save Error:', error);
                showError('Failed to save post');
            },
            complete: function() {
                $savePostBtn.prop('disabled', false).text('Save as Draft');
            }
        });
    });

    // Regenerate post handler
    $regenerateBtn.on('click', function() {
        if (lastGeneratedData) {
            // Populate form with last used data
            $('#topic').val(lastGeneratedData.topic);
            $('#tone').val(lastGeneratedData.tone);
            $('#length').val(lastGeneratedData.length);
            $('#keywords').val(lastGeneratedData.keywords);
            
            // Generate new post
            generatePost();
        }
    });

    // Copy content handler
    $copyContentBtn.on('click', function() {
        const content = $('#generated-body').html();
        const title = $('#generated-title').text();
        const excerpt = $('#generated-excerpt').text();
        
        const fullContent = `Title: ${title}\n\nExcerpt: ${excerpt}\n\nContent:\n${content}`;
        
        // Create temporary textarea for copying
        const $temp = $('<textarea>');
        $('body').append($temp);
        $temp.val(fullContent).select();
        document.execCommand('copy');
        $temp.remove();
        
        // Show feedback
        const originalText = $(this).text();
        $(this).text('Copied!').addClass('copied');
        
        setTimeout(() => {
            $(this).text(originalText).removeClass('copied');
        }, 2000);
    });

    // Set loading state
    function setLoadingState(loading) {
        const $buttonText = $generateBtn.find('.button-text');
        const $buttonLoading = $generateBtn.find('.button-loading');
        
        if (loading) {
            $buttonText.hide();
            $buttonLoading.show();
            $generateBtn.prop('disabled', true);
        } else {
            $buttonText.show();
            $buttonLoading.hide();
            $generateBtn.prop('disabled', false);
        }
    }

    // Show error message
    function showError(message) {
        $errorMessage.find('.error-text').text(message);
        $errorMessage.fadeIn(300);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            $errorMessage.fadeOut(300);
        }, 5000);
    }

    // Show success message
    function showSuccess(message, editUrl) {
        $successMessage.find('.success-text').text(message);
        if (editUrl) {
            $successMessage.find('.edit-post-link').attr('href', editUrl);
        }
        $successMessage.fadeIn(300);
        
        // Auto-hide after 8 seconds
        setTimeout(() => {
            $successMessage.fadeOut(300);
        }, 8000);
    }

    // Hide all messages
    function hideMessages() {
        $errorMessage.fadeOut(200);
        $successMessage.fadeOut(200);
    }

    // Form validation
    function validateForm() {
        const topic = $('#topic').val().trim();
        if (!topic) {
            showError('Please enter a topic');
            $('#topic').focus();
            return false;
        }
        return true;
    }

    // Enhanced form validation
    $form.on('input', function() {
        const topic = $('#topic').val().trim();
        const $topicField = $('#topic');
        
        if (topic.length > 0) {
            $topicField.removeClass('error');
        } else {
            $topicField.addClass('error');
        }
    });

    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        // Ctrl/Cmd + Enter to generate
        if ((e.ctrlKey || e.metaKey) && e.keyCode === 13) {
            e.preventDefault();
            if (!$generateBtn.prop('disabled')) {
                generatePost();
            }
        }
    });

    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 50
            }, 500);
        }
    });

    // Auto-resize textareas
    $('textarea').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Tooltip functionality
    $('[data-tooltip]').on('mouseenter', function() {
        const tooltip = $(this).attr('data-tooltip');
        const $tooltip = $('<div class="tooltip">' + tooltip + '</div>');
        
        $('body').append($tooltip);
        
        const rect = this.getBoundingClientRect();
        $tooltip.css({
            position: 'fixed',
            top: rect.top - $tooltip.outerHeight() - 10,
            left: rect.left + (rect.width / 2) - ($tooltip.outerWidth() / 2),
            zIndex: 10000
        });
        
        $tooltip.fadeIn(200);
    }).on('mouseleave', function() {
        $('.tooltip').fadeOut(200, function() {
            $(this).remove();
        });
    });

    // Initialize tooltips
    function initTooltips() {
        $('.form-help').each(function() {
            const $help = $(this);
            const $field = $help.siblings('.form-control');
            
            if ($field.length) {
                $field.attr('data-tooltip', $help.text());
            }
        });
    }

    // Initialize on page load
    initTooltips();

    // Test API Connection
    $('#test-api-btn').on('click', function() {
        const $btn = $(this);
        const originalText = $btn.text();
        
        $btn.prop('disabled', true).text('Testing...');
        
        $.ajax({
            url: ai_blog_writer_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'test_api_connection',
                nonce: ai_blog_writer_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    alert('✅ ' + response.data);
                } else {
                    alert('❌ ' + response.data);
                }
            },
            error: function() {
                alert('❌ Connection test failed. Please check your internet connection.');
            },
            complete: function() {
                $btn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Add CSS for tooltips
    if (!$('#ai-blog-writer-tooltip-styles').length) {
        $('head').append(`
            <style id="ai-blog-writer-tooltip-styles">
                .tooltip {
                    position: fixed;
                    background: #333;
                    color: white;
                    padding: 8px 12px;
                    border-radius: 4px;
                    font-size: 12px;
                    max-width: 200px;
                    z-index: 10000;
                    display: none;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
                }
                .tooltip:after {
                    content: '';
                    position: absolute;
                    top: 100%;
                    left: 50%;
                    margin-left: -5px;
                    border-width: 5px;
                    border-style: solid;
                    border-color: #333 transparent transparent transparent;
                }
                .form-control.error {
                    border-color: #d63638;
                    box-shadow: 0 0 0 3px rgba(214, 54, 56, 0.1);
                }
                .button.copied {
                    background: #00a32a !important;
                    color: white !important;
                }
                .content-visible .preview-section {
                    opacity: 0;
                    transform: translateY(20px);
                }
            </style>
        `);
    }

    // Performance optimization: Debounce form validation
    let validationTimeout;
    $form.on('input', function() {
        clearTimeout(validationTimeout);
        validationTimeout = setTimeout(validateForm, 300);
    });

    // Accessibility improvements
    $form.find('input, select, textarea').on('focus', function() {
        $(this).closest('.form-group').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.form-group').removeClass('focused');
    });

    // Add focus styles
    $('head').append(`
        <style>
            .form-group.focused label {
                color: #2271b1;
            }
        </style>
    `);

    console.log('AI Blog Writer Admin JS loaded successfully');
});
