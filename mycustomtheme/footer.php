<footer class="footer py-4 py-md-5" style="padding-bottom: 0 !important;">
    <div class="footer-top">
        <div class="container footer-container">
            <div class="d-flex flex-column flex-lg-row gap-3 gap-md-4 footer-top-container">
                <!-- Brand / Social / Download -->
                <div class="footer-brand-social-download">
                    <div class="footer-brand mb-4 mb-lg-0">
                        <a class="navbar-brand logo d-inline-block mb-3 mb-md-5" href="<?php echo home_url('/'); ?>">
                            <img
                                src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg"
                                alt="<?php bloginfo('name'); ?>"
                                class="for-dark img-fluid"
                            />
                            <img
                                src="<?php echo get_template_directory_uri(); ?>/assets/images/logodark.svg"
                                alt="<?php bloginfo('name'); ?>"
                                class="for-light img-fluid"
                            />
                        </a>

                        <?php
                        // Get dynamic social media icons
                        $footer_social_icons = get_option('mycustom_footer_social_icons', array());
                        
                        // Fallback to default icons if no custom icons are set
                        if (empty($footer_social_icons)) {
                            $footer_social_icons = array(
                                array('image_url' => get_template_directory_uri() . '/assets/images/x.svg', 'link' => '#', 'label' => 'X (Twitter)'),
                                array('image_url' => get_template_directory_uri() . '/assets/images/tg.svg', 'link' => '#', 'label' => 'Telegram'),
                                array('image_url' => get_template_directory_uri() . '/assets/images/discord.svg', 'link' => '#', 'label' => 'Discord'),
                                array('image_url' => get_template_directory_uri() . '/assets/images/youtube.svg', 'link' => '#', 'label' => 'YouTube'),
                                array('image_url' => get_template_directory_uri() . '/assets/images/inst.svg', 'link' => '#', 'label' => 'Instagram'),
                                array('image_url' => get_template_directory_uri() . '/assets/images/faceebook.svg', 'link' => '#', 'label' => 'Facebook'),
                                array('image_url' => get_template_directory_uri() . '/assets/images/in.svg', 'link' => '#', 'label' => 'LinkedIn'),
                                array('image_url' => get_template_directory_uri() . '/assets/images/medium.svg', 'link' => '#', 'label' => 'Medium'),
                            );
                        }
                        ?>
                        <div class="d-flex justify-content-between flex-wrap gap-2 gap-md-3 mb-3 mb-md-5">
                            <?php foreach ($footer_social_icons as $icon): 
                                // Get image URL - prefer attachment ID, then image_url
                                $icon_url = '';
                                if (!empty($icon['image_id'])) {
                                    $icon_url = wp_get_attachment_image_url($icon['image_id'], 'full');
                                }
                                if (empty($icon_url) && !empty($icon['image_url'])) {
                                    $icon_url = $icon['image_url'];
                                }
                                
                                if (!empty($icon_url) && !empty($icon['link'])):
                                    $icon_label = !empty($icon['label']) ? esc_attr($icon['label']) : 'Social Media';
                            ?>
                                <a href="<?php echo esc_url($icon['link']); ?>" aria-label="<?php echo $icon_label; ?>" target="_blank" rel="noopener noreferrer">
                                    <img src="<?php echo esc_url($icon_url); ?>" alt="<?php echo $icon_label; ?>" />
                                </a>
                            <?php endif; endforeach; ?>
                        </div>

                        <?php
                        // Get dynamic download app button settings
                        $download_app_link = get_option('mycustom_footer_download_app_link', '');
                        $download_app_text = get_option('mycustom_footer_download_app_text', 'Download App');
                        
                        if (!empty($download_app_link)):
                        ?>
                        <a
                            href="<?php echo esc_url($download_app_link); ?>"
                            class="footer-download-btn btn-outline-secondary rounded-pill mb-3 mb-md-4 mb-lg-5 d-inline-flex align-items-center gap-2"
                            aria-label="Download mobile application"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="16"
                                height="16"
                                fill="currentColor"
                                class="bi bi-download"
                                viewBox="0 0 16 16"
                                aria-hidden="true"
                            >
                                <path
                                    d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5"
                                />
                                <path
                                    d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z"
                                />
                            </svg>
                            <?php echo esc_html($download_app_text); ?>
                        </a>
                        <?php endif; ?>

                        <?php
                        // Get dynamic business inquiries settings
                        $business_email = get_option('mycustom_footer_business_email', 'BD@cofinex.io');
                        $business_label = get_option('mycustom_footer_business_label', 'Business Inquiries');
                        
                        if (!empty($business_email)):
                        ?>
                        <div>
                            <strong class="d-block fw-bold mb-2" style="color: var(--text-primary)"><?php echo esc_html($business_label); ?></strong>
                            <a
                                href="mailto:<?php echo esc_attr($business_email); ?>"
                                class="d-inline-flex gap-2 align-items-center small text-decoration-none"
                                style="color: var(--dark-variant-three)"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    fill="currentColor"
                                    class="bi bi-envelope"
                                    viewBox="0 0 16 16"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"
                                    />
                                </svg>
                                <?php echo esc_html($business_email); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Footer Menu - Dynamic from WordPress Admin -->
                <div class="footer-menu">
                    <div class="row g-3 g-md-4 footer-menu">
                        <?php
                        // Display footer menu if assigned, otherwise show default structure
                        $footer_menu = null;
                        
                        // First, try to get menu from theme location
                        if (has_nav_menu('footer')) {
                            $footer_menu = wp_nav_menu(array(
                                'theme_location' => 'footer',
                                'container' => false,
                                'menu_class' => '',
                                'items_wrap' => '%3$s', // Only output menu items, no wrapper
                                'walker' => new Mycustom_Footer_Menu_Walker(),
                                'fallback_cb' => false,
                                'echo' => false,
                                'depth' => 2 // Allow 2 levels: category (parent) and menu items (children)
                            ));
                        } else {
                            // If no menu assigned to location, try to find menu by name "Footer Menu"
                            $menu = wp_get_nav_menu_object('Footer Menu');
                            if ($menu) {
                                $footer_menu = wp_nav_menu(array(
                                    'menu' => $menu->term_id,
                                    'container' => false,
                                    'menu_class' => '',
                                    'items_wrap' => '%3$s',
                                    'walker' => new Mycustom_Footer_Menu_Walker(),
                                    'fallback_cb' => false,
                                    'echo' => false,
                                    'depth' => 2
                                ));
                            }
                        }
                        
                        if ($footer_menu) {
                            echo $footer_menu;
                        } else {
                            // Fallback: Show default menu structure if no menu is assigned
                            ?>
                            <div class="col-6 col-sm-6 col-md-4 col-lg-3">
                                <h6 class="footer-menu-heading mb-2 mb-md-3">Company</h6>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1 mb-md-2"><a href="#">About Cofinex</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Contact Us</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Careers</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Communities</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Media Kit</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Cofinex Blog</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Cofinex Token</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Announcement</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Protection Fund</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Proof of Reserves</a></li>
                                </ul>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-lg-3">
                                <h6 class="footer-menu-heading mb-2 mb-md-3">Products</h6>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1 mb-md-2"><a href="#">Trade</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Futures</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Copy Trading</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Earn</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Launchpad</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">CoPay Card</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Cofinex Academy</a></li>
                                </ul>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-lg-3">
                            <h6 class="footer-menu-heading mb-2 mb-md-3">Services</h6>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1 mb-md-2"><a href="#">Buy Crypto</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Listing Application</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Referral Program</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">VIP Program</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Institutional Services</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Affiliate Program</a></li>
                                </ul>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-lg-3">
                                <h6 class="footer-menu-heading mb-2 mb-md-3">Support</h6>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1 mb-md-2"><a href="#">Submit Feedback</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Help Center</a></li>
                             
                                    <li class="mb-1 mb-md-2"><a href="#">Download Data</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Trading Fee</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">API Docs</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Authenticity Check</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Sitemap</a></li>
                                </ul>
                            </div>

                            <div class="col-12 col-sm-12 col-md-8 col-lg-2">
                                <h6 class="footer-menu-heading mb-2 mb-md-3">Legal & Disclosures</h6>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1 mb-md-2"><a href="#">User Agreement</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Privacy Policy</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Fiat Rules</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">AML/CFT</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Terms & Conditions</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Risk & Compliance Disclosure</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Law Enforcement Request Guidelines</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">Restricted Jurisdiction Policy</a></li>
                                    <li class="mb-1 mb-md-2"><a href="#">US Person Definition</a></li>
                                </ul>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-3 my-md-4 my-lg-3" style="color: var(--border-color)" />

    <div class="footer-bottom">
<div class="container footer-container">
            <div class="px-2 px-md-3 px-lg-4">
                <!-- Made with ❤️ section -->
                <div class="d-flex flex-column gap-1 mb-3 mb-md-4">
                    <p class="  fw-medium">Made with ❤️ in India</p>
                       <!-- Legal / Regulatory info -->
                <div class="d-flex flex-column text-center gap-1 small " style="font-size: 10px; color: var(--text-primary); line-height: 1.4;">
                    <p class=" ">
                        Cofinex India serves customers across India and is registered with FIU-IND as a Reporting Entity under the Virtual Asset Service Provider category, bearing registration number VA00049334.
                    </p>
                    <p class="mb-0">
                   Cofinex uses TradingView technology to help traders track Bitcoin price. TradingView stands as a global platform offering heatmaps, alerts, pine script and other analytical tools to facilitate comprehensive market research.
                </div>
                    <p class="small mb-0 text-center fst-italic" style="font-size: 10px; color: var(--text-secondary); line-height: 1.4;">
                     Minos Blockchain s.r.o (No.17968127) serves customers from the European Union and European Economic Area (EEA) and is regulated by The CNB (the Czech National Bank) as a crypto authorisation (virtual asset exchange and wallet custodian services) under the authorization number: 145973395. Registered Address: IČ 17968127 Chudenická 1059/30, Hostivař, 102 00 Praha 10.
                    </p>
                     <p class="small mb-0 text-center fst-italic" style="font-size: 10px; color: var(--text-secondary); line-height: 1.4;">Disclaimer: Crypto products and NFTs are unregulated and can be highly risk. There may be no regulatory recourse for any loss from such transactions.</p>
                </div>

             
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
