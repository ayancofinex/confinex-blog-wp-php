<?php
/**
 * Template Name: Blog Page
 * 
 * Template for displaying all blog posts on a dedicated page
 * Individual posts link to single.php
 */

get_header();

// Get the current page data
global $post;
$page_title = $post ? $post->post_title : 'Cofinex Blog';
$page_excerpt = $post && has_excerpt($post->ID) ? get_the_excerpt($post->ID) : 'Stay up to date with the latest news and insights from Cofinex.';

// Query for all blog posts
// Get paged from query var, or from page number in URL
$paged = get_query_var('paged');
if (!$paged) {
    $paged = get_query_var('page');
}
$paged = $paged ? $paged : 1;
$blog_query = new WP_Query(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => get_option('posts_per_page', 9),
    'paged' => $paged,
    'orderby' => 'date',
    'order' => 'DESC'
));
?>

<!-- Blog section -->
<section class="blog-section py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold fs-1 letter-spacing-1 text-uppercase mb-2">
                    <?php echo esc_html($page_title); ?>
                </h2>
                <p class="small text-secondary fs-6">
                    <?php echo esc_html($page_excerpt); ?>
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-5">
                <div class="blog-search max-width d-flex align-items-center gap-2 position-relative">
                    <input
                        type="text"
                        id="blog-search-input"
                        placeholder="Search for a blog"
                        class="form-control search-blog ps-5"
                    />
                    <span class="position-absolute top-50 search-icon start-0 translate-middle-y d-flex align-items-center p-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                </div>
            </div>
        </div>

        <!-- Category Filter -->
        <div class="row my-4">
            <div class="col-12">
                <div class="blog-filter-content d-flex gap-2 flex-wrap">
                    <div class="blog-filter-item active" data-category="all">All</div>
                    <?php
                    // Get all categories
                    $categories = get_categories(array(
                        'orderby' => 'name',
                        'order'   => 'ASC',
                        'hide_empty' => false  // Show all categories, even empty ones
                    ));
                    
                    foreach ($categories as $category) :
                        if ($category->slug !== 'uncategorized') :
                    ?>
                        <div class="blog-filter-item" data-category="<?php echo esc_attr($category->slug); ?>">
                            <?php echo esc_html($category->name); ?>
                        </div>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
        </div>

        <div class="row mt-4 row-gap-3" id="blog-posts-container">
            <?php
            // Display blog posts
            if ($blog_query->have_posts()) :
                while ($blog_query->have_posts()) : $blog_query->the_post();
                    $background_image = get_template_directory_uri() . '/assets/images/VectorGridSq.svg';
                    // Get post categories as data attribute for filtering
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
                            <div
                                class="blog-card-image-overlay z-n1 position-absolute top-0 start-0 w-100 h-100"
                                style="background: url('<?php echo esc_url($background_image); ?>') no-repeat center center / cover; opacity: 0.3;"
                            ></div>
                            <div class="blog-card-content">
                                <div class="blog-card-image mb-3 position-relative rounded-4 overflow-hidden">
                                    <?php 
                                    if ( has_post_thumbnail() ) {
                                        the_post_thumbnail('blog-card', array('width' => '100%', 'height' => '100%', 'class' => 'img-fluid'));
                                    } else {
                                        // Default fallback image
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
                endwhile;
            ?>
        </div>
        
        <!-- Pagination -->
        <?php
        // Custom pagination for page template
        $total_pages = $blog_query->max_num_pages;
        // For page templates, use 'page' query var, for archives use 'paged'
        $current_page = max(1, $paged);
        
        if ($total_pages > 1) {
            // Get current page URL
            $page_url = get_permalink();
            $page_url = trailingslashit($page_url);
            
            ?>
            <div class="pagination-section">
                <div class="container">
                    <div class="d-flex justify-content-between align-items-center">
                        <!-- Previous button -->
                        <div class="pagination-prev">
                            <?php if ($current_page > 1) : 
                                $prev_url = $current_page == 2 ? $page_url : $page_url . 'page/' . ($current_page - 1) . '/';
                            ?>
                                <a href="<?php echo esc_url($prev_url); ?>">
                                    <i class="fa-solid fa-arrow-left"></i> Previous
                                </a>
                            <?php else : ?>
                                <span class="disabled">
                                    <i class="fa-solid fa-arrow-left"></i> Previous
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Page numbers -->
                        <div class="pagination-page">
                            <?php
                            // Show first page if not in first 3 pages
                            if ($current_page > 3) {
                                echo '<a href="' . esc_url($page_url) . '"><span>1</span></a>';
                                if ($current_page > 4) {
                                    echo '<span>...</span>';
                                }
                            }
                            
                            // Pages around current page
                            $start_page = max(1, $current_page - 2);
                            $end_page = min($total_pages, $current_page + 2);
                            
                            for ($i = $start_page; $i <= $end_page; $i++) {
                                if ($i == $current_page) {
                                    echo '<span class="active">' . $i . '</span>';
                                } else {
                                    $page_link = $i == 1 ? $page_url : $page_url . 'page/' . $i . '/';
                                    echo '<a href="' . esc_url($page_link) . '"><span>' . $i . '</span></a>';
                                }
                            }
                            
                            // Show last page if not in last 3 pages
                            if ($current_page < $total_pages - 2) {
                                if ($current_page < $total_pages - 3) {
                                    echo '<span>...</span>';
                                }
                                $last_url = $page_url . 'page/' . $total_pages . '/';
                                echo '<a href="' . esc_url($last_url) . '"><span>' . $total_pages . '</span></a>';
                            }
                            ?>
                        </div>
                        
                        <!-- Next button -->
                        <div class="pagination-next">
                            <?php if ($current_page < $total_pages) : 
                                $next_url = $page_url . 'page/' . ($current_page + 1) . '/';
                            ?>
                                <a href="<?php echo esc_url($next_url); ?>">
                                    Next <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            <?php else : ?>
                                <span class="disabled">
                                    Next <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        
        wp_reset_postdata();
        ?>
        
        <div class="row row-gap-3" style="display: none;">
            <?php
            else :
                // No posts found
                ?>
                <div class="col-12">
                    <div class="alert alert-info" role="alert">
                        <h4 class="alert-heading">No posts found</h4>
                        <p>There are currently no blog posts to display. Please check back later or create your first post in the WordPress admin dashboard.</p>
                    </div>
                </div>
                <?php
            endif;
            ?>
            <!-- No results message (hidden by default) -->
            <div class="col-12 d-none" id="no-results-message">
                <div class="alert alert-warning" role="alert">
                    <h4 class="alert-heading">No posts found</h4>
                    <p>No blog posts match your search or filter criteria. Try a different search term or category.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

