<?php
/**
 * Template Name: Job Detail
 * 
 * Template for displaying individual job detail pages
 * These pages are automatically created when jobs are added to the Careers page
 */

get_header();

// Get current post
global $post;
$post_id = $post->ID;

// Get job metadata
$job_category = get_post_meta($post_id, '_job_category', true);
$job_location = get_post_meta($post_id, '_job_location', true);
$job_type = get_post_meta($post_id, '_job_type', true);
$job_tags = get_post_meta($post_id, '_job_tags', true);
$job_apply_url = get_post_meta($post_id, '_job_apply_url', true);
$job_short_description = get_post_meta($post_id, '_job_short_description', true);

// Get parent careers page
$parent_id = wp_get_post_parent_id($post_id);
$careers_page_url = $parent_id ? get_permalink($parent_id) : '#';

// Ensure tags is an array
if (!is_array($job_tags)) {
    $job_tags = array();
}
?>

<!-- Job Detail Section -->
<section class="job-detail-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Breadcrumb -->
                <nav class="job-breadcrumb" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                        </li>
                        <?php if ($parent_id): ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo esc_url($careers_page_url); ?>">Careers</a>
                        </li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php echo esc_html(get_the_title()); ?>
                        </li>
                    </ol>
                </nav>

                <!-- Job Header -->
                <div class="job-detail-header" data-aos="fade-up">
                    <h1 class="job-detail-title"><?php echo esc_html(get_the_title()); ?></h1>
                    
                    <?php if (!empty($job_short_description)): ?>
                    <p class="job-detail-subtitle"><?php echo esc_html($job_short_description); ?></p>
                    <?php endif; ?>
                    
                    <div class="job-detail-meta">
                        <?php if (!empty($job_category)): ?>
                        <span class="job-meta-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                            </svg>
                            <?php echo esc_html(ucfirst($job_category)); ?>
                        </span>
                        <?php endif; ?>
                        
                        <?php if (!empty($job_location)): ?>
                        <span class="job-meta-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>
                            </svg>
                            <?php echo esc_html($job_location); ?>
                        </span>
                        <?php endif; ?>
                        
                        <?php if (!empty($job_type)): ?>
                        <span class="job-meta-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 1-.5.5h-6a.5.5 0 0 0 0 1h6A1.5 1.5 0 0 0 8.5 9V3.5z"/>
                                <path d="M6.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708l3-3a.5.5 0 0 1 .708 0m6.292 0a.5.5 0 0 0 0 .708l3 3a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0"/>
                            </svg>
                            <?php echo esc_html($job_type); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Job Content -->
                <div class="job-detail-content" data-aos="fade-up" data-aos-delay="100">
                    <?php
                    // Display the full job description
                    $content = get_the_content();
                    if (!empty($content)) {
                        echo '<div class="job-description">';
                        echo apply_filters('the_content', $content);
                        echo '</div>';
                    } else {
                        echo '<p class="job-no-content">No detailed description available for this position.</p>';
                    }
                    ?>
                </div>

                <!-- Job Tags -->
                <?php if (!empty($job_tags) && is_array($job_tags)): ?>
                <div class="job-detail-tags" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="job-tags-title">Required Skills</h3>
                    <div class="job-tags-list">
                        <?php foreach ($job_tags as $tag): ?>
                            <?php if (!empty($tag)): ?>
                            <span class="job-tag"><?php echo esc_html($tag); ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Apply Section -->
                <div class="job-detail-apply" data-aos="fade-up" data-aos-delay="300">
                    <div class="job-apply-card">
                        <h3 class="job-apply-title">Ready to Apply?</h3>
                        <p class="job-apply-description">
                            If you're interested in this position, click the button below to apply or get in touch with us.
                        </p>
                        <div class="job-apply-actions">
                            <?php if (!empty($job_apply_url)): ?>
                            <a href="<?php echo esc_url($job_apply_url); ?>" class="job-apply-btn" target="_blank" rel="noopener noreferrer">
                                Apply Now
                            </a>
                            <?php else: ?>
                            <a href="<?php echo esc_url($careers_page_url); ?>" class="job-apply-btn">
                                Contact Us
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo esc_url($careers_page_url); ?>" class="job-back-btn">
                                ← Back to Careers
                            </a>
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

