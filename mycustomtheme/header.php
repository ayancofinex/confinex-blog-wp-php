<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="dark">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> class="keycloak-loading">
<?php wp_body_open(); ?>

<!-- Full Page Loader - Shows during Keycloak session initialization -->
<div id="keycloak-page-loader" class="keycloak-page-loader">
    <div class="keycloak-loader-content">
        <div class="keycloak-loader-spinner">
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
        </div>
        <p class="keycloak-loader-text">Loading...</p>
    </div>
</div>

<!-- Inline script to ensure loader is visible and body is hidden immediately -->
<script>
  // Ensure loader is visible and body content is hidden immediately
  (function() {
    var loader = document.getElementById('keycloak-page-loader');
    var body = document.body;
    
    if (loader) {
      loader.classList.remove('hidden');
      loader.style.display = 'flex';
    }
    
    // Hide body content to prevent blinking
    if (body) {
      body.classList.add('keycloak-loading');
    }
    
    // Store in sessionStorage that we're initializing (survives refreshes)
    try {
      sessionStorage.setItem('keycloak_initializing', 'true');
    } catch(e) {}
  })();
</script>

<header>
    <nav class="navbar navbar-expand-lg navbar-custom py-2 py-lg-3 px-2 px-lg-3">
        <div class="container-fluid">
            <div class="inner-nav">
                <!-- Logo -->
                <a class="navbar-brand logo" href="<?php echo home_url('/'); ?>">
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

                <!-- Tablet/Mobile: Search, Login, Signup (768px - 991px) -->
                <div class="right-navbar-tablet ms-auto d-none d-md-flex d-lg-none">
                    <div class="search-box">
                        <input type="search" placeholder="Loading..." />
                        <i class="bi bi-search"></i>
                        <div class="search-dropdown"></div>
                    </div>
                    <div class="login-signup">
                        <ul>
                            <li>
                                <a href="javascript:void(0)" class="login-btn">Login</a>
                            </li>
                            <li>
                                <a href="https://india.cofinex.io/auth/signup/" class="signup-btn">Signup</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Mobile Only: Signup + Search Icon (<768px) -->
                <div class="right-navbar-mobile d-flex d-md-none">
                    <a href="https://india.cofinex.io/auth/signup/" class="mobile-signup-btn">Sign Up</a>
                    <button class="mobile-search-icon" id="mobileSearchToggle">
                        <i class="bi bi-search"></i>
                    </button>
                </div>

                <!-- Mobile toggler (hamburger icon) -->
                <button
                    class="navbar-toggler d-lg-none ms-auto"
                    type="button"
                    id="mobileMenuToggle"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Mobile Search Modal (for small screens) -->
                <div class="mobile-search-modal" id="mobileSearchModal">
                    <div class="mobile-search-content">
                        <div class="mobile-search-header">
                            <span class="mobile-search-title">Search Market</span>
                            <button class="mobile-search-close" id="mobileSearchClose">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div class="mobile-search-body">
                            <div class="search-box">
                                <input type="search" placeholder="Search BTC, ETH, USDT..." />
                                <i class="bi bi-search"></i>
                                <div class="search-dropdown"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Backdrop -->
                <div class="mobile-menu-backdrop" id="mobileMenuBackdrop"></div>

                <!-- Mobile Menu Overlay -->
                <div class="mobile-menu-overlay" id="mobileMenu">
                    <div class="mobile-menu-header">
                        <span class="mobile-menu-title">Menu</span>
                        <button class="mobile-menu-close" id="mobileMenuClose">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <!-- Mobile Menu Content -->
                    <div class="mobile-menu-content">
                        <?php
                        if (has_nav_menu('mobile') || has_nav_menu('primary')) {
                            // Use WordPress dynamic menu if assigned
                            wp_nav_menu(array(
                                'theme_location' => has_nav_menu('mobile') ? 'mobile' : 'primary',
                                'container' => false,
                                'menu_class' => 'mobile-nav-list',
                                'walker' => new Mycustom_Mobile_Nav_Walker(),
                                'fallback_cb' => false
                            ));
                        } else {
                            // Current menu (final version - can be made dynamic in future)
                            ?>
                            <ul class="mobile-nav-list">
                                <li class="mobile-nav-item">
                                    <a class="mobile-nav-link" href="<?php echo home_url('/market/'); ?>">Buy Crypto</a>
                                </li>
                                <li class="mobile-nav-item">
                                    <a class="mobile-nav-link" href="<?php echo home_url('/assets/'); ?>">Markets</a>
                                </li>
                                <li class="mobile-nav-item mobile-has-submenu">
                                    <div class="mobile-nav-link-wrapper">
                                        <a class="mobile-nav-link" href="javascript:void(0)">Trade</a>
                                        <button class="mobile-submenu-toggle">
                                            <i class="bi bi-chevron-down"></i>
                                        </button>
                                    </div>
                                    <ul class="mobile-submenu">
                                        <li><a href="<?php echo home_url('/spot/'); ?>">Spot</a></li>
                                        <li><a href="<?php echo home_url('/margin/'); ?>">Margin</a></li>
                                        <li><a href="<?php echo home_url('/copy-trading/'); ?>">Copy Trading</a></li>
                                        <li><a href="<?php echo home_url('/trading-bot/'); ?>">Trading Bot</a></li>
                                    </ul>
                                </li>
                                <li class="mobile-nav-item mobile-has-submenu">
                                    <div class="mobile-nav-link-wrapper">
                                        <a class="mobile-nav-link" href="javascript:void(0)">Futures</a>
                                        <button class="mobile-submenu-toggle">
                                            <i class="bi bi-chevron-down"></i>
                                        </button>
                                    </div>
                                    <ul class="mobile-submenu">
                                        <li><a href="<?php echo home_url('/futures/usdt-m/'); ?>">USDT-M Futures</a></li>
                                        <li><a href="<?php echo home_url('/futures/coin-m/'); ?>">Coin-M Futures</a></li>
                                    </ul>
                                </li>
                                <li class="mobile-nav-item mobile-has-submenu">
                                    <div class="mobile-nav-link-wrapper">
                                        <a class="mobile-nav-link" href="javascript:void(0)">Earn</a>
                                        <button class="mobile-submenu-toggle">
                                            <i class="bi bi-chevron-down"></i>
                                        </button>
                                    </div>
                                    <ul class="mobile-submenu">
                                        <li><a href="<?php echo home_url('/earn/staking/'); ?>">Staking</a></li>
                                        <li><a href="<?php echo home_url('/earn/savings/'); ?>">Savings</a></li>
                                    </ul>
                                </li>
                                <li class="mobile-nav-item mobile-has-submenu">
                                    <div class="mobile-nav-link-wrapper">
                                        <a class="mobile-nav-link" href="javascript:void(0)">More</a>
                                        <button class="mobile-submenu-toggle">
                                            <i class="bi bi-chevron-down"></i>
                                        </button>
                                    </div>
                                    <ul class="mobile-submenu">
                                        <li><a href="<?php echo home_url('/launchpad/'); ?>">Launchpad</a></li>
                                        <li><a href="<?php echo home_url('/help/'); ?>">Help Center</a></li>
                                    </ul>
                                </li>
                                <li class="mobile-nav-item">
                                    <a class="mobile-nav-link" href="<?php echo home_url('/copay-card/'); ?>">CoPay Card</a>
                                </li>
                            </ul>
                            <?php
                        }
                        ?>

                        <!-- Utility Items -->
                        <div class="mobile-utility-items">
                            <a href="#" class="mobile-utility-item">
                                <div class="download-btn">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/download-btn.svg" alt="Download App" />
                                </div>
                                <span>Download App</span>
                            </a>
                            <a href="#" class="mobile-utility-item">
                                <div class="language-btn">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/language-btn.svg" alt="Language" />
                                </div>
                                <span>English</span>
                            </a>
                            <button class="mobile-utility-item mobile-theme-toggle">
                                <i class="bi bi-sun"></i>
                                <span>Light</span>
                            </button>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mobile-action-buttons">
                            <a href="https://india.cofinex.io/auth/signup/" class="mobile-btn mobile-btn-signup">Sign Up Now</a>
                            <a href="javascript:void(0)" class="mobile-btn mobile-btn-login">Log In</a>
                        </div>
                    </div>
                </div>

                <!-- Desktop Menu (hidden on mobile) -->
                <div class="collapse navbar-collapse d-none d-lg-block" id="navbarMenu">
                    <?php
                    if (has_nav_menu('primary')) {
                        // Use WordPress dynamic menu if assigned
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'container' => false,
                            'menu_class' => 'navbar-nav mx-auto mb-2 mb-lg-0',
                            'walker' => new Mycustom_Nav_Walker(),
                            'fallback_cb' => false
                        ));
                    } else {
                        // Current menu (final version - can be made dynamic in future)
                        ?>
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo home_url('/market/'); ?>">Buy Crypto</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo home_url('/assets/'); ?>">Markets</a>
                            </li>
                            <li class="nav-item has-dropdown">
                                <a class="nav-link" href="javascript:void(0)">Trade</a>
                                <ul class="nav-dropdown-menu">
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/spot/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img1.svg" alt="Spot" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Spot</h5>
                                                <p>Buy and Sell crypto with ease</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/margin/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img2.svg" alt="Margin" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Margin</h5>
                                                <p>Amplify yor profits through the use of leverage</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/copy-trading/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img3.svg" alt="Copy Trading" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Copy Trading</h5>
                                                <p>Copy elite trader with once click</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/trading-bot/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img4.svg" alt="Trading Bot" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Trading Bot</h5>
                                                <p>Simple, fast and reliable AI trading bot</p>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item has-dropdown">
                                <a class="nav-link" href="javascript:void(0)">Futures</a>
                                <ul class="nav-dropdown-menu">
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/futures/usdt-m/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img5.svg" alt="USDT-M Futures" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>USDT-M Futures</h5>
                                                <p>Trade using USD linear contracts</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/futures/coin-m/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img6.svg" alt="COIN-M Futures" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>COIN-M Futures</h5>
                                                <p>Trade with coin-settled inverse contracts</p>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item has-dropdown">
                                <a class="nav-link" href="javascript:void(0)">Earn</a>
                                <ul class="nav-dropdown-menu">
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/earn/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img7.svg" alt="Overview" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Overview</h5>
                                                <p>One-stop portal for all Earn products</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/earn/simple/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img8.svg" alt="Simple Earn" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Simple Earn</h5>
                                                <p>Earn passive income on 100+ crypto assets</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/earn/staking/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img9.svg" alt="Staking" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Stacking</h5>
                                                <p>Stake tokens and earn steady rewards</p>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item has-dropdown">
                                <a class="nav-link" href="javascript:void(0)">More</a>
                                <ul class="nav-dropdown-menu">
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/vip/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img10.svg" alt="VIP Program" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Vip Program</h5>
                                                <p>Get exclusive access to fee discount and more</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/referral/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img11.svg" alt="Referral Program" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Referral Program</h5>
                                                <p>Invite friends to earn over 2,000 USDT</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/affiliate/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img12.svg" alt="Affiliate Program" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Affiliate Program</h5>
                                                <p>Earn profits daily without risking principal</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/academy/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img13.svg" alt="Cofinex Academy" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Cofinex Academy</h5>
                                                <p>Boost your trading skills with expert knowledge</p>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-dropdown-item">
                                        <a href="<?php echo home_url('/help/'); ?>" class="drop-down-item-inner">
                                            <div class="drop-down-item-inner-img">
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dropdown-item-img14.svg" alt="Help Center" />
                                            </div>
                                            <div class="drop-down-item-inner-text">
                                                <h5>Help Center</h5>
                                                <p>Access support for any product inquiries</p>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="seperate-item">
                                <a class="co-pay-btn" href="<?php echo home_url('/copay-card/'); ?>">CoPay Card</a>
                            </li>
                        </ul>
                        <?php
                    }
                    ?>
                </div>

                <!-- Desktop: Search, Login, Signup (hidden on mobile) -->
                <div class="right-navbar d-none d-lg-flex">
                    <div class="search-box">
                        <input type="search" placeholder="Loading..." />
                        <i class="bi bi-search"></i>
                        <div class="search-dropdown"></div>
                    </div>
                    <div class="login-signup">
                        <ul>
                            <li>
                                <a href="javascript:void(0)" class="login-btn">Login</a>
                            </li>
                            <li>
                                <a href="https://india.cofinex.io/auth/signup/" class="signup-btn">Signup</a>
                            </li>
                        </ul>
                    </div>

                    <div class="right-action-btn">
                        <span class="download-btn">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/download-btn.svg" alt="Download" />
                        </span>

                        <span class="lang-btn">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/language-btn.svg" alt="Language/" />
                        </span>

                        <!-- Theme toggle -->
                        <button
                            class="border-0 bg-transparent d-flex align-items-center justify-content-center"
                            title="Toggle Theme"
                            aria-label="Toggle dark/light theme"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="18"
                                height="18"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401"
                                ></path>
                            </svg>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="22"
                                height="22"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <circle cx="12" cy="12" r="4"></circle>
                                <path d="M12 2v2"></path>
                                <path d="M12 20v2"></path>
                                <path d="m4.93 4.93 1.41 1.41"></path>
                                <path d="m17.66 17.66 1.41 1.41"></path>
                                <path d="M2 12h2"></path>
                                <path d="M20 12h2"></path>
                                <path d="m6.34 17.66-1.41 1.41"></path>
                                <path d="m19.07 4.93-1.41 1.41"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
