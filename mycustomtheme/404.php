<?php get_header(); ?>

<!-- 404 Error Page -->
<section class="error-404-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 text-center">
                <!-- Error Icon -->
                <div class="error-icon mb-4">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 120px; color: var(--color-blue);"></i>
                </div>

                <!-- Error Message -->
                <h1 class="error-title display-1 fw-bold mb-3">404</h1>
                <h2 class="error-subtitle fs-2 fw-bold mb-4">Page Not Found</h2>
                <p class="error-description fs-5 mb-4">
                    Oops! The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
                </p>

                <!-- Search Form -->
                <div class="error-search mb-4">
                    <p class="mb-3">Try searching for what you need:</p>
                    <form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
                        <div class="input-group mx-auto" style="max-width: 500px;">
                            <input
                                type="search"
                                class="form-control"
                                placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'mycustomtheme'); ?>"
                                name="s"
                            />
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-magnifying-glass"></i> Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Navigation Links -->
                <div class="error-links d-flex gap-3 justify-content-center">
                    <a href="<?php echo home_url('/'); ?>" class="btn btn-primary">
                        <i class="fa-solid fa-home me-2"></i>Go to Homepage
                    </a>
                    <button onclick="history.back()" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-2"></i>Go Back
                    </button>
                </div>

                <!-- Recent Posts -->
                <?php
                $recent_posts = wp_get_recent_posts(array(
                    'numberposts' => 3,
                    'post_status' => 'publish'
                ));

                if ( $recent_posts ) :
                    ?>
                    <div class="recent-posts mt-5">
                        <h3 class="fs-4 fw-bold mb-4">Or check out our recent posts:</h3>
                        <div class="row row-gap-3">
                            <?php
                            foreach ( $recent_posts as $recent ) :
                                ?>
                                <div class="col-12 col-md-4">
                                    <div class="card h-100">
                                        <?php
                                        $thumbnail = get_the_post_thumbnail($recent['ID'], 'blog-card', array('class' => 'card-img-top'));
                                        if ( $thumbnail ) {
                                            echo $thumbnail;
                                        }
                                        ?>
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <a href="<?php echo get_permalink($recent['ID']); ?>">
                                                    <?php echo esc_html($recent['post_title']); ?>
                                                </a>
                                            </h5>
                                            <p class="card-text small text-secondary">
                                                <?php echo get_the_date('', $recent['ID']); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            endforeach;
                            wp_reset_query();
                            ?>
                        </div>
                    </div>
                    <?php
                endif;
                ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

