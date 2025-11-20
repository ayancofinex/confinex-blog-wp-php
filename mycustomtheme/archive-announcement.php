<?php get_header(); ?>

<!-- Announcement Banner Section -->
<section
    class="announcement-banner-section py-5"
    style="
        background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/annoucments-bg.png'); ?>');
        background-size: cover;
        background-position: center;
    "
>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div
                    class="announcement-banner-content d-flex align-items-center mb-5 justify-content-center"
                >
                    <div class="announcement-banner-content-inner text-center">
                        <h1
                            class="fw-bold fs-2 letter-spacing-1 text-uppercase mb-2 lh-base"
                        >
                            Announcement
                        </h1>
                        <p class="fs-4" style="color: var(--dark-variant-three)">
                            Stay updated on the latest news from Cofinex Exchange.
                        </p>
                    </div>
                </div>
                <div
                    class="announcement-banner-form text-center"
                    style="max-width: 500px; margin: 0 auto"
                >
                    <form action="" id="announcement-search-form">
                        <div class="row row-gap-2">
                            <div class="col-md-10">
                                <input
                                    type="search"
                                    class="form-control"
                                    id="announcement-search-input"
                                    placeholder="Search Announcements"
                                />
                            </div>
                            <div class="col-md-2">
                                <button
                                    type="submit"
                                    class="search-btn fw-medium letter-spacing-1"
                                >
                                    Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Announcement Section -->
<section class="annoucement-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="annoucement-sidebar">
                    <ul class="">
                        <li class="announcement-filter-item active" data-category="all">Latest Announcements</li>
                        <?php
                        // Get all announcement categories
                        $categories = get_terms(array(
                            'taxonomy' => 'announcement_category',
                            'hide_empty' => false,
                        ));
                        
                        if (!empty($categories) && !is_wp_error($categories)) :
                            foreach ($categories as $category) :
                        ?>
                            <li class="announcement-filter-item" data-category="<?php echo esc_attr($category->slug); ?>">
                                <?php echo esc_html($category->name); ?>
                            </li>
                        <?php 
                            endforeach;
                        endif;
                        ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-9">
                <div id="announcement-list-container">
                    <?php
                    // WordPress Loop - Display all announcements
                    if ( have_posts() ) :
                    ?>
                        <ul class="annoucement-list">
                            <?php
                            while ( have_posts() ) : the_post();
                            ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>">
                                        <div class="annoucement-title">
                                            <?php the_title(); ?>
                                        </div>
                                        <p>
                                            <?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?>
                                        </p>
                                        <div class="annoucement-date"><?php echo get_the_date('Y-m-d'); ?></div>
                                    </a>
                                </li>
                            <?php
                            endwhile;
                            ?>
                        </ul>
                    <?php
                    else :
                        // No announcements found
                    ?>
                        <div class="alert alert-info" role="alert">
                            <h4 class="alert-heading">No announcements found</h4>
                            <p>There are currently no announcements to display. Please check back later.</p>
                        </div>
                    <?php
                    endif;
                    ?>
                </div>
                
                <!-- No results message (hidden by default) -->
                <div class="alert alert-warning d-none" role="alert" id="no-announcement-results">
                    <h4 class="alert-heading">No announcements found</h4>
                    <p>No announcements match your search or filter criteria. Try a different search term or category.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pagination -->
<div id="announcement-pagination-container">
    <?php
    mycustom_custom_pagination();
    ?>
</div>

<script>
jQuery(document).ready(function($) {
    let currentCategory = 'all';
    let currentSearch = '';
    let currentPage = 1;
    
    // Category filter
    $('.announcement-filter-item').on('click', function() {
        $('.announcement-filter-item').removeClass('active');
        $(this).addClass('active');
        currentCategory = $(this).data('category');
        currentPage = 1;
        filterAnnouncements();
    });
    
    // Search functionality
    $('#announcement-search-form').on('submit', function(e) {
        e.preventDefault();
        currentSearch = $('#announcement-search-input').val();
        currentPage = 1;
        filterAnnouncements();
    });
    
    // Pagination click handler
    $(document).on('click', '.pagination-section a', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        let page = new URL(url).searchParams.get('paged') || url.match(/page\/(\d+)/)?.[1] || 1;
        currentPage = parseInt(page);
        filterAnnouncements();
        
        // Scroll to top
        $('html, body').animate({
            scrollTop: $('.annoucement-section').offset().top - 100
        }, 500);
    });
    
    function filterAnnouncements() {
        $.ajax({
            url: announcementAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'filter_announcements',
                category: currentCategory,
                search: currentSearch,
                paged: currentPage,
                nonce: announcementAjax.nonce
            },
            beforeSend: function() {
                $('#announcement-list-container').html('<div class="text-center py-5"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>');
            },
            success: function(response) {
                if (response.success) {
                    $('#announcement-list-container').html(response.data.posts);
                    $('#announcement-pagination-container').html(response.data.pagination);
                    $('#no-announcement-results').addClass('d-none');
                } else {
                    $('#announcement-list-container').html('');
                    $('#no-announcement-results').removeClass('d-none');
                    $('#announcement-pagination-container').html('');
                }
            },
            error: function() {
                $('#announcement-list-container').html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
            }
        });
    }
});
</script>

<?php get_footer(); ?>

