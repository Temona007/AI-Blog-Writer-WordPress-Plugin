# AI Blog Writer WordPress Plugin

A powerful WordPress plugin that uses OpenAI's advanced AI technology to generate SEO-optimized blog posts with a simple, intuitive interface designed for non-technical users.

## Features

### 🚀 Core Features
- **AI-Powered Content Generation**: Uses OpenAI's GPT-4 model to create high-quality, engaging blog posts
- **SEO Optimization**: Automatically generates SEO-optimized content with proper keywords and meta descriptions
- **Multiple Writing Tones**: Choose from Professional, Casual, Technical, or Creative writing styles
- **Flexible Content Length**: Generate short (500-800 words), medium (1000-1500 words), or long (2000-3000 words) posts
- **Keyword Integration**: Specify target keywords for better SEO performance
- **One-Click Publishing**: Save generated content directly as WordPress drafts

### 🎨 User Experience
- **Professional Interface**: Clean, modern design with blue/gray/white color scheme
- **Smooth Animations**: Beautiful transitions and hover effects
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile devices
- **Intuitive Workflow**: Simple 3-step process for content generation
- **Real-time Feedback**: Loading states and success/error messages

### 🔧 Technical Features
- **WordPress Integration**: Seamlessly integrates with WordPress admin
- **AJAX-powered**: Fast, responsive interactions without page reloads
- **Security**: Proper nonce verification and input sanitization
- **Accessibility**: WCAG compliant with keyboard navigation support
- **Performance Optimized**: Efficient code with minimal resource usage

## Installation

### Method 1: Manual Installation
1. Download the plugin files
2. Upload the `ai-blog-writer-wp-plugin` folder to your `/wp-content/plugins/` directory
3. Activate the plugin through the 'Plugins' menu in WordPress
4. Go to 'AI Blog Writer' → 'Settings' to configure your OpenAI API key

### Method 2: ZIP Upload
1. Create a ZIP file of the plugin folder
2. Go to WordPress Admin → Plugins → Add New → Upload Plugin
3. Choose the ZIP file and click 'Install Now'
4. Activate the plugin and configure settings

## Configuration

### 1. Get OpenAI API Key
1. Visit [OpenAI Platform](https://platform.openai.com/api-keys)
2. Sign up or log in to your account
3. Navigate to API Keys section
4. Create a new API key
5. Copy the key (keep it secure!)

### 2. Configure Plugin Settings
1. Go to WordPress Admin → AI Blog Writer → Settings
2. Enter your OpenAI API key
3. Set your preferred default tone and post length
4. Save settings

## Usage

### Generating Content
1. Navigate to 'AI Blog Writer' in your WordPress admin menu
2. Enter your blog post topic in the "Topic" field
3. (Optional) Add target keywords for SEO optimization
4. Select your preferred writing tone and post length
5. Click "Generate Post"
6. Review the generated content
7. Click "Save as Draft" to create a WordPress post

### Content Management
- **Preview**: Review generated title, excerpt, content, and meta description
- **Regenerate**: Create new content with the same parameters
- **Copy Content**: Copy all content to clipboard for external use
- **Edit Post**: Direct link to edit the saved draft in WordPress

## File Structure

```
ai-blog-writer-wp-plugin/
├── ai-blog-writer.php          # Main plugin file
├── templates/
│   ├── admin-page.php          # Main admin interface
│   └── settings-page.php       # Settings configuration
├── assets/
│   ├── css/
│   │   └── admin.css           # Professional styling
│   └── js/
│       └── admin.js            # Interactive functionality
└── README.md                   # This file
```

## Requirements

- **WordPress**: 5.0 or higher
- **PHP**: 7.4 or higher
- **OpenAI API**: Valid API key with credits
- **Browser**: Modern browser with JavaScript enabled

## Security

- All user inputs are properly sanitized
- AJAX requests use WordPress nonces for security
- API keys are stored securely in WordPress options
- No sensitive data is logged or exposed

## Support

### Common Issues

**"OpenAI API key not configured"**
- Go to Settings and enter your valid API key
- Ensure the key has sufficient credits

**"Failed to generate content"**
- Check your internet connection
- Verify your OpenAI API key is valid
- Ensure you have sufficient API credits

**"Content not saving"**
- Check WordPress permissions (you need 'publish_posts' capability)
- Verify WordPress database is accessible

### Getting Help
- Check the plugin settings for configuration issues
- Ensure your WordPress installation meets the requirements
- Verify your OpenAI API key is active and has credits

## Changelog

### Version 1.0.0
- Initial release
- AI-powered content generation
- SEO optimization features
- Professional admin interface
- Multiple writing tones and lengths
- WordPress integration

## License

This plugin is licensed under the GPL v2 or later.

## Credits

- Built with WordPress best practices
- Uses OpenAI's GPT-4 API for content generation
- Professional UI/UX design with modern CSS animations
- Responsive design for all devices

---

**Note**: This plugin requires an active OpenAI API key with sufficient credits to function. API usage costs are determined by OpenAI's pricing structure.
