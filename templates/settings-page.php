<?php
if (!defined('ABSPATH')) {
    exit;
}

// Handle form submission
if (isset($_POST['submit']) && check_admin_referer('ai_blog_writer_settings')) {
    update_option('ai_blog_writer_openai_key', sanitize_text_field($_POST['openai_key']));
    update_option('ai_blog_writer_default_tone', sanitize_text_field($_POST['default_tone']));
    update_option('ai_blog_writer_default_length', sanitize_text_field($_POST['default_length']));
    update_option('ai_blog_writer_debug_mode', isset($_POST['debug_mode']) ? '1' : '0');
    
    echo '<div class="notice notice-success is-dismissible"><p>' . __('Settings saved successfully!', 'ai-blog-writer') . '</p></div>';
}

$openai_key = get_option('ai_blog_writer_openai_key', '');
$default_tone = get_option('ai_blog_writer_default_tone', 'professional');
$default_length = get_option('ai_blog_writer_default_length', 'medium');
$debug_mode = get_option('ai_blog_writer_debug_mode', '0');
?>

<div class="wrap ai-blog-writer-settings">
    <div class="ai-blog-writer-header">
        <h1 class="ai-blog-writer-title">
            <span class="dashicons dashicons-admin-settings"></span>
            <?php _e('AI Blog Writer Settings', 'ai-blog-writer'); ?>
        </h1>
        <p class="ai-blog-writer-subtitle">
            <?php _e('Configure your AI Blog Writer plugin settings', 'ai-blog-writer'); ?>
        </p>
    </div>

    <div class="ai-blog-writer-container">
        <div class="ai-blog-writer-card">
            <h2><?php _e('API Configuration', 'ai-blog-writer'); ?></h2>
            
            <form method="post" action="" class="ai-blog-writer-form">
                <?php wp_nonce_field('ai_blog_writer_settings'); ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="openai_key"><?php _e('OpenAI API Key *', 'ai-blog-writer'); ?></label>
                        <input type="password" id="openai_key" name="openai_key" 
                               value="<?php echo esc_attr($openai_key); ?>" 
                               class="form-control" required>
                        <small class="form-help">
                            <?php _e('Get your API key from', 'ai-blog-writer'); ?> 
                            <a href="https://platform.openai.com/api-keys" target="_blank">OpenAI Platform</a>
                        </small>
                        <div class="api-status">
                            <?php if (!empty($openai_key)): ?>
                                <span class="status-valid">
                                    <span class="dashicons dashicons-yes-alt"></span>
                                    <?php _e('API key configured', 'ai-blog-writer'); ?>
                                </span>
                            <?php else: ?>
                                <span class="status-invalid">
                                    <span class="dashicons dashicons-warning"></span>
                                    <?php _e('API key required', 'ai-blog-writer'); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label for="default_tone"><?php _e('Default Writing Tone', 'ai-blog-writer'); ?></label>
                        <select id="default_tone" name="default_tone" class="form-control">
                            <option value="professional" <?php selected($default_tone, 'professional'); ?>>
                                <?php _e('Professional', 'ai-blog-writer'); ?>
                            </option>
                            <option value="casual" <?php selected($default_tone, 'casual'); ?>>
                                <?php _e('Casual', 'ai-blog-writer'); ?>
                            </option>
                            <option value="technical" <?php selected($default_tone, 'technical'); ?>>
                                <?php _e('Technical', 'ai-blog-writer'); ?>
                            </option>
                            <option value="creative" <?php selected($default_tone, 'creative'); ?>>
                                <?php _e('Creative', 'ai-blog-writer'); ?>
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="default_length"><?php _e('Default Post Length', 'ai-blog-writer'); ?></label>
                        <select id="default_length" name="default_length" class="form-control">
                            <option value="short" <?php selected($default_length, 'short'); ?>>
                                <?php _e('Short (500-800 words)', 'ai-blog-writer'); ?>
                            </option>
                            <option value="medium" <?php selected($default_length, 'medium'); ?>>
                                <?php _e('Medium (1000-1500 words)', 'ai-blog-writer'); ?>
                            </option>
                            <option value="long" <?php selected($default_length, 'long'); ?>>
                                <?php _e('Long (2000-3000 words)', 'ai-blog-writer'); ?>
                            </option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="debug_mode">
                            <input type="checkbox" id="debug_mode" name="debug_mode" value="1" <?php checked($debug_mode, '1'); ?>>
                            <?php _e('Enable Debug Mode', 'ai-blog-writer'); ?>
                        </label>
                        <small class="form-help"><?php _e('Enable this to log API responses for troubleshooting (check your WordPress error log)', 'ai-blog-writer'); ?></small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit" class="button button-primary button-large">
                        <?php _e('Save Settings', 'ai-blog-writer'); ?>
                    </button>
                    <button type="button" id="test-api-btn" class="button button-secondary button-large" style="margin-left: 10px;">
                        <?php _e('Test API Connection', 'ai-blog-writer'); ?>
                    </button>
                </div>
            </form>
        </div>

        <div class="ai-blog-writer-card">
            <h2><?php _e('Usage Instructions', 'ai-blog-writer'); ?></h2>
            
            <div class="instructions">
                <div class="instruction-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4><?php _e('Get OpenAI API Key', 'ai-blog-writer'); ?></h4>
                        <p><?php _e('Sign up at OpenAI and get your API key from the platform dashboard.', 'ai-blog-writer'); ?></p>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4><?php _e('Configure Settings', 'ai-blog-writer'); ?></h4>
                        <p><?php _e('Enter your API key above and set your preferred default tone and length.', 'ai-blog-writer'); ?></p>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4><?php _e('Generate Content', 'ai-blog-writer'); ?></h4>
                        <p><?php _e('Go to AI Blog Writer in the admin menu and start generating SEO-optimized posts.', 'ai-blog-writer'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="ai-blog-writer-card">
            <h2><?php _e('Features', 'ai-blog-writer'); ?></h2>
            
            <div class="features-grid">
                <div class="feature-item">
                    <span class="dashicons dashicons-search"></span>
                    <h4><?php _e('SEO Optimized', 'ai-blog-writer'); ?></h4>
                    <p><?php _e('Content is optimized for search engines with proper keywords and meta descriptions.', 'ai-blog-writer'); ?></p>
                </div>

                <div class="feature-item">
                    <span class="dashicons dashicons-edit"></span>
                    <h4><?php _e('Multiple Tones', 'ai-blog-writer'); ?></h4>
                    <p><?php _e('Choose from professional, casual, technical, or creative writing styles.', 'ai-blog-writer'); ?></p>
                </div>

                <div class="feature-item">
                    <span class="dashicons dashicons-text"></span>
                    <h4><?php _e('Flexible Length', 'ai-blog-writer'); ?></h4>
                    <p><?php _e('Generate short, medium, or long posts based on your content needs.', 'ai-blog-writer'); ?></p>
                </div>

                <div class="feature-item">
                    <span class="dashicons dashicons-saved"></span>
                    <h4><?php _e('Easy Publishing', 'ai-blog-writer'); ?></h4>
                    <p><?php _e('Save generated content directly as WordPress drafts for easy editing and publishing.', 'ai-blog-writer'); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
