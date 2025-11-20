<?php
/**
 * Enqueue scripts and styles
 */
function mycustom_enqueue_scripts() {
    // Bootstrap CSS
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css', [], '5.3.8');
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', [], '6.5.1');
    
    // Bootstrap Icons (NEW)
    wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css', [], '1.13.1');
    
    // Swiper CSS
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], '11.0');
    
    // Custom CSS
    wp_enqueue_style('mycustom-main', get_template_directory_uri() . '/assets/css/style.css', [], '1.1');
    wp_enqueue_style('mycustom-responsive', get_template_directory_uri() . '/assets/css/responsive.css', [], '1.1');
    
    // Theme stylesheet (style.css in root)
    wp_enqueue_style('mycustom-style', get_stylesheet_uri());

    // jQuery (WordPress built-in)
    wp_enqueue_script('jquery');
    
    // Add favicon link
    echo '<link rel="icon" href="' . get_template_directory_uri() . '/assets/images/favicon.ico" type="image/x-icon" />' . "\n";

    
    // Swiper JS
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], '11.0', true);
    
    // Bootstrap Bundle JS (includes Popper.js)
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js', ['jquery'], '5.3.8', true);

    // Keycloak JS Library (NEW)
    wp_enqueue_script('keycloak-js', 'https://cdn.jsdelivr.net/npm/keycloak-js@23.0.3/dist/keycloak.min.js', [], '23.0.3', true);
    
    // Keycloak Authentication Modules (NEW)
    wp_enqueue_script('keycloak-config', get_template_directory_uri() . '/assets/js/keycloak-config.js', [], '4', true);
    wp_enqueue_script('keycloak-auth', get_template_directory_uri() . '/assets/js/keycloak-auth.js', ['keycloak-js', 'keycloak-config'], '4', true);
    wp_enqueue_script('keycloak-init', get_template_directory_uri() . '/assets/js/keycloak-init.js', ['keycloak-auth'], '4', true);
    
    // API Config (NEW)
    wp_enqueue_script('api-config', get_template_directory_uri() . '/assets/js/config.js', [], '1.0', true);
    
    // Market Search (NEW)
    wp_enqueue_script('market-search', get_template_directory_uri() . '/assets/js/market-search.js', ['jquery', 'api-config'], '1.0', true);

    // jQuery UI for sortable (needed for TOC management)
    wp_enqueue_script('jquery-ui-sortable');
    wp_enqueue_style('jquery-ui', 'https://code.jquery.com/ui/1.13.2/themes/ui-lightness/jquery-ui.css', [], '1.13.2');
    
    // AOS (Animate On Scroll) - for Privacy Policy and other pages
    wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js', [], '2.3.1', true);
    wp_enqueue_style('aos-css', 'https://unpkg.com/aos@2.3.1/dist/aos.css', [], '2.3.1');
    
    // Custom JS
    wp_enqueue_script('mycustom-script', get_template_directory_uri() . '/assets/js/script.js', ['jquery', 'bootstrap-js'], '1.1', true);
    
    // Initialize AOS after scripts load
    wp_add_inline_script('aos-js', 'AOS.init();', 'after');
    
    // Localize script for WordPress data
    wp_localize_script('mycustom-script', 'wpData', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'homeUrl' => home_url('/'),
        'themeUrl' => get_template_directory_uri(),
        'siteName' => get_bloginfo('name')
    ));
    
    // Localize script for AJAX (Blog)
    wp_localize_script('mycustom-script', 'blogAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('blog_filter_nonce')
    ));
    
    // Localize script for AJAX (Announcements)
    wp_localize_script('mycustom-script', 'announcementAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('announcement_filter_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'mycustom_enqueue_scripts');

/**
 * Theme setup
 */
function mycustom_theme_setup() {
    // Add theme support for title tag
    add_theme_support('title-tag');
    
    // Add theme support for post thumbnails (featured images)
    add_theme_support('post-thumbnails');
    
    // Add custom image sizes for blog cards
    add_image_size('blog-card', 400, 300, true);
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu (Desktop)', 'mycustomtheme'),
        'mobile' => __('Mobile Menu', 'mycustomtheme'),
        'footer' => __('Footer Menu', 'mycustomtheme')
    ));
    
    // Add theme support for custom menu items (for footer categories)
    add_theme_support('menus');
    
    // Add support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ));
    
    // Add support for post formats
    add_theme_support('post-formats', array(
        'aside',
        'gallery',
        'link',
        'image',
        'quote',
        'status',
        'video',
        'audio',
        'chat'
    ));
}
add_action('after_setup_theme', 'mycustom_theme_setup');

/**
 * Disable block templates to ensure classic PHP templates are always used
 * This prevents WordPress from using block templates that override single.php
 */
function mycustom_disable_block_templates() {
    // Remove block template support to force use of classic PHP templates
    remove_theme_support('block-templates');
}
add_action('after_setup_theme', 'mycustom_disable_block_templates', 11);

/**
 * Remove title blocks from content - theme handles title in entry-header
 */
function mycustom_remove_title_from_content($content) {
    if (is_single() && in_the_loop()) {
        // Remove Gutenberg title/post-title blocks
        $content = preg_replace('/<!--\s*wp:post-title[^>]*\/-->/i', '', $content);
        $content = preg_replace('/<!--\s*wp:post-title[^>]*-->.*?<!--\s*\/wp:post-title\s*-->/is', '', $content);
    }
    return $content;
}
add_filter('the_content', 'mycustom_remove_title_from_content', 1);

/**
 * Hide default page content on Privacy Policy page
 * The custom template handles all content display via meta boxes
 */
function mycustom_hide_privacy_policy_default_content($content) {
    global $post;
    
    if (is_page() && $post) {
        $page_template = get_page_template_slug($post->ID);
        
        // If using Privacy Policy template, hide default content
        if ($page_template === 'page-privacy-policy.php' || $page_template === 'page-privacy-policy-dynamic.php') {
            return ''; // Return empty - template handles all content
        }
        
        // Also check by slug
        if ($post->post_name === 'privacy-policy') {
            return ''; // Return empty - template handles all content
        }
    }
    
    return $content;
}
add_filter('the_content', 'mycustom_hide_privacy_policy_default_content', 999);

/**
 * COMPREHENSIVE: Transform Gutenberg blocks to your custom theme structure
 * This ensures ALL posts use your custom theme styling and HTML structure
 */
function mycustom_replace_block_classes($content) {
    // Only process on single posts and pages
    if (!is_single() && !is_page()) {
        return $content;
    }
    
    // Create DOMDocument to parse and modify HTML
    if (class_exists('DOMDocument')) {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->encoding = 'UTF-8';
        
        // Wrap content in a container for proper parsing
        $html = '<div>' . mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8') . '</div>';
        @$dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        
        $xpath = new DOMXPath($dom);
        
        // 1. TRANSFORM HEADINGS (h1-h6) - Add your custom classes
        $headings = $xpath->query('//h1 | //h2 | //h3 | //h4 | //h5 | //h6');
        foreach ($headings as $heading) {
            $tag = $heading->tagName;
            $existing_classes = $heading->getAttribute('class');
            
            // Remove all WordPress block classes
            $existing_classes = preg_replace('/\bwp-block-[^\s]*/i', '', $existing_classes);
            $existing_classes = preg_replace('/\bhas-[^\s]*/i', '', $existing_classes);
            $existing_classes = preg_replace('/\s+/', ' ', trim($existing_classes));
            
            // Apply your custom theme classes based on heading level
            if ($tag == 'h3') {
                // h3 gets: fw-medium fs-4 letter-spacing-1 mb-2 lh-base
                $new_classes = 'fw-medium fs-4 letter-spacing-1 mb-2 lh-base';
            } elseif ($tag == 'h2') {
                // h2 gets: fw-medium fs-3 letter-spacing-1 mb-2 lh-base (from your single.php)
                $new_classes = 'fw-medium fs-3 letter-spacing-1 mb-2 lh-base';
            } elseif ($tag == 'h1') {
                $new_classes = 'fw-bold fs-1 letter-spacing-1 mb-3 lh-base';
            } else {
                // h4, h5, h6 - keep existing or add basic classes
                $new_classes = 'fw-medium mb-2 lh-base';
            }
            
            // Merge with existing classes (if any custom ones remain)
            if (!empty($existing_classes)) {
                $new_classes = $existing_classes . ' ' . $new_classes;
            }
            
            $heading->setAttribute('class', trim($new_classes));
        }
        
        // 2. TRANSFORM LISTS (ul/ol) - Add your custom structure
        $lists = $xpath->query('//ul | //ol');
        foreach ($lists as $list) {
            $tag = $list->tagName;
            
            // Remove all WordPress block classes
            $existing_classes = $list->getAttribute('class');
            $existing_classes = preg_replace('/\bwp-block-[^\s]*/i', '', $existing_classes);
            $existing_classes = preg_replace('/\bhas-[^\s]*/i', '', $existing_classes);
            $existing_classes = preg_replace('/\bis-[^\s]*/i', '', $existing_classes);
            $existing_classes = preg_replace('/\s+/', ' ', trim($existing_classes));
            
            // Apply your custom theme classes for ul
            if ($tag == 'ul') {
                $new_classes = 'small blog-list-p ps-3 my-3 fs-6';
                $list->setAttribute('style', 'list-style: disc');
            } else {
                // ol lists
                $new_classes = 'small blog-list-p ps-3 my-3 fs-6';
            }
            
            // Merge with existing classes
            if (!empty($existing_classes)) {
                $new_classes = $existing_classes . ' ' . $new_classes;
            }
            
            $list->setAttribute('class', trim($new_classes));
            
            // 3. WRAP LIST ITEMS CONTENT IN <p> TAGS
            $list_items = $xpath->query('.//li', $list);
            foreach ($list_items as $li) {
                // Check if li has direct text nodes or other elements
                $has_p = $xpath->query('.//p', $li);
                if ($has_p->length == 0) {
                    // No <p> tag found, wrap content in <p>
                    $fragment = $dom->createDocumentFragment();
                    $p = $dom->createElement('p');
                    
                    // Move all child nodes into the <p> tag
                    while ($li->firstChild) {
                        $child = $li->removeChild($li->firstChild);
                        $p->appendChild($child);
                    }
                    
                    $li->appendChild($p);
                }
            }
        }
        
        // 4. TRANSFORM IMAGES - Wrap in your custom div structure
        $images = $xpath->query('//img[not(ancestor::div[@class="bolg-sec-between-img"])]');
        foreach ($images as $img) {
            // Check if image is already wrapped in our custom div
            $parent = $img->parentNode;
            
            // Skip if already in our custom wrapper
            if ($parent && $parent->nodeName == 'div' && 
                strpos($parent->getAttribute('class'), 'bolg-sec-between-img') !== false) {
                continue;
            }
            
            // Create wrapper div
            $wrapper = $dom->createElement('div');
            $wrapper->setAttribute('class', 'bolg-sec-between-img mb-4');
            
            // Remove WordPress classes from image
            $img_classes = $img->getAttribute('class');
            $img_classes = preg_replace('/\bwp-block-image[^\s]*/i', '', $img_classes);
            $img_classes = preg_replace('/\bwp-image-\d+/i', '', $img_classes);
            $img_classes = preg_replace('/\bhas-[^\s]*/i', '', $img_classes);
            $img_classes = preg_replace('/\s+/', ' ', trim($img_classes));
            
            // Add img-fluid class if not present
            if (strpos($img_classes, 'img-fluid') === false) {
                $img_classes = trim($img_classes . ' img-fluid w-100');
            }
            
            if (!empty($img_classes)) {
                $img->setAttribute('class', $img_classes);
            }
            
            // Clone image and wrap it
            $img_clone = $img->cloneNode(true);
            $wrapper->appendChild($img_clone);
            
            // Replace original image with wrapper
            if ($img->parentNode) {
                $img->parentNode->replaceChild($wrapper, $img);
            }
        }
        
        // 5. Remove all remaining wp-block-* classes from all elements
        $all_elements = $xpath->query('//*[contains(@class, "wp-block")]');
        foreach ($all_elements as $element) {
            $classes = $element->getAttribute('class');
            $classes = preg_replace('/\bwp-block-[^\s]*/i', '', $classes);
            $classes = preg_replace('/\bhas-[^\s]*/i', '', $classes);
            $classes = preg_replace('/\bis-[^\s]*/i', '', $classes);
            $classes = preg_replace('/\bcolumns-[^\s]*/i', '', $classes);
            $classes = preg_replace('/\bis-cropped|\bis-layout-[^\s]*/i', '', $classes);
            $classes = preg_replace('/\s+/', ' ', trim($classes));
            if (!empty($classes)) {
                $element->setAttribute('class', $classes);
            } else {
                $element->removeAttribute('class');
            }
        }
        
        // 6. Transform paragraphs - Remove wp-block-paragraph
        $paragraphs = $xpath->query('//p');
        foreach ($paragraphs as $para) {
            $classes = $para->getAttribute('class');
            $classes = preg_replace('/\bwp-block-paragraph[^\s]*/i', '', $classes);
            $classes = preg_replace('/\bhas-[^\s]*/i', '', $classes);
            $classes = preg_replace('/\s+/', ' ', trim($classes));
            if (!empty($classes)) {
                $para->setAttribute('class', $classes);
            } else {
                $para->removeAttribute('class');
            }
        }
        
        // 7. Remove figure wrappers around images (we're using our own div)
        $figures = $xpath->query('//figure[.//img]');
        foreach ($figures as $figure) {
            $img = $xpath->query('.//img', $figure)->item(0);
            if ($img) {
                // Create our wrapper div
                $wrapper = $dom->createElement('div');
                $wrapper->setAttribute('class', 'bolg-sec-between-img mb-4');
                
                // Clone image
                $img_clone = $img->cloneNode(true);
                
                // Remove WordPress classes
                $img_classes = $img_clone->getAttribute('class');
                $img_classes = preg_replace('/\bwp-block-image[^\s]*/i', '', $img_classes);
                $img_classes = preg_replace('/\bwp-image-\d+/i', '', $img_classes);
                $img_classes = preg_replace('/\bhas-[^\s]*/i', '', $img_classes);
                if (strpos($img_classes, 'img-fluid') === false) {
                    $img_classes = trim($img_classes . ' img-fluid w-100');
                }
                $img_clone->setAttribute('class', trim($img_classes));
                
                $wrapper->appendChild($img_clone);
                
                // Replace figure with our div
                if ($figure->parentNode) {
                    $figure->parentNode->replaceChild($wrapper, $figure);
                }
            }
        }
        
        // Get the modified HTML
        $body = $dom->getElementsByTagName('div')->item(0);
        if ($body) {
            $new_html = '';
            foreach ($body->childNodes as $node) {
                $new_html .= $dom->saveHTML($node);
            }
            return $new_html;
        }
    }
    
    // Fallback: Simple regex replacement if DOMDocument fails
    $content = preg_replace('/\bwp-block-[^\s]*/i', '', $content);
    $content = preg_replace('/\bhas-[^\s]*/i', '', $content);
    $content = preg_replace('/\bis-[^\s]*/i', '', $content);
    $content = preg_replace('/\bcolumns-[^\s]*/i', '', $content);
    $content = preg_replace('/\s{2,}/', ' ', $content);
    
    return $content;
}
add_filter('the_content', 'mycustom_replace_block_classes', 20);

/**
 * Remove WordPress block wrapper comments from content
 */
function mycustom_remove_block_comments($content) {
    if (is_single() || is_page()) {
        // Remove all Gutenberg block comments
        $content = preg_replace('/<!--\s*wp:[^>]*-->/i', '', $content);
        $content = preg_replace('/<!--\s*\/wp:[^>]*-->/i', '', $content);
    }
    return $content;
}
add_filter('the_content', 'mycustom_remove_block_comments', 25);

/**
 * Custom Footer Menu Walker
 * Maintains exact footer menu structure with categories and sub-items
 * Structure: Category (parent) -> Menu Items (children)
 * 
 * How to use in WordPress Admin:
 * 1. Go to Appearance > Menus
 * 2. Create/Edit "Footer Menu"
 * 3. Add top-level items (these become category headings)
 * 4. Add child items under each category (these become menu links)
 * 5. For larger sections, add CSS class "footer-menu-large" to the top-level item
 */
class Mycustom_Footer_Menu_Walker extends Walker_Nav_Menu {
    
    /**
     * Start the list before the elements are added
     */
    function start_lvl(&$output, $depth = 0, $args = null) {
        // When we start a submenu (children), open the <ul> tag
        if ($depth === 0) {
            $output .= '<ul class="list-unstyled small mb-0">';
        }
    }
    
    /**
     * End the list after the elements are added
     */
    function end_lvl(&$output, $depth = 0, $args = null) {
        // When we end a submenu, close the <ul> and the category div
        if ($depth === 0) {
            $output .= '</ul>';
            $output .= '</div>';
        }
    }
    
    /**
     * Start the element output
     */
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        // Top level items (depth 0) are categories (headings)
        if ($depth === 0) {
            // Get custom column classes from menu item CSS classes
            // Default: col-6 col-sm-6 col-md-4 col-lg-2
            // For larger sections: add CSS class "footer-menu-large" to menu item in admin
            $col_classes = 'col-6 col-sm-6 col-md-4 col-lg-2';
            if (in_array('footer-menu-large', $item->classes)) {
                $col_classes = 'col-12 col-sm-12 col-md-8 col-lg-2';
            }
            
            // Start category div
            $output .= '<div class="' . esc_attr($col_classes) . '">';
            $output .= '<h6 class="footer-menu-heading fw-bold" style="margin-bottom: 20px;">';
            $output .= esc_html($item->title);
            $output .= '</h6>';
        } else {
            // Sub-items (depth 1) are menu links under categories
            $output .= '<li class="mb-1 mb-md-2">';
            $output .= '<a href="' . esc_url($item->url) . '">';
            $output .= esc_html($item->title);
            $output .= '</a>';
        }
    }
    
    /**
     * End the element output
     */
    function end_el(&$output, $item, $depth = 0, $args = null) {
        // Only close <li> for sub-items (depth 1)
        // Category closing is handled in end_lvl
        if ($depth === 1) {
            $output .= '</li>';
        }
    }
}

/**
 * Custom Nav Walker for maintaining exact menu format
 * Supports dropdown menus with icons and descriptions
 */
class Mycustom_Nav_Walker extends Walker_Nav_Menu {
    
