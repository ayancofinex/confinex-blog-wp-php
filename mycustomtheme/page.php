<?php get_header(); ?>

<!-- Single Page Template -->
<section class="page-section py-5">
    <div class="container">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                ?>
                <article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <!-- Page Header -->
                    <div class="entry-header mb-4">
                        <h1 class="entry-title fw-bold fs-1 mb-3"><?php the_title(); ?></h1>
                    </div>

                    <!-- Featured Image -->
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="entry-thumbnail mb-4 rounded-4 overflow-hidden">
                            <?php the_post_thumbnail('large', array('class' => 'img-fluid w-100')); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Page Content -->
                    <div class="entry-content mb-4">
                        <?php
                        the_content();

                        wp_link_pages(array(
                            'before' => '<div class="page-links">' . __('Pages:', 'mycustomtheme'),
                            'after'  => '</div>',
                        ));
                        ?>
                    </div>

                    <!-- Comments (if enabled for pages) -->
                    <?php
                    if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;
                    ?>
                </article>
                <?php
            endwhile;
        else :
            ?>
            <div class="alert alert-warning" role="alert">
                <h4 class="alert-heading">Page not found</h4>
                <p>Sorry, the page you are looking for does not exist.</p>
            </div>
            <?php
        endif;
        ?>
    </div>
</section>

<?php get_footer(); ?>

