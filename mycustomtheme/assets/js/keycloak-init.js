/**
 * Keycloak Simple Integration
 * Handles login/signup buttons with loading state to prevent UI flash
 */

(function () {
  "use strict";

  // Show full-page loader immediately (if not already shown by inline script)
  // This prevents page blinking during Keycloak session checks
  function ensureLoaderVisible() {
    const loader = document.getElementById("keycloak-page-loader");
    if (loader) {
      loader.classList.remove("hidden");
      loader.style.display = "flex";
    }
  }

  // Try to show loader immediately if DOM is already ready
  if (document.readyState === "loading") {
    // DOM is still loading, wait for it
    document.addEventListener("DOMContentLoaded", ensureLoaderVisible);
  } else {
    // DOM is already ready
    ensureLoaderVisible();
  }

  // Initialize when DOM is ready
  document.addEventListener("DOMContentLoaded", async function () {
    console.log("[Keycloak] Simple integration starting...");

    // Check if we're still initializing (from sessionStorage - survives refreshes)
    let isInitializing = false;
    try {
      isInitializing =
        sessionStorage.getItem("keycloak_initializing") === "true";
    } catch (e) {}

    // Set a maximum loader display time (3 seconds to cover multiple refreshes)
    // This ensures content shows even if Keycloak causes refreshes
    const loaderTimeout = setTimeout(() => {
      const loader = document.getElementById("keycloak-page-loader");
      if (loader && !loader.classList.contains("hidden")) {
        console.log(
          "[Keycloak] Hiding loader due to timeout - showing content"
        );
        showContent();
        hideFullPageLoader();
        // Show default buttons while Keycloak initializes in background
        showLoadingState();
        updateButtons();
      }
    }, 3000); // 3 seconds max to cover refreshes

    try {
      // Show loading state for buttons
      showLoadingState();

      // Initialize Keycloak in background (non-blocking)
      // Don't await - let it finish while content is visible
      KeycloakAuth.init()
        .then(() => {
          console.log("[Keycloak] Initialization completed");
          updateButtons();
        })
        .catch((error) => {
          console.error("[Keycloak] Init failed:", error);
          updateButtons();
        });

      // Listen for auth changes
      KeycloakAuth.on("onAuthSuccess", updateButtons);
      KeycloakAuth.on("onAuthLogout", updateButtons);

      // Hide full-page loader when Keycloak is ready (if it finishes quickly)
      KeycloakAuth.on("onReady", function () {
        clearTimeout(loaderTimeout); // Cancel the timeout if Keycloak finished fast
        updateButtons();
        // Show content and hide loader
        showContent();
        const loader = document.getElementById("keycloak-page-loader");
        if (loader && !loader.classList.contains("hidden")) {
          hideFullPageLoader();
        }
        // Clear initialization flag
        try {
          sessionStorage.removeItem("keycloak_initializing");
        } catch (e) {}
      });

      // Fallback: Hide loader after maximum wait time (3.5 seconds)
      // This ensures the loader doesn't stay forever even with refreshes
      setTimeout(() => {
        const loader = document.getElementById("keycloak-page-loader");
        if (loader && !loader.classList.contains("hidden")) {
          console.log("[Keycloak] Hiding loader - maximum wait time reached");
          showContent();
          hideFullPageLoader();
        }
        // Clear initialization flag
        try {
          sessionStorage.removeItem("keycloak_initializing");
        } catch (e) {}
      }, 3500);

      console.log("[Keycloak] Integration started (non-blocking)");
    } catch (error) {
      console.error("[Keycloak] Setup failed:", error);
      clearTimeout(loaderTimeout);
      // Even on error, show content, hide loader and show the buttons
      showContent();
      hideLoadingState();
      hideFullPageLoader();
      // Clear initialization flag
      try {
        sessionStorage.removeItem("keycloak_initializing");
      } catch (e) {}
    }
  });

  /**
   * Show full-page loader
   */
  function showFullPageLoader() {
    const loader = document.getElementById("keycloak-page-loader");
    if (loader) {
      loader.classList.remove("hidden");
      console.log("[Keycloak] Full-page loader shown");
    }
  }

  /**
   * Show page content (remove loading class from body)
   */
  function showContent() {
    const body = document.body;
    if (body) {
      body.classList.remove("keycloak-loading");
      console.log("[Keycloak] Content shown");
    }
  }

  /**
   * Hide full-page loader
   */
  function hideFullPageLoader() {
    const loader = document.getElementById("keycloak-page-loader");
    if (loader) {
      loader.classList.add("hidden");
      // Remove from DOM after transition completes (150ms matches CSS transition)
      setTimeout(() => {
        if (loader.parentNode) {
          loader.style.display = "none";
        }
      }, 150);
      console.log("[Keycloak] Full-page loader hidden");
    }
  }

  /**
   * Show loading state - hide auth buttons, show loading spinner
   */
  function showLoadingState() {
    // Hide all login/signup buttons during initialization
    const allAuthButtons = document.querySelectorAll(
      ".login-btn, .mobile-btn-login, .signup-btn, .mobile-signup-btn, .mobile-btn-signup"
    );

    allAuthButtons.forEach((button) => {
      button.style.opacity = "0";
      button.style.pointerEvents = "none";
    });

    // Add loading spinners
    const loginSignupContainers = document.querySelectorAll(".login-signup");
    loginSignupContainers.forEach((container) => {
      const spinner = document.createElement("div");
      spinner.className = "kc-loading-spinner";
      spinner.innerHTML = '<i class="bi bi-arrow-repeat"></i>';
      spinner.setAttribute("data-kc-spinner", "true");
      container.appendChild(spinner);
    });

    console.log("[Keycloak] Loading state shown");
  }

  /**
   * Hide loading state
   */
  function hideLoadingState() {
    // Remove spinners
    const spinners = document.querySelectorAll("[data-kc-spinner]");
    spinners.forEach((spinner) => spinner.remove());

    // Show appropriate buttons (will be filtered by updateButtons)
    const allAuthButtons = document.querySelectorAll(
      ".login-btn, .mobile-btn-login, .signup-btn, .mobile-signup-btn, .mobile-btn-signup"
    );

    allAuthButtons.forEach((button) => {
      button.style.opacity = "1";
      button.style.pointerEvents = "auto";
    });

    console.log("[Keycloak] Loading state hidden");
  }

  /**
   * Update login and signup buttons based on authentication state
   */
  function updateButtons() {
    const isAuthenticated = KeycloakAuth.isAuthenticated();

    // Hide loading state first
    hideLoadingState();

    // Handle Login Buttons
    updateLoginButtons(isAuthenticated);

    // Handle Signup Buttons
    updateSignupButtons(isAuthenticated);
  }

  /**
   * Update login buttons
   */
  function updateLoginButtons(isAuthenticated) {
    const loginButtons = document.querySelectorAll(
      ".login-btn, .mobile-btn-login"
    );

    loginButtons.forEach((button) => {
      // Remove old event listeners by cloning
      const newButton = button.cloneNode(true);
      button.parentNode.replaceChild(newButton, button);

      if (isAuthenticated) {
        // Show user icon with username tooltip
        const userInfo = KeycloakAuth.getUserInfo();
        const username = userInfo?.preferred_username || "Account";

        // Replace text with icon
        newButton.innerHTML =
          '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user h-4 w-4" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>';
        newButton.classList.add("user-profile-icon");
        newButton.style.display = "";

        // Add tooltip with username
        newButton.setAttribute("title", username);
        newButton.setAttribute("data-bs-toggle", "tooltip");
        newButton.setAttribute("data-bs-placement", "bottom");

        // Initialize Bootstrap tooltip if available
        if (typeof bootstrap !== "undefined" && bootstrap.Tooltip) {
          new bootstrap.Tooltip(newButton);
        }

        // Click = go to profile page
        newButton.addEventListener("click", function (e) {
          e.preventDefault();
          window.location.href = "https://india.cofinex.io/dashboard/";
        });

        // Right-click or long-press = logout option
        newButton.addEventListener("contextmenu", function (e) {
          e.preventDefault();
          if (confirm("Logout?")) {
            KeycloakAuth.logout();
          }
        });
      } else {
        // Show "Login"
        newButton.textContent = newButton.classList.contains("mobile-btn-login")
          ? "Log In"
          : "Login";
        newButton.classList.remove("user-profile-icon");
        newButton.removeAttribute("data-bs-toggle");
        newButton.removeAttribute("data-bs-placement");
        newButton.removeAttribute("title");
        newButton.style.display = "";

        // Click = login
        newButton.addEventListener("click", function (e) {
          e.preventDefault();
          KeycloakAuth.login();
        });
      }
    });
  }

  /**
   * Update signup buttons - hide when logged in
   */
  function updateSignupButtons(isAuthenticated) {
    const signupButtons = document.querySelectorAll(
      ".signup-btn, .mobile-signup-btn, .mobile-btn-signup"
    );

    signupButtons.forEach((button) => {
      if (isAuthenticated) {
        // Hide signup buttons when logged in
        button.style.display = "none";
        button.classList.add("d-none");
      } else {
        // Show signup buttons when not logged in
        button.style.display = "";
        button.classList.remove("d-none");
      }
    });
  }
})();