    /**
     * Start the element output - for <li>
     */
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"nav-dropdown-menu\">\n";
    }
    
    /**
     * Start the element - for menu item
     */
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        // Get custom fields
        $icon_url = get_post_meta($item->ID, '_menu_item_icon', true);
        $description = $item->description;
        
        // Check if item has children
        $has_children = in_array('menu-item-has-children', $item->classes);
        
        // Build classes
        if ($depth === 0) {
            // Top level menu items
            $classes = array('nav-item');
            
            if ($has_children) {
                $classes[] = 'has-dropdown';
            }
            
            // Check for special class (like seperate-item for CoPay Card)
            if (in_array('seperate-item', $item->classes)) {
                $classes = array('seperate-item');
            }
            
            $class_names = join(' ', apply_filters('nav_menu_css_class', $classes, $item, $args, $depth));
            $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
            
            $output .= $indent . '<li' . $class_names . '>';
            
            // Build link
            $atts = array();
            $atts['href'] = !empty($item->url) ? $item->url : 'javascript:void(0)';
            
            if (in_array('seperate-item', $item->classes)) {
                $atts['class'] = 'co-pay-btn';
            } else {
                $atts['class'] = 'nav-link';
            }
            
            $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);
            
            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                    $attributes .= ' ' . $attr . '="' . $value . '"';
                }
            }
            
            $item_output = '<a' . $attributes . '>';
            $item_output .= apply_filters('the_title', $item->title, $item->ID);
            $item_output .= '</a>';
            
            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
            
        } else {
            // Dropdown menu items
            $output .= $indent . '<li class="nav-dropdown-item">';
            
            $atts = array();
            $atts['href'] = !empty($item->url) ? $item->url : '#';
            $atts['class'] = 'drop-down-item-inner';
            
            $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);
            
            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                    $attributes .= ' ' . $attr . '="' . $value . '"';
                }
            }
            
            $item_output = '<a' . $attributes . '>';
            
            // Add icon if exists
            if (!empty($icon_url)) {
                $item_output .= '<div class="drop-down-item-inner-img">';
                $item_output .= '<img src="' . esc_url($icon_url) . '" alt="' . esc_attr($item->title) . '" />';
                $item_output .= '</div>';
            }
            
            // Add text content
            $item_output .= '<div class="drop-down-item-inner-text">';
            $item_output .= '<h5>' . apply_filters('the_title', $item->title, $item->ID) . '</h5>';
            
            // Add description if exists
            if (!empty($description)) {
                $item_output .= '<p>' . esc_html($description) . '</p>';
            }
            
            $item_output .= '</div>';
            $item_output .= '</a>';
            
            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
        }
    }
}

/**
 * Custom Mobile Nav Walker for mobile menu
 */
class Mycustom_Mobile_Nav_Walker extends Walker_Nav_Menu {
    
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"mobile-submenu\">\n";
    }
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        
        // Check if item has children
        $has_children = in_array('menu-item-has-children', $item->classes);
        
        if ($depth === 0) {
            // Top level mobile menu items
            $classes = array('mobile-nav-item');
            
            if ($has_children) {
                $classes[] = 'mobile-has-submenu';
            }
            
            $class_names = join(' ', apply_filters('nav_menu_css_class', $classes, $item, $args, $depth));
            $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
            
            $output .= $indent . '<li' . $class_names . '>';
            
            if ($has_children) {
                $output .= '<div class="mobile-nav-link-wrapper">';
            }
            
            // Build link
            $atts = array();
            $atts['href'] = !empty($item->url) ? $item->url : 'javascript:void(0)';
            $atts['class'] = 'mobile-nav-link';
            
            $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);
            
            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                    $attributes .= ' ' . $attr . '="' . $value . '"';
                }
            }
            
            $item_output = '<a' . $attributes . '>';
            $item_output .= apply_filters('the_title', $item->title, $item->ID);
            $item_output .= '</a>';
            
            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
            
            if ($has_children) {
                $output .= '<button class="mobile-submenu-toggle">';
                $output .= '<i class="bi bi-chevron-down"></i>';
                $output .= '</button>';
                $output .= '</div>';
            }
            
        } else {
            // Submenu items
            $output .= $indent . '<li>';
            
            $atts = array();
            $atts['href'] = !empty($item->url) ? $item->url : '#';
            
            $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);
            
            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                    $attributes .= ' ' . $attr . '="' . $value . '"';
                }
            }
            
            $item_output = '<a' . $attributes . '>';
            $item_output .= apply_filters('the_title', $item->title, $item->ID);
            $item_output .= '</a>';
            
            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
        }
    }
}

/**
 * Add custom fields to menu items for icons
 */
function mycustom_add_menu_item_custom_fields($item_id, $item, $depth, $args) {
    ?>
    <p class="field-icon description description-wide">
        <label for="edit-menu-item-icon-<?php echo $item_id; ?>">
            <?php _e('Icon URL', 'mycustomtheme'); ?><br />
            <input type="text" id="edit-menu-item-icon-<?php echo $item_id; ?>" class="widefat code edit-menu-item-icon" name="menu-item-icon[<?php echo $item_id; ?>]" value="<?php echo esc_attr(get_post_meta($item_id, '_menu_item_icon', true)); ?>" />
            <span class="description"><?php _e('Enter the full URL to the icon image (for dropdown items)', 'mycustomtheme'); ?></span>
        </label>
    </p>
    <?php
}
add_action('wp_nav_menu_item_custom_fields', 'mycustom_add_menu_item_custom_fields', 10, 4);

/**
 * Save menu item custom fields
 */
function mycustom_save_menu_item_custom_fields($menu_id, $menu_item_db_id, $args) {
    if (isset($_POST['menu-item-icon'][$menu_item_db_id])) {
        update_post_meta($menu_item_db_id, '_menu_item_icon', sanitize_text_field($_POST['menu-item-icon'][$menu_item_db_id]));
    }
}
add_action('wp_update_nav_menu_item', 'mycustom_save_menu_item_custom_fields', 10, 3);

/**
 * Auto-generate menu in WordPress admin (seed menu)
 * Only runs once to create the default menu structure
 */
function mycustom_create_default_menu() {
    // Check if menu already exists
    $menu_name = 'Main Navigation';
    $menu_exists = wp_get_nav_menu_object($menu_name);
    
    // Only create if it doesn't exist and flag is not set
    if (!$menu_exists && !get_option('mycustom_default_menu_created')) {
        
        // Create the menu
        $menu_id = wp_create_nav_menu($menu_name);
        
        if (!is_wp_error($menu_id)) {
            
            // Top Level Menu Items
            $buy_crypto = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Buy Crypto',
                'menu-item-url' => home_url('/market/'),
                'menu-item-status' => 'publish'
            ));
            
            $markets = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Markets',
                'menu-item-url' => home_url('/assets/'),
                'menu-item-status' => 'publish'
            ));
            
            $trade = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Trade',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish'
            ));
            
            $futures = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Futures',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish'
            ));
            
            $earn = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Earn',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish'
            ));
            
            $more = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'More',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish'
            ));
            
            $copay = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'CoPay Card',
                'menu-item-url' => home_url('/copay-card/'),
                'menu-item-status' => 'publish',
                'menu-item-classes' => 'seperate-item'
            ));
            
            // Trade Dropdown Items
            $spot = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Spot',
                'menu-item-url' => home_url('/spot/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $trade,
                'menu-item-description' => 'Buy and Sell crypto with ease'
            ));
            update_post_meta($spot, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img1.svg');
            
            $margin = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Margin',
                'menu-item-url' => home_url('/margin/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $trade,
                'menu-item-description' => 'Amplify your profits through the use of leverage'
            ));
            update_post_meta($margin, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img2.svg');
            
            $copy_trading = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Copy Trading',
                'menu-item-url' => home_url('/copy-trading/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $trade,
                'menu-item-description' => 'Copy elite trader with once click'
            ));
            update_post_meta($copy_trading, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img3.svg');
            
            $trading_bot = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Trading Bot',
                'menu-item-url' => home_url('/trading-bot/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $trade,
                'menu-item-description' => 'Simple, fast and reliable AI trading bot'
            ));
            update_post_meta($trading_bot, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img4.svg');
            
            // Futures Dropdown Items
            $usdt_futures = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'USDT-M Futures',
                'menu-item-url' => home_url('/futures/usdt-m/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $futures,
                'menu-item-description' => 'Trade using USD linear contracts'
            ));
            update_post_meta($usdt_futures, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img5.svg');
            
            $coin_futures = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'COIN-M Futures',
                'menu-item-url' => home_url('/futures/coin-m/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $futures,
                'menu-item-description' => 'Trade with coin-settled inverse contracts'
            ));
            update_post_meta($coin_futures, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img6.svg');
            
            // Earn Dropdown Items
            $overview = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Overview',
                'menu-item-url' => home_url('/earn/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $earn,
                'menu-item-description' => 'One-stop portal for all Earn products'
            ));
            update_post_meta($overview, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img7.svg');
            
            $simple_earn = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Simple Earn',
                'menu-item-url' => home_url('/earn/simple/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $earn,
                'menu-item-description' => 'Earn passive income on 100+ crypto assets'
            ));
            update_post_meta($simple_earn, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img8.svg');
            
            $staking = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Staking',
                'menu-item-url' => home_url('/earn/staking/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $earn,
                'menu-item-description' => 'Stake tokens and earn steady rewards'
            ));
            update_post_meta($staking, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img9.svg');
            
            // More Dropdown Items
            $vip = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'VIP Program',
                'menu-item-url' => home_url('/vip/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $more,
                'menu-item-description' => 'Get exclusive access to fee discount and more'
            ));
            update_post_meta($vip, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img10.svg');
            
            $referral = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Referral Program',
                'menu-item-url' => home_url('/referral/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $more,
                'menu-item-description' => 'Invite friends to earn over 2,000 USDT'
            ));
            update_post_meta($referral, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img11.svg');
            
            $affiliate = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Affiliate Program',
                'menu-item-url' => home_url('/affiliate/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $more,
                'menu-item-description' => 'Earn profits daily without risking principal'
            ));
            update_post_meta($affiliate, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img12.svg');
            
            $academy = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Cofinex Academy',
                'menu-item-url' => home_url('/academy/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $more,
                'menu-item-description' => 'Boost your trading skills with expert knowledge'
            ));
            update_post_meta($academy, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img13.svg');
            
            $help = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Help Center',
                'menu-item-url' => home_url('/help/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $more,
                'menu-item-description' => 'Access support for any product inquiries'
            ));
            update_post_meta($help, '_menu_item_icon', get_template_directory_uri() . '/assets/images/dropdown-item-img14.svg');
            
            // Assign menu to location
            $locations = get_theme_mod('nav_menu_locations');
            $locations['primary'] = $menu_id;
            $locations['mobile'] = $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
            
            // Set flag so it only runs once
            update_option('mycustom_default_menu_created', true);
        }
    }
}
add_action('after_setup_theme', 'mycustom_create_default_menu');

/**
 * Auto-generate footer menu in WordPress admin
 * Creates default footer menu structure if it doesn't exist
 */
function mycustom_create_default_footer_menu() {
    $menu_name = 'Footer Menu';
    $menu_exists = wp_get_nav_menu_object($menu_name);
    
    // Only create if it doesn't exist and flag is not set
    if (!$menu_exists && !get_option('mycustom_default_footer_menu_created')) {
        
        // Create the menu
        $menu_id = wp_create_nav_menu($menu_name);
        
        if (!is_wp_error($menu_id)) {
            
            // Create categories (parent items)
            $company = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Company',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish'
            ));
            
            $products = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Products',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish'
            ));
            
            $services = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Services',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish'
            ));
            
            $support = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Support',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish'
            ));
            
            $legal = wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Legal & Disclosures',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish',
                'menu-item-classes' => 'footer-menu-large'
            ));
            
            // Add menu items under Company
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'About Cofinex',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $company
            ));
            
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Contact Us',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $company
            ));
            
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Careers',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $company
            ));
            
            // Add menu items under Products
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Trade',
                'menu-item-url' => home_url('/spot/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $products
            ));
            
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Futures',
                'menu-item-url' => home_url('/futures/usdt-m/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $products
            ));
            
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Copy Trading',
                'menu-item-url' => home_url('/copy-trading/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $products
            ));
            
            // Add menu items under Services
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Buy Crypto',
                'menu-item-url' => home_url('/market/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $services
            ));
            
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Referral Program',
                'menu-item-url' => home_url('/referral/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $services
            ));
            
            // Add menu items under Support
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Help Center',
                'menu-item-url' => home_url('/help/'),
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $support
            ));
            
            // Add menu items under Legal
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Privacy Policy',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $legal
            ));
            
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title' => 'Terms & Conditions',
                'menu-item-url' => '#',
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $legal
            ));
            
            // Assign menu to footer location
            $locations = get_theme_mod('nav_menu_locations');
            $locations['footer'] = $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
            
            // Set flag so it only runs once
            update_option('mycustom_default_footer_menu_created', true);
        }
    }
}
add_action('after_setup_theme', 'mycustom_create_default_footer_menu');

/**
 * Excerpt length
 */
function mycustom_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'mycustom_excerpt_length');

/**
 * Excerpt more
 */
function mycustom_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'mycustom_excerpt_more');

/**
 * Get popular posts (based on comment count)
 */
function mycustom_get_popular_posts($count = 3, $exclude_id = 0) {
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => $count,
        'orderby' => 'comment_count',
        'order' => 'DESC',
        'post_status' => 'publish'
    );
    
    if ($exclude_id > 0) {
        $args['post__not_in'] = array($exclude_id);
    }
    
    return new WP_Query($args);
}

/**
 * Register Custom Post Type: Announcement
 */
function mycustom_register_announcement_post_type() {
    $labels = array(
        'name'                  => _x('Announcements', 'Post Type General Name', 'mycustomtheme'),
        'singular_name'         => _x('Announcement', 'Post Type Singular Name', 'mycustomtheme'),
        'menu_name'             => __('Announcements', 'mycustomtheme'),
        'name_admin_bar'        => __('Announcement', 'mycustomtheme'),
        'archives'              => __('Announcement Archives', 'mycustomtheme'),
        'attributes'            => __('Announcement Attributes', 'mycustomtheme'),
        'parent_item_colon'     => __('Parent Announcement:', 'mycustomtheme'),
        'all_items'             => __('All Announcements', 'mycustomtheme'),
        'add_new_item'          => __('Add New Announcement', 'mycustomtheme'),
        'add_new'               => __('Add New', 'mycustomtheme'),
        'new_item'              => __('New Announcement', 'mycustomtheme'),
        'edit_item'             => __('Edit Announcement', 'mycustomtheme'),
        'update_item'           => __('Update Announcement', 'mycustomtheme'),
        'view_item'             => __('View Announcement', 'mycustomtheme'),
        'view_items'            => __('View Announcements', 'mycustomtheme'),
        'search_items'          => __('Search Announcement', 'mycustomtheme'),
        'not_found'             => __('Not found', 'mycustomtheme'),
        'not_found_in_trash'    => __('Not found in Trash', 'mycustomtheme'),
    );
    
    $args = array(
        'label'                 => __('Announcement', 'mycustomtheme'),
        'description'           => __('Company Announcements', 'mycustomtheme'),
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-megaphone',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rewrite'               => array('slug' => 'announcements'),
    );
    
    register_post_type('announcement', $args);
    
    // Flush rewrite rules only once after activation
    if (get_option('mycustom_flush_rewrite_rules') !== 'done') {
        flush_rewrite_rules();
        update_option('mycustom_flush_rewrite_rules', 'done');
    }
}
add_action('init', 'mycustom_register_announcement_post_type', 0);

/**
 * Register Custom Taxonomy: Announcement Category
 */
function mycustom_register_announcement_taxonomy() {
    $labels = array(
        'name'                       => _x('Announcement Categories', 'Taxonomy General Name', 'mycustomtheme'),
        'singular_name'              => _x('Announcement Category', 'Taxonomy Singular Name', 'mycustomtheme'),
        'menu_name'                  => __('Categories', 'mycustomtheme'),
        'all_items'                  => __('All Categories', 'mycustomtheme'),
        'parent_item'                => __('Parent Category', 'mycustomtheme'),
        'parent_item_colon'          => __('Parent Category:', 'mycustomtheme'),
        'new_item_name'              => __('New Category Name', 'mycustomtheme'),
        'add_new_item'               => __('Add New Category', 'mycustomtheme'),
        'edit_item'                  => __('Edit Category', 'mycustomtheme'),
        'update_item'                => __('Update Category', 'mycustomtheme'),
        'view_item'                  => __('View Category', 'mycustomtheme'),
        'separate_items_with_commas' => __('Separate categories with commas', 'mycustomtheme'),
        'add_or_remove_items'        => __('Add or remove categories', 'mycustomtheme'),
        'choose_from_most_used'      => __('Choose from the most used', 'mycustomtheme'),
        'popular_items'              => __('Popular Categories', 'mycustomtheme'),
        'search_items'               => __('Search Categories', 'mycustomtheme'),
        'not_found'                  => __('Not Found', 'mycustomtheme'),
    );
    
    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => true,
        'show_in_rest'               => true,
        'rewrite'                    => array('slug' => 'announcement-category'),
    );
    
    register_taxonomy('announcement_category', array('announcement'), $args);
}
add_action('init', 'mycustom_register_announcement_taxonomy', 0);

/**
 * Custom pagination function - Matches demo/announcement.html structure
 * Automatically shows your custom pagination style on all pages
 */
function mycustom_custom_pagination($query = null, $echo = true) {
    global $wp_query;
    
    if (!$query) {
        $query = $wp_query;
    }
    
    $total_pages = $query->max_num_pages;
    $current_page = max(1, get_query_var('paged'));
    
    if ($total_pages <= 1) {
        return;
    }
    
    // Match exact structure from demo/announcement.html
    $pagination_html = '<div class="pagination-section">';
    $pagination_html .= '<div class="container">';
    $pagination_html .= '<div class="d-flex justify-content-between align-items-center">';
    
    // Previous button - Match demo structure: icon first, then text
    $pagination_html .= '<div class="pagination-prev">';
    if ($current_page > 1) {
        $pagination_html .= '<a href="' . esc_url(get_pagenum_link($current_page - 1)) . '">';
        $pagination_html .= '<i class="fa-solid fa-arrow-left"></i> ';
        $pagination_html .= 'Previous';
        $pagination_html .= '</a>';
    } else {
        $pagination_html .= '<span class="disabled">';
        $pagination_html .= '<i class="fa-solid fa-arrow-left"></i> ';
        $pagination_html .= 'Previous';
        $pagination_html .= '</span>';
    }
    $pagination_html .= '</div>';
    
    // Page numbers - Match demo structure: simple spans, active page gets class
    $pagination_html .= '<div class="pagination-page">';
    
    // Show first page if not in first 3 pages
    if ($current_page > 3) {
        $pagination_html .= '<a href="' . esc_url(get_pagenum_link(1)) . '"><span>1</span></a>';
        if ($current_page > 4) {
            $pagination_html .= '<span>...</span>';
        }
    }
    
    // Pages around current page (show 2 pages before and after)
    $start_page = max(1, $current_page - 2);
    $end_page = min($total_pages, $current_page + 2);
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        if ($i == $current_page) {
            $pagination_html .= '<span class="active">' . $i . '</span>';
        } else {
            $pagination_html .= '<a href="' . esc_url(get_pagenum_link($i)) . '"><span>' . $i . '</span></a>';
        }
    }
    
    // Show last page if not in last 3 pages
    if ($current_page < $total_pages - 2) {
        if ($current_page < $total_pages - 3) {
            $pagination_html .= '<span>...</span>';
        }
        $pagination_html .= '<a href="' . esc_url(get_pagenum_link($total_pages)) . '"><span>' . $total_pages . '</span></a>';
    }
    
    $pagination_html .= '</div>';
    
    // Next button - Match demo structure: text first, then icon
    $pagination_html .= '<div class="pagination-next">';
    if ($current_page < $total_pages) {
        $pagination_html .= '<a href="' . esc_url(get_pagenum_link($current_page + 1)) . '">';
        $pagination_html .= 'Next ';
        $pagination_html .= '<i class="fa-solid fa-arrow-right"></i>';
        $pagination_html .= '</a>';
    } else {
        $pagination_html .= '<span class="disabled">';
        $pagination_html .= 'Next ';
        $pagination_html .= '<i class="fa-solid fa-arrow-right"></i>';
        $pagination_html .= '</span>';
    }
    $pagination_html .= '</div>';
    
    $pagination_html .= '</div>';
    $pagination_html .= '</div>';
    $pagination_html .= '</div>';
    
    if ($echo) {
        echo $pagination_html;
    } else {
        return $pagination_html;
    }
}


