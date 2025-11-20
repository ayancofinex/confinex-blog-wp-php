<?php
/**
 * Template Name: About Us
 * 
 * ACF-based dynamic template for About Us page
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
function au_safe_get_field($field_name, $default = false) {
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
$hero_badge = au_safe_get_field('au_hero_badge', 'About Us');
$hero_title = au_safe_get_field('au_hero_title', 'India\'s Future of Finance');
$hero_title_highlight = au_safe_get_field('au_hero_title_highlight', 'Finance');
$hero_description = au_safe_get_field('au_hero_description', 'We\'re revolutionizing the way people trade and invest in cryptocurrencies, providing a secure, innovative, and user-friendly platform for everyone.');
$hero_image = au_safe_get_field('au_hero_image', false);

// Get Hero Stats
$hero_stats = au_safe_get_field('au_hero_stats', array());
if (empty($hero_stats) || !is_array($hero_stats)) {
    $hero_stats = array(
        array('number' => '5000000', 'label' => 'Active Users'),
        array('number' => '150', 'label' => 'Countries Served'),
        array('number' => '99', 'label' => 'Uptime %'),
    );
}

// Get Mission & Vision
$mission = au_safe_get_field('au_mission', false);
$vision = au_safe_get_field('au_vision', false);

// Get Story Section
$story = au_safe_get_field('au_story', false);

// Get Values Section
$values = au_safe_get_field('au_values', array());
if (empty($values) || !is_array($values)) {
    $values = array();
}

// Get Team Section
$team = au_safe_get_field('au_team', array());
if (empty($team) || !is_array($team)) {
    $team = array();
}

// Get Timeline Section
$timeline = au_safe_get_field('au_timeline', array());
if (empty($timeline) || !is_array($timeline)) {
    $timeline = array();
}

// Get CTA Section
$cta = au_safe_get_field('au_cta', false);
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <span class="badge-tag"><?php echo esc_html($hero_badge); ?></span>
                <h1 class="hero-title">
                    <?php 
                    $title_parts = explode($hero_title_highlight, $hero_title);
                    if (count($title_parts) > 1) {
                        echo esc_html($title_parts[0]) . '<span class="gradient-text">' . esc_html($hero_title_highlight) . '</span>' . esc_html($title_parts[1]);
                    } else {
                        echo esc_html($hero_title);
                    }
                    ?>
                </h1>
                <p class="hero-description">
                    <?php echo esc_html($hero_description); ?>
                </p>
                <div class="hero-stats">
                    <?php foreach ($hero_stats as $stat): ?>
                        <?php if (is_array($stat) && !empty($stat['number']) && !empty($stat['label'])): ?>
                        <div class="stat-item">
                            <h3 class="stat-number" data-count="<?php echo esc_attr($stat['number']); ?>">0</h3>
                            <p class="stat-label"><?php echo esc_html($stat['label']); ?></p>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-image-placeholder">
                    <?php if ($hero_image && is_array($hero_image) && !empty($hero_image['url'])): ?>
                        <img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt'] ?: 'Hero Image'); ?>" class="img-fluid" style="width: 100%; height: auto; border-radius: 16px;" />
                    <?php else: ?>
                        <div class="image-placeholder-box">
                            <span class="placeholder-text">Hero Image</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-gradient-bg"></div>
</section>

<!-- Mission & Vision Section -->
<section class="mission-section">
    <div class="container">
        <div class="row g-4">
            <?php if ($mission && is_array($mission)): ?>
            <div class="col-md-6" data-aos="fade-up">
                <div class="mission-card">
                    <div class="icon-wrapper">
                        <?php if (!empty($mission['icon']) && is_array($mission['icon']) && !empty($mission['icon']['url'])): ?>
                            <img src="<?php echo esc_url($mission['icon']['url']); ?>" alt="<?php echo esc_attr($mission['icon']['alt'] ?: 'Mission Icon'); ?>" style="width: 48px; height: 48px;" />
                        <?php else: ?>
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo esc_html($mission['title'] ?: 'Our Mission'); ?></h3>
                    <p><?php echo wp_kses_post($mission['content'] ?: ''); ?></p>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($vision && is_array($vision)): ?>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="mission-card">
                    <div class="icon-wrapper">
                        <?php if (!empty($vision['icon']) && is_array($vision['icon']) && !empty($vision['icon']['url'])): ?>
                            <img src="<?php echo esc_url($vision['icon']['url']); ?>" alt="<?php echo esc_attr($vision['icon']['alt'] ?: 'Vision Icon'); ?>" style="width: 48px; height: 48px;" />
                        <?php else: ?>
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo esc_html($vision['title'] ?: 'Our Vision'); ?></h3>
                    <p><?php echo wp_kses_post($vision['content'] ?: ''); ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Story Section -->
<?php if ($story && is_array($story)): ?>
<section class="story-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="story-image-placeholder">
                    <?php if (!empty($story['image']) && is_array($story['image']) && !empty($story['image']['url'])): ?>
                        <img src="<?php echo esc_url($story['image']['url']); ?>" alt="<?php echo esc_attr($story['image']['alt'] ?: 'Story Image'); ?>" class="img-fluid" style="width: 100%; height: auto; border-radius: 16px;" />
                    <?php else: ?>
                        <div class="image-placeholder-box">
                            <span class="placeholder-text">Story Image</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="section-badge"><?php echo esc_html($story['badge'] ?: 'Our Story'); ?></span>
                <h2 class="section-title">
                    <?php 
                    $story_title = $story['title'] ?: 'Building the Future, One Trade at a Time';
                    $story_highlight = $story['title_highlight'] ?: 'One Trade at a Time';
                    $title_parts = explode($story_highlight, $story_title);
                    if (count($title_parts) > 1) {
                        echo esc_html($title_parts[0]) . '<span class="gradient-text">' . esc_html($story_highlight) . '</span>' . esc_html($title_parts[1]);
                    } else {
                        echo esc_html($story_title);
                    }
                    ?>
                </h2>
                <div class="section-description">
                    <?php echo wp_kses_post($story['content'] ?: ''); ?>
                </div>
                <?php if (!empty($story['highlights']) && is_array($story['highlights'])): ?>
                <div class="story-highlights">
                    <?php foreach ($story['highlights'] as $highlight): ?>
                        <?php if (is_array($highlight) && !empty($highlight['title'])): ?>
                        <div class="highlight-item">
                            <div class="highlight-icon"><?php echo esc_html($highlight['icon'] ?: '✓'); ?></div>
                            <div>
                                <h4><?php echo esc_html($highlight['title']); ?></h4>
                                <p><?php echo esc_html($highlight['description'] ?: ''); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Values Section -->
<?php if (!empty($values) && is_array($values)): ?>
<section class="values-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge"><?php echo esc_html(au_safe_get_field('au_values_badge', 'Core Values')); ?></span>
            <h2 class="section-title">
                <?php 
                $values_title = au_safe_get_field('au_values_title', 'What We Stand For');
                $values_highlight = au_safe_get_field('au_values_title_highlight', 'Stand For');
                $title_parts = explode($values_highlight, $values_title);
                if (count($title_parts) > 1) {
                    echo esc_html($title_parts[0]) . '<span class="gradient-text">' . esc_html($values_highlight) . '</span>' . esc_html($title_parts[1]);
                } else {
                    echo esc_html($values_title);
                }
                ?>
            </h2>
            <p class="section-subtitle">
                <?php echo esc_html(au_safe_get_field('au_values_subtitle', 'The principles that guide everything we do')); ?>
            </p>
        </div>
        <div class="row g-4">
            <?php 
            $delay = 0;
            foreach ($values as $value): 
                if (!is_array($value) || empty($value['title'])) continue;
            ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
                <div class="value-card">
                    <div class="value-icon">
                        <?php if (!empty($value['icon']) && is_array($value['icon']) && !empty($value['icon']['url'])): ?>
                            <img src="<?php echo esc_url($value['icon']['url']); ?>" alt="<?php echo esc_attr($value['icon']['alt'] ?: $value['title'] . ' Icon'); ?>" style="width: 40px; height: 40px;" />
                        <?php else: ?>
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" stroke-width="2" />
                                <path d="M7 11V7a5 5 0 0110 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo esc_html($value['title']); ?></h3>
                    <p><?php echo wp_kses_post($value['description'] ?: ''); ?></p>
                </div>
            </div>
            <?php 
                $delay += 100;
                if ($delay > 200) $delay = 0;
            endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Team Section -->
<?php if (!empty($team) && is_array($team)): ?>
<section class="team-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge"><?php echo esc_html(au_safe_get_field('au_team_badge', 'Our Team')); ?></span>
            <h2 class="section-title">
                <?php 
                $team_title = au_safe_get_field('au_team_title', 'Meet the Visionaries');
                $team_highlight = au_safe_get_field('au_team_title_highlight', 'Visionaries');
                $title_parts = explode($team_highlight, $team_title);
                if (count($title_parts) > 1) {
                    echo esc_html($title_parts[0]) . '<span class="gradient-text">' . esc_html($team_highlight) . '</span>' . esc_html($title_parts[1]);
                } else {
                    echo esc_html($team_title);
                }
                ?>
            </h2>
            <p class="section-subtitle">
                <?php echo esc_html(au_safe_get_field('au_team_subtitle', 'Experienced professionals dedicated to your success')); ?>
            </p>
        </div>
        <div class="row g-4">
            <?php 
            $delay = 0;
            foreach ($team as $member): 
                if (!is_array($member) || empty($member['name'])) continue;
            ?>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
                <div class="team-card">
                    <div class="team-image-placeholder">
                        <?php if (!empty($member['photo']) && is_array($member['photo']) && !empty($member['photo']['url'])): ?>
                            <img src="<?php echo esc_url($member['photo']['url']); ?>" alt="<?php echo esc_attr($member['photo']['alt'] ?: $member['name']); ?>" class="img-fluid" style="width: 100%; height: auto; border-radius: 12px;" />
                        <?php else: ?>
                            <div class="image-placeholder-box">
                                <span class="placeholder-text">Photo</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="team-info">
                        <h4><?php echo esc_html($member['name']); ?></h4>
                        <p class="team-role"><?php echo esc_html($member['role'] ?: ''); ?></p>
                        <?php if (!empty($member['social_links']) && is_array($member['social_links'])): ?>
                        <div class="team-social">
                            <?php foreach ($member['social_links'] as $social): ?>
                                <?php if (is_array($social) && !empty($social['url']) && !empty($social['platform'])): ?>
                                <a href="<?php echo esc_url($social['url']); ?>" class="social-link" target="_blank" rel="noopener">
                                    <?php echo esc_html($social['platform']); ?>
                                </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php 
                $delay += 100;
                if ($delay > 300) $delay = 0;
            endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Timeline Section -->
<?php if (!empty($timeline) && is_array($timeline)): ?>
<section class="timeline-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge"><?php echo esc_html(au_safe_get_field('au_timeline_badge', 'Our Journey')); ?></span>
            <h2 class="section-title">
                <?php 
                $timeline_title = au_safe_get_field('au_timeline_title', 'Milestones & Achievements');
                $timeline_highlight = au_safe_get_field('au_timeline_title_highlight', 'Achievements');
                $title_parts = explode($timeline_highlight, $timeline_title);
                if (count($title_parts) > 1) {
                    echo esc_html($title_parts[0]) . '<span class="gradient-text">' . esc_html($timeline_highlight) . '</span>' . esc_html($title_parts[1]);
                } else {
                    echo esc_html($timeline_title);
                }
                ?>
            </h2>
        </div>
        <div class="timeline">
            <?php 
            $alternate = 'right';
            foreach ($timeline as $item): 
                if (!is_array($item) || empty($item['year']) || empty($item['title'])) continue;
                $alternate = ($alternate === 'right') ? 'left' : 'right';
            ?>
            <div class="timeline-item" data-aos="fade-<?php echo esc_attr($alternate); ?>">
                <div class="timeline-content">
                    <div class="timeline-year"><?php echo esc_html($item['year']); ?></div>
                    <h3><?php echo esc_html($item['title']); ?></h3>
                    <p><?php echo wp_kses_post($item['description'] ?: ''); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<?php if ($cta && is_array($cta)): ?>
<section class="cta-section">
    <div class="container">
        <div class="cta-card" data-aos="zoom-in">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h2 class="cta-title"><?php echo esc_html($cta['title'] ?: 'Start Your Crypto Journey Today!'); ?></h2>
                    <p class="cta-description">
                        <?php echo esc_html($cta['description'] ?: 'Join millions of users who trust us for secure and seamless crypto trading.'); ?>
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?php echo esc_url($cta['button_url'] ?: '#'); ?>" class="btn-cta">
                        <?php echo esc_html($cta['button_text'] ?: 'Get Started Now'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
get_footer();
?>

<!-- Stats Counter Animation Script -->
<script>
jQuery(document).ready(function($) {
    // Animate numbers on scroll
    function animateCounter($element) {
        const target = parseInt($element.data('count'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(function() {
            current += increment;
            if (current >= target) {
                $element.text(target.toLocaleString());
                clearInterval(timer);
            } else {
                $element.text(Math.floor(current).toLocaleString());
            }
        }, 16);
    }
    
    // Use Intersection Observer for counter animation
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    entry.target.classList.add('counted');
                    animateCounter($(entry.target));
                }
            });
        }, { threshold: 0.5 });
        
        $('.stat-number').each(function() {
            observer.observe(this);
        });
    }
});
</script>

