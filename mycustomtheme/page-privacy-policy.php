<?php
/**
 * Template Name: Privacy Policy
 * 
 * ACF-based dynamic template for Privacy Policy page
 * All content is editable from WordPress admin via ACF fields
 */

get_header();

// Get current post
global $post;
$post_id = $post->ID;

// Prevent WordPress from showing default page content
remove_filter('the_content', 'wpautop');
add_filter('the_content', function($content) {
    return '';
}, 999);

// Check if ACF is active
if (!function_exists('get_field')) {
    echo '<div class="container py-5"><div class="alert alert-warning">Please install and activate Advanced Custom Fields (ACF) plugin.</div></div>';
    get_footer();
    return;
}

/**
 * Safe ACF field getter - prevents errors if field doesn't exist
 * Properly handles ACF group fields and regular fields
 */
function pp_safe_get_field($field_name, $default = false) {
    global $post;
    
    if (!$post || !isset($post->ID)) {
        return $default;
    }
    
    // First, try ACF get_field() directly (this handles group fields properly)
    if (function_exists('get_field')) {
        // Use output buffering to catch any errors
        ob_start();
        $value = false;
        try {
            // Try to get the field using ACF
            $value = get_field($field_name, $post->ID);
        } catch (Throwable $e) {
            // Catch any errors silently
            $value = false;
        } catch (Exception $e) {
            // Catch any errors silently
            $value = false;
        }
        ob_end_clean();
        
        // If we got a valid value, return it
        if ($value !== false && $value !== null && $value !== '') {
            // If it's an array with at least one key, or it's a non-empty string/number
            if (is_array($value) || (is_string($value) && strlen($value) > 0) || is_numeric($value)) {
                return $value;
            }
        }
    }
    
    // Fallback: Try post meta directly (for non-ACF fields or if ACF failed)
    $meta_keys = array($field_name, '_' . $field_name);
    
    foreach ($meta_keys as $meta_key) {
        $meta_value = get_post_meta($post->ID, $meta_key, true);
        
        // Check if we got a valid value
        if ($meta_value !== false && $meta_value !== '' && $meta_value !== null) {
            // If it's a serialized array, unserialize it
            if (is_string($meta_value) && is_serialized($meta_value)) {
                $unserialized = @unserialize($meta_value);
                if ($unserialized !== false) {
                    return $unserialized;
                }
            }
            return $meta_value;
        }
    }
    
    return $default;
}

// Get Hero Section - safely get ACF fields
$hero_badge = pp_safe_get_field('pp_hero_badge', 'Legal Documents');
$hero_title = pp_safe_get_field('pp_hero_title', 'Privacy Policy');
$hero_subtitle = pp_safe_get_field('pp_hero_subtitle', 'Your privacy is important to us. Learn how we collect, use, and protect your personal information.');
$last_updated = pp_safe_get_field('pp_last_updated', 'January 15, 2025');
$effective_date = pp_safe_get_field('pp_effective_date', 'January 1, 2025');

// Get Table of Contents - check old meta box first, then ACF, then defaults
// Old meta box saves to _pp_toc_items
$toc_items_raw = get_post_meta($post_id, '_pp_toc_items', true);

// Debug: Check what we got from meta
if (current_user_can('manage_options') && isset($_GET['debug_toc'])) {
    error_log('TOC Raw from meta: ' . print_r($toc_items_raw, true));
}

// Handle different data formats
$toc_items = array();
if (!empty($toc_items_raw)) {
    // If it's already an array, use it
    if (is_array($toc_items_raw)) {
        $toc_items = $toc_items_raw;
    }
    // If it's serialized, unserialize it
    elseif (is_string($toc_items_raw) && is_serialized($toc_items_raw)) {
        $toc_items = @unserialize($toc_items_raw);
        if (!is_array($toc_items)) {
            $toc_items = array();
        }
    }
}

// If not found in old meta box, try ACF
if (empty($toc_items) || !is_array($toc_items)) {
    $toc_field = pp_safe_get_field('pp_table_of_contents', array());
    if (is_array($toc_field) && !empty($toc_field)) {
        $toc_items = $toc_field;
    }
}