/**
 * AJAX handler for blog filtering
 */
function mycustom_filter_posts() {
    check_ajax_referer('blog_filter_nonce', 'nonce');
    
    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : 'all';
    $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
    $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
    
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => get_option('posts_per_page'),
        'paged' => $paged
    );
    
    // Add category filter
    if ($category !== 'all') {
        $args['category_name'] = $category;
    }
    
    // Add search filter
    if (!empty($search)) {
        $args['s'] = $search;
    }
    
    $query = new WP_Query($args);
    
    if ($query->have_posts()) {
        ob_start();
        
        while ($query->have_posts()) {
            $query->the_post();
            $background_image = get_template_directory_uri() . '/assets/images/VectorGridSq.svg';
            $post_categories = get_the_category();
            $category_slugs = array();
            if ($post_categories) {
                foreach($post_categories as $cat) {
                    $category_slugs[] = $cat->slug;
                }
            }
            $category_data = implode(',', $category_slugs);
            ?>
            <div class="col-12 col-md-6 col-lg-4 blog-post-item" data-categories="<?php echo esc_attr($category_data); ?>" data-title="<?php echo esc_attr(strtolower(get_the_title())); ?>" data-content="<?php echo esc_attr(strtolower(wp_strip_all_tags(get_the_excerpt()))); ?>">
                <a href="<?php the_permalink(); ?>" class="blog-card position-relative p-3 z-index-1">
                    <div class="blog-card-image-overlay z-n1 position-absolute top-0 start-0 w-100 h-100" style="background: url('<?php echo esc_url($background_image); ?>') no-repeat center center / cover; opacity: 0.3;"></div>
                    <div class="blog-card-content">
                        <div class="blog-card-image mb-3 position-relative rounded-4 overflow-hidden">
                            <?php 
                            if ( has_post_thumbnail() ) {
                                the_post_thumbnail('blog-card', array('width' => '100%', 'height' => '100%', 'class' => 'img-fluid'));
                            } else {
                                echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/demo-blog-img1.jpg') . '" alt="' . esc_attr(get_the_title()) . '" width="100%" height="100%" />';
                            }
                            ?>
                        </div>
                        <h3 class="blog-card-title fs-5 fw-bold lh-base mb-3">
                            <?php the_title(); ?>
                        </h3>
                        <p class="blog-card-description mb-3 lh-base">
                            <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                        </p>
                        <div class="blog-card-link mb-2 fw-bold" style="color: var(--color-blue)">
                            Read More
                        </div>
                        <div class="date-time"><?php echo get_the_date('Y-m-d'); ?></div>
                    </div>
                </a>
            </div>
            <?php
        }
        
        $posts_html = ob_get_clean();
        
        // Get pagination
        $pagination_html = mycustom_custom_pagination($query, false);
        
        wp_send_json_success(array(
            'posts' => $posts_html,
            'pagination' => $pagination_html,
            'found_posts' => $query->found_posts
        ));
    } else {
        wp_send_json_error(array(
            'message' => 'No posts found'
        ));
    }
    
    wp_reset_postdata();
    wp_die();
}
add_action('wp_ajax_filter_posts', 'mycustom_filter_posts');
add_action('wp_ajax_nopriv_filter_posts', 'mycustom_filter_posts');

/**
 * AJAX handler for announcement filtering
 */
function mycustom_filter_announcements() {
    check_ajax_referer('announcement_filter_nonce', 'nonce');
    
    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : 'all';
    $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
    $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
    
    $args = array(
        'post_type' => 'announcement',
        'post_status' => 'publish',
        'posts_per_page' => get_option('posts_per_page'),
        'paged' => $paged
    );
    
    // Add category filter
    if ($category !== 'all') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'announcement_category',
                'field' => 'slug',
                'terms' => $category,
            ),
        );
    }
    
    // Add search filter
    if (!empty($search)) {
        $args['s'] = $search;
    }
    
    $query = new WP_Query($args);
    
    if ($query->have_posts()) {
        ob_start();
        
        echo '<ul class="annoucement-list">';
        while ($query->have_posts()) {
            $query->the_post();
            ?>
            <li>
                <a href="<?php the_permalink(); ?>">
                    <div class="annoucement-title">
                        <?php the_title(); ?>
                    </div>
                    <p>
                        <?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?>
                    </p>
                    <div class="annoucement-date"><?php echo get_the_date('Y-m-d'); ?></div>
                </a>
            </li>
            <?php
        }
        echo '</ul>';
        
        $posts_html = ob_get_clean();
        
        // Get pagination
        $pagination_html = mycustom_custom_pagination($query, false);
        
        wp_send_json_success(array(
            'posts' => $posts_html,
            'pagination' => $pagination_html,
            'found_posts' => $query->found_posts
        ));
    } else {
        wp_send_json_error(array(
            'message' => 'No announcements found'
        ));
    }
    
    wp_reset_postdata();
    wp_die();
}
add_action('wp_ajax_filter_announcements', 'mycustom_filter_announcements');
add_action('wp_ajax_nopriv_filter_announcements', 'mycustom_filter_announcements');

/**
 * Add custom meta boxes for Privacy Policy page
 */
function mycustom_add_privacy_policy_meta_boxes() {
    global $post;
    
    // Only show meta boxes on Privacy Policy page (by slug or template)
    $is_privacy_policy = false;
    
    if ($post) {
        // Check if page slug is privacy-policy
        if ($post->post_name === 'privacy-policy') {
            $is_privacy_policy = true;
        }
        
        // Check if page is using Privacy Policy template
        $page_template = get_page_template_slug($post->ID);
        if ($page_template === 'page-privacy-policy.php' || $page_template === 'page-privacy-policy-dynamic.php') {
            $is_privacy_policy = true;
        }
        
        // Also check by page title (case-insensitive)
        if (stripos($post->post_title, 'privacy policy') !== false) {
            $is_privacy_policy = true;
        }
    }
    
    // Only add meta boxes if this is the privacy policy page
    if (!$is_privacy_policy) {
        return;
    }
    
    add_meta_box(
        'pp_hero_section',
        '🔹 Hero Section',
        'mycustom_pp_hero_section_callback',
        'page',
        'normal',
        'high'
    );
    
    add_meta_box(
        'pp_table_of_contents',
        '📑 Table of Contents',
        'mycustom_pp_table_of_contents_callback',
        'page',
        'normal',
        'high'
    );
    
    add_meta_box(
        'pp_content_sections',
        '📄 Content Sections',
        'mycustom_pp_content_sections_callback',
        'page',
        'normal',
        'high'
    );
    
    add_meta_box(
        'pp_accordion_items',
        '📋 Data Sharing Accordion Items',
        'mycustom_pp_accordion_items_callback',
        'page',
        'normal',
        'high'
    );
    
    add_meta_box(
        'pp_contact_info',
        '📧 Contact Information',
        'mycustom_pp_contact_info_callback',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'mycustom_add_privacy_policy_meta_boxes');

/**
 * Add custom meta boxes for User Agreement page
 */
function mycustom_add_user_agreement_meta_boxes($post_type, $post) {
    // Only show on pages
    if ($post_type !== 'page') {
        return;
    }
    
    if (!$post) {
        return;
    }
    
    // Only show meta boxes on User Agreement page (by slug or template)
    $is_user_agreement = false;
    
    // Check if page slug is user-agreement
    if ($post->post_name === 'user-agreement') {
        $is_user_agreement = true;
    }
    
    // Check if page is using User Agreement template - check multiple formats
    $page_template = get_page_template_slug($post->ID);
    $stored_template = get_post_meta($post->ID, '_wp_page_template', true);
    
    // Check template name in various formats
    if ($page_template === 'page-user-agreement.php' || 
        $page_template === 'user-agreement' ||
        $stored_template === 'page-user-agreement.php' ||
        $stored_template === 'user-agreement' ||
        stripos($page_template, 'user-agreement') !== false ||
        stripos($stored_template, 'user-agreement') !== false) {
        $is_user_agreement = true;
    }
    
    // Also check by page title (case-insensitive) - this is a fallback
    if (stripos($post->post_title, 'user agreement') !== false || 
        stripos($post->post_title, 'terms of service') !== false) {
        $is_user_agreement = true;
    }
    
    // Only add meta boxes if this is the user agreement page
    if (!$is_user_agreement) {
        return;
    }
    
    add_meta_box(
        'ua_pdf_upload',
        '📄 User Agreement PDF',
        'mycustom_ua_pdf_upload_callback',
        'page',
        'normal',
        'high'
    );
    
    add_meta_box(
        'ua_page_settings',
        '⚙️ Page Settings',
        'mycustom_ua_page_settings_callback',
        'page',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'mycustom_add_user_agreement_meta_boxes', 10, 2);

/**
 * Add custom meta boxes for Careers page (works with ACF Free)
 */
function mycustom_add_careers_meta_boxes() {
    global $post;
    
    // Only show meta boxes on Careers page
    $is_careers = false;
    
    if ($post) {
        // Check if page is using Careers template
        $page_template = get_page_template_slug($post->ID);
        if ($page_template === 'page-careers.php') {
            $is_careers = true;
        }
        
        // Also check by page title (case-insensitive)
        if (stripos($post->post_title, 'career') !== false) {
            $is_careers = true;
        }
    }
    
    // Only add meta boxes if this is the careers page
    if (!$is_careers) {
        return;
    }
    
    add_meta_box(
        'career_filter_categories',
        '🔹 Filter Categories',
        'mycustom_career_filter_categories_callback',
        'page',
        'normal',
        'high'
    );
    
    add_meta_box(
        'career_job_positions',
        '🔹 Job Positions',
        'mycustom_career_job_positions_callback',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'mycustom_add_careers_meta_boxes');

/**
 * Filter Categories Meta Box Callback
 */
function mycustom_career_filter_categories_callback($post) {
    wp_nonce_field('mycustom_career_meta_box', 'mycustom_career_meta_box_nonce');
    
    $filter_categories = get_post_meta($post->ID, '_career_filter_categories', true);
    if (!is_array($filter_categories)) {
        $filter_categories = array();
    }
    
    ?>
    <div id="career-filter-categories-container">
        <p class="description">Add filter buttons for job categories (e.g., All Positions, Engineering, Design, etc.)</p>
        <div id="career-filter-categories-list">
            <?php if (!empty($filter_categories)): ?>
                <?php foreach ($filter_categories as $index => $filter): ?>
                    <div class="career-filter-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; background: #f9f9f9;">
                        <table class="form-table">
                            <tr>
                                <th><label>Label</label></th>
                                <td><input type="text" name="career_filter_label[]" value="<?php echo esc_attr($filter['label']); ?>" class="regular-text" placeholder="e.g., All Positions" /></td>
                            </tr>
                            <tr>
                                <th><label>Value (slug)</label></th>
                                <td><input type="text" name="career_filter_value[]" value="<?php echo esc_attr($filter['value']); ?>" class="regular-text" placeholder="e.g., all" /></td>
                            </tr>
                            <tr>
                                <th><label>Active by Default</label></th>
                                <td><input type="checkbox" name="career_filter_active[]" value="<?php echo $index; ?>" <?php checked(!empty($filter['active'])); ?> /></td>
                            </tr>
                        </table>
                        <button type="button" class="button remove-filter-category" style="color: #dc3232;">Remove</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" id="add-filter-category" class="button button-primary">+ Add Filter Category</button>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var filterIndex = <?php echo count($filter_categories); ?>;
        
        $('#add-filter-category').on('click', function() {
            var html = '<div class="career-filter-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; background: #f9f9f9;">' +
                '<table class="form-table">' +
                '<tr><th><label>Label</label></th><td><input type="text" name="career_filter_label[]" class="regular-text" placeholder="e.g., All Positions" /></td></tr>' +
                '<tr><th><label>Value (slug)</label></th><td><input type="text" name="career_filter_value[]" class="regular-text" placeholder="e.g., all" /></td></tr>' +
                '<tr><th><label>Active by Default</label></th><td><input type="checkbox" name="career_filter_active[]" value="' + filterIndex + '" /></td></tr>' +
                '</table>' +
                '<button type="button" class="button remove-filter-category" style="color: #dc3232;">Remove</button>' +
                '</div>';
            $('#career-filter-categories-list').append(html);
            filterIndex++;
        });
        
        $(document).on('click', '.remove-filter-category', function() {
            $(this).closest('.career-filter-item').remove();
        });
    });
    </script>
    <?php
}

/**
 * Job Positions Meta Box Callback
 */
function mycustom_career_job_positions_callback($post) {
    wp_nonce_field('mycustom_career_meta_box', 'mycustom_career_meta_box_nonce');
    
    $job_positions = get_post_meta($post->ID, '_career_job_positions', true);
    if (!is_array($job_positions)) {
        $job_positions = array();
    }
    
    ?>
    <div id="career-job-positions-container">
        <p class="description">Add job positions. Each job will appear in the positions section.</p>
        <div id="career-job-positions-list">
            <?php if (!empty($job_positions)): ?>
                <?php foreach ($job_positions as $index => $job): ?>
                    <div class="career-job-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; background: #f9f9f9;">
                        <h4 style="margin-top: 0;">Job Position #<?php echo ($index + 1); ?></h4>
                        <table class="form-table">
                            <tr>
                                <th><label>Job Title *</label></th>
                                <td><input type="text" name="career_job_title[]" value="<?php echo esc_attr($job['title']); ?>" class="regular-text" required /></td>
                            </tr>
                            <tr>
                                <th><label>Category *</label></th>
                                <td><input type="text" name="career_job_category[]" value="<?php echo esc_attr($job['category']); ?>" class="regular-text" placeholder="e.g., engineering" required /></td>
                            </tr>
                            <tr>
                                <th><label>Location *</label></th>
                                <td><input type="text" name="career_job_location[]" value="<?php echo esc_attr($job['location']); ?>" class="regular-text" placeholder="e.g., Remote / San Francisco" required /></td>
                            </tr>
                            <tr>
                                <th><label>Job Type *</label></th>
                                <td><input type="text" name="career_job_type[]" value="<?php echo esc_attr($job['type']); ?>" class="regular-text" placeholder="e.g., Full-time" required /></td>
                            </tr>
                            <tr>
                                <th><label>Short Description *</label></th>
                                <td>
                                    <textarea name="career_job_description[]" rows="3" class="large-text" required><?php echo esc_textarea($job['description']); ?></textarea>
                                    <p class="description">Brief summary shown on careers page listing</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label>Full Job Description</label></th>
                                <td>
                                    <?php
                                    $full_description = isset($job['full_description']) ? $job['full_description'] : '';
                                    $editor_id = 'career_job_full_description_' . $index;
                                    wp_editor(
                                        $full_description,
                                        $editor_id,
                                        array(
                                            'textarea_name' => 'career_job_full_description[]',
                                            'textarea_rows' => 15,
                                            'media_buttons' => true,
                                            'teeny' => false,
                                            'quicktags' => true
                                        )
                                    );
                                    ?>
                                    <p class="description">Detailed job description shown on the job detail page. This will automatically create a detail page for this job.</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label>Tags</label></th>
                                <td>
                                    <input type="text" name="career_job_tags[]" value="<?php echo esc_attr(is_array($job['tags']) ? implode(', ', $job['tags']) : ''); ?>" class="large-text" placeholder="Comma-separated: React, Node.js, TypeScript" />
                                    <p class="description">Separate tags with commas</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label>Apply URL</label></th>
                                <td>
                                    <input type="url" name="career_job_apply_url[]" value="<?php echo esc_url($job['apply_url'] ?? ''); ?>" class="regular-text" placeholder="https://..." />
                                    <p class="description">External application URL (optional). If empty, will use default contact.</p>
                                </td>
                            </tr>
                            <?php if (!empty($job['detail_page_id'])): ?>
                            <tr>
                                <th><label>Detail Page</label></th>
                                <td>
                                    <?php
                                    $detail_page = get_post($job['detail_page_id']);
                                    if ($detail_page):
                                    ?>
                                        <a href="<?php echo esc_url(get_edit_post_link($job['detail_page_id'])); ?>" target="_blank">
                                            Edit Detail Page: <?php echo esc_html($detail_page->post_title); ?>
                                        </a>
                                        <span class="description"> | </span>
                                        <a href="<?php echo esc_url(get_permalink($job['detail_page_id'])); ?>" target="_blank">
                                            View Page
                                        </a>
                                    <?php else: ?>
                                        <span class="description">Detail page will be created automatically when you save.</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </table>
                        <button type="button" class="button remove-job-position" style="color: #dc3232;">Remove Job</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" id="add-job-position" class="button button-primary">+ Add Job Position</button>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var jobIndex = <?php echo count($job_positions); ?>;
        
        $('#add-job-position').on('click', function() {
            var html = '<div class="career-job-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; background: #f9f9f9;">' +
                '<h4 style="margin-top: 0;">Job Position #' + (jobIndex + 1) + '</h4>' +
                '<table class="form-table">' +
                '<tr><th><label>Job Title *</label></th><td><input type="text" name="career_job_title[]" class="regular-text" required /></td></tr>' +
                '<tr><th><label>Category *</label></th><td><input type="text" name="career_job_category[]" class="regular-text" placeholder="e.g., engineering" required /></td></tr>' +
                '<tr><th><label>Location *</label></th><td><input type="text" name="career_job_location[]" class="regular-text" placeholder="e.g., Remote / San Francisco" required /></td></tr>' +
                '<tr><th><label>Job Type *</label></th><td><input type="text" name="career_job_type[]" class="regular-text" placeholder="e.g., Full-time" required /></td></tr>' +
                '<tr><th><label>Short Description *</label></th><td><textarea name="career_job_description[]" rows="3" class="large-text" required></textarea><p class="description">Brief summary shown on careers page listing</p></td></tr>' +
                '<tr><th><label>Full Job Description</label></th><td><div class="job-full-desc-wrapper-' + jobIndex + '"></div><p class="description">Click "Add Job Position" and then use the rich text editor that appears to add detailed job description.</p></td></tr>' +
                '<tr><th><label>Tags</label></th><td><input type="text" name="career_job_tags[]" class="large-text" placeholder="Comma-separated: React, Node.js, TypeScript" /><p class="description">Separate tags with commas</p></td></tr>' +
                '<tr><th><label>Apply URL</label></th><td><input type="url" name="career_job_apply_url[]" class="regular-text" placeholder="https://..." /><p class="description">External application URL (optional). If empty, will use default contact.</p></td></tr>' +
                '</table>' +
                '<button type="button" class="button remove-job-position" style="color: #dc3232;">Remove Job</button>' +
                '</div>';
            $('#career-job-positions-list').append(html);
            jobIndex++;
        });
        
        $(document).on('click', '.remove-job-position', function() {
            $(this).closest('.career-job-item').remove();
            // Update job numbers
            $('#career-job-positions-list .career-job-item').each(function(index) {
                $(this).find('h4').text('Job Position #' + (index + 1));
            });
        });
    });
    </script>
    <?php
}

