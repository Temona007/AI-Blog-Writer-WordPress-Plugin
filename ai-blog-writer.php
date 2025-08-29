<?php
/**
 * Plugin Name: AI Blog Writer
 * Plugin URI: https://www.upwork.com/freelancers/~01efeb701886987874
 * Description: Generate SEO-optimized blog posts using OpenAI's advanced AI technology. Simple interface for non-technical users.
 * Version: 1.0.0
 * Author: Art Riyaka
 * License: GPL v2 or later
 * Text Domain: ai-blog-writer
 * Domain Path: /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('AI_BLOG_WRITER_VERSION', '1.0.0');
define('AI_BLOG_WRITER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AI_BLOG_WRITER_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('AI_BLOG_WRITER_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Main plugin class
class AI_Blog_Writer {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_ajax_generate_post', array($this, 'generate_post'));
        add_action('wp_ajax_save_post', array($this, 'save_post'));
        add_action('wp_ajax_test_api_connection', array($this, 'test_api_connection'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function init() {
        load_plugin_textdomain('ai-blog-writer', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function activate() {
        // Add default options
        add_option('ai_blog_writer_openai_key', '');
        add_option('ai_blog_writer_default_tone', 'professional');
        add_option('ai_blog_writer_default_length', 'medium');
        add_option('ai_blog_writer_debug_mode', '0');
    }
    
    public function deactivate() {
        // Cleanup if needed
    }
    
    public function add_admin_menu() {
        add_menu_page(
            __('AI Blog Writer', 'ai-blog-writer'),
            __('AI Blog Writer', 'ai-blog-writer'),
            'manage_options',
            'ai-blog-writer',
            array($this, 'admin_page'),
            'dashicons-edit',
            30
        );
        
        add_submenu_page(
            'ai-blog-writer',
            __('Settings', 'ai-blog-writer'),
            __('Settings', 'ai-blog-writer'),
            'manage_options',
            'ai-blog-writer-settings',
            array($this, 'settings_page')
        );
    }
    
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'ai-blog-writer') !== false) {
            wp_enqueue_style('ai-blog-writer-admin', AI_BLOG_WRITER_PLUGIN_URL . 'assets/css/admin.css', array(), AI_BLOG_WRITER_VERSION);
            wp_enqueue_script('ai-blog-writer-admin', AI_BLOG_WRITER_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), AI_BLOG_WRITER_VERSION, true);
            wp_localize_script('ai-blog-writer-admin', 'ai_blog_writer_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('ai_blog_writer_nonce'),
                'strings' => array(
                    'generating' => __('Generating post...', 'ai-blog-writer'),
                    'error' => __('An error occurred. Please try again.', 'ai-blog-writer'),
                    'success' => __('Post generated successfully!', 'ai-blog-writer')
                )
            ));
        }
    }
    
    public function admin_page() {
        include AI_BLOG_WRITER_PLUGIN_PATH . 'templates/admin-page.php';
    }
    
    public function settings_page() {
        include AI_BLOG_WRITER_PLUGIN_PATH . 'templates/settings-page.php';
    }
    
    public function generate_post() {
        check_ajax_referer('ai_blog_writer_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'ai-blog-writer'));
        }
        
        $topic = sanitize_text_field($_POST['topic']);
        $tone = sanitize_text_field($_POST['tone']);
        $length = sanitize_text_field($_POST['length']);
        $keywords = sanitize_text_field($_POST['keywords']);
        
        if (empty($topic)) {
            wp_send_json_error(__('Please provide a topic.', 'ai-blog-writer'));
        }
        
        $openai_key = get_option('ai_blog_writer_openai_key');
        if (empty($openai_key)) {
            wp_send_json_error(__('OpenAI API key not configured. Please set it in the settings.', 'ai-blog-writer'));
        }
        
        $result = $this->call_openai_api($topic, $tone, $length, $keywords);
        
        if (is_wp_error($result)) {
            wp_send_json_error($result->get_error_message());
        }
        
        wp_send_json_success($result);
    }
    
    public function save_post() {
        check_ajax_referer('ai_blog_writer_nonce', 'nonce');
        
        if (!current_user_can('publish_posts')) {
            wp_die(__('You do not have permission to publish posts.', 'ai-blog-writer'));
        }
        
        $title = sanitize_text_field($_POST['title']);
        $content = wp_kses_post($_POST['content']);
        $excerpt = sanitize_textarea_field($_POST['excerpt']);
        
        if (empty($title) || empty($content)) {
            wp_send_json_error(__('Title and content are required.', 'ai-blog-writer'));
        }
        
        $post_data = array(
            'post_title' => $title,
            'post_content' => $content,
            'post_excerpt' => $excerpt,
            'post_status' => 'draft',
            'post_type' => 'post',
            'post_author' => get_current_user_id()
        );
        
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            wp_send_json_error($post_id->get_error_message());
        }
        
        wp_send_json_success(array(
            'post_id' => $post_id,
            'edit_url' => get_edit_post_link($post_id, 'url'),
            'message' => __('Post saved as draft successfully!', 'ai-blog-writer')
        ));
    }
    
    private function call_openai_api($topic, $tone, $length, $keywords) {
        $openai_key = get_option('ai_blog_writer_openai_key');
        
        $length_words = $this->get_length_words($length);
        $tone_description = $this->get_tone_description($tone);
        
        $prompt = "Write a comprehensive, SEO-optimized blog post about '{$topic}'.\n\n";
        $prompt .= "Requirements:\n";
        $prompt .= "- Tone: {$tone_description}\n";
        $prompt .= "- Length: Approximately {$length_words} words\n";
        $prompt .= "- Include relevant keywords naturally\n";
        $prompt .= "- Optimize for search engines\n";
        $prompt .= "- Include a compelling introduction and conclusion\n";
        $prompt .= "- Use proper headings and subheadings\n";
        $prompt .= "- Make it engaging and informative\n";
        
        if (!empty($keywords)) {
            $prompt .= "- Focus on these keywords: {$keywords}\n";
        }
        
        $prompt .= "\nIMPORTANT: You must respond with ONLY valid JSON in this exact format:\n";
        $prompt .= '{"title": "SEO-optimized title", "content": "Full blog post content with HTML formatting", "excerpt": "Brief excerpt for the post", "meta_description": "SEO meta description"}';
        $prompt .= "\n\nDo not include any text before or after the JSON. Only return the JSON object.";
        
        $response = wp_remote_post('https://api.openai.com/v1/chat/completions', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $openai_key,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode(array(
                'model' => 'gpt-4',
                'messages' => array(
                    array(
                        'role' => 'system',
                        'content' => 'You are an expert content writer specializing in SEO-optimized blog posts. You must ALWAYS respond with ONLY valid JSON format. Never include any text before or after the JSON response.'
                    ),
                    array(
                        'role' => 'user',
                        'content' => $prompt
                    )
                ),
                'temperature' => 0.7,
                'max_tokens' => 4000
            )),
            'timeout' => 60
        ));
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        if ($response_code !== 200) {
            $body = wp_remote_retrieve_body($response);
            $error_data = json_decode($body, true);
            $error_message = isset($error_data['error']['message']) ? $error_data['error']['message'] : 'HTTP ' . $response_code;
            return new WP_Error('api_error', 'OpenAI API Error: ' . $error_message);
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (empty($data) || !isset($data['choices'][0]['message']['content'])) {
            return new WP_Error('api_error', __('Invalid response structure from OpenAI API.', 'ai-blog-writer'));
        }
        
        $content = trim($data['choices'][0]['message']['content']);
        
        // Try to extract JSON if there's extra text
        if (preg_match('/\{.*\}/s', $content, $matches)) {
            $content = $matches[0];
        }
        
        $result = json_decode($content, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            // Log the raw response for debugging
            $debug_mode = get_option('ai_blog_writer_debug_mode', '0');
            if ($debug_mode === '1') {
                error_log('AI Blog Writer - Raw OpenAI Response: ' . $content);
                error_log('AI Blog Writer - JSON Error: ' . json_last_error_msg());
            }
            
            // Try to create a fallback response
            return array(
                'title' => 'Generated Post: ' . $topic,
                'content' => '<h1>' . $topic . '</h1><p>Content generation failed. Please try again or check your API key.</p>',
                'excerpt' => 'Generated content for: ' . $topic,
                'meta_description' => 'Generated blog post about ' . $topic
            );
        }
        
        // Validate required fields
        $required_fields = array('title', 'content', 'excerpt', 'meta_description');
        foreach ($required_fields as $field) {
            if (!isset($result[$field]) || empty($result[$field])) {
                $result[$field] = 'Generated ' . $field . ' for: ' . $topic;
            }
        }
        
        return $result;
    }
    
    public function test_api_connection() {
        check_ajax_referer('ai_blog_writer_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'ai-blog-writer'));
        }
        
        $openai_key = get_option('ai_blog_writer_openai_key');
        if (empty($openai_key)) {
            wp_send_json_error(__('OpenAI API key not configured.', 'ai-blog-writer'));
        }
        
        $response = wp_remote_post('https://api.openai.com/v1/chat/completions', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $openai_key,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode(array(
                'model' => 'gpt-4',
                'messages' => array(
                    array(
                        'role' => 'system',
                        'content' => 'You are a helpful assistant. Respond with a simple JSON: {"status": "success", "message": "API connection successful"}'
                    ),
                    array(
                        'role' => 'user',
                        'content' => 'Test connection'
                    )
                ),
                'temperature' => 0.1,
                'max_tokens' => 50
            )),
            'timeout' => 30
        ));
        
        if (is_wp_error($response)) {
            wp_send_json_error('Connection failed: ' . $response->get_error_message());
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        if ($response_code !== 200) {
            $body = wp_remote_retrieve_body($response);
            $error_data = json_decode($body, true);
            $error_message = isset($error_data['error']['message']) ? $error_data['error']['message'] : 'HTTP ' . $response_code;
            wp_send_json_error('API Error: ' . $error_message);
        }
        
        wp_send_json_success(__('API connection successful! Your OpenAI key is working correctly.', 'ai-blog-writer'));
    }
    
    private function get_length_words($length) {
        switch ($length) {
            case 'short':
                return '500-800';
            case 'medium':
                return '1000-1500';
            case 'long':
                return '2000-3000';
            default:
                return '1000-1500';
        }
    }
    
    private function get_tone_description($tone) {
        switch ($tone) {
            case 'professional':
                return 'Professional and authoritative, suitable for business audiences';
            case 'casual':
                return 'Friendly and conversational, easy to read';
            case 'technical':
                return 'Technical and detailed, for expert audiences';
            case 'creative':
                return 'Creative and engaging, with storytelling elements';
            default:
                return 'Professional and authoritative';
        }
    }
}

// Initialize the plugin
new AI_Blog_Writer();
