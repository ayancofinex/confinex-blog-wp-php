/**
 * WordPress-compatible jQuery wrapper
 * Uses jQuery instead of $ to avoid conflicts
 */
jQuery(document).ready(function ($) {
  const $html = $("html");
  // Select only desktop/tablet theme buttons (not mobile menu button)
  const $themeBtn = $('[title="Toggle Theme"]:not(.mobile-theme-toggle)');

  console.log("Theme toggle initialized");
  console.log("HTML element:", $html.length);
  console.log("Desktop theme buttons:", $themeBtn.length);

  // Initialize mobile theme toggle based on current theme
  function updateMobileThemeToggle() {
    const $mobileThemeToggle = $(".mobile-theme-toggle");
    if ($mobileThemeToggle.length) {
      const currentTheme = $html.attr("data-theme") || "dark";
      if (currentTheme === "dark") {
        $mobileThemeToggle.find("i").removeClass("bi-moon").addClass("bi-sun");
        $mobileThemeToggle.find("span").text("Light");
      } else {
        $mobileThemeToggle.find("i").removeClass("bi-sun").addClass("bi-moon");
        $mobileThemeToggle.find("span").text("Dark");
      }
    }
  }

  // Theme toggle
  const setTheme = (theme) => {
    console.log("Setting theme to:", theme);

    // Force remove any existing data-theme attribute first
    $html.removeAttr("data-theme");

    // Add the new theme with a small delay to force CSS re-render
    setTimeout(() => {
      $html.attr("data-theme", theme);
      $html.removeClass("theme-dark theme-light");
      $html.addClass(`theme-${theme}`);
      localStorage.setItem("theme", theme);

      // Update ALL theme toggle buttons (desktop + mobile if exists)
      $themeBtn.each(function () {
        const $btn = $(this);
        const $moon = $btn.find("svg:first-child");
        const $sun = $btn.find("svg:last-child");

        if (theme === "dark") {
          $moon.hide();
          $sun.show();
        } else {
          $moon.show();
          $sun.hide();
        }
      });

      // Update mobile theme toggle if it exists
      updateMobileThemeToggle();

      console.log("Theme after setting:", $html.attr("data-theme"));

      // Force CSS recalculation
      document.body.offsetHeight;
    }, 10);
  };

  // Initialize theme on page load
  const savedTheme = localStorage.getItem("theme") || "dark";
  console.log("Initializing with theme:", savedTheme);
  setTheme(savedTheme);

  // Desktop theme toggle click
  $themeBtn.on("click", function (e) {
    e.preventDefault();
    e.stopPropagation();

    const current = $html.attr("data-theme") || "dark";
    const newTheme = current === "dark" ? "light" : "dark";
    console.log(
      "Desktop theme toggle clicked. Current:",
      current,
      "-> New:",
      newTheme
    );
    setTheme(newTheme);
  });

  // Sticky navbar - No jerking solution
  const $header = $("header");
  let headerHeight = $header.outerHeight();
  let headerOffset = $header.offset().top;
  let ticking = false;

  // Create spacer element to prevent content jump
  const $spacer = $('<div class="header-spacer"></div>');
  $spacer.css({
    display: "none",
    height: headerHeight,
    width: "100%",
  });
  $header.after($spacer);

  const updateSticky = () => {
    const scrollTop = $(window).scrollTop();
    const shouldBeSticky = scrollTop > headerOffset;

    if (shouldBeSticky) {
      $header.addClass("sticky");
      $spacer.show();
    } else {
      $header.removeClass("sticky");
      $spacer.hide();
    }
    ticking = false;
  };

  $(window)
    .on("scroll", function () {
      if (!ticking) {
        window.requestAnimationFrame(updateSticky);
        ticking = true;
      }
    })
    .on("resize", function () {
      headerHeight = $header.outerHeight();
      headerOffset = $header.offset().top;
      $spacer.css("height", headerHeight);
    });

  // Share Modal functionality
  const $shareModal = $("#shareModal");
  const $shareBtn = $("#shareBtn");
  const $closeModal = $("#closeModal");

  // Get current page URL and title
  const pageUrl = encodeURIComponent(window.location.href);
  const pageTitle = encodeURIComponent(document.title);

  // Open modal
  $shareBtn.on("click", function () {
    $shareModal.addClass("show");
    $("body").css("overflow", "hidden");
  });

  // Close modal
  $closeModal.on("click", function () {
    $shareModal.removeClass("show");
    $("body").css("overflow", "auto");
  });

  // Close modal when clicking outside
  $shareModal.on("click", function (e) {
    if (e.target === this) {
      $shareModal.removeClass("show");
      $("body").css("overflow", "auto");
    }
  });

  // Close modal with Escape key
  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $shareModal.hasClass("show")) {
      $shareModal.removeClass("show");
      $("body").css("overflow", "auto");
    }
  });

  // Mobile Menu Toggle
  const $mobileMenu = $("#mobileMenu");
  const $mobileMenuBackdrop = $("#mobileMenuBackdrop");
  const $mobileMenuToggle = $("#mobileMenuToggle");
  const $mobileMenuClose = $("#mobileMenuClose");
  const $mobileSubmenuToggles = $(".mobile-submenu-toggle");

  // Open mobile menu
  $mobileMenuToggle.on("click", function () {
    $mobileMenu.addClass("active");
    $mobileMenuBackdrop.addClass("active");
    $("body").css("overflow", "hidden");
  });

  // Close mobile menu function
  function closeMobileMenu() {
    $mobileMenu.removeClass("active");
    $mobileMenuBackdrop.removeClass("active");
    $("body").css("overflow", "auto");
  }

  // Close mobile menu
  $mobileMenuClose.on("click", closeMobileMenu);

  // Close menu when clicking backdrop
  $mobileMenuBackdrop.on("click", closeMobileMenu);

  // Close menu with Escape key
  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $mobileMenu.hasClass("active")) {
      closeMobileMenu();
    }
  });

  // Prevent navigation on mobile nav links with submenus
  $(".mobile-has-submenu > .mobile-nav-link-wrapper > .mobile-nav-link").on(
    "click",
    function (e) {
      e.preventDefault();
    }
  );

  // Toggle submenu
  $mobileSubmenuToggles.on("click", function (e) {
    e.preventDefault();
    e.stopPropagation(); // Prevent parent link click

    const $toggle = $(this);
    const $submenu = $toggle
      .closest(".mobile-nav-item")
      .find(".mobile-submenu");

    // Close other submenus
    $(".mobile-submenu").not($submenu).removeClass("active");
    $(".mobile-submenu-toggle").not($toggle).removeClass("active");

    // Toggle current submenu
    $toggle.toggleClass("active");
    $submenu.toggleClass("active");
  });

  // Mobile theme toggle - get the element
  const $mobileThemeToggle = $(".mobile-theme-toggle");

  // Mobile theme toggle click handler
  $mobileThemeToggle.on("click", function (e) {
    e.preventDefault();
    e.stopPropagation();
    e.stopImmediatePropagation();

    const current = $html.attr("data-theme") || "dark";
    const newTheme = current === "dark" ? "light" : "dark";
    console.log(
      "Mobile theme toggle clicked. Current:",
      current,
      "-> New:",
      newTheme
    );
    setTheme(newTheme);

    return false; // Extra safety to prevent event bubbling
  });

  // Mobile Search Icon Toggle (for very small screens)
  const $mobileSearchIcon = $("#mobileSearchToggle");
  const $mobileSearchModal = $("#mobileSearchModal");
  const $mobileSearchClose = $("#mobileSearchClose");

  // Open mobile search modal
  $mobileSearchIcon.on("click", function (e) {
    e.preventDefault();
    e.stopPropagation();
    $mobileSearchModal.addClass("active");
    $("body").css("overflow", "hidden");

    // Focus on the search input
    setTimeout(() => {
      $mobileSearchModal.find("input").focus();
    }, 300);
  });

  // Close mobile search modal
  $mobileSearchClose.on("click", function () {
    $mobileSearchModal.removeClass("active");
    $("body").css("overflow", "auto");
  });

  // Close search modal when clicking backdrop
  $mobileSearchModal.on("click", function (e) {
    if ($(e.target).hasClass("mobile-search-modal")) {
      $mobileSearchModal.removeClass("active");
      $("body").css("overflow", "auto");
    }
  });

  // Close search modal with Escape key
  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $mobileSearchModal.hasClass("active")) {
      $mobileSearchModal.removeClass("active");
      $("body").css("overflow", "auto");
    }
  });

  // Share on Facebook
  $("#shareFacebook").on("click", function (e) {
    e.preventDefault();
    const facebookUrl = `https://www.facebook.com/sharer/sharer.php?u=${pageUrl}`;
    window.open(facebookUrl, "_blank", "width=600,height=400");
  });

  // Share on Twitter
  $("#shareTwitter").on("click", function (e) {
    e.preventDefault();
    const twitterUrl = `https://twitter.com/intent/tweet?url=${pageUrl}&text=${pageTitle}`;
    window.open(twitterUrl, "_blank", "width=600,height=400");
  });

  // Share on Instagram (Instagram doesn't have direct web sharing, so we'll copy the link)
  $("#shareInstagram").on("click", function (e) {
    e.preventDefault();
    const url = decodeURIComponent(pageUrl);

    // Try to copy to clipboard
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard
        .writeText(url)
        .then(function () {
          alert("Link copied to clipboard! You can now share it on Instagram.");
        })
        .catch(function () {
          // Fallback for older browsers
          prompt("Copy this link to share on Instagram:", url);
        });
    } else {
      // Fallback for older browsers
      prompt("Copy this link to share on Instagram:", url);
    }
  });

  // Blog Filter and Search Functionality
  const $blogPosts = $(".blog-post-item");
  const $filterItems = $(".blog-filter-item");
  const $searchInput = $("#blog-search-input");
  const $noResultsMessage = $("#no-results-message");
  const $paginationContainer = $("#pagination-container");

  let currentCategory = "all";
  let currentSearchTerm = "";

  // Function to filter posts
  function filterPosts() {
    let visibleCount = 0;

    $blogPosts.each(function () {
      const $post = $(this);
      const categories = $post.data("categories")
        ? $post.data("categories").toString().split(",")
        : [];
      const title = $post.data("title") || "";
      const content = $post.data("content") || "";

      // Check category filter
      const categoryMatch =
        currentCategory === "all" || categories.includes(currentCategory);

      // Check search filter
      const searchMatch =
        currentSearchTerm === "" ||
        title.includes(currentSearchTerm.toLowerCase()) ||
        content.includes(currentSearchTerm.toLowerCase());

      // Show or hide post based on filters
      if (categoryMatch && searchMatch) {
        $post.removeClass("d-none");
        visibleCount++;
      } else {
        $post.addClass("d-none");
      }
    });

    // Show/hide no results message and pagination
    if (visibleCount === 0) {
      $noResultsMessage.removeClass("d-none");
      if ($paginationContainer.length) {
        $paginationContainer.addClass("d-none");
      }
    } else {
      $noResultsMessage.addClass("d-none");
      if ($paginationContainer.length) {
        $paginationContainer.removeClass("d-none");
      }
    }
  }

  // Category filter click handler
  $filterItems.on("click", function () {
    const $this = $(this);

    // Update active state
    $filterItems.removeClass("active");
    $this.addClass("active");

    // Get selected category
    currentCategory = $this.data("category");

    // Filter posts
    filterPosts();
  });

  // Search input handler with debounce
  let searchTimeout;
  $searchInput.on("input", function () {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function () {
      currentSearchTerm = $searchInput.val().toLowerCase();
      filterPosts();
    }, 300);
  });

  // Privacy Policy Accordion Functionality
  const $accordionHeaders = $(".pp-accordion-header");
  if ($accordionHeaders.length > 0) {
    console.log(
      "Privacy Policy Accordion: Found",
      $accordionHeaders.length,
      "accordion headers"
    );

    $accordionHeaders.on("click", function (e) {
      e.preventDefault();
      e.stopPropagation();

      const $header = $(this);
      const $accordionItem = $header.closest(".pp-accordion-item");
      const isActive = $accordionItem.hasClass("pp-active");

      console.log("Accordion clicked, isActive:", isActive);

      // Close all other accordions
      $(".pp-accordion-item").not($accordionItem).removeClass("pp-active");

      // Toggle current accordion
      if (isActive) {
        // Close current accordion
        $accordionItem.removeClass("pp-active");
        console.log("Accordion closed");
      } else {
        // Open current accordion
        $accordionItem.addClass("pp-active");
        console.log("Accordion opened");
      }
    });
  }

  // Privacy Policy Page - Table of Contents Navigation
  if ($(".pp-nav-link").length > 0) {
    console.log("Privacy Policy navigation initialized");

    // Smooth scroll for Table of Contents links
    $(".pp-nav-link").on("click", function (e) {
      e.preventDefault();

      const $link = $(this);
      const targetId = $link.attr("href");

      if (targetId && targetId !== "#") {
        const $target = $(targetId);

        if ($target.length) {
          const offsetTop = $target.offset().top - 100;

          $("html, body").animate(
            {
              scrollTop: offsetTop,
            },
            600,
            function () {
              // Update active link after scroll completes
              updatePrivacyPolicyActiveLink();
            }
          );
        }
      }
    });

    // Function to update active nav link based on scroll position
    function updatePrivacyPolicyActiveLink() {
      const scrollPos = $(window).scrollTop() + 200; // Offset for better detection
      let currentSection = "";

      $(".pp-content-block").each(function () {
        const $section = $(this);
        const sectionTop = $section.offset().top;
        const sectionBottom = sectionTop + $section.outerHeight();
        const sectionId = $section.attr("id");

        // Check if scroll position is within this section
        if (scrollPos >= sectionTop && scrollPos <= sectionBottom) {
          currentSection = sectionId;
        }
        // Also check if we're past the section start but before next section
        else if (scrollPos >= sectionTop && currentSection === "") {
          currentSection = sectionId;
        }
      });

      // Update active class
      $(".pp-nav-link").removeClass("pp-active");
      if (currentSection) {
        $(".pp-nav-link[href='#" + currentSection + "']").addClass("pp-active");
      }
    }

    // Update active link on scroll (with throttling)
    let scrollTimeout;
    $(window).on("scroll", function () {
      if (scrollTimeout) {
        clearTimeout(scrollTimeout);
      }
      scrollTimeout = setTimeout(function () {
        updatePrivacyPolicyActiveLink();
      }, 100);
    });

    // Update on page load
    updatePrivacyPolicyActiveLink();

    // Update after a short delay to account for animations
    setTimeout(function () {
      updatePrivacyPolicyActiveLink();
    }, 500);

    // Handle hash links on page load (for direct links to sections)
    if (window.location.hash) {
      setTimeout(function () {
        const targetId = window.location.hash;
        const $target = $(targetId);

        if ($target.length) {
          const offsetTop = $target.offset().top - 100;
          $("html, body").animate(
            {
              scrollTop: offsetTop,
            },
            600,
            function () {
              updatePrivacyPolicyActiveLink();
            }
          );
        }
      }, 500);
    }
  }
});

