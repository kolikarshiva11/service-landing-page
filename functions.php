<?php
/**
 * Packers And Movers Landing Page - Functions
 * 
 * Add this to your theme's functions.php file or create a custom plugin
 */

// Enqueue MDB CSS and JS, Font Awesome, and custom styles
function packers_movers_enqueue_assets() {
    // MDB CSS
    wp_enqueue_style('mdb-css', 'https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css', array(), '6.4.0');
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap', array(), null);
    
    // Custom CSS
    wp_enqueue_style('packers-movers-custom', get_template_directory_uri() . '/packers-movers-style.css', array(), '1.0.0');
    
    // MDB JS
    wp_enqueue_script('mdb-js', 'https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js', array(), '6.4.0', true);
    
    // Custom JS
    wp_enqueue_script('packers-movers-custom', get_template_directory_uri() . '/packers-movers-script.js', array('mdb-js'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'packers_movers_enqueue_assets');

// Add custom body class for the landing page
function packers_movers_body_class($classes) {
    if (is_page_template('page-packers-movers.php')) {
        $classes[] = 'packers-movers-landing';
    }
    return $classes;
}
add_filter('body_class', 'packers_movers_body_class');

// Remove default theme header/footer for landing page (optional)
function packers_movers_template_redirect() {
    if (is_page_template('page-packers-movers.php')) {
        remove_action('wp_head', 'wp_print_styles', 8);
    }
}
add_action('template_redirect', 'packers_movers_template_redirect');