/**
 * Save Careers Meta Box Data
 */
function mycustom_save_careers_meta_box($post_id) {
    // Check nonce
    if (!isset($_POST['mycustom_career_meta_box_nonce']) || !wp_verify_nonce($_POST['mycustom_career_meta_box_nonce'], 'mycustom_career_meta_box')) {
        return;
    }
    
    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check permissions
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }
    
    // Save Filter Categories
    if (isset($_POST['career_filter_label']) && is_array($_POST['career_filter_label'])) {
        $filter_categories = array();
        $active_indices = isset($_POST['career_filter_active']) ? $_POST['career_filter_active'] : array();
        
        foreach ($_POST['career_filter_label'] as $index => $label) {
            if (!empty($label) && !empty($_POST['career_filter_value'][$index])) {
                $filter_categories[] = array(
                    'label' => sanitize_text_field($label),
                    'value' => sanitize_text_field($_POST['career_filter_value'][$index]),
                    'active' => in_array($index, $active_indices)
                );
            }
        }
        update_post_meta($post_id, '_career_filter_categories', $filter_categories);
    } else {
        delete_post_meta($post_id, '_career_filter_categories');
    }
    
    // Save Job Positions and create detail pages
    if (isset($_POST['career_job_title']) && is_array($_POST['career_job_title'])) {
        $job_positions = array();
        $existing_jobs = get_post_meta($post_id, '_career_job_positions', true);
        if (!is_array($existing_jobs)) {
            $existing_jobs = array();
        }
        
        foreach ($_POST['career_job_title'] as $index => $title) {
            if (!empty($title)) {
                $tags = array();
                if (!empty($_POST['career_job_tags'][$index])) {
                    $tags_raw = explode(',', $_POST['career_job_tags'][$index]);
                    foreach ($tags_raw as $tag) {
                        $tag = trim($tag);
                        if (!empty($tag)) {
                            $tags[] = $tag;
                        }
                    }
                }
                
                // Get full description (rich text content)
                $full_description = '';
                if (isset($_POST['career_job_full_description'][$index])) {
                    $full_description = wp_kses_post($_POST['career_job_full_description'][$index]);
                }
                
                // Check if this job already has a detail page ID
                $detail_page_id = null;
                if (isset($existing_jobs[$index]) && !empty($existing_jobs[$index]['detail_page_id'])) {
                    $detail_page_id = intval($existing_jobs[$index]['detail_page_id']);
                }
                
                // Create or update detail page for this job
                if (!empty($full_description) || !empty($detail_page_id)) {
                    $job_slug = sanitize_title($title);
                    $parent_page_id = $post_id;
                    
                    // Check if detail page already exists
                    if ($detail_page_id && get_post($detail_page_id)) {
                        // Update existing page
                        $page_data = array(
                            'ID' => $detail_page_id,
                            'post_title' => sanitize_text_field($title),
                            'post_content' => $full_description,
                            'post_status' => 'publish',
                            'post_parent' => $parent_page_id
                        );
                        wp_update_post($page_data);
                        
                        // Update job metadata in the detail page
                        update_post_meta($detail_page_id, '_job_category', sanitize_text_field($_POST['career_job_category'][$index]));
                        update_post_meta($detail_page_id, '_job_location', sanitize_text_field($_POST['career_job_location'][$index]));
                        update_post_meta($detail_page_id, '_job_type', sanitize_text_field($_POST['career_job_type'][$index]));
                        update_post_meta($detail_page_id, '_job_tags', $tags);
                        update_post_meta($detail_page_id, '_job_apply_url', esc_url_raw($_POST['career_job_apply_url'][$index] ?? ''));
                        update_post_meta($detail_page_id, '_job_short_description', sanitize_textarea_field($_POST['career_job_description'][$index]));
                    } else {
                        // Create new page
                        $page_data = array(
                            'post_title' => sanitize_text_field($title),
                            'post_content' => $full_description,
                            'post_status' => 'publish',
                            'post_type' => 'page',
                            'post_parent' => $parent_page_id,
                            'post_name' => $job_slug
                        );
                        $detail_page_id = wp_insert_post($page_data);
                        
                        // Set template for the detail page
                        if ($detail_page_id && !is_wp_error($detail_page_id)) {
                            update_post_meta($detail_page_id, '_wp_page_template', 'page-job.php');
                            
                            // Store job metadata in the detail page
                            update_post_meta($detail_page_id, '_job_category', sanitize_text_field($_POST['career_job_category'][$index]));
                            update_post_meta($detail_page_id, '_job_location', sanitize_text_field($_POST['career_job_location'][$index]));
                            update_post_meta($detail_page_id, '_job_type', sanitize_text_field($_POST['career_job_type'][$index]));
                            update_post_meta($detail_page_id, '_job_tags', $tags);
                            update_post_meta($detail_page_id, '_job_apply_url', esc_url_raw($_POST['career_job_apply_url'][$index] ?? ''));
                            update_post_meta($detail_page_id, '_job_short_description', sanitize_textarea_field($_POST['career_job_description'][$index]));
                        }
                    }
                }
                
                $job_positions[] = array(
                    'title' => sanitize_text_field($title),
                    'category' => sanitize_text_field($_POST['career_job_category'][$index]),
                    'location' => sanitize_text_field($_POST['career_job_location'][$index]),
                    'type' => sanitize_text_field($_POST['career_job_type'][$index]),
                    'description' => sanitize_textarea_field($_POST['career_job_description'][$index]),
                    'full_description' => $full_description,
                    'tags' => $tags,
                    'apply_url' => esc_url_raw($_POST['career_job_apply_url'][$index] ?? ''),
                    'detail_page_id' => $detail_page_id
                );
            }
        }
        
        // Clean up deleted job pages
        $existing_detail_page_ids = array();
        foreach ($existing_jobs as $existing_job) {
            if (!empty($existing_job['detail_page_id'])) {
                $existing_detail_page_ids[] = $existing_job['detail_page_id'];
            }
        }
        
        $current_detail_page_ids = array();
        foreach ($job_positions as $job) {
            if (!empty($job['detail_page_id'])) {
                $current_detail_page_ids[] = $job['detail_page_id'];
            }
        }
        
        // Delete pages that are no longer in the list
        $pages_to_delete = array_diff($existing_detail_page_ids, $current_detail_page_ids);
        foreach ($pages_to_delete as $page_id) {
            wp_delete_post($page_id, true);
        }
        
        update_post_meta($post_id, '_career_job_positions', $job_positions);
    } else {
        // Delete all job detail pages if no jobs exist
        $existing_jobs = get_post_meta($post_id, '_career_job_positions', true);
        if (is_array($existing_jobs)) {
            foreach ($existing_jobs as $job) {
                if (!empty($job['detail_page_id'])) {
                    wp_delete_post($job['detail_page_id'], true);
                }
            }
        }
        delete_post_meta($post_id, '_career_job_positions');
    }
}
add_action('save_post', 'mycustom_save_careers_meta_box');

/**
 * Flush rewrite rules when theme is activated or when needed
 * This ensures custom page templates work correctly
 */
function mycustom_flush_rewrite_rules_on_activation() {
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'mycustom_flush_rewrite_rules_on_activation');

/**
 * Auto-create blog page if it doesn't exist
 * This runs on theme activation and admin init
 */
function mycustom_auto_create_blog_page() {
    // Check if blog page exists
    $blog_page = get_page_by_path('blog');
    
    if (!$blog_page) {
        // Create the blog page
        $page_data = array(
            'post_title'    => 'Blog',
            'post_name'     => 'blog',
            'post_content'  => '',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_author'   => 1,
        );
        
        $page_id = wp_insert_post($page_data);
        
        if ($page_id && !is_wp_error($page_id)) {
            // Set the page template
            update_post_meta($page_id, '_wp_page_template', 'page-blog.php');
            
            // Flush rewrite rules
            flush_rewrite_rules();
        }
    } else {
        // Page exists, make sure it has the correct template
        $current_template = get_page_template_slug($blog_page->ID);
        if ($current_template !== 'page-blog.php') {
            update_post_meta($blog_page->ID, '_wp_page_template', 'page-blog.php');
        }
    }
}

// Run on admin init (only in admin area)
function mycustom_check_blog_page_on_admin() {
    if (is_admin() && current_user_can('manage_options')) {
        // Only run once per day to avoid performance issues
        $last_check = get_option('mycustom_blog_page_last_check', 0);
        $current_time = time();
        
        // Check if it's been more than 1 hour since last check, or if forced
        if (($current_time - $last_check) > 3600 || isset($_GET['force_create_blog_page'])) {
            mycustom_auto_create_blog_page();
            update_option('mycustom_blog_page_last_check', $current_time);
        }
    }
}
add_action('admin_init', 'mycustom_check_blog_page_on_admin');

// Also run immediately on theme activation
add_action('after_switch_theme', 'mycustom_auto_create_blog_page');

/**
 * Add admin notice to help with blog page setup
 */
function mycustom_blog_page_admin_notice() {
    // Check if blog page exists
    $blog_page = get_page_by_path('blog');
    
    if (!$blog_page) {
        $screen = get_current_screen();
        if ($screen && ($screen->id === 'page' || $screen->id === 'edit-page' || $screen->id === 'dashboard')) {
            ?>
            <div class="notice notice-warning is-dismissible">
                <p><strong>Blog Page Setup:</strong> The blog page is being created automatically. If you still see a 404, please go to <a href="<?php echo admin_url('edit.php?post_type=page'); ?>">Pages</a> and verify a page with slug "blog" exists, or <a href="<?php echo admin_url('admin.php?page=mycustom_create_blog_page'); ?>">click here to create it manually</a>.</p>
            </div>
            <?php
        }
    } else {
        // Check if template is set correctly
        $template = get_page_template_slug($blog_page->ID);
        if ($template !== 'page-blog.php') {
            $screen = get_current_screen();
            if ($screen && ($screen->id === 'page' || $screen->id === 'edit-page')) {
                ?>
                <div class="notice notice-info is-dismissible">
                    <p><strong>Blog Page:</strong> The blog page exists but doesn't have the correct template. <a href="<?php echo get_edit_post_link($blog_page->ID); ?>">Edit the page</a> and set the template to "Blog Page".</p>
                </div>
                <?php
            }
        }
    }
}
add_action('admin_notices', 'mycustom_blog_page_admin_notice');

/**
 * Check which Privacy Policy template is currently being used
 * This can be called to display which template is active
 */
function mycustom_get_privacy_policy_template_info() {
    $privacy_page = get_page_by_path('privacy-policy');
    
    if (!$privacy_page) {
        return array(
            'exists' => false,
            'message' => 'Privacy Policy page does not exist'
        );
    }
    
    $template = get_page_template_slug($privacy_page->ID);
    
    $is_dynamic = ($template === 'page-privacy-policy.php' || $template === 'page-privacy-policy-dynamic.php');
    
    return array(
        'exists' => true,
        'page_id' => $privacy_page->ID,
        'template' => $template,
        'is_dynamic' => $is_dynamic,
        'template_name' => $is_dynamic ? 'Privacy Policy' : 'Default Template',
        'message' => $is_dynamic 
            ? 'Currently using: Privacy Policy - Fully editable from admin' 
            : 'Using default page template - No custom template assigned'
    );
}

/**
 * Hero Section Meta Box Callback
 */
function mycustom_pp_hero_section_callback($post) {
    wp_nonce_field('mycustom_pp_meta_box', 'mycustom_pp_meta_box_nonce');
    
    ?>
    <div style="background: #f0f6fc; border-left: 4px solid #2271b1; padding: 12px; margin-bottom: 15px;">
        <strong>💡 Tip:</strong> Edit the hero section content that appears at the top of the Privacy Policy page.
    </div>
    <?php
    
    $hero_badge = get_post_meta($post->ID, '_pp_hero_badge', true);
    $hero_title = get_post_meta($post->ID, '_pp_hero_title', true);
    $hero_subtitle = get_post_meta($post->ID, '_pp_hero_subtitle', true);
    $last_updated = get_post_meta($post->ID, '_pp_last_updated', true);
    $effective_date = get_post_meta($post->ID, '_pp_effective_date', true);
    
    ?>
    <table class="form-table">
        <tr>
            <th><label for="pp_hero_badge">Hero Badge</label></th>
            <td><input type="text" id="pp_hero_badge" name="pp_hero_badge" value="<?php echo esc_attr($hero_badge ?: 'Legal Documents'); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="pp_hero_title">Hero Title</label></th>
            <td><input type="text" id="pp_hero_title" name="pp_hero_title" value="<?php echo esc_attr($hero_title ?: 'Privacy Policy'); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="pp_hero_subtitle">Hero Subtitle</label></th>
            <td><textarea id="pp_hero_subtitle" name="pp_hero_subtitle" rows="3" class="large-text"><?php echo esc_textarea($hero_subtitle ?: 'Your privacy is important to us. Learn how we collect, use, and protect your personal information.'); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="pp_last_updated">Last Updated Date</label></th>
            <td><input type="text" id="pp_last_updated" name="pp_last_updated" value="<?php echo esc_attr($last_updated ?: 'January 15, 2025'); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="pp_effective_date">Effective Date</label></th>
            <td><input type="text" id="pp_effective_date" name="pp_effective_date" value="<?php echo esc_attr($effective_date ?: 'January 1, 2025'); ?>" class="regular-text" /></td>
        </tr>
    </table>
    <?php
}

/**
 * Content Sections Meta Box Callback - Dynamic with add/remove functionality
 */