// 17.11.25
// Counter Animation for Stats
function animateCounter(element, target, duration = 2000) {
  const start = 0;
  const increment = target / (duration / 16);
  let current = start;

  const timer = setInterval(() => {
    current += increment;
    if (current >= target) {
      element.textContent = formatNumber(target);
      clearInterval(timer);
    } else {
      element.textContent = formatNumber(Math.floor(current));
    }
  }, 16);
}

function formatNumber(num) {
  if (num >= 1000000) {
    return (num / 1000000).toFixed(1) + "M+";
  } else if (num >= 1000) {
    return (num / 1000).toFixed(0) + "K+";
  }
  return num + "+";
}

// Intersection Observer for animations
const observerOptions = {
  threshold: 0.2,
  rootMargin: "0px 0px -100px 0px",
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add("aos-animate");

      // Animate counters when hero section comes into view
      if (entry.target.classList.contains("hero-section")) {
        const counters = entry.target.querySelectorAll(".stat-number");
        counters.forEach((counter) => {
          const target = parseInt(counter.getAttribute("data-count"));
          animateCounter(counter, target);
        });
      }
    }
  });
}, observerOptions);

// Observe all elements with data-aos attribute
const animatedElements = document.querySelectorAll("[data-aos]");
animatedElements.forEach((element) => observer.observe(element));

