<?php
/**
 * Template Name: Careers
 * 
 * ACF-based dynamic template for Careers page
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
 */
function career_safe_get_field($field_name, $default = false) {
    global $post;
    
    if (!$post || !isset($post->ID)) {
        return $default;
    }
    
    // First, try ACF get_field() directly
    if (function_exists('get_field')) {
        ob_start();
        $value = false;
        try {
            $value = @get_field($field_name, $post->ID);
        } catch (Throwable $e) {
            $value = false;
        } catch (Exception $e) {
            $value = false;
        }
        ob_end_clean();
        
        if ($value !== false && $value !== null && $value !== '') {
            if (is_array($value) || (is_string($value) && strlen($value) > 0) || is_numeric($value)) {
                return $value;
            }
        }
    }
    
    // Fallback: Try post meta directly
    $meta_keys = array($field_name, '_' . $field_name);
    foreach ($meta_keys as $meta_key) {
        $meta_value = get_post_meta($post->ID, $meta_key, true);
        if ($meta_value !== false && $meta_value !== '' && $meta_value !== null) {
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

// Get Hero Section
$hero_title = career_safe_get_field('career_hero_title', 'Build Your Career With Us');
$hero_subtitle = career_safe_get_field('career_hero_subtitle', 'Join a team of passionate innovators shaping the future. We\'re looking for talented individuals who want to make a real impact.');
$hero_cta_text = career_safe_get_field('career_hero_cta_text', 'View Open Positions');
$hero_cta_link = career_safe_get_field('career_hero_cta_link', '#positions');

// Get Values Section
$values_title = career_safe_get_field('career_values_title', 'Our Core Values');
$values_subtitle = career_safe_get_field('career_values_subtitle', 'The principles that guide everything we do');
$values = career_safe_get_field('career_values', array());
if (empty($values) || !is_array($values)) {
    $values = array(
        array('title' => 'Innovation First', 'description' => 'We encourage creative thinking and embrace new ideas. Our team is empowered to experiment, take calculated risks, and push boundaries.'),
        array('title' => 'Collaboration', 'description' => 'We believe the best solutions come from diverse perspectives working together. Teamwork and open communication are at our core.'),
        array('title' => 'Growth Mindset', 'description' => 'Continuous learning and development are fundamental. We invest in our people and provide opportunities to expand skills and advance careers.'),
        array('title' => 'Transparency', 'description' => 'We operate with honesty and openness. Clear communication and accountability build trust across our organization.'),
        array('title' => 'Customer Focus', 'description' => 'Our customers drive everything we do. We\'re committed to delivering exceptional value and exceeding expectations at every touchpoint.'),
        array('title' => 'Work-Life Balance', 'description' => 'We value your well-being. Flexible schedules and supportive policies help you thrive both professionally and personally.')
    );
}

// Get Perks Section
$perks_title = career_safe_get_field('career_perks_title', 'Perks & Benefits');
$perks_subtitle = career_safe_get_field('career_perks_subtitle', 'We take care of our team members with comprehensive benefits designed to support your success.');
$perks_image = career_safe_get_field('career_perks_image', false);
$perks_items = career_safe_get_field('career_perks_items', array());
if (empty($perks_items) || !is_array($perks_items)) {
    $perks_items = array(
        array('title' => 'Competitive Compensation', 'description' => 'Industry-leading salaries with performance-based bonuses and equity options.'),
        array('title' => 'Health & Wellness', 'description' => 'Comprehensive medical, dental, and vision coverage for you and your family.'),
        array('title' => 'Flexible Work', 'description' => 'Remote-friendly culture with flexible hours and unlimited PTO policy.'),
        array('title' => 'Learning Budget', 'description' => 'Annual stipend for courses, conferences, and professional development.')
    );
}

// Get Positions Section
$positions_title = career_safe_get_field('career_positions_title', 'Open Positions');
$positions_subtitle = career_safe_get_field('career_positions_subtitle', 'Find your perfect role and join our growing team');

// Get Filter Categories - try ACF first, then custom meta boxes
$filter_categories = career_safe_get_field('career_filter_categories', array());
if (empty($filter_categories) || !is_array($filter_categories)) {
    // Try custom meta box
    $filter_categories = get_post_meta($post_id, '_career_filter_categories', true);
    if (!is_array($filter_categories) || empty($filter_categories)) {
        $filter_categories = array(
            array('label' => 'All Positions', 'value' => 'all', 'active' => true),
            array('label' => 'Engineering', 'value' => 'engineering', 'active' => false),
            array('label' => 'Design', 'value' => 'design', 'active' => false),
            array('label' => 'Product', 'value' => 'product', 'active' => false),
            array('label' => 'Marketing', 'value' => 'marketing', 'active' => false),
            array('label' => 'Sales', 'value' => 'sales', 'active' => false)
        );
    }
}

// Get Job Positions - try ACF first, then custom meta boxes
$job_positions = career_safe_get_field('career_job_positions', array());
if (empty($job_positions) || !is_array($job_positions)) {
    // Try custom meta box
    $job_positions = get_post_meta($post_id, '_career_job_positions', true);
    if (!is_array($job_positions) || empty($job_positions)) {
        $job_positions = array(
            array(
                'title' => 'Senior Full Stack Engineer',
                'category' => 'engineering',
                'location' => 'Remote / San Francisco',
                'type' => 'Full-time',
                'description' => 'We\'re looking for an experienced full stack engineer to join our core product team. You\'ll work on building scalable features that directly impact millions of users worldwide.',
                'tags' => array('React', 'Node.js', 'TypeScript', 'PostgreSQL'),
                'apply_url' => '#'
            ),
            array(
                'title' => 'Product Designer',
                'category' => 'design',
                'location' => 'Remote / New York',
                'type' => 'Full-time',
                'description' => 'Join our design team to create beautiful, intuitive experiences. You\'ll own the design process from research to final implementation, working closely with product and engineering.',
                'tags' => array('Figma', 'UI/UX', 'Design Systems', 'Prototyping'),
                'apply_url' => '#'
            )
        );
    }
}

// Get Team Section
$team_title = career_safe_get_field('career_team_title', 'Meet Our Team');
$team_subtitle = career_safe_get_field('career_team_subtitle', 'The talented people behind our success');
$team_members = career_safe_get_field('career_team_members', array());
if (empty($team_members) || !is_array($team_members)) {
    $team_members = array(
        array('name' => 'Alex Chen', 'role' => 'Chief Technology Officer', 'photo' => false),
        array('name' => 'Sarah Johnson', 'role' => 'Head of Design', 'photo' => false),
        array('name' => 'Michael Rodriguez', 'role' => 'VP of Engineering', 'photo' => false),
        array('name' => 'Emily Watson', 'role' => 'Head of Product', 'photo' => false),
        array('name' => 'David Kim', 'role' => 'Senior Engineer', 'photo' => false),
        array('name' => 'Lisa Martinez', 'role' => 'Product Designer', 'photo' => false),
        array('name' => 'James Taylor', 'role' => 'DevOps Lead', 'photo' => false),
        array('name' => 'Rachel Lee', 'role' => 'Marketing Director', 'photo' => false)
    );
}

// Get CTA Section
$cta_title = career_safe_get_field('career_cta_title', 'Ready to Make an Impact?');
$cta_description = career_safe_get_field('career_cta_description', 'Don\'t see a role that fits? We\'re always looking for exceptional talent. Send us your resume and tell us how you\'d like to contribute.');
$cta_button_text = career_safe_get_field('career_cta_button_text', 'Get In Touch');
$cta_button_url = career_safe_get_field('career_cta_button_url', '#');
?>

<!-- Hero Section -->
<section class="career-hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto text-center">
                <h1 class="career-hero-title" data-aos="fade-up">
                    <?php echo esc_html($hero_title); ?>
                </h1>
                <p class="career-hero-subtitle" data-aos="fade-up" data-aos-delay="100">
                    <?php echo esc_html($hero_subtitle); ?>
                </p>
                <a href="<?php echo esc_url($hero_cta_link); ?>" class="career-hero-cta" data-aos="fade-up" data-aos-delay="200">
                    <?php echo esc_html($hero_cta_text); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="career-values-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="career-section-title" data-aos="fade-up">
                    <?php echo esc_html($values_title); ?>
                </h2>
                <p class="career-section-subtitle" data-aos="fade-up" data-aos-delay="100">
                    <?php echo esc_html($values_subtitle); ?>
                </p>
            </div>
        </div>
        <div class="row g-4">
            <?php 
            $delay = 100;
            foreach ($values as $index => $value): 
                if (!is_array($value) || empty($value['title'])) continue;
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
                <div class="career-value-card">
                    <div class="career-value-icon"></div>
                    <h3 class="career-value-title"><?php echo esc_html($value['title']); ?></h3>
                    <p class="career-value-description">
                        <?php echo esc_html($value['description']); ?>
                    </p>
                </div>
            </div>
            <?php 
                $delay += 100;
                if ($delay > 300) $delay = 100;
            endforeach; ?>
        </div>
    </div>
</section>

<!-- Perks & Benefits Section -->
<section class="career-perks-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="career-section-title text-start"><?php echo esc_html($perks_title); ?></h2>
                <p class="career-section-subtitle text-start" style="margin-left: 0">
                    <?php echo esc_html($perks_subtitle); ?>
                </p>
                <?php foreach ($perks_items as $perk): ?>
                    <?php if (is_array($perk) && !empty($perk['title'])): ?>
                    <div class="career-perk-item">
                        <div class="career-perk-icon-wrapper"></div>
                        <div class="career-perk-content">
                            <h3><?php echo esc_html($perk['title']); ?></h3>
                            <p><?php echo esc_html($perk['description']); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="career-perks-image-placeholder">
                    <?php if ($perks_image && is_array($perks_image) && !empty($perks_image['url'])): ?>
                        <img src="<?php echo esc_url($perks_image['url']); ?>" alt="<?php echo esc_attr($perks_image['alt'] ?: 'Perks & Benefits'); ?>" class="img-fluid" style="width: 100%; height: auto; border-radius: 16px;" />
                    <?php else: ?>
                        [Perks Image]
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Open Positions Section -->
<section class="career-positions-section" id="positions">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="career-section-title" data-aos="fade-up">
                    <?php echo esc_html($positions_title); ?>
                </h2>
                <p class="career-section-subtitle" data-aos="fade-up" data-aos-delay="100">
                    <?php echo esc_html($positions_subtitle); ?>
                </p>
            </div>
        </div>
        <div class="career-filter-tabs" data-aos="fade-up" data-aos-delay="200">
            <?php foreach ($filter_categories as $filter): ?>
                <?php if (is_array($filter) && !empty($filter['label'])): ?>
                <button class="career-filter-btn <?php echo (!empty($filter['active'])) ? 'active' : ''; ?>" data-filter="<?php echo esc_attr($filter['value']); ?>">
                    <?php echo esc_html($filter['label']); ?>
                </button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <div class="row">
            <div class="col-12">
                <?php 
                $delay = 0;
                foreach ($job_positions as $job): 
                    if (!is_array($job) || empty($job['title'])) continue;
                ?>
                <div class="career-job-card" data-category="<?php echo esc_attr($job['category']); ?>" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
                    <div class="career-job-header">
                        <div>
                            <h3 class="career-job-title"><?php echo esc_html($job['title']); ?></h3>
                            <div class="career-job-meta">
                                <span class="career-job-meta-item">
                                    <span class="career-job-meta-icon"></span>
                                    <?php echo esc_html(ucfirst($job['category'])); ?>
                                </span>
                                <span class="career-job-meta-item">
                                    <span class="career-job-meta-icon"></span>
                                    <?php echo esc_html($job['location']); ?>
                                </span>
                                <span class="career-job-meta-item">
                                    <span class="career-job-meta-icon"></span>
                                    <?php echo esc_html($job['type']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <p class="career-job-description">
                        <?php echo esc_html($job['description']); ?>
                    </p>
                    <?php if (!empty($job['tags']) && is_array($job['tags'])): ?>
                    <div class="career-job-tags">
                        <?php foreach ($job['tags'] as $tag_item): ?>
                            <?php 
                            // Handle both ACF repeater format (array with 'tag' key) and simple array format
                            $tag_text = is_array($tag_item) && isset($tag_item['tag']) ? $tag_item['tag'] : (is_string($tag_item) ? $tag_item : '');
                            if (!empty($tag_text)):
                            ?>
                            <span class="career-job-tag"><?php echo esc_html($tag_text); ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <div class="career-job-actions">
                        <?php 
                        // Link to detail page if it exists, otherwise use apply URL
                        $job_link = '#';
                        if (!empty($job['detail_page_id'])) {
                            $job_link = get_permalink($job['detail_page_id']);
                        } elseif (!empty($job['apply_url'])) {
                            $job_link = $job['apply_url'];
                        }
                        ?>
                        <a href="<?php echo esc_url($job_link); ?>" class="career-job-apply-btn">
                            <?php echo !empty($job['detail_page_id']) ? 'View Details' : 'Apply Now'; ?>
                        </a>
                    </div>
                </div>
                <?php 
                    $delay += 100;
                    if ($delay > 300) $delay = 0;
                endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="career-team-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="career-section-title" data-aos="fade-up">
                    <?php echo esc_html($team_title); ?>
                </h2>
                <p class="career-section-subtitle" data-aos="fade-up" data-aos-delay="100">
                    <?php echo esc_html($team_subtitle); ?>
                </p>
            </div>
        </div>
        <div class="career-team-grid">
            <?php 
            $delay = 100;
            foreach ($team_members as $member): 
                if (!is_array($member) || empty($member['name'])) continue;
            ?>
            <div class="career-team-member" data-aos="zoom-in" data-aos-delay="<?php echo esc_attr($delay); ?>">
                <div class="career-team-photo">
                    <?php if (!empty($member['photo']) && is_array($member['photo']) && !empty($member['photo']['url'])): ?>
                        <img src="<?php echo esc_url($member['photo']['url']); ?>" alt="<?php echo esc_attr($member['photo']['alt'] ?: $member['name']); ?>" class="img-fluid" style="width: 100%; height: auto; border-radius: 12px;" />
                    <?php else: ?>
                        [Photo]
                    <?php endif; ?>
                </div>
                <h4 class="career-team-name"><?php echo esc_html($member['name']); ?></h4>
                <p class="career-team-role"><?php echo esc_html($member['role'] ?: ''); ?></p>
            </div>
            <?php 
                $delay += 50;
                if ($delay > 250) $delay = 100;
            endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="career-cta-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <h2 class="career-cta-title"><?php echo esc_html($cta_title); ?></h2>
                <p class="career-cta-description">
                    <?php echo esc_html($cta_description); ?>
                </p>
                <a href="<?php echo esc_url($cta_button_url); ?>" class="career-cta-btn"><?php echo esc_html($cta_button_text); ?></a>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>