function mycustom_pp_content_sections_callback($post) {
    ?>
    <div style="background: #f0f6fc; border-left: 4px solid #2271b1; padding: 12px; margin-bottom: 15px;">
        <strong>💡 Tip:</strong> Manage your Privacy Policy content sections dynamically. Add, edit, or remove sections. Each section will sync with Table of Contents items.
    </div>
    <?php
    
    // Get dynamic sections from meta
    $sections = get_post_meta($post->ID, '_pp_content_sections', true);
    
    // If no sections exist, create default ones from legacy format
    if (!is_array($sections) || empty($sections)) {
        $legacy_sections = array(
            'introduction' => 'Introduction',
            'information_collect' => 'Information We Collect',
            'how_we_use' => 'How We Use Your Information',
            'data_security' => 'Data Security',
            'your_rights' => 'Your Privacy Rights',
            'cookies' => 'Cookies and Tracking Technologies',
            'children_privacy' => 'Children\'s Privacy',
            'changes' => 'Changes to This Privacy Policy'
        );
        
        $sections = array();
        foreach ($legacy_sections as $key => $title) {
            $section_title = get_post_meta($post->ID, '_pp_section_' . $key . '_title', true);
            $section_content = get_post_meta($post->ID, '_pp_section_' . $key . '_content', true);
            
            // Generate section ID from key (convert underscores to hyphens)
            $section_id = str_replace('_', '-', $key);
            
            $sections[] = array(
                'id' => $section_id,
                'key' => $key,
                'title' => $section_title ?: $title,
                'content' => $section_content ?: '',
                'order' => count($sections)
            );
        }
    }
    
    // Ensure all sections have required fields
    foreach ($sections as $index => $section) {
        if (!isset($section['id']) || empty($section['id'])) {
            $sections[$index]['id'] = 'section-' . ($index + 1);
        }
        if (!isset($section['order'])) {
            $sections[$index]['order'] = $index;
        }
    }
    
    // Sort by order
    usort($sections, function($a, $b) {
        return ($a['order'] ?? 0) - ($b['order'] ?? 0);
    });
    
    ?>
    <div id="pp-content-sections">
        <p class="description">Drag to reorder sections. Each section will appear on the page and can be linked from Table of Contents.</p>
        <div id="pp-sections-wrapper">
            <?php foreach ($sections as $index => $section) : 
                $section_id = isset($section['id']) ? $section['id'] : 'section-' . ($index + 1);
                $section_title = isset($section['title']) ? $section['title'] : '';
                $section_content = isset($section['content']) ? $section['content'] : '';
                $editor_id = 'pp_section_content_' . $index;
            ?>
                <div class="pp-section-wrapper" data-index="<?php echo $index; ?>" style="border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; background: #fff; position: relative;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3 style="margin: 0;">
                            <span class="dashicons dashicons-menu-alt" style="cursor: move; color: #999; vertical-align: middle;"></span>
                            Section <?php echo $index + 1; ?>
                        </h3>
                        <button type="button" class="button button-small remove-section-btn" style="color: #b32d2e; border-color: #b32d2e;">
                            <span class="dashicons dashicons-trash"></span> Remove Section
                        </button>
                    </div>
                    <table class="form-table">
                        <tr>
                            <th><label>Section ID (Anchor Link)</label></th>
                            <td>
                                <input type="text" 
                                       name="pp_content_sections[<?php echo $index; ?>][id]" 
                                       value="<?php echo esc_attr($section_id); ?>" 
                                       class="regular-text section-id-input" 
                                       placeholder="section-id (e.g., introduction)"
                                       required>
                                <p class="description" style="margin: 5px 0 0 0; font-size: 11px;">
                                    This ID will be used for the anchor link (e.g., #introduction). Use lowercase, hyphens, no spaces.
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Section Title</label></th>
                            <td>
                                <input type="text" 
                                       name="pp_content_sections[<?php echo $index; ?>][title]" 
                                       value="<?php echo esc_attr($section_title); ?>" 
                                       class="regular-text" 
                                       placeholder="Section Title"
                                       required>
                            </td>
                        </tr>
                        <tr>
                            <th><label>Section Content</label></th>
                            <td>
                                <?php
                                wp_editor(
                                    $section_content,
                                    $editor_id,
                                    array(
                                        'textarea_name' => 'pp_content_sections[' . $index . '][content]',
                                        'textarea_rows' => 10,
                                        'media_buttons' => true,
                                        'teeny' => false
                                    )
                                );
                                ?>
                                <p class="description">Use HTML or the visual editor. For lists, use &lt;ul&gt; and &lt;li&gt; tags.</p>
                            </td>
                        </tr>
                    </table>
                    <input type="hidden" name="pp_content_sections[<?php echo $index; ?>][order]" value="<?php echo $index; ?>" class="section-order">
                </div>
            <?php endforeach; ?>
        </div>
        <p>
            <button type="button" class="button button-primary" id="add-content-section">+ Add Content Section</button>
            <button type="button" class="button" id="sync-sections-toc" style="margin-left: 10px;">🔄 Sync with Table of Contents</button>
        </p>
    </div>
    
    <style>
        #pp-sections-wrapper { margin-top: 15px; }
        .pp-section-wrapper { cursor: move; }
        .pp-section-wrapper.ui-sortable-helper { background: #f0f0f1; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .pp-section-wrapper .remove-section-btn:hover { background: #b32d2e; color: #fff; }
    </style>
    
    <script>
    jQuery(document).ready(function($) {
        var sectionIndex = <?php echo count($sections); ?>;
        var editorCount = <?php echo count($sections); ?>;
        
        // Make sections sortable
        if ($('#pp-sections-wrapper').length) {
            $('#pp-sections-wrapper').sortable({
                handle: '.dashicons-menu-alt',
                axis: 'y',
                update: function(event, ui) {
                    // Update order values
                    $('#pp-sections-wrapper .pp-section-wrapper').each(function(index) {
                        $(this).find('.section-order').val(index);
                        $(this).find('h3').html('<span class="dashicons dashicons-menu-alt" style="cursor: move; color: #999; vertical-align: middle;"></span> Section ' + (index + 1));
                    });
                }
            });
        }
        
        // Add new section
        $('#add-content-section').on('click', function() {
            var newEditorId = 'pp_section_content_' + editorCount;
            var sectionNumber = $('#pp-sections-wrapper .pp-section-wrapper').length + 1;
            
            var html = '<div class="pp-section-wrapper" data-index="' + sectionIndex + '" style="border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; background: #fff; position: relative;">' +
                '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">' +
                    '<h3 style="margin: 0;"><span class="dashicons dashicons-menu-alt" style="cursor: move; color: #999; vertical-align: middle;"></span> Section ' + sectionNumber + '</h3>' +
                    '<button type="button" class="button button-small remove-section-btn" style="color: #b32d2e; border-color: #b32d2e;"><span class="dashicons dashicons-trash"></span> Remove Section</button>' +
                '</div>' +
                '<table class="form-table">' +
                    '<tr>' +
                        '<th><label>Section ID (Anchor Link)</label></th>' +
                        '<td>' +
                            '<input type="text" name="pp_content_sections[' + sectionIndex + '][id]" value="section-' + sectionNumber + '" class="regular-text section-id-input" placeholder="section-id (e.g., introduction)" required>' +
                            '<p class="description" style="margin: 5px 0 0 0; font-size: 11px;">This ID will be used for the anchor link (e.g., #introduction). Use lowercase, hyphens, no spaces.</p>' +
                        '</td>' +
                    '</tr>' +
                    '<tr>' +
                        '<th><label>Section Title</label></th>' +
                        '<td><input type="text" name="pp_content_sections[' + sectionIndex + '][title]" value="" class="regular-text" placeholder="Section Title" required></td>' +
                    '</tr>' +
                    '<tr>' +
                        '<th><label>Section Content</label></th>' +
                        '<td>' +
                            '<textarea name="pp_content_sections[' + sectionIndex + '][content]" id="' + newEditorId + '" rows="10" class="wp-editor-area"></textarea>' +
                            '<p class="description">Use HTML or the visual editor. For lists, use &lt;ul&gt; and &lt;li&gt; tags.</p>' +
                        '</td>' +
                    '</tr>' +
                '</table>' +
                '<input type="hidden" name="pp_content_sections[' + sectionIndex + '][order]" value="' + sectionIndex + '" class="section-order">' +
            '</div>';
            
            $('#pp-sections-wrapper').append(html);
            
            // Initialize TinyMCE for new editor
            if (typeof tinyMCE !== 'undefined') {
                var editorSettings = {
                    wpautop: true,
                    media_buttons: true,
                    textarea_name: 'pp_content_sections[' + sectionIndex + '][content]',
                    editor_class: 'wp-editor-area',
                    tinymce: {
                        toolbar1: 'bold,italic,bullist,numlist,blockquote,alignleft,aligncenter,alignright,link,unlink,wp_adv',
                        toolbar2: 'formatselect,underline,strikethrough,forecolor,pastetext,removeformat,charmap,outdent,indent,undo,redo,wp_help'
                    },
                    quicktags: true
                };
                wp.editor.initialize(newEditorId, editorSettings);
            }
            
            // Reinitialize sortable
            $('#pp-sections-wrapper').sortable('refresh');
            
            sectionIndex++;
            editorCount++;
        });
        
        // Remove section
        $(document).on('click', '.remove-section-btn', function() {
            if (confirm('Are you sure you want to remove this section? This action cannot be undone.')) {
                var $wrapper = $(this).closest('.pp-section-wrapper');
                var $editor = $wrapper.find('textarea.wp-editor-area');
                
                // Remove TinyMCE instance if exists
                if (typeof tinyMCE !== 'undefined' && $editor.length) {
                    var editorId = $editor.attr('id');
                    if (editorId && tinyMCE.get(editorId)) {
                        tinyMCE.get(editorId).remove();
                    }
                }
                
                $wrapper.fadeOut(300, function() {
                    $(this).remove();
                    // Update section numbers
                    $('#pp-sections-wrapper .pp-section-wrapper').each(function(index) {
                        $(this).find('h3').html('<span class="dashicons dashicons-menu-alt" style="cursor: move; color: #999; vertical-align: middle;"></span> Section ' + (index + 1));
                        $(this).find('.section-order').val(index);
                    });
                });
            }
        });
        
        // Sync sections with TOC
        $('#sync-sections-toc').on('click', function() {
            var sections = [];
            $('#pp-sections-wrapper .pp-section-wrapper').each(function() {
                var $section = $(this);
                var sectionId = $section.find('.section-id-input').val();
                var sectionTitle = $section.find('input[name*="[title]"]').val();
                
                if (sectionId && sectionTitle) {
                    sections.push({
                        id: sectionId,
                        title: sectionTitle
                    });
                }
            });
            
            // Update TOC items (if they exist)
            if (confirm('This will update Table of Contents items to match your content sections. Continue?')) {
                // We'll need to trigger a form save and reload, or update TOC fields directly
                // For now, show a message
                alert('Please save the page first, then go to "Table of Contents" meta box and click "Sync with Content Sections" button there.');
            }
        });
    });
    </script>
    <?php
}

/**
 * Accordion Items Meta Box Callback
 */
function mycustom_pp_accordion_items_callback($post) {
    ?>
    <div style="background: #f0f6fc; border-left: 4px solid #2271b1; padding: 12px; margin-bottom: 15px;">
        <strong>💡 Tip:</strong> Manage accordion items in the "Data Sharing and Disclosure" section. Add, edit, or remove items.
    </div>
    <?php
    
    $accordion_items = get_post_meta($post->ID, '_pp_accordion_items', true);
    
    if (!is_array($accordion_items)) {
        $accordion_items = array(
            array('title' => 'Service Providers', 'content' => 'We may share your information with third-party service providers who perform services on our behalf, such as payment processing, data analysis, email delivery, hosting services, and customer service.'),
            array('title' => 'Legal Requirements', 'content' => 'We may disclose your information if required by law or in response to valid requests by public authorities, such as a court or government agency.'),
            array('title' => 'Business Transfers', 'content' => 'In the event of a merger, acquisition, or sale of assets, your information may be transferred as part of that transaction.')
        );
    }
    
    ?>
    <div id="pp-accordion-items">
        <?php foreach ($accordion_items as $index => $item) : ?>
            <div class="pp-accordion-item-wrapper" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; background: #fff; position: relative;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h4 style="margin: 0;">Accordion Item <?php echo $index + 1; ?></h4>
                    <button type="button" class="button button-small remove-accordion-item" style="color: #b32d2e; border-color: #b32d2e;">
                        <span class="dashicons dashicons-trash"></span> Remove
                    </button>
                </div>
                <table class="form-table">
                    <tr>
                        <th><label>Title</label></th>
                        <td><input type="text" name="pp_accordion_items[<?php echo $index; ?>][title]" value="<?php echo esc_attr($item['title']); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label>Content</label></th>
                        <td><textarea name="pp_accordion_items[<?php echo $index; ?>][content]" rows="4" class="large-text"><?php echo esc_textarea($item['content']); ?></textarea></td>
                    </tr>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
    <p>
        <button type="button" class="button button-primary" id="add-accordion-item">+ Add Accordion Item</button>
    </p>
    <style>
        .pp-accordion-item-wrapper .remove-accordion-item:hover { background: #b32d2e; color: #fff; }
    </style>
    <script>
    jQuery(document).ready(function($) {
        var itemIndex = <?php echo count($accordion_items); ?>;
        
        // Add new accordion item
        $('#add-accordion-item').on('click', function() {
            var html = '<div class="pp-accordion-item-wrapper" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; background: #fff; position: relative;">' +
                '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">' +
                    '<h4 style="margin: 0;">Accordion Item ' + (itemIndex + 1) + '</h4>' +
                    '<button type="button" class="button button-small remove-accordion-item" style="color: #b32d2e; border-color: #b32d2e;"><span class="dashicons dashicons-trash"></span> Remove</button>' +
                '</div>' +
                '<table class="form-table">' +
                '<tr><th><label>Title</label></th><td><input type="text" name="pp_accordion_items[' + itemIndex + '][title]" value="" class="regular-text" /></td></tr>' +
                '<tr><th><label>Content</label></th><td><textarea name="pp_accordion_items[' + itemIndex + '][content]" rows="4" class="large-text"></textarea></td></tr>' +
                '</table>' +
                '</div>';
            $('#pp-accordion-items').append(html);
            itemIndex++;
        });
        
        // Remove accordion item (works for both existing and new items)
        $(document).on('click', '.remove-accordion-item', function() {
            if (confirm('Are you sure you want to remove this accordion item?')) {
                var $wrapper = $(this).closest('.pp-accordion-item-wrapper');
                $wrapper.fadeOut(300, function() {
                    $(this).remove();
                    // Update item numbers
                    $('#pp-accordion-items .pp-accordion-item-wrapper').each(function(index) {
                        $(this).find('h4').text('Accordion Item ' + (index + 1));
                    });
                });
            }
        });
    });
    </script>
    <?php
}

/**
 * Contact Information Meta Box Callback
 */
function mycustom_pp_contact_info_callback($post) {
    ?>
    <div style="background: #f0f6fc; border-left: 4px solid #2271b1; padding: 12px; margin-bottom: 15px;">
        <strong>💡 Tip:</strong> Edit contact information displayed in the "Contact Us" section at the bottom of the page.
    </div>
    <?php
    
    $contact_email = get_post_meta($post->ID, '_pp_contact_email', true);
    $contact_phone = get_post_meta($post->ID, '_pp_contact_phone', true);
    $contact_address = get_post_meta($post->ID, '_pp_contact_address', true);
    
    ?>
    <table class="form-table">
        <tr>
            <th><label for="pp_contact_email">Email</label></th>
            <td><input type="email" id="pp_contact_email" name="pp_contact_email" value="<?php echo esc_attr($contact_email ?: 'privacy@yourcompany.com'); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="pp_contact_phone">Phone</label></th>
            <td><input type="text" id="pp_contact_phone" name="pp_contact_phone" value="<?php echo esc_attr($contact_phone ?: '+1 (555) 123-4567'); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="pp_contact_address">Address</label></th>
            <td><textarea id="pp_contact_address" name="pp_contact_address" rows="3" class="large-text"><?php echo esc_textarea($contact_address ?: '123 Privacy Street, Suite 100\nCity, State 12345'); ?></textarea></td>
        </tr>
    </table>
    <?php
}

/**
 * Table of Contents Meta Box Callback
 */
function mycustom_pp_table_of_contents_callback($post) {
    ?>
    <div style="background: #f0f6fc; border-left: 4px solid #2271b1; padding: 12px; margin-bottom: 15px;">
        <strong>💡 Tip:</strong> Manage your Table of Contents menu items. Drag to reorder, edit labels/links, and toggle visibility.
    </div>
    <?php
    
    $toc_items = get_post_meta($post->ID, '_pp_toc_items', true);
    
    if (!is_array($toc_items) || empty($toc_items)) {
        // Default TOC items
        $toc_items = array(
            array('label' => 'Introduction', 'link' => '#introduction', 'active' => true),
            array('label' => 'Information We Collect', 'link' => '#information-collect', 'active' => true),
            array('label' => 'How We Use Your Information', 'link' => '#how-we-use', 'active' => true),
            array('label' => 'Data Sharing', 'link' => '#data-sharing', 'active' => true),
            array('label' => 'Data Security', 'link' => '#data-security', 'active' => true),
            array('label' => 'Your Rights', 'link' => '#your-rights', 'active' => true),
            array('label' => 'Cookies & Tracking', 'link' => '#cookies', 'active' => true),
            array('label' => 'Children\'s Privacy', 'link' => '#children-privacy', 'active' => true),
            array('label' => 'Policy Changes', 'link' => '#changes', 'active' => true),
            array('label' => 'Contact Us', 'link' => '#contact', 'active' => true)
        );
    }
    
    ?>
    <div id="pp-toc-items">
        <p class="description">Manage your Table of Contents items. Drag to reorder, or add/remove items as needed.</p>
        <table class="widefat" id="toc-items-table">
            <thead>
                <tr>
                    <th style="width: 50px;">Order</th>
                    <th>Label</th>
                    <th>Link (Section ID)</th>
                    <th style="width: 80px;">Active</th>
                    <th style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody id="toc-items-tbody">
                <?php foreach ($toc_items as $index => $item) : ?>
                    <tr class="toc-item-row" data-index="<?php echo $index; ?>">
                        <td>
                            <span class="dashicons dashicons-menu-alt" style="cursor: move; color: #999;"></span>
                            <input type="hidden" name="pp_toc_items[<?php echo $index; ?>][order]" value="<?php echo $index; ?>" class="toc-order">
                        </td>
                        <td>
                            <input type="text" name="pp_toc_items[<?php echo $index; ?>][label]" value="<?php echo esc_attr($item['label']); ?>" class="regular-text" placeholder="Menu Label" required>
                        </td>
                        <td>
                            <input type="text" name="pp_toc_items[<?php echo $index; ?>][link]" value="<?php echo esc_attr($item['link']); ?>" class="regular-text" placeholder="#section-id" required>
                            <p class="description" style="margin: 5px 0 0 0; font-size: 11px;">Use #section-id format (e.g., #introduction)</p>
                        </td>
                        <td>
                            <input type="checkbox" name="pp_toc_items[<?php echo $index; ?>][active]" value="1" <?php checked(!empty($item['active']), true); ?>>
                        </td>
                        <td>
                            <button type="button" class="button button-small remove-toc-item">Remove</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>
            <button type="button" class="button button-primary" id="add-toc-item">+ Add TOC Item</button>
            <button type="button" class="button" id="sync-toc-sections" style="margin-left: 10px;">🔄 Sync with Content Sections</button>
        </p>
        <p class="description" style="margin-top: 10px;">
            <strong>💡 Tip:</strong> Use "Sync with Content Sections" to automatically populate TOC items from your content sections. This will match section IDs and titles.
        </p>
    </div>
    
    <style>
        #toc-items-table { margin-top: 15px; }
        .toc-item-row { cursor: move; }
        .toc-item-row.ui-sortable-helper { background: #f0f0f1; }
        .toc-item-row td { vertical-align: middle; padding: 10px; }
    </style>
    
    <script>
    jQuery(document).ready(function($) {
        var itemIndex = <?php echo count($toc_items); ?>;
        
        // Make rows sortable
        if ($('#toc-items-tbody').length) {
            $('#toc-items-tbody').sortable({
                handle: '.dashicons-menu-alt',
                axis: 'y',
                update: function(event, ui) {
                    // Update order values
                    $('#toc-items-tbody tr').each(function(index) {
                        $(this).find('.toc-order').val(index);
                    });
                }
            });
        }
        
        // Add new TOC item
        $('#add-toc-item').on('click', function() {
            var html = '<tr class="toc-item-row" data-index="' + itemIndex + '">' +
                '<td>' +
                    '<span class="dashicons dashicons-menu-alt" style="cursor: move; color: #999;"></span>' +
                    '<input type="hidden" name="pp_toc_items[' + itemIndex + '][order]" value="' + itemIndex + '" class="toc-order">' +
                '</td>' +
                '<td>' +
                    '<input type="text" name="pp_toc_items[' + itemIndex + '][label]" value="" class="regular-text" placeholder="Menu Label" required>' +
                '</td>' +
                '<td>' +
                    '<input type="text" name="pp_toc_items[' + itemIndex + '][link]" value="" class="regular-text" placeholder="#section-id" required>' +
                    '<p class="description" style="margin: 5px 0 0 0; font-size: 11px;">Use #section-id format (e.g., #introduction)</p>' +
                '</td>' +
                '<td>' +
                    '<input type="checkbox" name="pp_toc_items[' + itemIndex + '][active]" value="1" checked>' +
                '</td>' +
                '<td>' +
                    '<button type="button" class="button button-small remove-toc-item">Remove</button>' +
                '</td>' +
            '</tr>';
            
            $('#toc-items-tbody').append(html);
            
            // Reinitialize sortable
            $('#toc-items-tbody').sortable('refresh');
            
            itemIndex++;
        });
        
        // Remove TOC item
        $(document).on('click', '.remove-toc-item', function() {
            if (confirm('Are you sure you want to remove this item?')) {
                $(this).closest('tr').remove();
                // Update order values
                $('#toc-items-tbody tr').each(function(index) {
                    $(this).find('.toc-order').val(index);
                });
            }
        });
        
        // Sync TOC with Content Sections
        $('#sync-toc-sections').on('click', function() {
            // Get content sections from the Content Sections meta box
            var sections = [];
            $('#pp-sections-wrapper .pp-section-wrapper').each(function() {
                var $section = $(this);
                var sectionId = $section.find('.section-id-input').val();
                var sectionTitle = $section.find('input[name*="[title]"]').val();
                
                if (sectionId && sectionTitle) {
                    // Ensure section ID starts with #
                    if (sectionId.indexOf('#') !== 0) {
                        sectionId = '#' + sectionId;
                    }
                    
                    sections.push({
                        id: sectionId,
                        title: sectionTitle
                    });
                }
            });
            
            if (sections.length === 0) {
                alert('No content sections found. Please add sections in the "Content Sections" meta box first.');
                return;
            }
            
            if (confirm('This will replace all existing TOC items with items from your content sections. Continue?')) {
                // Clear existing TOC items
                $('#toc-items-tbody').empty();
                
                // Add new TOC items from sections
                sections.forEach(function(section, index) {
                    var html = '<tr class="toc-item-row" data-index="' + index + '">' +
                        '<td>' +
                            '<span class="dashicons dashicons-menu-alt" style="cursor: move; color: #999;"></span>' +
                            '<input type="hidden" name="pp_toc_items[' + index + '][order]" value="' + index + '" class="toc-order">' +
                        '</td>' +
                        '<td>' +
                            '<input type="text" name="pp_toc_items[' + index + '][label]" value="' + section.title.replace(/"/g, '&quot;') + '" class="regular-text" placeholder="Menu Label" required>' +
                        '</td>' +
                        '<td>' +
                            '<input type="text" name="pp_toc_items[' + index + '][link]" value="' + section.id.replace(/"/g, '&quot;') + '" class="regular-text" placeholder="#section-id" required>' +
                            '<p class="description" style="margin: 5px 0 0 0; font-size: 11px;">Use #section-id format (e.g., #introduction)</p>' +
                        '</td>' +
                        '<td>' +
                            '<input type="checkbox" name="pp_toc_items[' + index + '][active]" value="1" checked>' +
                        '</td>' +
                        '<td>' +
                            '<button type="button" class="button button-small remove-toc-item">Remove</button>' +
                        '</td>' +
                    '</tr>';
                    
                    $('#toc-items-tbody').append(html);
                });
                
                // Reinitialize sortable
                $('#toc-items-tbody').sortable('refresh');
                
                alert('TOC items have been synced with your content sections! Don\'t forget to save the page.');
            }
        });
    });
    </script>
    <?php
}

/**
 * Save Privacy Policy Meta Box Data
 */
function mycustom_save_privacy_policy_meta($post_id) {
    // Check nonce
    if (!isset($_POST['mycustom_pp_meta_box_nonce']) || !wp_verify_nonce($_POST['mycustom_pp_meta_box_nonce'], 'mycustom_pp_meta_box')) {
        return;
    }
    
    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check permissions
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }
    
    // Save hero section
    if (isset($_POST['pp_hero_badge'])) {
        update_post_meta($post_id, '_pp_hero_badge', sanitize_text_field($_POST['pp_hero_badge']));
    }
    if (isset($_POST['pp_hero_title'])) {
        update_post_meta($post_id, '_pp_hero_title', sanitize_text_field($_POST['pp_hero_title']));
    }
    if (isset($_POST['pp_hero_subtitle'])) {
        update_post_meta($post_id, '_pp_hero_subtitle', sanitize_textarea_field($_POST['pp_hero_subtitle']));
    }
    if (isset($_POST['pp_last_updated'])) {
        update_post_meta($post_id, '_pp_last_updated', sanitize_text_field($_POST['pp_last_updated']));
    }
    if (isset($_POST['pp_effective_date'])) {
        update_post_meta($post_id, '_pp_effective_date', sanitize_text_field($_POST['pp_effective_date']));
    }
    
    // Save dynamic content sections
    if (isset($_POST['pp_content_sections']) && is_array($_POST['pp_content_sections'])) {
        $content_sections = array();
        foreach ($_POST['pp_content_sections'] as $item) {
            if (!empty($item['id']) && !empty($item['title'])) {
                // Sanitize section ID (remove # if present, convert to lowercase, replace spaces with hyphens)
                $section_id = strtolower(str_replace(' ', '-', ltrim($item['id'], '#')));
                
                $content_sections[] = array(
                    'id' => sanitize_text_field($section_id),
                    'title' => sanitize_text_field($item['title']),
                    'content' => wp_kses_post($item['content'] ?? ''),
                    'order' => isset($item['order']) ? intval($item['order']) : count($content_sections)
                );
            }
        }
        
        // Sort by order
        usort($content_sections, function($a, $b) {
            return ($a['order'] ?? 0) - ($b['order'] ?? 0);
        });
        
        // Save sections (even if empty array)
        update_post_meta($post_id, '_pp_content_sections', $content_sections);
    } else {
        // If no content sections are submitted, keep legacy format for backward compatibility
        $sections = array('introduction', 'information_collect', 'how_we_use', 'data_security', 'your_rights', 'cookies', 'children_privacy', 'changes');
        foreach ($sections as $key) {
            if (isset($_POST['pp_section_' . $key . '_title'])) {
                update_post_meta($post_id, '_pp_section_' . $key . '_title', sanitize_text_field($_POST['pp_section_' . $key . '_title']));
            }
            if (isset($_POST['pp_section_' . $key . '_content'])) {
                update_post_meta($post_id, '_pp_section_' . $key . '_content', wp_kses_post($_POST['pp_section_' . $key . '_content']));
            }
        }
    }
    
    // Save accordion items
    if (isset($_POST['pp_accordion_items']) && is_array($_POST['pp_accordion_items'])) {
        $accordion_items = array();
        foreach ($_POST['pp_accordion_items'] as $item) {
            if (!empty($item['title']) && !empty($item['content'])) {
                $accordion_items[] = array(
                    'title' => sanitize_text_field($item['title']),
                    'content' => wp_kses_post($item['content'])
                );
            }
        }
        update_post_meta($post_id, '_pp_accordion_items', $accordion_items);
    } else {
        // If no accordion items are submitted, clear the meta
        delete_post_meta($post_id, '_pp_accordion_items');
    }
    
    // Save contact info
    if (isset($_POST['pp_contact_email'])) {
        update_post_meta($post_id, '_pp_contact_email', sanitize_email($_POST['pp_contact_email']));
    }
    if (isset($_POST['pp_contact_phone'])) {
        update_post_meta($post_id, '_pp_contact_phone', sanitize_text_field($_POST['pp_contact_phone']));
    }
    if (isset($_POST['pp_contact_address'])) {
        update_post_meta($post_id, '_pp_contact_address', sanitize_textarea_field($_POST['pp_contact_address']));
    }
    
    // Save Table of Contents items
    if (isset($_POST['pp_toc_items']) && is_array($_POST['pp_toc_items'])) {
        $toc_items = array();
        foreach ($_POST['pp_toc_items'] as $item) {
            if (!empty($item['label']) && !empty($item['link'])) {
                // Ensure link starts with #
                $link = strpos($item['link'], '#') === 0 ? $item['link'] : '#' . ltrim($item['link'], '#');
                
                $toc_items[] = array(
                    'label' => sanitize_text_field($item['label']),
                    'link' => sanitize_text_field($link),
                    'active' => !empty($item['active']),
                    'order' => isset($item['order']) ? intval($item['order']) : count($toc_items)
                );
            }
        }
        
        // Sort by order
        usort($toc_items, function($a, $b) {
            return ($a['order'] ?? 0) - ($b['order'] ?? 0);
        });
        
        // Save TOC items (even if empty array)
        update_post_meta($post_id, '_pp_toc_items', $toc_items);
    } else {
        // If no TOC items are submitted, clear the meta
        delete_post_meta($post_id, '_pp_toc_items');
    }
}
add_action('save_post', 'mycustom_save_privacy_policy_meta');

/**
 * User Agreement PDF Upload Meta Box Callback
 */
function mycustom_ua_pdf_upload_callback($post) {
    wp_nonce_field('mycustom_ua_meta_box', 'mycustom_ua_meta_box_nonce');
    
    $pdf_file_id = get_post_meta($post->ID, '_ua_pdf_file_id', true);
    $pdf_url = '';
    $pdf_filename = '';
    
    if ($pdf_file_id) {
        $pdf_url = wp_get_attachment_url($pdf_file_id);
        $attachment = get_post($pdf_file_id);
        if ($attachment) {
            $pdf_filename = basename(get_attached_file($pdf_file_id));
        }
    }
    
    ?>
    <div style="background: #f0f6fc; border-left: 4px solid #2271b1; padding: 12px; margin-bottom: 15px;">
        <strong>💡 Tip:</strong> Upload a PDF file of your User Agreement. Users will be able to download it from the page.
    </div>
    
    <table class="form-table">
        <tr>
            <th><label for="ua_pdf_file">PDF File</label></th>
            <td>
                <input type="hidden" id="ua_pdf_file_id" name="ua_pdf_file_id" value="<?php echo esc_attr($pdf_file_id); ?>" />
                
                <?php if (!empty($pdf_url)): ?>
                    <div id="ua-pdf-preview" style="margin-bottom: 15px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
                        <p style="margin: 0 0 10px 0;"><strong>Current PDF:</strong></p>
                        <p style="margin: 0;">
                            <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" style="color: #2271b1; text-decoration: none;">
                                📄 <?php echo esc_html($pdf_filename); ?>
                            </a>
                        </p>
                        <button type="button" class="button button-small" id="ua-remove-pdf" style="margin-top: 10px; color: #b32d2e;">Remove PDF</button>
                    </div>
                <?php else: ?>
                    <div id="ua-pdf-preview" style="display: none; margin-bottom: 15px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
                        <p style="margin: 0 0 10px 0;"><strong>Current PDF:</strong></p>
                        <p id="ua-pdf-name" style="margin: 0;"></p>
                        <button type="button" class="button button-small" id="ua-remove-pdf" style="margin-top: 10px; color: #b32d2e;">Remove PDF</button>
                    </div>
                <?php endif; ?>
                
                <button type="button" class="button" id="ua-upload-pdf-btn">
                    <?php echo empty($pdf_url) ? '📤 Upload PDF' : '🔄 Replace PDF'; ?>
                </button>
                
                <p class="description">Upload a PDF file (maximum file size: <?php echo size_format(wp_max_upload_size()); ?>). Only PDF files are accepted.</p>
            </td>
        </tr>
    </table>
    
    <script>
    jQuery(document).ready(function($) {
        var fileFrame;
        var pdfInput = $('#ua_pdf_file_id');
        
        $('#ua-upload-pdf-btn').on('click', function(e) {
            e.preventDefault();
            
            // If the media frame already exists, reopen it.
            if (fileFrame) {
                fileFrame.open();
                return;
            }
            
            // Create the media frame.
            fileFrame = wp.media({
                title: 'Select User Agreement PDF',
                button: {
                    text: 'Use this PDF',
                },
                multiple: false,
                library: {
                    type: 'application/pdf'
                }
            });
            
            // When a file is selected, run a callback.
            fileFrame.on('select', function() {
                var attachment = fileFrame.state().get('selection').first().toJSON();
                
                // Set the hidden input value
                pdfInput.val(attachment.id);
                
                // Update preview
                var preview = $('#ua-pdf-preview');
                var pdfName = $('#ua-pdf-name');
                
                if (preview.length) {
                    preview.show();
                    if (pdfName.length) {
                        pdfName.html('<a href="' + attachment.url + '" target="_blank" style="color: #2271b1; text-decoration: none;">📄 ' + attachment.filename + '</a>');
                    } else {
                        preview.find('p').last().html('<a href="' + attachment.url + '" target="_blank" style="color: #2271b1; text-decoration: none;">📄 ' + attachment.filename + '</a>');
                    }
                }
                
                // Update button text
                $('#ua-upload-pdf-btn').text('🔄 Replace PDF');
            });
            
            // Finally, open the modal
            fileFrame.open();
        });
        
        $('#ua-remove-pdf').on('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to remove the PDF file?')) {
                pdfInput.val('');
                $('#ua-pdf-preview').hide();
                $('#ua-upload-pdf-btn').text('📤 Upload PDF');
            }
        });
    });
    </script>
    <?php
}

/**
 * User Agreement Page Settings Meta Box Callback
 */
function mycustom_ua_page_settings_callback($post) {
    wp_nonce_field('mycustom_ua_meta_box', 'mycustom_ua_meta_box_nonce');
    
    $page_title = get_post_meta($post->ID, '_ua_page_title', true);
    $intro_text = get_post_meta($post->ID, '_ua_intro_text', true);
    
    ?>
    <div style="background: #f0f6fc; border-left: 4px solid #2271b1; padding: 12px; margin-bottom: 15px;">
        <strong>💡 Tip:</strong> Customize the page heading and intro text.
    </div>
    
    <table class="form-table">
        <tr>
            <th><label for="ua_page_title">Page Title</label></th>
            <td>
                <input type="text" 
                       id="ua_page_title" 
                       name="ua_page_title" 
                       value="<?php echo esc_attr($page_title); ?>" 
                       class="regular-text" 
                       placeholder="<?php echo esc_attr(get_the_title()); ?>" />
                <p class="description">Leave empty to use the page title from WordPress.</p>
            </td>
        </tr>
        <tr>
            <th><label for="ua_intro_text">Intro Text</label></th>
            <td>
                <textarea id="ua_intro_text" 
                          name="ua_intro_text" 
                          rows="4" 
                          class="large-text"><?php echo esc_textarea($intro_text); ?></textarea>
                <p class="description">Optional introductory text shown below the heading.</p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save User Agreement Meta Box Data
 */
function mycustom_save_user_agreement_meta($post_id) {
    // Check nonce
    if (!isset($_POST['mycustom_ua_meta_box_nonce']) || !wp_verify_nonce($_POST['mycustom_ua_meta_box_nonce'], 'mycustom_ua_meta_box')) {
        return;
    }
    
    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check permissions
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }
    
    // Save PDF file ID
    if (isset($_POST['ua_pdf_file_id'])) {
        $pdf_file_id = intval($_POST['ua_pdf_file_id']);
        
        // Verify it's actually a PDF file
        if ($pdf_file_id > 0) {
            $file_url = wp_get_attachment_url($pdf_file_id);
            $file_type = wp_check_filetype($file_url);
            
            if ($file_type['ext'] === 'pdf' || get_post_mime_type($pdf_file_id) === 'application/pdf') {
                update_post_meta($post_id, '_ua_pdf_file_id', $pdf_file_id);
            } else {
                // Invalid file type, don't save
                delete_post_meta($post_id, '_ua_pdf_file_id');
            }
        } else {
            // Empty value, remove the meta
            delete_post_meta($post_id, '_ua_pdf_file_id');
        }
    }
    
    // Save page title
    if (isset($_POST['ua_page_title'])) {
        $page_title = sanitize_text_field($_POST['ua_page_title']);
        if (!empty($page_title)) {
            update_post_meta($post_id, '_ua_page_title', $page_title);
        } else {
            delete_post_meta($post_id, '_ua_page_title');
        }
    }
    
    // Save intro text
    if (isset($_POST['ua_intro_text'])) {
        $intro_text = sanitize_textarea_field($_POST['ua_intro_text']);
        if (!empty($intro_text)) {
            update_post_meta($post_id, '_ua_intro_text', $intro_text);
        } else {
            delete_post_meta($post_id, '_ua_intro_text');
        }
    }
}
add_action('save_post', 'mycustom_save_user_agreement_meta');

/**
 * Enqueue admin scripts for Footer Settings page
 */
function mycustom_enqueue_footer_settings_scripts($hook) {
    // Only load on footer settings page
    if ($hook !== 'appearance_page_footer-settings') {
        return;
    }
    
    // Enqueue WordPress media uploader
    wp_enqueue_media();
    
    // Enqueue jQuery UI Sortable (usually already in admin, but ensure it's loaded)
    wp_enqueue_script('jquery-ui-sortable');
}
add_action('admin_enqueue_scripts', 'mycustom_enqueue_footer_settings_scripts');

/**
 * Add Footer Settings admin page
 */
function mycustom_add_footer_settings_page() {
    add_submenu_page(
        'themes.php',
        'Footer Settings',
        'Footer Settings',
        'manage_options',
        'footer-settings',
        'mycustom_footer_settings_page_callback'
    );
}
add_action('admin_menu', 'mycustom_add_footer_settings_page');

/**
 * Footer Settings Page Callback
 */
function mycustom_footer_settings_page_callback() {
    // Save settings if form is submitted
    if (isset($_POST['save_footer_settings']) && check_admin_referer('mycustom_footer_settings_nonce')) {
        // Save social media icons
        if (isset($_POST['footer_social_icons']) && is_array($_POST['footer_social_icons'])) {
            $social_icons = array();
            foreach ($_POST['footer_social_icons'] as $icon) {
                if (!empty($icon['link']) && (!empty($icon['image_url']) || !empty($icon['image_id']))) {
                    $social_icons[] = array(
                        'image_id' => !empty($icon['image_id']) ? intval($icon['image_id']) : 0,
                        'image_url' => sanitize_text_field($icon['image_url'] ?? ''),
                        'link' => esc_url_raw($icon['link']),
                        'label' => sanitize_text_field($icon['label'] ?? ''),
                        'order' => isset($icon['order']) ? intval($icon['order']) : 0
                    );
                }
            }
            // Sort by order
            usort($social_icons, function($a, $b) {
                return ($a['order'] ?? 0) - ($b['order'] ?? 0);
            });
            update_option('mycustom_footer_social_icons', $social_icons);
        } else {
            delete_option('mycustom_footer_social_icons');
        }
        
        // Save download app button
        if (isset($_POST['footer_download_app_link'])) {
            update_option('mycustom_footer_download_app_link', esc_url_raw($_POST['footer_download_app_link']));
        } else {
            delete_option('mycustom_footer_download_app_link');
        }
        
        if (isset($_POST['footer_download_app_text'])) {
            update_option('mycustom_footer_download_app_text', sanitize_text_field($_POST['footer_download_app_text']));
        }
        
        // Save business inquiries
        if (isset($_POST['footer_business_email'])) {
            update_option('mycustom_footer_business_email', sanitize_email($_POST['footer_business_email']));
        } else {
            delete_option('mycustom_footer_business_email');
        }
        
        if (isset($_POST['footer_business_label'])) {
            update_option('mycustom_footer_business_label', sanitize_text_field($_POST['footer_business_label']));
        }
        
        echo '<div class="notice notice-success is-dismissible"><p>Footer settings saved successfully!</p></div>';
    }
    
    // Get current settings
    $social_icons = get_option('mycustom_footer_social_icons', array());
    
    // If no custom icons saved, load default icons from footer for editing
    if (empty($social_icons)) {
        $social_icons = array(
            array(
                'image_url' => get_template_directory_uri() . '/assets/images/x.svg',
                'link' => '#',
                'label' => 'X (Twitter)',
                'order' => 0
            ),
            array(
                'image_url' => get_template_directory_uri() . '/assets/images/tg.svg',
                'link' => '#',
                'label' => 'Telegram',
                'order' => 1
            ),
            array(
                'image_url' => get_template_directory_uri() . '/assets/images/discord.svg',
                'link' => '#',
                'label' => 'Discord',
                'order' => 2
            ),
            array(
                'image_url' => get_template_directory_uri() . '/assets/images/youtube.svg',
                'link' => '#',
                'label' => 'YouTube',
                'order' => 3
            ),
            array(
                'image_url' => get_template_directory_uri() . '/assets/images/inst.svg',
                'link' => '#',
                'label' => 'Instagram',
                'order' => 4
            ),
            array(
                'image_url' => get_template_directory_uri() . '/assets/images/faceebook.svg',
                'link' => '#',
                'label' => 'Facebook',
                'order' => 5
            ),
            array(
                'image_url' => get_template_directory_uri() . '/assets/images/in.svg',
                'link' => '#',
                'label' => 'LinkedIn',
                'order' => 6
            ),
            array(
                'image_url' => get_template_directory_uri() . '/assets/images/medium.svg',
                'link' => '#',
                'label' => 'Medium',
                'order' => 7
            ),
        );
    }
    
    $download_app_link = get_option('mycustom_footer_download_app_link', '');
    $download_app_text = get_option('mycustom_footer_download_app_text', 'Download App');
    $business_email = get_option('mycustom_footer_business_email', 'BD@cofinex.io');
    $business_label = get_option('mycustom_footer_business_label', 'Business Inquiries');
    
    ?>
    <div class="wrap">
        <h1>Footer Settings</h1>
        <p>Configure footer social media icons, download app button, and business inquiries link.</p>
        
        <form method="post" action="">
            <?php wp_nonce_field('mycustom_footer_settings_nonce'); ?>
            
            <!-- Social Media Icons -->
            <div class="postbox" style="margin-top: 20px;">
                <div class="postbox-header">
                    <h2 class="hndle">Social Media Icons</h2>
                </div>
                <div class="inside" style="padding: 20px;">
                    <p class="description">Add social media icons with custom links. Drag to reorder.</p>
                    
                    <div id="footer-social-icons-wrapper">
                        <?php if (!empty($social_icons)): ?>
                            <?php foreach ($social_icons as $index => $icon): ?>
                                <div class="footer-icon-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; background: #fff;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                        <h4 style="margin: 0;">Icon <?php echo $index + 1; ?></h4>
                                        <button type="button" class="button button-small remove-footer-icon" style="color: #b32d2e;">Remove</button>
                                    </div>
                                    <table class="form-table">
                                        <tr>
                                            <th><label>Icon Image</label></th>
                                            <td>
                                                <input type="hidden" name="footer_social_icons[<?php echo $index; ?>][image_id]" value="<?php echo esc_attr($icon['image_id'] ?? 0); ?>" class="icon-image-id" />
                                                <input type="text" name="footer_social_icons[<?php echo $index; ?>][image_url]" value="<?php echo esc_attr($icon['image_url'] ?? ''); ?>" class="regular-text icon-image-url" placeholder="Image URL or upload" style="margin-bottom: 5px;" />
                                                <button type="button" class="button upload-icon-image" style="display: block; margin-bottom: 5px;">Upload/Select Image</button>
                                                <?php 
                                                // Show preview if we have an image
                                                $preview_img_url = '';
                                                if (!empty($icon['image_id'])) {
                                                    $preview_img_url = wp_get_attachment_image_url($icon['image_id'], 'thumbnail');
                                                } elseif (!empty($icon['image_url'])) {
                                                    $preview_img_url = $icon['image_url'];
                                                }
                                                if ($preview_img_url):
                                                ?>
                                                    <div class="icon-preview" style="margin-top: 10px;">
                                                        <img src="<?php echo esc_url($preview_img_url); ?>" style="max-width: 50px; height: auto; border: 1px solid #ddd; padding: 2px; background: #fff;" />
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th><label>Link URL *</label></th>
                                            <td><input type="url" name="footer_social_icons[<?php echo $index; ?>][link]" value="<?php echo esc_attr($icon['link'] ?? ''); ?>" class="regular-text" placeholder="https://..." required /></td>
                                        </tr>
                                        <tr>
                                            <th><label>Label (aria-label)</label></th>
                                            <td><input type="text" name="footer_social_icons[<?php echo $index; ?>][label]" value="<?php echo esc_attr($icon['label'] ?? ''); ?>" class="regular-text" placeholder="e.g., Facebook" /></td>
                                        </tr>
                                    </table>
                                    <input type="hidden" name="footer_social_icons[<?php echo $index; ?>][order]" value="<?php echo $index; ?>" class="icon-order" />
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <button type="button" class="button button-primary" id="add-footer-icon">+ Add Social Icon</button>
                </div>
            </div>
            
            <!-- Download App Button -->
            <div class="postbox" style="margin-top: 20px;">
                <div class="postbox-header">
                    <h2 class="hndle">Download App Button</h2>
                </div>
                <div class="inside" style="padding: 20px;">
                    <table class="form-table">
                        <tr>
                            <th><label for="footer_download_app_link">Button Link</label></th>
                            <td><input type="url" id="footer_download_app_link" name="footer_download_app_link" value="<?php echo esc_attr($download_app_link); ?>" class="regular-text" placeholder="https://..." /></td>
                        </tr>
                        <tr>
                            <th><label for="footer_download_app_text">Button Text</label></th>
                            <td><input type="text" id="footer_download_app_text" name="footer_download_app_text" value="<?php echo esc_attr($download_app_text); ?>" class="regular-text" /></td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <!-- Business Inquiries -->
            <div class="postbox" style="margin-top: 20px;">
                <div class="postbox-header">
                    <h2 class="hndle">Business Inquiries</h2>
                </div>
                <div class="inside" style="padding: 20px;">
                    <table class="form-table">
                        <tr>
                            <th><label for="footer_business_label">Label</label></th>
                            <td><input type="text" id="footer_business_label" name="footer_business_label" value="<?php echo esc_attr($business_label); ?>" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th><label for="footer_business_email">Email Address</label></th>
                            <td><input type="email" id="footer_business_email" name="footer_business_email" value="<?php echo esc_attr($business_email); ?>" class="regular-text" placeholder="email@example.com" /></td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <?php submit_button('Save Footer Settings', 'primary', 'save_footer_settings'); ?>
        </form>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var iconIndex = <?php echo count($social_icons); ?>;
        
        // Add new social icon
        $('#add-footer-icon').on('click', function() {
            var html = '<div class="footer-icon-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; background: #fff;">' +
                '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">' +
                    '<h4 style="margin: 0;">Icon ' + (iconIndex + 1) + '</h4>' +
                    '<button type="button" class="button button-small remove-footer-icon" style="color: #b32d2e;">Remove</button>' +
                '</div>' +
                '<table class="form-table">' +
                    '<tr>' +
                        '<th><label>Icon Image</label></th>' +
                        '<td>' +
                            '<input type="hidden" name="footer_social_icons[' + iconIndex + '][image_id]" value="0" class="icon-image-id" />' +
                            '<input type="text" name="footer_social_icons[' + iconIndex + '][image_url]" value="" class="regular-text icon-image-url" placeholder="Image URL or upload" />' +
                            '<button type="button" class="button upload-icon-image">Upload/Select Image</button>' +
                            '<div class="icon-preview" style="margin-top: 10px; display: none;"></div>' +
                        '</td>' +
                    '</tr>' +
                    '<tr>' +
                        '<th><label>Link URL *</label></th>' +
                        '<td><input type="url" name="footer_social_icons[' + iconIndex + '][link]" value="" class="regular-text" placeholder="https://..." required /></td>' +
                    '</tr>' +
                    '<tr>' +
                        '<th><label>Label (aria-label)</label></th>' +
                        '<td><input type="text" name="footer_social_icons[' + iconIndex + '][label]" value="" class="regular-text" placeholder="e.g., Facebook" /></td>' +
                    '</tr>' +
                '</table>' +
                '<input type="hidden" name="footer_social_icons[' + iconIndex + '][order]" value="' + iconIndex + '" class="icon-order" />' +
            '</div>';
            
            $('#footer-social-icons-wrapper').append(html);
            iconIndex++;
        });
        
        // Remove icon
        $(document).on('click', '.remove-footer-icon', function() {
            if (confirm('Are you sure you want to remove this icon?')) {
                $(this).closest('.footer-icon-item').remove();
                // Update order
                $('#footer-social-icons-wrapper .footer-icon-item').each(function(index) {
                    $(this).find('.icon-order').val(index);
                    $(this).find('h4').text('Icon ' + (index + 1));
                });
            }
        });
        
        // Upload icon image
        var iconFileFrame;
        $(document).on('click', '.upload-icon-image', function(e) {
            e.preventDefault();
            var $button = $(this);
            var $item = $button.closest('.footer-icon-item');
            var $imageId = $item.find('.icon-image-id');
            var $imageUrl = $item.find('.icon-image-url');
            var $preview = $item.find('.icon-preview');
            
            if (iconFileFrame) {
                iconFileFrame.open();
                return;
            }
            
            iconFileFrame = wp.media({
                title: 'Select Icon Image',
                button: { text: 'Use this image' },
                multiple: false,
                library: { type: 'image' }
            });
            
            iconFileFrame.on('select', function() {
                var attachment = iconFileFrame.state().get('selection').first().toJSON();
                $imageId.val(attachment.id);
                $imageUrl.val(attachment.url);
                
                $preview.html('<img src="' + attachment.url + '" style="max-width: 50px; height: auto;" />').show();
            });
            
            iconFileFrame.open();
        });
        
        // Make icons sortable
        if ($('#footer-social-icons-wrapper').length) {
            $('#footer-social-icons-wrapper').sortable({
                handle: 'h4',
                axis: 'y',
                update: function(event, ui) {
                    $('#footer-social-icons-wrapper .footer-icon-item').each(function(index) {
                        $(this).find('.icon-order').val(index);
                        $(this).find('h4').text('Icon ' + (index + 1));
                    });
                }
            });
        }
    });
    </script>
    
    <style>
    .footer-icon-item { cursor: move; }
    .footer-icon-item h4 { cursor: move; }
    .footer-icon-item .remove-footer-icon:hover { background: #b32d2e; color: #fff; }
    </style>
    <?php
}

/**
 * Register ACF Field Groups for Privacy Policy Page
 * This creates all the fields that can be edited from WordPress admin
 */
function mycustom_register_acf_privacy_policy_fields() {
    // Check if ACF is active
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    // Hero Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_pp_hero',
        'title' => '🔹 Hero Section',
        'fields' => array(
            array(
                'key' => 'field_pp_hero_badge',
                'label' => 'Hero Badge',
                'name' => 'pp_hero_badge',
                'type' => 'text',
                'default_value' => 'Legal Documents',
                'placeholder' => 'Legal Documents',
            ),
            array(
                'key' => 'field_pp_hero_title',
                'label' => 'Hero Title',
                'name' => 'pp_hero_title',
                'type' => 'text',
                'default_value' => 'Privacy Policy',
                'required' => 1,
            ),
            array(
                'key' => 'field_pp_hero_subtitle',
                'label' => 'Hero Subtitle',
                'name' => 'pp_hero_subtitle',
                'type' => 'textarea',
                'default_value' => 'Your privacy is important to us. Learn how we collect, use, and protect your personal information.',
                'rows' => 3,
            ),
            array(
                'key' => 'field_pp_last_updated',
                'label' => 'Last Updated Date',
                'name' => 'pp_last_updated',
                'type' => 'text',
                'default_value' => 'January 15, 2025',
            ),
            array(
                'key' => 'field_pp_effective_date',
                'label' => 'Effective Date',
                'name' => 'pp_effective_date',
                'type' => 'text',
                'default_value' => 'January 1, 2025',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
    ));

    // Table of Contents Field Group
    acf_add_local_field_group(array(
        'key' => 'group_pp_toc',
        'title' => '📑 Table of Contents',
        'fields' => array(
            array(
                'key' => 'field_pp_table_of_contents',
                'label' => 'TOC Items',
                'name' => 'pp_table_of_contents',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add TOC Item',
                'sub_fields' => array(
                    array(
                        'key' => 'field_toc_label',
                        'label' => 'Label',
                        'name' => 'label',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_toc_link',
                        'label' => 'Link',
                        'name' => 'link',
                        'type' => 'text',
                        'placeholder' => '#introduction',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_toc_active',
                        'label' => 'Active',
                        'name' => 'active',
                        'type' => 'true_false',
                        'default_value' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 1,
    ));

    // Introduction Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_introduction',
        'title' => '📄 Section 01: Introduction',
        'fields' => array(
            array(
                'key' => 'field_pp_section_introduction',
                'label' => 'Introduction Content',
                'name' => 'pp_section_introduction',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_intro_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Introduction',
                    ),
                    array(
                        'key' => 'field_intro_content',
                        'label' => 'Content',
                        'name' => 'content',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_intro_info_card',
                        'label' => 'Info Card (Optional)',
                        'name' => 'info_card',
                        'type' => 'group',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_info_icon',
                                'label' => 'Icon',
                                'name' => 'icon',
                                'type' => 'text',
                                'default_value' => 'ℹ️',
                            ),
                            array(
                                'key' => 'field_info_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_info_content',
                                'label' => 'Content',
                                'name' => 'content',
                                'type' => 'textarea',
                                'rows' => 3,
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 2,
    ));

    // Information We Collect Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_information_collect',
        'title' => '📄 Section 02: Information We Collect',
        'fields' => array(
            array(
                'key' => 'field_pp_section_information_collect',
                'label' => 'Information We Collect Content',
                'name' => 'pp_section_information_collect',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_info_collect_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Information We Collect',
                    ),
                    array(
                        'key' => 'field_info_collect_intro',
                        'label' => 'Intro Text',
                        'name' => 'intro_text',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_info_collect_subsections',
                        'label' => 'Subsections',
                        'name' => 'subsections',
                        'type' => 'repeater',
                        'layout' => 'block',
                        'button_label' => 'Add Subsection',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_subsection_title',
                                'label' => 'Subsection Title',
                                'name' => 'title',
                                'type' => 'text',
                                'required' => 1,
                            ),
                            array(
                                'key' => 'field_subsection_list',
                                'label' => 'List Items',
                                'name' => 'list_items',
                                'type' => 'repeater',
                                'layout' => 'table',
                                'button_label' => 'Add List Item',
                                'sub_fields' => array(
                                    array(
                                        'key' => 'field_list_item',
                                        'label' => 'Item',
                                        'name' => 'item',
                                        'type' => 'text',
                                        'required' => 1,
                                    ),
                                ),
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_info_collect_image',
                        'label' => 'Image (Optional)',
                        'name' => 'image',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 3,
    ));

    // How We Use Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_how_we_use',
        'title' => '📄 Section 03: How We Use Your Information',
        'fields' => array(
            array(
                'key' => 'field_pp_section_how_we_use',
                'label' => 'How We Use Content',
                'name' => 'pp_section_how_we_use',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_how_use_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'How We Use Your Information',
                    ),
                    array(
                        'key' => 'field_how_use_intro',
                        'label' => 'Intro Text',
                        'name' => 'intro_text',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_how_use_cards',
                        'label' => 'Feature Cards',
                        'name' => 'feature_cards',
                        'type' => 'repeater',
                        'layout' => 'block',
                        'button_label' => 'Add Feature Card',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_card_icon',
                                'label' => 'Icon',
                                'name' => 'icon',
                                'type' => 'text',
                                'default_value' => '🎯',
                            ),
                            array(
                                'key' => 'field_card_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'required' => 1,
                            ),
                            array(
                                'key' => 'field_card_text',
                                'label' => 'Text',
                                'name' => 'text',
                                'type' => 'textarea',
                                'rows' => 3,
                                'required' => 1,
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 4,
    ));

    // Data Sharing Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_data_sharing',
        'title' => '📄 Section 04: Data Sharing and Disclosure',
        'fields' => array(
            array(
                'key' => 'field_pp_section_data_sharing',
                'label' => 'Data Sharing Content',
                'name' => 'pp_section_data_sharing',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_data_sharing_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Data Sharing and Disclosure',
                    ),
                    array(
                        'key' => 'field_data_sharing_intro',
                        'label' => 'Intro Text',
                        'name' => 'intro_text',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                ),
            ),
            array(
                'key' => 'field_pp_accordion_items',
                'label' => 'Accordion Items',
                'name' => 'pp_accordion_items',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Accordion Item',
                'sub_fields' => array(
                    array(
                        'key' => 'field_accordion_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_accordion_content',
                        'label' => 'Content',
                        'name' => 'content',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                        'required' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 5,
    ));

    // Data Security Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_data_security',
        'title' => '📄 Section 05: Data Security',
        'fields' => array(
            array(
                'key' => 'field_pp_section_data_security',
                'label' => 'Data Security Content',
                'name' => 'pp_section_data_security',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_security_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Data Security',
                    ),
                    array(
                        'key' => 'field_security_intro',
                        'label' => 'Intro Text',
                        'name' => 'intro_text',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_security_items',
                        'label' => 'Security Items',
                        'name' => 'security_items',
                        'type' => 'repeater',
                        'layout' => 'block',
                        'button_label' => 'Add Security Item',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_security_icon',
                                'label' => 'Icon',
                                'name' => 'icon',
                                'type' => 'text',
                                'default_value' => '🔐',
                            ),
                            array(
                                'key' => 'field_security_item_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'required' => 1,
                            ),
                            array(
                                'key' => 'field_security_description',
                                'label' => 'Description',
                                'name' => 'description',
                                'type' => 'text',
                                'required' => 1,
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_security_image',
                        'label' => 'Image (Optional)',
                        'name' => 'image',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 6,
    ));

    // Your Rights Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_your_rights',
        'title' => '📄 Section 06: Your Privacy Rights',
        'fields' => array(
            array(
                'key' => 'field_pp_section_your_rights',
                'label' => 'Your Rights Content',
                'name' => 'pp_section_your_rights',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_rights_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Your Privacy Rights',
                    ),
                    array(
                        'key' => 'field_rights_intro',
                        'label' => 'Intro Text',
                        'name' => 'intro_text',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_rights_list',
                        'label' => 'Rights List',
                        'name' => 'rights_list',
                        'type' => 'repeater',
                        'layout' => 'block',
                        'button_label' => 'Add Right',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_right_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'required' => 1,
                            ),
                            array(
                                'key' => 'field_right_description',
                                'label' => 'Description',
                                'name' => 'description',
                                'type' => 'textarea',
                                'rows' => 2,
                                'required' => 1,
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 7,
    ));

    // Cookies Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_cookies',
        'title' => '📄 Section 07: Cookies and Tracking',
        'fields' => array(
            array(
                'key' => 'field_pp_section_cookies',
                'label' => 'Cookies Content',
                'name' => 'pp_section_cookies',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_cookies_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Cookies and Tracking Technologies',
                    ),
                    array(
                        'key' => 'field_cookies_intro',
                        'label' => 'Intro Text',
                        'name' => 'intro_text',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_cookies_table',
                        'label' => 'Cookie Table',
                        'name' => 'cookie_table',
                        'type' => 'repeater',
                        'layout' => 'table',
                        'button_label' => 'Add Cookie Row',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_cookie_type',
                                'label' => 'Cookie Type',
                                'name' => 'cookie_type',
                                'type' => 'text',
                                'required' => 1,
                            ),
                            array(
                                'key' => 'field_cookie_purpose',
                                'label' => 'Purpose',
                                'name' => 'purpose',
                                'type' => 'text',
                                'required' => 1,
                            ),
                            array(
                                'key' => 'field_cookie_duration',
                                'label' => 'Duration',
                                'name' => 'duration',
                                'type' => 'text',
                                'required' => 1,
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 8,
    ));

    // Children's Privacy Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_children_privacy',
        'title' => '📄 Section 08: Children\'s Privacy',
        'fields' => array(
            array(
                'key' => 'field_pp_section_children_privacy',
                'label' => 'Children\'s Privacy Content',
                'name' => 'pp_section_children_privacy',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_children_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Children\'s Privacy',
                    ),
                    array(
                        'key' => 'field_children_intro',
                        'label' => 'Intro Text',
                        'name' => 'intro_text',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_children_warning',
                        'label' => 'Warning Card (Optional)',
                        'name' => 'warning_card',
                        'type' => 'group',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_warning_icon',
                                'label' => 'Icon',
                                'name' => 'icon',
                                'type' => 'text',
                                'default_value' => '⚠️',
                            ),
                            array(
                                'key' => 'field_warning_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_warning_content',
                                'label' => 'Content',
                                'name' => 'content',
                                'type' => 'textarea',
                                'rows' => 3,
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 9,
    ));

    // Changes Section
    acf_add_local_field_group(array(
        'key' => 'group_pp_changes',
        'title' => '📄 Section 09: Changes to Policy',
        'fields' => array(
            array(
                'key' => 'field_pp_section_changes',
                'label' => 'Changes Content',
                'name' => 'pp_section_changes',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_changes_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Changes to This Privacy Policy',
                    ),
                    array(
                        'key' => 'field_changes_content',
                        'label' => 'Content',
                        'name' => 'content',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 10,
    ));

    // Contact Information Field Group
    acf_add_local_field_group(array(
        'key' => 'group_pp_contact',
        'title' => '📧 Contact Information',
        'fields' => array(
            array(
                'key' => 'field_pp_contact_email',
                'label' => 'Email',
                'name' => 'pp_contact_email',
                'type' => 'email',
                'default_value' => 'privacy@yourcompany.com',
            ),
            array(
                'key' => 'field_pp_contact_phone',
                'label' => 'Phone',
                'name' => 'pp_contact_phone',
                'type' => 'text',
                'default_value' => '+1 (555) 123-4567',
            ),
            array(
                'key' => 'field_pp_contact_address',
                'label' => 'Address',
                'name' => 'pp_contact_address',
                'type' => 'textarea',
                'default_value' => '123 Privacy Street, Suite 100' . "\n" . 'City, State 12345',
                'rows' => 3,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-privacy-policy.php',
                ),
            ),
        ),
        'menu_order' => 11,
    ));
}
add_action('acf/init', 'mycustom_register_acf_privacy_policy_fields');

/**
 * Register ACF Field Groups for About Us Page
 * This creates all the fields that can be edited from WordPress admin
 */
function mycustom_register_acf_about_us_fields() {
    // Check if ACF is active
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    // Hero Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_au_hero',
        'title' => '🔹 Hero Section',
        'fields' => array(
            array(
                'key' => 'field_au_hero_badge',
                'label' => 'Hero Badge',
                'name' => 'au_hero_badge',
                'type' => 'text',
                'default_value' => 'About Us',
            ),
            array(
                'key' => 'field_au_hero_title',
                'label' => 'Hero Title',
                'name' => 'au_hero_title',
                'type' => 'text',
                'default_value' => 'India\'s Future of Finance',
                'required' => 1,
            ),
            array(
                'key' => 'field_au_hero_title_highlight',
                'label' => 'Title Highlight Text',
                'name' => 'au_hero_title_highlight',
                'type' => 'text',
                'default_value' => 'Finance',
                'instructions' => 'Text to highlight in gradient (should be part of title)',
            ),
            array(
                'key' => 'field_au_hero_description',
                'label' => 'Hero Description',
                'name' => 'au_hero_description',
                'type' => 'textarea',
                'default_value' => 'We\'re revolutionizing the way people trade and invest in cryptocurrencies, providing a secure, innovative, and user-friendly platform for everyone.',
                'rows' => 3,
            ),
            array(
                'key' => 'field_au_hero_image',
                'label' => 'Hero Image',
                'name' => 'au_hero_image',
                'type' => 'image',
                'return_format' => 'array',
            ),
            array(
                'key' => 'field_au_hero_stats',
                'label' => 'Hero Stats',
                'name' => 'au_hero_stats',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add Stat',
                'sub_fields' => array(
                    array(
                        'key' => 'field_au_stat_number',
                        'label' => 'Number',
                        'name' => 'number',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_au_stat_label',
                        'label' => 'Label',
                        'name' => 'label',
                        'type' => 'text',
                        'required' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-about-us.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));

    // Mission & Vision Field Group
    acf_add_local_field_group(array(
        'key' => 'group_au_mission_vision',
        'title' => '🔹 Mission & Vision',
        'fields' => array(
            array(
                'key' => 'field_au_mission',
                'label' => 'Mission',
                'name' => 'au_mission',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_au_mission_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Our Mission',
                    ),
                    array(
                        'key' => 'field_au_mission_content',
                        'label' => 'Content',
                        'name' => 'content',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_au_mission_icon',
                        'label' => 'Icon Image',
                        'name' => 'icon',
                        'type' => 'image',
                        'return_format' => 'array',
                        'instructions' => 'Upload an image or SVG file as icon',
                    ),
                ),
            ),
            array(
                'key' => 'field_au_vision',
                'label' => 'Vision',
                'name' => 'au_vision',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_au_vision_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Our Vision',
                    ),
                    array(
                        'key' => 'field_au_vision_content',
                        'label' => 'Content',
                        'name' => 'content',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_au_vision_icon',
                        'label' => 'Icon Image',
                        'name' => 'icon',
                        'type' => 'image',
                        'return_format' => 'array',
                        'instructions' => 'Upload an image or SVG file as icon',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-about-us.php',
                ),
            ),
        ),
        'menu_order' => 1,
    ));

    // Story Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_au_story',
        'title' => '🔹 Story Section',
        'fields' => array(
            array(
                'key' => 'field_au_story',
                'label' => 'Story Content',
                'name' => 'au_story',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_au_story_badge',
                        'label' => 'Badge',
                        'name' => 'badge',
                        'type' => 'text',
                        'default_value' => 'Our Story',
                    ),
                    array(
                        'key' => 'field_au_story_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Building the Future, One Trade at a Time',
                    ),
                    array(
                        'key' => 'field_au_story_title_highlight',
                        'label' => 'Title Highlight',
                        'name' => 'title_highlight',
                        'type' => 'text',
                        'default_value' => 'One Trade at a Time',
                    ),
                    array(
                        'key' => 'field_au_story_content',
                        'label' => 'Content',
                        'name' => 'content',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                    ),
                    array(
                        'key' => 'field_au_story_image',
                        'label' => 'Story Image',
                        'name' => 'image',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                    array(
                        'key' => 'field_au_story_highlights',
                        'label' => 'Highlights',
                        'name' => 'highlights',
                        'type' => 'repeater',
                        'layout' => 'table',
                        'button_label' => 'Add Highlight',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_au_highlight_icon',
                                'label' => 'Icon',
                                'name' => 'icon',
                                'type' => 'text',
                                'default_value' => '✓',
                            ),
                            array(
                                'key' => 'field_au_highlight_title',
                                'label' => 'Title',
                                'name' => 'title',
                                'type' => 'text',
                                'required' => 1,
                            ),
                            array(
                                'key' => 'field_au_highlight_description',
                                'label' => 'Description',
                                'name' => 'description',
                                'type' => 'textarea',
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-about-us.php',
                ),
            ),
        ),
        'menu_order' => 2,
    ));

    // Values Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_au_values',
        'title' => '🔹 Values Section',
        'fields' => array(
            array(
                'key' => 'field_au_values_badge',
                'label' => 'Section Badge',
                'name' => 'au_values_badge',
                'type' => 'text',
                'default_value' => 'Core Values',
            ),
            array(
                'key' => 'field_au_values_title',
                'label' => 'Section Title',
                'name' => 'au_values_title',
                'type' => 'text',
                'default_value' => 'What We Stand For',
            ),
            array(
                'key' => 'field_au_values_title_highlight',
                'label' => 'Title Highlight',
                'name' => 'au_values_title_highlight',
                'type' => 'text',
                'default_value' => 'Stand For',
            ),
            array(
                'key' => 'field_au_values_subtitle',
                'label' => 'Section Subtitle',
                'name' => 'au_values_subtitle',
                'type' => 'text',
                'default_value' => 'The principles that guide everything we do',
            ),
            array(
                'key' => 'field_au_values',
                'label' => 'Values',
                'name' => 'au_values',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Value',
                'sub_fields' => array(
                    array(
                        'key' => 'field_au_value_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_au_value_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_au_value_icon',
                        'label' => 'Icon Image',
                        'name' => 'icon',
                        'type' => 'image',
                        'return_format' => 'array',
                        'instructions' => 'Upload an image or SVG file as icon',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-about-us.php',
                ),
            ),
        ),
        'menu_order' => 3,
    ));

    // Team Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_au_team',
        'title' => '🔹 Team Section',
        'fields' => array(
            array(
                'key' => 'field_au_team_badge',
                'label' => 'Section Badge',
                'name' => 'au_team_badge',
                'type' => 'text',
                'default_value' => 'Our Team',
            ),
            array(
                'key' => 'field_au_team_title',
                'label' => 'Section Title',
                'name' => 'au_team_title',
                'type' => 'text',
                'default_value' => 'Meet the Visionaries',
            ),
            array(
                'key' => 'field_au_team_title_highlight',
                'label' => 'Title Highlight',
                'name' => 'au_team_title_highlight',
                'type' => 'text',
                'default_value' => 'Visionaries',
            ),
            array(
                'key' => 'field_au_team_subtitle',
                'label' => 'Section Subtitle',
                'name' => 'au_team_subtitle',
                'type' => 'text',
                'default_value' => 'Experienced professionals dedicated to your success',
            ),
            array(
                'key' => 'field_au_team',
                'label' => 'Team Members',
                'name' => 'au_team',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Team Member',
                'sub_fields' => array(
                    array(
                        'key' => 'field_au_team_name',
                        'label' => 'Name',
                        'name' => 'name',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_au_team_role',
                        'label' => 'Role',
                        'name' => 'role',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_au_team_photo',
                        'label' => 'Photo',
                        'name' => 'photo',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                    array(
                        'key' => 'field_au_team_social',
                        'label' => 'Social Links',
                        'name' => 'social_links',
                        'type' => 'repeater',
                        'layout' => 'table',
                        'button_label' => 'Add Social Link',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_au_social_platform',
                                'label' => 'Platform',
                                'name' => 'platform',
                                'type' => 'text',
                                'placeholder' => 'in, tw, etc.',
                            ),
                            array(
                                'key' => 'field_au_social_url',
                                'label' => 'URL',
                                'name' => 'url',
                                'type' => 'url',
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-about-us.php',
                ),
            ),
        ),
        'menu_order' => 4,
    ));

    // Timeline Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_au_timeline',
        'title' => '🔹 Timeline Section',
        'fields' => array(
            array(
                'key' => 'field_au_timeline_badge',
                'label' => 'Section Badge',
                'name' => 'au_timeline_badge',
                'type' => 'text',
                'default_value' => 'Our Journey',
            ),
            array(
                'key' => 'field_au_timeline_title',
                'label' => 'Section Title',
                'name' => 'au_timeline_title',
                'type' => 'text',
                'default_value' => 'Milestones & Achievements',
            ),
            array(
                'key' => 'field_au_timeline_title_highlight',
                'label' => 'Title Highlight',
                'name' => 'au_timeline_title_highlight',
                'type' => 'text',
                'default_value' => 'Achievements',
            ),
            array(
                'key' => 'field_au_timeline',
                'label' => 'Timeline Items',
                'name' => 'au_timeline',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Timeline Item',
                'sub_fields' => array(
                    array(
                        'key' => 'field_au_timeline_year',
                        'label' => 'Year',
                        'name' => 'year',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_au_timeline_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_au_timeline_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'required' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-about-us.php',
                ),
            ),
        ),
        'menu_order' => 5,
    ));

    // CTA Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_au_cta',
        'title' => '🔹 CTA Section',
        'fields' => array(
            array(
                'key' => 'field_au_cta',
                'label' => 'CTA Content',
                'name' => 'au_cta',
                'type' => 'group',
                'sub_fields' => array(
                    array(
                        'key' => 'field_au_cta_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'default_value' => 'Start Your Crypto Journey Today!',
                    ),
                    array(
                        'key' => 'field_au_cta_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'default_value' => 'Join millions of users who trust us for secure and seamless crypto trading.',
                    ),
                    array(
                        'key' => 'field_au_cta_button_text',
                        'label' => 'Button Text',
                        'name' => 'button_text',
                        'type' => 'text',
                        'default_value' => 'Get Started Now',
                    ),
                    array(
                        'key' => 'field_au_cta_button_url',
                        'label' => 'Button URL',
                        'name' => 'button_url',
                        'type' => 'url',
                        'default_value' => '#',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-about-us.php',
                ),
            ),
        ),
        'menu_order' => 6,
    ));
}
add_action('acf/init', 'mycustom_register_acf_about_us_fields');

/**
 * Register ACF Field Groups for Careers Page
 * This creates all the fields that can be edited from WordPress admin
 */
function mycustom_register_acf_careers_fields() {
    // Check if ACF is active
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    // Hero Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_career_hero',
        'title' => '🔹 Hero Section',
        'fields' => array(
            array(
                'key' => 'field_career_hero_title',
                'label' => 'Hero Title',
                'name' => 'career_hero_title',
                'type' => 'text',
                'default_value' => 'Build Your Career With Us',
                'required' => 1,
            ),
            array(
                'key' => 'field_career_hero_subtitle',
                'label' => 'Hero Subtitle',
                'name' => 'career_hero_subtitle',
                'type' => 'textarea',
                'default_value' => 'Join a team of passionate innovators shaping the future. We\'re looking for talented individuals who want to make a real impact.',
                'rows' => 3,
            ),
            array(
                'key' => 'field_career_hero_cta_text',
                'label' => 'CTA Button Text',
                'name' => 'career_hero_cta_text',
                'type' => 'text',
                'default_value' => 'View Open Positions',
            ),
            array(
                'key' => 'field_career_hero_cta_link',
                'label' => 'CTA Button Link',
                'name' => 'career_hero_cta_link',
                'type' => 'text',
                'default_value' => '#positions',
                'instructions' => 'Use #positions to link to positions section, or any URL',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-careers.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));

    // Values Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_career_values',
        'title' => '🔹 Core Values Section',
        'fields' => array(
            array(
                'key' => 'field_career_values_title',
                'label' => 'Section Title',
                'name' => 'career_values_title',
                'type' => 'text',
                'default_value' => 'Our Core Values',
            ),
            array(
                'key' => 'field_career_values_subtitle',
                'label' => 'Section Subtitle',
                'name' => 'career_values_subtitle',
                'type' => 'text',
                'default_value' => 'The principles that guide everything we do',
            ),
            array(
                'key' => 'field_career_values',
                'label' => 'Values',
                'name' => 'career_values',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Value',
                'sub_fields' => array(
                    array(
                        'key' => 'field_career_value_title',
                        'label' => 'Value Title',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_career_value_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 3,
                        'required' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-careers.php',
                ),
            ),
        ),
        'menu_order' => 1,
    ));

    // Perks & Benefits Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_career_perks',
        'title' => '🔹 Perks & Benefits Section',
        'fields' => array(
            array(
                'key' => 'field_career_perks_title',
                'label' => 'Section Title',
                'name' => 'career_perks_title',
                'type' => 'text',
                'default_value' => 'Perks & Benefits',
            ),
            array(
                'key' => 'field_career_perks_subtitle',
                'label' => 'Section Subtitle',
                'name' => 'career_perks_subtitle',
                'type' => 'text',
                'default_value' => 'We take care of our team members with comprehensive benefits designed to support your success.',
            ),
            array(
                'key' => 'field_career_perks_image',
                'label' => 'Perks Image',
                'name' => 'career_perks_image',
                'type' => 'image',
                'return_format' => 'array',
                'instructions' => 'Image displayed on the right side of perks section',
            ),
            array(
                'key' => 'field_career_perks_items',
                'label' => 'Perk Items',
                'name' => 'career_perks_items',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Perk',
                'sub_fields' => array(
                    array(
                        'key' => 'field_career_perk_title',
                        'label' => 'Perk Title',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_career_perk_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 2,
                        'required' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-careers.php',
                ),
            ),
        ),
        'menu_order' => 2,
    ));

    // Open Positions Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_career_positions',
        'title' => '🔹 Open Positions Section',
        'fields' => array(
            array(
                'key' => 'field_career_positions_title',
                'label' => 'Section Title',
                'name' => 'career_positions_title',
                'type' => 'text',
                'default_value' => 'Open Positions',
            ),
            array(
                'key' => 'field_career_positions_subtitle',
                'label' => 'Section Subtitle',
                'name' => 'career_positions_subtitle',
                'type' => 'text',
                'default_value' => 'Find your perfect role and join our growing team',
            ),
            array(
                'key' => 'field_career_filter_categories',
                'label' => 'Filter Categories',
                'name' => 'career_filter_categories',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add Filter Category',
                'min' => 0,
                'max' => 0,
                'collapsed' => '',
                'instructions' => 'Click the "Add Filter Category" button below to add filter buttons (e.g., All Positions, Engineering, Design, etc.)',
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'sub_fields' => array(
                    array(
                        'key' => 'field_career_filter_label',
                        'label' => 'Label',
                        'name' => 'label',
                        'type' => 'text',
                        'required' => 1,
                        'placeholder' => 'e.g., All Positions',
                    ),
                    array(
                        'key' => 'field_career_filter_value',
                        'label' => 'Value (slug)',
                        'name' => 'value',
                        'type' => 'text',
                        'required' => 1,
                        'instructions' => 'Lowercase, no spaces (e.g., all, engineering, design, product)',
                        'placeholder' => 'e.g., all',
                    ),
                    array(
                        'key' => 'field_career_filter_active',
                        'label' => 'Active by Default',
                        'name' => 'active',
                        'type' => 'true_false',
                        'default_value' => 0,
                        'ui' => 1,
                    ),
                ),
            ),
            array(
                'key' => 'field_career_job_positions',
                'label' => 'Job Positions',
                'name' => 'career_job_positions',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Job Position',
                'min' => 0,
                'max' => 0,
                'collapsed' => 'field_career_job_title',
                'instructions' => 'Click the "Add Job Position" button below to add new job listings. Each job will appear in the positions section.',
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'sub_fields' => array(
                    array(
                        'key' => 'field_career_job_title',
                        'label' => 'Job Title',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_career_job_category',
                        'label' => 'Category',
                        'name' => 'category',
                        'type' => 'text',
                        'required' => 1,
                        'instructions' => 'Must match one of the filter category values (e.g., engineering, design, product)',
                    ),
                    array(
                        'key' => 'field_career_job_location',
                        'label' => 'Location',
                        'name' => 'location',
                        'type' => 'text',
                        'default_value' => 'Remote',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_career_job_type',
                        'label' => 'Job Type',
                        'name' => 'type',
                        'type' => 'text',
                        'default_value' => 'Full-time',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_career_job_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 3,
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_career_job_tags',
                        'label' => 'Tags',
                        'name' => 'tags',
                        'type' => 'repeater',
                        'layout' => 'table',
                        'button_label' => 'Add Tag',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_career_job_tag',
                                'label' => 'Tag',
                                'name' => 'tag',
                                'type' => 'text',
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_career_job_apply_url',
                        'label' => 'Apply URL',
                        'name' => 'apply_url',
                        'type' => 'url',
                        'default_value' => '#',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-careers.php',
                ),
            ),
        ),
        'menu_order' => 3,
    ));

    // Team Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_career_team',
        'title' => '🔹 Team Section',
        'fields' => array(
            array(
                'key' => 'field_career_team_title',
                'label' => 'Section Title',
                'name' => 'career_team_title',
                'type' => 'text',
                'default_value' => 'Meet Our Team',
            ),
            array(
                'key' => 'field_career_team_subtitle',
                'label' => 'Section Subtitle',
                'name' => 'career_team_subtitle',
                'type' => 'text',
                'default_value' => 'The talented people behind our success',
            ),
            array(
                'key' => 'field_career_team_members',
                'label' => 'Team Members',
                'name' => 'career_team_members',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Team Member',
                'sub_fields' => array(
                    array(
                        'key' => 'field_career_team_name',
                        'label' => 'Name',
                        'name' => 'name',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_career_team_role',
                        'label' => 'Role',
                        'name' => 'role',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_career_team_photo',
                        'label' => 'Photo',
                        'name' => 'photo',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-careers.php',
                ),
            ),
        ),
        'menu_order' => 4,
    ));

    // CTA Section Field Group
    acf_add_local_field_group(array(
        'key' => 'group_career_cta',
        'title' => '🔹 CTA Section',
        'fields' => array(
            array(
                'key' => 'field_career_cta_title',
                'label' => 'CTA Title',
                'name' => 'career_cta_title',
                'type' => 'text',
                'default_value' => 'Ready to Make an Impact?',
            ),
            array(
                'key' => 'field_career_cta_description',
                'label' => 'CTA Description',
                'name' => 'career_cta_description',
                'type' => 'textarea',
                'default_value' => 'Don\'t see a role that fits? We\'re always looking for exceptional talent. Send us your resume and tell us how you\'d like to contribute.',
                'rows' => 3,
            ),
            array(
                'key' => 'field_career_cta_button_text',
                'label' => 'Button Text',
                'name' => 'career_cta_button_text',
                'type' => 'text',
                'default_value' => 'Get In Touch',
            ),
            array(
                'key' => 'field_career_cta_button_url',
                'label' => 'Button URL',
                'name' => 'career_cta_button_url',
                'type' => 'url',
                'default_value' => '#',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-careers.php',
                ),
            ),
        ),
        'menu_order' => 5,
    ));
}
add_action('acf/init', 'mycustom_register_acf_careers_fields');
