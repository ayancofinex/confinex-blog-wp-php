<?php
/**
 * Template Name: User Agreement
 * 
 * Simple template for User Agreement page with PDF download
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

// Get PDF file
$pdf_file_id = get_post_meta($post_id, '_ua_pdf_file_id', true);
$pdf_url = '';
$pdf_filename = '';

if ($pdf_file_id) {
    $pdf_url = wp_get_attachment_url($pdf_file_id);
    $attachment = get_post($pdf_file_id);
    if ($attachment) {
        $pdf_filename = basename(get_attached_file($pdf_file_id));
    }
}

// Get page title override (optional)
$page_title = get_post_meta($post_id, '_ua_page_title', true);
if (empty($page_title)) {
    $page_title = get_the_title();
}

// Get intro text (optional)
$intro_text = get_post_meta($post_id, '_ua_intro_text', true);
?>

<!-- User Agreement Section -->
<section class="ua-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <!-- Page Heading -->
                <div class="ua-header" data-aos="fade-up" data-aos-duration="600">
                    <h1 class="ua-title"><?php echo esc_html($page_title); ?></h1>
                    <?php if (!empty($intro_text)): ?>
                        <p class="ua-intro"><?php echo wp_kses_post(nl2br($intro_text)); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Content Area -->
                <div class="ua-content" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <?php 
                    // Get page content if any
                    $page_content = get_post_field('post_content', $post_id);
                    if (!empty($page_content)) {
                        echo '<div class="ua-text">';
                        echo wp_kses_post(apply_filters('the_content', $page_content));
                        echo '</div>';
                    } else {
                        ?>
                        <div class="ua-text">
                            <p class="ua-placeholder"><?php echo esc_html__('User agreement content will appear here. You can add content in the WordPress editor or upload a PDF file below.', 'mycustomtheme'); ?></p>
                        </div>
                        <?php
                    }
                    ?>
                </div>

                <!-- Download Button -->
                <?php if (!empty($pdf_url)): ?>
                <div class="ua-download-wrapper" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                    <a href="<?php echo esc_url($pdf_url); ?>" 
                       class="ua-download-btn" 
                       download="<?php echo esc_attr($pdf_filename); ?>"
                       target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                            <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                        </svg>
                        <span><?php echo esc_html__('Download User Agreement PDF', 'mycustomtheme'); ?></span>
                    </a>
                    <?php if (!empty($pdf_filename)): ?>
                        <p class="ua-filename"><?php echo esc_html($pdf_filename); ?></p>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <div class="ua-download-wrapper" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                    <p class="ua-no-pdf"><?php echo esc_html__('Please upload a PDF file in the WordPress admin panel to enable the download button.', 'mycustomtheme'); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>

