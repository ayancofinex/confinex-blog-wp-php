<?php get_header(); ?>

<!-- Blog section -->
<section class="blog-section py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold fs-1 letter-spacing-1 text-uppercase mb-2">
                    Cofinex Blog
                </h2>
                <p class="small text-secondary fs-6">
                    Stay up to date with the latest news and insights from Cofinex.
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
            // WordPress Loop - Display all blog posts
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();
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
        mycustom_custom_pagination();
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