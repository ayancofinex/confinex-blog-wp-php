<?php
/**
 * Template Name: Cofinex Template
 * 
 * A simple template with header, footer, and editable content area
 * Use this template for general pages where you want to add content via WordPress editor
 */

get_header();

// Get current post
global $post;
$post_id = $post->ID;
?>

<!-- Main Content Section -->
<section class="cofinex-template-content py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        ?>
                        <!-- Page Title -->
                        <div class="page-header mb-4">
                            <h1 class="page-title"><?php the_title(); ?></h1>
                        </div>

                        <!-- Featured Image (if set) -->
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="page-featured-image mb-4">
                                <?php the_post_thumbnail('large', array('class' => 'img-fluid w-100 rounded')); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Page Content (Editable from WordPress Editor) -->
                        <div class="page-content">
                            <?php
                            the_content();

                            // Page links for paginated content
                            wp_link_pages(array(
                                'before' => '<div class="page-links mt-4">' . __('Pages:', 'mycustomtheme'),
                                'after'  => '</div>',
                            ));
                            ?>
                        </div>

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
        </div>
    </div>
</section>

<?php
get_footer();
?>