// Also observe hero section for counter animation
const heroSection = document.querySelector(".hero-section");
if (heroSection) {
  observer.observe(heroSection);
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      });
    }
  });
});

// Add parallax effect to hero gradient
window.addEventListener("scroll", () => {
  const scrolled = window.pageYOffset;
  const heroGradient = document.querySelector(".hero-gradient-bg");
  if (heroGradient) {
    heroGradient.style.transform = `translateY(${scrolled * 0.5}px)`;
  }
});

// Add hover effect to cards
const cards = document.querySelectorAll(
  ".mission-card, .value-card, .team-card"
);
cards.forEach((card) => {
  card.addEventListener("mouseenter", function () {
    this.style.transform = "translateY(-10px)";
  });

  card.addEventListener("mouseleave", function () {
    this.style.transform = "translateY(0)";
  });
});

// Timeline animation on scroll
const timelineItems = document.querySelectorAll(".timeline-item");
const timelineObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = "1";
        entry.target.style.transform = "translateX(0)";
      }
    });
  },
  {
    threshold: 0.3,
  }
);

timelineItems.forEach((item) => {
  item.style.opacity = "0";
  if (item.classList.contains("timeline-item:nth-child(odd)")) {
    item.style.transform = "translateX(-50px)";
  } else {
    item.style.transform = "translateX(50px)";
  }
  item.style.transition = "all 0.6s ease";
  timelineObserver.observe(item);
});

