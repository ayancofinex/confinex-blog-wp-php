<?php get_header(); ?>

<!-- Search Results Page -->
<section class="search-results-section py-5">
    <div class="container">
        <!-- Search Header -->
        <header class="page-header mb-4">
            <h1 class="page-title fw-bold fs-1 mb-3">
                <?php
                printf(
                    __('Search Results for: %s', 'mycustomtheme'),
                    '<span class="text-primary">' . get_search_query() . '</span>'
                );
                ?>
            </h1>
            <?php
            global $wp_query;
            $total_results = $wp_query->found_posts;
            ?>
            <p class="text-secondary mb-3">
                <?php
                printf(
                    _n('Found %s result', 'Found %s results', $total_results, 'mycustomtheme'),
                    '<strong>' . $total_results . '</strong>'
                );
                ?>
            </p>
        </header>

        <!-- Search Form -->
        <div class="row mb-4">
            <div class="col-12 col-md-6">
                <form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
                    <div class="input-group">
                        <input
                            type="search"
                            class="form-control"
                            placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'mycustomtheme'); ?>"
                            value="<?php echo get_search_query(); ?>"
                            name="s"
                        />
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-magnifying-glass"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Search Results -->
        <div class="row row-gap-3">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();
                    $background_image = get_template_directory_uri() . '/assets/images/VectorGridSq.svg';
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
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
            else :
                ?>
                <div class="col-12">
                    <div class="alert alert-warning" role="alert">
                        <h4 class="alert-heading">No results found</h4>
                        <p>Sorry, but nothing matched your search terms. Please try again with different keywords.</p>
                    </div>
                </div>
                <?php
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Pagination -->
<?php
if (have_posts()) {
    mycustom_custom_pagination();
}
?>

<?php get_footer(); ?>
