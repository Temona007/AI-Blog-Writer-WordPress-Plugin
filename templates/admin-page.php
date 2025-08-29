<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap ai-blog-writer-admin">
    <div class="ai-blog-writer-header">
        <h1 class="ai-blog-writer-title">
            <span class="dashicons dashicons-edit"></span>
            <?php _e('AI Blog Writer', 'ai-blog-writer'); ?>
        </h1>
        <p class="ai-blog-writer-subtitle">
            <?php _e('Generate SEO-optimized blog posts using advanced AI technology', 'ai-blog-writer'); ?>
        </p>
    </div>

    <div class="ai-blog-writer-container">
        <!-- Generation Form -->
        <div class="ai-blog-writer-card">
            <h2><?php _e('Generate New Post', 'ai-blog-writer'); ?></h2>
            
            <form id="ai-blog-writer-form" class="ai-blog-writer-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="topic"><?php _e('Topic *', 'ai-blog-writer'); ?></label>
                        <input type="text" id="topic" name="topic" required 
                               placeholder="<?php _e('Enter your blog post topic...', 'ai-blog-writer'); ?>"
                               class="form-control">
                        <small class="form-help"><?php _e('Be specific about what you want to write about', 'ai-blog-writer'); ?></small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="keywords"><?php _e('Target Keywords', 'ai-blog-writer'); ?></label>
                        <input type="text" id="keywords" name="keywords" 
                               placeholder="<?php _e('keyword1, keyword2, keyword3', 'ai-blog-writer'); ?>"
                               class="form-control">
                        <small class="form-help"><?php _e('Comma-separated keywords for SEO optimization', 'ai-blog-writer'); ?></small>
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label for="tone"><?php _e('Writing Tone', 'ai-blog-writer'); ?></label>
                        <select id="tone" name="tone" class="form-control">
                            <option value="professional"><?php _e('Professional', 'ai-blog-writer'); ?></option>
                            <option value="casual"><?php _e('Casual', 'ai-blog-writer'); ?></option>
                            <option value="technical"><?php _e('Technical', 'ai-blog-writer'); ?></option>
                            <option value="creative"><?php _e('Creative', 'ai-blog-writer'); ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="length"><?php _e('Post Length', 'ai-blog-writer'); ?></label>
                        <select id="length" name="length" class="form-control">
                            <option value="short"><?php _e('Short (500-800 words)', 'ai-blog-writer'); ?></option>
                            <option value="medium" selected><?php _e('Medium (1000-1500 words)', 'ai-blog-writer'); ?></option>
                            <option value="long"><?php _e('Long (2000-3000 words)', 'ai-blog-writer'); ?></option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" id="generate-btn" class="button button-primary button-large">
                        <span class="button-text"><?php _e('Generate Post', 'ai-blog-writer'); ?></span>
                        <span class="button-loading" style="display: none;">
                            <span class="spinner"></span>
                            <?php _e('Generating...', 'ai-blog-writer'); ?>
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Generated Content Display -->
        <div id="generated-content" class="ai-blog-writer-card" style="display: none;">
            <h2><?php _e('Generated Content', 'ai-blog-writer'); ?></h2>
            
            <div class="content-preview">
                <div class="preview-section">
                    <h3><?php _e('Title', 'ai-blog-writer'); ?></h3>
                    <div id="generated-title" class="preview-content"></div>
                </div>

                <div class="preview-section">
                    <h3><?php _e('Excerpt', 'ai-blog-writer'); ?></h3>
                    <div id="generated-excerpt" class="preview-content"></div>
                </div>

                <div class="preview-section">
                    <h3><?php _e('Content', 'ai-blog-writer'); ?></h3>
                    <div id="generated-body" class="preview-content"></div>
                </div>

                <div class="preview-section">
                    <h3><?php _e('Meta Description', 'ai-blog-writer'); ?></h3>
                    <div id="generated-meta" class="preview-content"></div>
                </div>
            </div>

            <div class="content-actions">
                <button type="button" id="save-post-btn" class="button button-primary">
                    <?php _e('Save as Draft', 'ai-blog-writer'); ?>
                </button>
                <button type="button" id="regenerate-btn" class="button button-secondary">
                    <?php _e('Regenerate', 'ai-blog-writer'); ?>
                </button>
                <button type="button" id="copy-content-btn" class="button button-secondary">
                    <?php _e('Copy Content', 'ai-blog-writer'); ?>
                </button>
            </div>
        </div>

        <!-- Error Display -->
        <div id="error-message" class="ai-blog-writer-card error-card" style="display: none;">
            <div class="error-content">
                <span class="dashicons dashicons-warning"></span>
                <div class="error-text"></div>
            </div>
        </div>

        <!-- Success Message -->
        <div id="success-message" class="ai-blog-writer-card success-card" style="display: none;">
            <div class="success-content">
                <span class="dashicons dashicons-yes-alt"></span>
                <div class="success-text"></div>
                <a href="#" class="button button-primary edit-post-link" target="_blank">
                    <?php _e('Edit Post', 'ai-blog-writer'); ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Hidden form for saving -->
    <form id="save-post-form" style="display: none;">
        <input type="hidden" id="save-title" name="title">
        <textarea id="save-content" name="content"></textarea>
        <textarea id="save-excerpt" name="excerpt"></textarea>
    </form>
</div>