// Add loading animation
window.addEventListener("load", () => {
  document.body.style.opacity = "0";
  setTimeout(() => {
    document.body.style.transition = "opacity 0.5s ease";
    document.body.style.opacity = "1";
  }, 100);
});

// Add stagger animation delay for grid items
const addStaggerDelay = (selector, baseDelay = 0) => {
  const items = document.querySelectorAll(selector);
  items.forEach((item, index) => {
    item.style.animationDelay = `${baseDelay + index * 0.1}s`;
  });
};

addStaggerDelay(".value-card");
addStaggerDelay(".team-card");

// Navbar scroll effect (if you add a navbar later)
let lastScroll = 0;
window.addEventListener("scroll", () => {
  const currentScroll = window.pageYOffset;

  if (currentScroll > 100) {
    document.body.classList.add("scrolled");
  } else {
    document.body.classList.remove("scrolled");
  }

  lastScroll = currentScroll;
});

// Add ripple effect to buttons
document.querySelectorAll(".btn-cta, .social-link").forEach((button) => {
  button.addEventListener("click", function (e) {
    const rect = this.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    const ripple = document.createElement("span");
    ripple.style.cssText = `
      position: absolute;
      left: ${x}px;
      top: ${y}px;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.5);
      transform: translate(-50%, -50%);
      animation: ripple 0.6s ease-out;
    `;

    this.style.position = "relative";
    this.style.overflow = "hidden";
    this.appendChild(ripple);

    setTimeout(() => ripple.remove(), 600);
  });
});

