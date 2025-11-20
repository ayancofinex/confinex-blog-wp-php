<?php get_header(); ?>

<!-- Inner Announcement section -->
<section class="inner-blog py-5">
    <div class="container">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                ?>
                <div class="row">
                    <!-- Main Content -->
                    <div class="col-12 col-md-9">
                        <article id="announcement-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <!-- Announcement Header -->
                            <header class="entry-header mb-3">
                                <h2 class="fw-medium fs-3 letter-spacing-1 text-uppercase mb-2 lh-base">
                                    <?php the_title(); ?>
                                </h2>
                                <div class="date mb-3 small text-secondary">
                                    <?php echo get_the_date('Y-m-d'); ?>
                                </div>
                                
                                <!-- Announcement Categories -->
                                <?php
                                $categories = get_the_terms(get_the_ID(), 'announcement_category');
                                if ($categories && !is_wp_error($categories)) :
                                ?>
                                    <div class="announcement-categories mb-3">
                                        <?php foreach ($categories as $category) : ?>
                                            <span class="badge bg-primary me-1">
                                                <?php echo esc_html($category->name); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </header>

                            <!-- Announcement Content -->
                            <div class="entry-content mb-4">
                                <?php
                                the_content();

                                wp_link_pages(array(
                                    'before' => '<div class="page-links">' . __('Pages:', 'mycustomtheme'),
                                    'after'  => '</div>',
                                ));
                                ?>
                            </div>

                            <!-- Featured Image -->
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="bolg-sec-between-img mb-4">
                                    <?php the_post_thumbnail('large', array('class' => 'img-fluid w-100', 'alt' => get_the_title())); ?>
                                </div>
                            <?php endif; ?>

                            <!-- Announcement Navigation -->
                            <nav class="post-navigation d-flex justify-content-between mt-4 flex-wrap gap-3">
                                <div class="nav-previous">
                                    <?php
                                    $prev_post = get_previous_post(false, '', 'announcement_category');
                                    if ( ! empty( $prev_post ) ) :
                                        ?>
                                        <a href="<?php echo get_permalink($prev_post->ID); ?>" class="btn btn-outline-secondary">
                                            <i class="fa-solid fa-arrow-left me-2"></i>
                                            <?php echo esc_html(wp_trim_words($prev_post->post_title, 5)); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <div class="nav-next">
                                    <?php
                                    $next_post = get_next_post(false, '', 'announcement_category');
                                    if ( ! empty( $next_post ) ) :
                                        ?>
                                        <a href="<?php echo get_permalink($next_post->ID); ?>" class="btn btn-outline-secondary">
                                            <?php echo esc_html(wp_trim_words($next_post->post_title, 5)); ?>
                                            <i class="fa-solid fa-arrow-right ms-2"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </nav>
                        </article>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-12 col-md-3">
                        <aside class="blog-sidebar">
                            <div class="blog-sidebar-item">
                                <!-- Share Button -->
                                <div class="share-button" id="shareBtn">
                                    <span><i class="fa-solid fa-share-nodes me-2"></i></span>
                                    Share this announcement
                                </div>

                                <!-- App Download -->
                                <div class="app-download my-3">
                                    <ul class="d-flex gap-2 list-unstyled">
                                        <li>
                                            <a href="#">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/appStore.svg" alt="App Store" />
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/playStore.svg" alt="Google Play" />
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Recent Announcements -->
                                <div class="hot-topic">
                                    <h3 class="fw-medium fs-6 letter-spacing-1 mb-2 lh-base">
                                        Recent Announcements
                                    </h3>
                                    <ul class="hot-topic-list-ul list-unstyled">
                                        <?php
                                        // Get recent announcements (excluding current announcement)
                                        $recent_announcements = new WP_Query(array(
                                            'post_type' => 'announcement',
                                            'posts_per_page' => 3,
                                            'post__not_in' => array(get_the_ID()),
                                            'orderby' => 'date',
                                            'order' => 'DESC'
                                        ));

                                        if ($recent_announcements->have_posts()) :
                                            while ($recent_announcements->have_posts()) : $recent_announcements->the_post();
                                        ?>
                                            <li>
                                                <a href="<?php the_permalink(); ?>">
                                                    <h5 class="fw-medium letter-spacing-1 mb-2 lh-small">
                                                        <?php the_title(); ?>
                                                    </h5>
                                                    <span class="date-time small text-secondary">
                                                        <?php echo get_the_date('Y-m-d'); ?>
                                                    </span>
                                                </a>
                                            </li>
                                        <?php
                                            endwhile;
                                            wp_reset_postdata();
                                        endif;
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
                <?php
            endwhile;
        else :
            ?>
            <div class="alert alert-warning" role="alert">
                <h4 class="alert-heading">Announcement not found</h4>
                <p>Sorry, the announcement you are looking for does not exist.</p>
            </div>
            <?php
        endif;
        ?>
    </div>
</section>

<!-- Share Modal -->
<div id="shareModal" class="share-modal">
    <div class="share-modal-content">
        <div class="share-modal-header">
            <h5 class="share-modal-title">Share this announcement</h5>
            <button class="share-modal-close" id="closeModal">&times;</button>
        </div>
        <div class="share-modal-body">
            <div class="share-icons-grid">
                <a href="#" class="share-icon-item facebook" id="shareFacebook">
                    <i class="fab fa-facebook-f"></i>
                    <span>Facebook</span>
                </a>
                <a href="#" class="share-icon-item twitter" id="shareTwitter">
                    <i class="fab fa-twitter"></i>
                    <span>Twitter</span>
                </a>
                <a href="#" class="share-icon-item instagram" id="shareInstagram">
                    <i class="fab fa-instagram"></i>
                    <span>Instagram</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>

