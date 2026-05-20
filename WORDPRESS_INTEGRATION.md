# WordPress Integration Guide

This guide will help you integrate the Packers And Movers landing page into your WordPress site.

## Files Created

- `page-packers-movers.php` - WordPress page template
- `functions.php` - Functions for enqueuing assets
- `packers-movers-style.css` - Custom CSS styles
- `packers-movers-script.js` - Custom JavaScript

## Installation Methods

### Method 1: Add to Existing Theme (Recommended)

#### Step 1: Upload Files to Your Theme

1. Connect to your WordPress site via FTP or use your hosting file manager
2. Navigate to: `/wp-content/themes/your-theme-name/`
3. Upload the following files:
   - `page-packers-movers.php` → `/wp-content/themes/your-theme-name/`
   - `packers-movers-style.css` → `/wp-content/themes/your-theme-name/`
   - `packers-movers-script.js` → `/wp-content/themes/your-theme-name/`

#### Step 2: Add Functions to Theme

1. Open your theme's `functions.php` file
2. Copy the contents from the provided `functions.php` file
3. Paste it at the end of your theme's `functions.php` file
4. Save the file

**Alternative:** Create a child theme and add the functions there to preserve changes during theme updates.

#### Step 3: Create the Page in WordPress

1. Log in to your WordPress admin dashboard
2. Go to **Pages → Add New**
3. Enter a title (e.g., "Packers And Movers" or "Home")
4. On the right sidebar, under **Page Attributes**, find **Template**
5. Select "Packers And Movers Landing Page" from the dropdown
6. Click **Publish**

#### Step 4: Set as Homepage (Optional)

1. Go to **Settings → Reading**
2. Under "Your homepage displays", select "A static page"
3. Choose the page you just created as "Homepage"
4. Click **Save Changes**

### Method 2: Create a Custom Plugin

#### Step 1: Create Plugin Directory

1. Navigate to: `/wp-content/plugins/`
2. Create a new folder: `packers-movers-landing`

#### Step 2: Create Plugin Files

1. Inside the plugin folder, create `packers-movers-landing.php` with this content:

```php
<?php
/*
Plugin Name: Packers And Movers Landing Page
Description: Custom landing page template for Packers And Movers
Version: 1.0.0
Author: Your Name
*/

// Enqueue assets
function packers_movers_enqueue_assets() {
    // MDB CSS
    wp_enqueue_style('mdb-css', 'https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css', array(), '6.4.0');
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap', array(), null);
    
    // Custom CSS
    wp_enqueue_style('packers-movers-custom', plugin_dir_url(__FILE__) . 'packers-movers-style.css', array(), '1.0.0');
    
    // MDB JS
    wp_enqueue_script('mdb-js', 'https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js', array(), '6.4.0', true);
    
    // Custom JS
    wp_enqueue_script('packers-movers-custom', plugin_dir_url(__FILE__) . 'packers-movers-script.js', array('mdb-js'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'packers_movers_enqueue_assets');

// Add custom body class
function packers_movers_body_class($classes) {
    if (is_page_template('page-packers-movers.php')) {
        $classes[] = 'packers-movers-landing';
    }
    return $classes;
}
add_filter('body_class', 'packers_movers_body_class');

// Register page template
function packers_movers_register_template($templates) {
    $templates['page-packers-movers.php'] = 'Packers And Movers Landing Page';
    return $templates;
}
add_filter('theme_page_templates', 'packers_movers_register_template');

// Load template from plugin
function packers_movers_load_template($template) {
    if (is_page_template('page-packers-movers.php')) {
        $template = plugin_dir_path(__FILE__) . 'page-packers-movers.php';
    }
    return $template;
}
add_filter('template_include', 'packers_movers_load_template');
```

2. Upload these files to the plugin folder:
   - `page-packers-movers.php`
   - `packers-movers-style.css`
   - `packers-movers-script.js`

#### Step 3: Activate the Plugin

1. Go to **Plugins** in WordPress admin
2. Find "Packers And Movers Landing Page"
3. Click **Activate**

#### Step 4: Create the Page (Same as Method 1, Step 3)