// Add ripple animation
const style = document.createElement("style");
style.textContent = `
  @keyframes ripple {
    to {
      width: 300px;
      height: 300px;
      opacity: 0;
    }
  }
`;
document.head.appendChild(style);

// Lazy load images (for when you add actual images)
const lazyLoadImages = () => {
  const images = document.querySelectorAll("img[data-src]");
  const imageObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.dataset.src;
        img.removeAttribute("data-src");
        imageObserver.unobserve(img);
      }
    });
  });

  images.forEach((img) => imageObserver.observe(img));
};

lazyLoadImages();

// Add mouse parallax effect to hero section
const heroSection2 = document.querySelector(".hero-section");
if (heroSection2) {
  heroSection2.addEventListener("mousemove", (e) => {
    const { clientX, clientY } = e;
    const { innerWidth, innerHeight } = window;

    const xPos = (clientX / innerWidth - 0.5) * 20;
    const yPos = (clientY / innerHeight - 0.5) * 20;

    const gradient = heroSection2.querySelector(".hero-gradient-bg");
    if (gradient) {
      gradient.style.transform = `translate(${xPos}px, ${yPos}px)`;
    }
  });
}

console.log("About Us page loaded successfully!");
AOS.init({
  duration: 800,
  once: true,
  offset: 100,
  easing: "ease-out",
});