// If still empty, use defaults
if (empty($toc_items) || !is_array($toc_items)) {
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

// Ensure all items have the required structure and filter out invalid ones
$toc_items_clean = array();
foreach ($toc_items as $item) {
    if (!is_array($item)) {
        continue;
    }
    
    // Get label and link - handle different possible field names
    $label = '';
    if (isset($item['label'])) {
        $label = $item['label'];
    } elseif (isset($item['title'])) {
        $label = $item['title'];
    }
    
    $link = '';
    if (isset($item['link'])) {
        $link = $item['link'];
    } elseif (isset($item['url'])) {
        $link = $item['url'];
    } elseif (isset($item['section_id'])) {
        $link = $item['section_id'];
    }
    
    // Ensure link starts with #
    if (!empty($link) && strpos($link, '#') !== 0) {
        $link = '#' . ltrim($link, '#');
    }
    
    // Get active status - default to true if not set
    $active = true;
    if (isset($item['active'])) {
        $active = (bool)$item['active'];
    } elseif (isset($item['enabled'])) {
        $active = (bool)$item['enabled'];
    }
    
    // Only add if we have at least a label
    if (!empty($label) && !empty($link)) {
        $toc_items_clean[] = array(
            'label' => sanitize_text_field($label),
            'link' => sanitize_text_field($link),
            'active' => $active,
        );
    }
}

$toc_items = $toc_items_clean;

// Create a mapping of section keys to TOC items for dynamic section IDs
// This allows sections to use IDs from TOC items
$section_toc_map = array();
$section_order = array(
    'introduction' => 0,
    'information_collect' => 1,
    'how_we_use' => 2,
    'data_sharing' => 3,
    'data_security' => 4,
    'your_rights' => 5,
    'cookies' => 6,
    'children_privacy' => 7,
    'changes' => 8,
    'contact' => 9,
);

// Default section IDs for fallback matching
$default_section_ids = array(
    'introduction' => 'introduction',
    'information_collect' => 'information-collect',
    'how_we_use' => 'how-we-use',
    'data_sharing' => 'data-sharing',
    'data_security' => 'data-security',
    'your_rights' => 'your-rights',
    'cookies' => 'cookies',
    'children_privacy' => 'children-privacy',
    'changes' => 'changes',
    'contact' => 'contact',
);

// Map TOC items to sections - try to match by anchor ID first, then by order
$toc_index = 0;
$section_keys = array_keys($section_order);

foreach ($toc_items as $toc_item) {
    if (!empty($toc_item['active']) && !empty($toc_item['link'])) {
        // Get the anchor ID (remove #)
        $anchor_id = ltrim($toc_item['link'], '#');
        
        // Try to find matching section by anchor ID
        $matched = false;
        foreach ($section_keys as $section_key) {
            // Check if anchor ID matches default section ID or section key
            if ($anchor_id === $default_section_ids[$section_key] || 
                $anchor_id === $section_key ||
                str_replace('-', '_', $anchor_id) === $section_key ||
                str_replace('_', '-', $section_key) === $anchor_id) {
                $section_toc_map[$section_key] = array(
                    'id' => $anchor_id,
                    'label' => $toc_item['label'],
                    'link' => $toc_item['link'],
                );
                $matched = true;
                break;
            }
        }
        
        // If no match found, assign by order
        if (!$matched && isset($section_keys[$toc_index])) {
            $section_key = $section_keys[$toc_index];
            $section_toc_map[$section_key] = array(
                'id' => $anchor_id,
                'label' => $toc_item['label'],
                'link' => $toc_item['link'],
            );
        }
        
        $toc_index++;
    }
}

// $default_section_ids is already defined above

// Function to get section ID from TOC or use default
function pp_get_section_id($section_key, $section_toc_map, $default_section_ids) {
    if (isset($section_toc_map[$section_key])) {
        return $section_toc_map[$section_key]['id'];
    }
    if (isset($default_section_ids[$section_key])) {
        return $default_section_ids[$section_key];
    }
    return $section_key; // Fallback to key itself
}

// Debug output for admins
if (current_user_can('manage_options') && isset($_GET['debug_toc'])) {
    echo '<div style="background: #fff3cd; padding: 20px; margin: 20px; border: 2px solid #ffc107;">';
    echo '<h3>TOC Debug Info (Remove ?debug_toc from URL to hide)</h3>';
    echo '<pre>Raw TOC from meta: ' . print_r($toc_items_raw, true) . '</pre>';
    echo '<pre>Cleaned TOC items: ' . print_r($toc_items, true) . '</pre>';
    echo '<pre>Section TOC Map: ' . print_r($section_toc_map, true) . '</pre>';
    echo '<pre>Count: ' . count($toc_items) . '</pre>';
    echo '</div>';
}

// Get dynamic content sections
$content_sections = get_post_meta($post_id, '_pp_content_sections', true);

// If no dynamic sections exist, create them from legacy format for backward compatibility
if (!is_array($content_sections) || empty($content_sections)) {
    // Legacy sections mapping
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
    
    $content_sections = array();
    foreach ($legacy_sections as $key => $default_title) {
        $section_title = get_post_meta($post_id, '_pp_section_' . $key . '_title', true);
        $section_content = get_post_meta($post_id, '_pp_section_' . $key . '_content', true);
        
        // Generate section ID from key
        $section_id = str_replace('_', '-', $key);
        
        $content_sections[] = array(
            'id' => $section_id,
            'key' => $key,
            'title' => $section_title ?: $default_title,
            'content' => $section_content ?: '',
            'order' => count($content_sections)
        );
    }
    
    // Add data sharing section if it exists in ACF
    if (function_exists('get_field')) {
        $data_sharing_acf = @get_field('pp_section_data_sharing', $post_id);
        if ($data_sharing_acf && is_array($data_sharing_acf) && !empty($data_sharing_acf['title'])) {
            $content_sections[] = array(
                'id' => 'data-sharing',
                'key' => 'data_sharing',
                'title' => $data_sharing_acf['title'] ?? 'Data Sharing and Disclosure',
                'content' => $data_sharing_acf['intro_text'] ?? '',
                'order' => 3, // Insert after "how_we_use" (order 2)
                'has_accordion' => true
            );
        }
    }
}

// Ensure all sections have order and sort by it
foreach ($content_sections as $index => $section) {
    if (!isset($section['order'])) {
        $content_sections[$index]['order'] = $index;
    }
    if (!isset($section['id']) || empty($section['id'])) {
        $content_sections[$index]['id'] = 'section-' . ($index + 1);
    }
}

usort($content_sections, function($a, $b) {
    return ($a['order'] ?? 0) - ($b['order'] ?? 0);
});

// Helper function for backward compatibility
function pp_get_section_from_meta($section_key, $post_id) {
    $title = get_post_meta($post_id, '_pp_section_' . $section_key . '_title', true);
    $content = get_post_meta($post_id, '_pp_section_' . $section_key . '_content', true);
    
    return array(
        'title' => $title ?: '',
        'content' => $content ?: '',
        'intro_text' => $content ?: '',
    );
}

// Debug: Check what ACF is actually returning (only show to admins)
if (current_user_can('manage_options') && isset($_GET['debug_acf'])) {
    echo '<div style="background: #fff3cd; padding: 20px; margin: 20px; border: 2px solid #ffc107;">';
    echo '<h3>ACF Debug Info (Remove ?debug_acf from URL to hide)</h3>';
    echo '<pre>Introduction: ' . print_r($introduction, true) . '</pre>';
    echo '<pre>Information Collect: ' . print_r($information_collect, true) . '</pre>';
    echo '<pre>All post meta keys starting with pp_: ';
    $all_meta = get_post_meta($post_id);
    foreach ($all_meta as $key => $value) {
        if (strpos($key, 'pp_') === 0 || strpos($key, '_pp_') === 0) {
            echo "\n$key: " . print_r($value, true);
        }
    }
    echo '</pre>';
    echo '</div>';
}

// Get Accordion Items - safely check if field exists
$accordion_field = pp_safe_get_field('pp_accordion_items', array());
$accordion_items = (is_array($accordion_field) && !empty($accordion_field)) ? $accordion_field : array();

// Default accordion items if none exist
if (empty($accordion_items)) {
    $accordion_items = array(
        array('title' => 'Service Providers', 'content' => 'We may share your information with third-party service providers who perform services on our behalf, such as payment processing, data analysis, email delivery, hosting services, and customer service.'),
        array('title' => 'Legal Requirements', 'content' => 'We may disclose your information if required by law or in response to valid requests by public authorities, such as a court or government agency.'),
        array('title' => 'Business Transfers', 'content' => 'In the event of a merger, acquisition, or sale of assets, your information may be transferred as part of that transaction.')
    );
}

// Get Contact Info - safely get ACF fields
$contact_email = pp_safe_get_field('pp_contact_email', 'privacy@yourcompany.com');
$contact_phone = pp_safe_get_field('pp_contact_phone', '+1 (555) 123-4567');
$contact_address = pp_safe_get_field('pp_contact_address', '123 Privacy Street, Suite 100' . "\n" . 'City, State 12345');
?>

<!-- Hero Section -->
<section class="pp-hero-section">
    <div class="pp-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="pp-hero-content" data-aos="fade-up" data-aos-duration="800">
                    <div class="pp-hero-badge"><?php echo esc_html($hero_badge); ?></div>
                    <h1 class="pp-hero-title"><?php echo esc_html($hero_title); ?></h1>
                    <p class="pp-hero-subtitle">
                        <?php echo esc_html($hero_subtitle); ?>
                    </p>
                    <div class="pp-hero-meta">
                        <span class="meta-item">Last Updated: <?php echo esc_html($last_updated); ?></span>
                        <span class="pp-meta-divider">•</span>
                        <span class="meta-item">Effective Date: <?php echo esc_html($effective_date); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="pp-content-section">
    <div class="container">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3">
                <div class="pp-sidebar-nav" data-aos="fade-right" data-aos-duration="600">
                    <h6 class="pp-sidebar-title">Table of Contents</h6>
                    <nav class="pp-nav-menu">
                        <?php
                        $first_active = true;
                        foreach ($toc_items as $item) {
                            if (!empty($item['active'])) {
                                $active_class = $first_active ? 'pp-active' : '';
                                $first_active = false;
                                ?>
                                <a href="<?php echo esc_attr($item['link']); ?>" class="pp-nav-link <?php echo esc_attr($active_class); ?>">
                                    <?php echo esc_html($item['label']); ?>
                                </a>
                                <?php
                            }
                        }
                        ?>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="pp-content-wrapper">
                    <?php 
                    // Get accordion items for data sharing section
                    $accordion_items_meta = get_post_meta($post_id, '_pp_accordion_items', true);
                    if (!is_array($accordion_items_meta) || empty($accordion_items_meta)) {
                        $accordion_items_meta = array();
                    }
                    
                    // Display dynamic content sections
                    if (!empty($content_sections) && is_array($content_sections)) :
                        foreach ($content_sections as $section_index => $section) :
                            $section_id = isset($section['id']) ? $section['id'] : 'section-' . ($section_index + 1);
                            $section_title = isset($section['title']) ? $section['title'] : 'Section ' . ($section_index + 1);
                            $section_content = isset($section['content']) ? $section['content'] : '';
                            $section_number = str_pad($section_index + 1, 2, '0', STR_PAD_LEFT);
                            $has_accordion = isset($section['has_accordion']) && $section['has_accordion'];
                            $section_key = isset($section['key']) ? $section['key'] : '';
                            
                            // Check if this section should display accordion (for data-sharing section)
                            $show_accordion = ($has_accordion || $section_id === 'data-sharing' || $section_key === 'data_sharing') && !empty($accordion_items_meta);
                    ?>
                    <div id="<?php echo esc_attr($section_id); ?>" class="pp-content-block" data-aos="fade-up" data-aos-duration="600">
                        <div class="pp-section-number"><?php echo esc_html($section_number); ?></div>
                        <h2 class="pp-section-title"><?php echo esc_html($section_title); ?></h2>
                        <div class="pp-section-text">
                            <?php 
                            if (!empty($section_content)) {
                                echo wp_kses_post($section_content);
                            } else {
                                echo '<p class="text-muted"><em>Content for this section will appear here. Edit it in the WordPress admin under "Content Sections" meta box.</em></p>';
                            }
                            ?>
                        </div>
                        
                        <?php if ($show_accordion): ?>
                        <div class="pp-accordion-section">
                            <?php foreach ($accordion_items_meta as $acc_index => $accordion_item): ?>
                                <?php if (is_array($accordion_item) && isset($accordion_item['title'])): ?>
                            <div class="pp-accordion-item">
                                <div class="pp-accordion-header">
                                    <h5><?php echo esc_html($accordion_item['title']); ?></h5>
                                    <span class="pp-accordion-icon">+</span>
                                </div>
                                <div class="pp-accordion-content">
                                    <p><?php echo wp_kses_post(isset($accordion_item['content']) ? $accordion_item['content'] : ''); ?></p>
                                </div>
                            </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php 
                        endforeach;
                    else:
                        // Fallback: Show message if no sections exist
                    ?>
                    <div class="pp-content-block">
                        <p class="text-muted"><em>No content sections found. Please add sections in the WordPress admin under "Content Sections" meta box.</em></p>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Contact Us Section (Always at the end) -->
                    <?php $contact_section_number = str_pad(count($content_sections) + 1, 2, '0', STR_PAD_LEFT); ?>
                    <div id="contact" class="pp-content-block" data-aos="fade-up" data-aos-duration="600">
                        <div class="pp-section-number"><?php echo esc_html($contact_section_number); ?></div>
                        <h2 class="pp-section-title">Contact Us</h2>
                        <p class="pp-section-text">
                            If you have any questions about this Privacy Policy, please contact us:
                        </p>
                        <div class="pp-contact-cards">
                            <div class="pp-contact-card">
                                <div class="pp-contact-icon">📧</div>
                                <h6>Email</h6>
                                <p><a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a></p>
                            </div>
                            <div class="pp-contact-card">
                                <div class="pp-contact-icon">📞</div>
                                <h6>Phone</h6>
                                <p><?php echo esc_html($contact_phone); ?></p>
                            </div>
                            <div class="pp-contact-card">
                                <div class="pp-contact-icon">📍</div>
                                <h6>Address</h6>
                                <p><?php echo nl2br(esc_html($contact_address)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>

<!-- Dynamic TOC Navigation Script -->
<script>
jQuery(document).ready(function($) {
    'use strict';
    
    // Get all TOC links and their corresponding sections
    const $tocLinks = $('.pp-nav-link');
    const sections = [];
    
    // Build array of sections from TOC links
    $tocLinks.each(function() {
        const $link = $(this);
        const href = $link.attr('href');
        if (href && href.startsWith('#')) {
            const sectionId = href.substring(1);
            const $section = $('#' + sectionId);
            if ($section.length) {
                sections.push({
                    id: sectionId,
                    $link: $link,
                    $section: $section,
                    top: $section.offset().top,
                    bottom: $section.offset().top + $section.outerHeight()
                });
            }
        }
    });
    
    // Smooth scroll for TOC links
    $tocLinks.on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (href && href.startsWith('#')) {
            const targetId = href.substring(1);
            const $target = $('#' + targetId);
            
            if ($target.length) {
                const offset = 100; // Offset from top
                const targetPosition = $target.offset().top - offset;
                
                $('html, body').animate({
                    scrollTop: targetPosition
                }, 800, 'swing', function() {
                    // Update active link after scroll
                    updateActiveLink();
                });
            }
        }
    });
    
    // Function to update active TOC link based on scroll position
    function updateActiveLink() {
        const scrollTop = $(window).scrollTop();
        const windowHeight = $(window).height();
        const scrollBottom = scrollTop + windowHeight;
        
        let activeFound = false;
        
        // Check each section to see if it's in view
        sections.forEach(function(section, index) {
            const sectionTop = section.$section.offset().top - 150; // Offset for better UX
            const sectionBottom = sectionTop + section.$section.outerHeight();
            
            // Check if section is in viewport
            if (scrollTop >= sectionTop && scrollTop < sectionBottom) {
                // Remove active class from all links
                $tocLinks.removeClass('pp-active');
                // Add active class to current link
                section.$link.addClass('pp-active');
                activeFound = true;
            }
        });
        
        // If no section is active and we're at the top, activate first link
        if (!activeFound && scrollTop < 200) {
            $tocLinks.removeClass('pp-active');
            if (sections.length > 0) {
                sections[0].$link.addClass('pp-active');
            }
        }
        
        // If scrolled to bottom, activate last link
        if (!activeFound && $(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
            $tocLinks.removeClass('pp-active');
            if (sections.length > 0) {
                sections[sections.length - 1].$link.addClass('pp-active');
            }
        }
    }
    
    // Update section positions on resize
    function updateSectionPositions() {
        sections.forEach(function(section) {
            if (section.$section.length) {
                section.top = section.$section.offset().top;
                section.bottom = section.top + section.$section.outerHeight();
            }
        });
    }
    
    // Throttle function for performance
    function throttle(func, wait) {
        let timeout;
        return function() {
            const context = this;
            const args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                func.apply(context, args);
            }, wait);
        };
    }
    
    // Update active link on scroll (throttled for performance)
    $(window).on('scroll', throttle(function() {
        updateActiveLink();
    }, 100));
    
    // Update section positions on resize
    $(window).on('resize', throttle(function() {
        updateSectionPositions();
        updateActiveLink();
    }, 250));
    
    // Initial update
    updateSectionPositions();
    updateActiveLink();
    
    // Use Intersection Observer for more accurate active link detection
    if ('IntersectionObserver' in window) {
        const observerOptions = {
            root: null,
            rootMargin: '-20% 0px -60% 0px',
            threshold: 0
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const sectionId = entry.target.id;
                    // Find corresponding TOC link
                    $tocLinks.removeClass('pp-active');
                    $tocLinks.filter('[href="#' + sectionId + '"]').addClass('pp-active');
                }
            });
        }, observerOptions);
        
        // Observe all sections
        sections.forEach(function(section) {
            if (section.$section.length) {
                observer.observe(section.$section[0]);
            }
        });
    }
    
    console.log('Dynamic TOC navigation initialized with', sections.length, 'sections');
});
</script>