### Method 3: Child Theme (Best for Updates)

#### Step 1: Create Child Theme

1. Navigate to: `/wp-content/themes/`
2. Create a new folder: `your-theme-child`

#### Step 2: Create style.css

```css
/*
Theme Name: Your Theme Child
Theme URI: https://example.com/
Description: Child theme for Your Theme
Author: Your Name
Author URI: https://example.com/
Template: your-theme-name
Version: 1.0.0
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: your-theme-child
*/

@import url("../your-theme-name/style.css");

/* Custom styles will be added here */
```

#### Step 3: Create functions.php

Copy the contents from the provided `functions.php` file and save it in the child theme folder.

#### Step 4: Upload Template Files

Upload these files to the child theme folder:
- `page-packers-movers.php`
- `packers-movers-style.css`
- `packers-movers-script.js`

#### Step 5: Activate Child Theme

1. Go to **Appearance → Themes**
2. Find and activate your child theme
3. Create the page using the template (as in Method 1)

## Customization

### Update Contact Information

Edit the contact details in `page-packers-movers.php` in the footer section:

```php
<p style="color: rgba(255,255,255,0.8); margin-bottom: 0.8rem;">
    <i class="fas fa-map-marker-alt me-2" style="color: var(--primary-color);"></i>
    123 Moving Street, City, India
</p>
<p style="color: rgba(255,255,255,0.8); margin-bottom: 0.8rem;">
    <i class="fas fa-phone me-2" style="color: var(--primary-color);"></i>
    +91 98765 43210
</p>
<p style="color: rgba(255,255,255,0.8);">
    <i class="fas fa-envelope me-2" style="color: var(--primary-color);"></i>
    info@packersandmovers.com
</p>
```

### Change Colors

Edit the CSS variables in `packers-movers-style.css`:

```css
:root {
    --primary-color: #ff6b35;
    --secondary-color: #2c3e50;
    --accent-color: #27ae60;
    --light-bg: #f8f9fa;
}
```

### Modify Services

Add or remove service cards in `page-packers-movers.php` in the Services Section.

## Form Handling

The contact form includes built-in WordPress form handling:

- Form submissions are sent to the admin email
- Includes nonce verification for security
- Sanitizes all input data
- Shows success/error messages

To customize the email recipient, modify the `$to` variable in `page-packers-movers.php`:

```php
$to = get_option('admin_email'); // Or use a specific email: 'your-email@example.com'
```

## Troubleshooting

### Template Not Showing in Dropdown

1. Clear your WordPress cache
2. Deactivate and reactivate the plugin (if using Method 2)
3. Ensure files are uploaded to the correct location
4. Check file permissions (should be 644 for files, 755 for directories)

### Styles Not Loading

1. Check that assets are being enqueued correctly
2. Clear browser and WordPress cache
3. Verify CDN links are accessible
4. Check browser console for errors

### Form Not Submitting

1. Ensure WordPress mail function is working
2. Check spam folder
3. Verify server email configuration
4. Check PHP error logs

### Navbar/Theme Header Still Showing

The CSS includes rules to hide the default theme header/footer. If they still appear:

1. Check your theme's header/footer selectors
2. Update the CSS in `packers-movers-style.css` to target the correct elements
3. Or use a blank page template plugin

## Security Notes

- The form includes nonce verification
- All input is sanitized before processing
- Email addresses are validated
- No sensitive data is stored in the database

## Performance Optimization

- All libraries are loaded via CDN
- CSS and JS are minified in production
- Images should be optimized before upload
- Consider using a caching plugin (WP Rocket, W3 Total Cache)

## SEO Optimization

The template includes semantic HTML structure. For better SEO:

1. Install an SEO plugin (Yoast SEO or Rank Math)
2. Add meta descriptions and keywords
3. Optimize images with alt tags
4. Create an XML sitemap
5. Ensure fast loading times

## Support

For issues or questions:
- Check WordPress codex: https://codex.wordpress.org/
- Review theme documentation
- Contact your theme developer for theme-specific issues

## License

This integration is free to use and modify for your Packers And Movers business.
