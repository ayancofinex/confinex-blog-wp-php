<?php get_header(); ?>

<!-- Archive Page (Categories, Tags, Dates) -->
<section class="archive-section py-5">
    <div class="container">
        <!-- Archive Header -->
        <header class="page-header mb-4">
            <h1 class="page-title fw-bold fs-1 mb-3">
                <?php
                if ( is_category() ) {
                    single_cat_title();
                } elseif ( is_tag() ) {
                    single_tag_title();
                } elseif ( is_author() ) {
                    the_author();
                } elseif ( is_date() ) {
                    echo get_the_date('F Y');
                } else {
                    echo 'Archives';
                }
                ?>
            </h1>
            <?php
            $archive_description = get_the_archive_description();
            if ( $archive_description ) :
                ?>
                <div class="archive-description text-secondary">
                    <?php echo $archive_description; ?>
                </div>
            <?php endif; ?>
        </header>

        <!-- Blog Posts -->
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
                    <div class="alert alert-info" role="alert">
                        <h4 class="alert-heading">No posts found</h4>
                        <p>There are currently no posts in this archive.</p>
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