const ctaButton = document.querySelector(".pp-cta-button");
if (ctaButton) {
  ctaButton.addEventListener("click", () => {
    const contactSection = document.querySelector("#contact");
    if (contactSection) {
      const offsetTop = contactSection.offsetTop - 80;
      window.scrollTo({
        top: offsetTop,
        behavior: "smooth",
      });
    }
  });
}

let lastScrollTop = 0;
const sidebar = document.querySelector(".pp-sidebar-nav");

window.addEventListener("scroll", () => {
  const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

  if (window.innerWidth <= 991 && sidebar) {
    if (scrollTop > lastScrollTop && scrollTop > 100) {
      sidebar.style.transform = "translateY(-20px)";
      sidebar.style.opacity = "0.5";
    } else {
      sidebar.style.transform = "translateY(0)";
      sidebar.style.opacity = "1";
    }
  }

  lastScrollTop = scrollTop;
});

document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    const href = this.getAttribute("href");
    if (href !== "#" && href.length > 1) {
      e.preventDefault();
      const targetId = href;
      const targetSection = document.querySelector(targetId);

      if (targetSection) {
        const offsetTop = targetSection.offsetTop - 80;
        window.scrollTo({
          top: offsetTop,
          behavior: "smooth",
        });
      }
    }
  });
});

// Careers Page - Job Filter Functionality
jQuery(document).ready(function ($) {
  const $filterButtons = $(".career-filter-btn");
  const $jobCards = $(".career-job-card");

  if ($filterButtons.length > 0 && $jobCards.length > 0) {
    // Initialize job cards with transition styles
    $jobCards.each(function () {
      $(this).css({
        transition: "opacity 0.3s ease, transform 0.3s ease",
      });
    });

    // Filter button click handler
    $filterButtons.on("click", function () {
      const $button = $(this);
      const filter = $button.data("filter");

      // Update active state
      $filterButtons.removeClass("active");
      $button.addClass("active");

      // Filter job cards
      $jobCards.each(function () {
        const $card = $(this);
        const category = $card.data("category");

        if (filter === "all" || category === filter) {
          $card.css("display", "block");
          setTimeout(function () {
            $card.css({
              opacity: "1",
              transform: "translateY(0)",
            });
          }, 10);
        } else {
          $card.css({
            opacity: "0",
            transform: "translateY(20px)",
          });
          setTimeout(function () {
            $card.css("display", "none");
          }, 300);
        }
      });
    });
  }

  // Initialize AOS for careers page
  if ($(".career-hero-section").length > 0) {
    if (typeof AOS !== "undefined") {
      AOS.init({
        duration: 800,
        easing: "ease-in-out",
        once: true,
        offset: 100,
      });
    }
  }
});