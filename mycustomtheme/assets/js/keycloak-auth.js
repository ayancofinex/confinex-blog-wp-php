/**
 * Keycloak Authentication Manager
 * Handles all authentication operations including login, logout, token management
 */

const KeycloakAuth = (function () {
  "use strict";

  let keycloak = null;
  let isInitialized = false;
  let isInitializing = false;
  let authenticated = false;
  let userInfo = null;
  let tokenRefreshInterval = null;
  let authCheckInterval = null;
  let eventListeners = {
    onAuthSuccess: [],
    onAuthError: [],
    onAuthLogout: [],
    onTokenExpired: [],
    onReady: [],
  };

  // NOTE: No client-side token storage for security
  // Tokens are kept only in memory and managed by Keycloak's secure cookies

  /**
   * Initialize Keycloak instance
   * @returns {Promise<boolean>} Returns true if authenticated, false otherwise
   */
  async function init() {
    if (isInitialized) {
      console.log("[Keycloak] Already initialized");
      return authenticated;
    }

    if (isInitializing) {
      console.log("[Keycloak] Initialization in progress, waiting...");
      // Wait for initialization to complete
      return new Promise((resolve) => {
        const checkInterval = setInterval(() => {
          if (isInitialized) {
            clearInterval(checkInterval);
            resolve(authenticated);
          }
        }, 100);
      });
    }

    isInitializing = true;

    try {
      // Check if Keycloak library is loaded
      if (typeof Keycloak === "undefined") {
        throw new Error(
          "Keycloak library not loaded. Please include keycloak.js script."
        );
      }

      // Get configuration
      const config = KeycloakConfig.getConfig();
      const initOptions = KeycloakConfig.getInitOptions();

      console.log("[Keycloak] Initializing with config:", config);
      console.log(
        "[Keycloak] Using secure server-side session (no client-side token storage)"
      );

      // Create Keycloak instance
      keycloak = new Keycloak(config);

      // Set up event handlers before initialization
      setupEventHandlers();

      // Initialize Keycloak - will check SSO via Keycloak's secure cookies
      // Note: check-sso mode should NOT redirect, but if it does, errors will be caught
      // Add timeout to prevent long waits
      let authResult;
      try {
        // Set a timeout for init (2.5 seconds max)
        // If Keycloak takes too long, continue without blocking
        const initPromise = keycloak.init(initOptions);
        const timeoutPromise = new Promise((resolve) => 
          setTimeout(() => {
            console.warn("[Keycloak] Init taking too long - continuing without blocking");
            resolve(false);
          }, 2500)
        );
        
        authResult = await Promise.race([initPromise, timeoutPromise]);
        
        // If timeout won, keycloak might still be initializing in background
        // That's okay - we'll continue and let it finish async
      } catch (initError) {
        // Check if error is related to redirect_uri
        if (
          initError &&
          (initError.error === "invalid_request" ||
            (typeof initError === "string" &&
              initError.includes("redirect_uri")) ||
            (initError.message && initError.message.includes("redirect_uri")))
        ) {
          console.warn(
            "[Keycloak] Redirect URI error during init - this should not happen with check-sso mode"
          );
          console.warn("[Keycloak] Error details:", initError);
          // Continue with initialization - check-sso should work even if there's a redirect URI issue
          authResult = false;
          keycloak.authenticated = false;
        } else {
          throw initError; // Re-throw if it's a different error
        }
      }

      console.log("[Keycloak] Initialization result:", authResult);
      console.log("[Keycloak] Authenticated:", keycloak.authenticated);

      // Check for URL fragments (after redirect from Keycloak)
      // Note: Keycloak library should handle this automatically, but this is a fallback
      if (!keycloak.authenticated && typeof window !== "undefined") {
        const urlParams = new URLSearchParams(
          window.location.hash.substring(1)
        );
        const accessToken = urlParams.get("access_token");
        if (accessToken) {
          console.log(
            "[Keycloak] Found access token in URL hash (fallback detection)"
          );
          // Keycloak should have processed this, but if not, we'll mark as authenticated
          // The library will handle token storage internally
          keycloak.authenticated = true;
          // Clean up URL - remove hash fragment but preserve query parameters
          const cleanUrl =
            window.location.pathname + (window.location.search || "");
          window.history.replaceState({}, document.title, cleanUrl);
        }
      }

      // Check if we got a result (might be false if timeout occurred)
      if (authResult === false && !keycloak.authenticated) {
        // Timeout occurred or init returned false - set unauthenticated state
        authenticated = false;
      } else {
        authenticated = keycloak.authenticated || false;
      }
      
      isInitialized = true;
      isInitializing = false;

      // Start token refresh and auth check intervals
      startIntervals();

      // Trigger ready event immediately - don't wait for user info
      // This allows the page to show content faster
      triggerEvent("onReady", authenticated);
      
      // If Keycloak init timed out, it will continue in background
      // The auth check interval will pick up any changes later

      // Load user info in background (non-blocking)
      if (authenticated) {
        // Load user info asynchronously without blocking
        keycloak.loadUserInfo()
          .then((info) => {
            userInfo = info;
            console.log("[Keycloak] User info loaded:", userInfo);
            console.log(
              "[Keycloak] Session managed securely by Keycloak cookies"
            );
            triggerEvent("onAuthSuccess", userInfo);
          })
          .catch((error) => {
            console.error("[Keycloak] Failed to load user info:", error);
          });
      }

      return authenticated;
    } catch (error) {
      console.error("[Keycloak] Initialization failed:", error);
      isInitialized = false;
      isInitializing = false;
      triggerEvent("onAuthError", error);
      throw error;
    }
  }

  /**
   * Set up Keycloak event handlers
   */
  function setupEventHandlers() {
    if (!keycloak) return;

    keycloak.onAuthSuccess = function () {
      console.log(
        "[Keycloak] Auth success (session in secure Keycloak cookies)"
      );
      authenticated = true;
      keycloak.loadUserInfo().then((info) => {
        userInfo = info;
        triggerEvent("onAuthSuccess", userInfo);
      });
    };

    keycloak.onAuthError = function (errorData) {
      console.error("[Keycloak] Auth error:", errorData);
      authenticated = false;
      triggerEvent("onAuthError", errorData);
    };

    keycloak.onAuthRefreshSuccess = function () {
      console.log(
        "[Keycloak] Token refreshed successfully (secure cookies updated)"
      );
    };

    keycloak.onAuthRefreshError = function () {
      console.log("[Keycloak] Token refresh failed");
      authenticated = false;
    };

    keycloak.onAuthLogout = function () {
      console.log("[Keycloak] User logged out (secure cookies cleared)");
      authenticated = false;
      userInfo = null;
      triggerEvent("onAuthLogout");
    };

    keycloak.onTokenExpired = function () {
      console.log("[Keycloak] Token expired");
      triggerEvent("onTokenExpired");
      // Try to refresh token
      updateToken();
    };
  }

  /**
   * Start token refresh and auth check intervals
   */
  function startIntervals() {
    // Clear existing intervals
    stopIntervals();

    // Token refresh interval
    const refreshInterval = KeycloakConfig.getTokenRefreshInterval();
    tokenRefreshInterval = setInterval(() => {
      updateToken();
    }, refreshInterval);

    // Auth state check interval
    const checkInterval = KeycloakConfig.getAuthCheckInterval();
    authCheckInterval = setInterval(() => {
      checkAuthState();
    }, checkInterval);
  }

  /**
   * Stop all intervals
   */
  function stopIntervals() {
    if (tokenRefreshInterval) {
      clearInterval(tokenRefreshInterval);
      tokenRefreshInterval = null;
    }
    if (authCheckInterval) {
      clearInterval(authCheckInterval);
      authCheckInterval = null;
    }
  }

  /**
   * Update token if needed
   * @returns {Promise<boolean>}
   */
  async function updateToken() {
    if (!keycloak || !authenticated) return false;

    try {
      const minValidity = KeycloakConfig.getTokenMinValidity();
      const refreshed = await keycloak.updateToken(minValidity);
      if (refreshed) {
        console.log("[Keycloak] Token was successfully refreshed");
      }
      return refreshed;
    } catch (error) {
      console.error("[Keycloak] Failed to refresh token:", error);
      authenticated = false;
      return false;
    }
  }

  /**
   * Check authentication state
   */
  function checkAuthState() {
    if (!keycloak) return;

    const currentAuthState = keycloak.authenticated || false;
    if (currentAuthState !== authenticated) {
      console.log("[Keycloak] Auth state changed:", currentAuthState);
      authenticated = currentAuthState;

      if (authenticated) {
        keycloak.loadUserInfo().then((info) => {
          userInfo = info;
          triggerEvent("onAuthSuccess", userInfo);
        });
      } else {
        userInfo = null;
        triggerEvent("onAuthLogout");
      }
    }
  }

  /**
   * Login user
   * @param {Object} options - Login options
   * @returns {Promise<void>}
   */
  async function login(options = {}) {
    console.log("[Keycloak] Login requested");

    // Ensure Keycloak is initialized
    if (!isInitialized) {
      console.log("[Keycloak] Not initialized, initializing now...");
      await init();
    }

    // Check if already authenticated
    if (authenticated) {
      console.log("[Keycloak] User already authenticated");
      return;
    }

    if (!keycloak) {
      console.error("[Keycloak] Keycloak instance not available");
      return;
    }

    try {
      // Use current page URL for redirect - if base URL is whitelisted with wildcard (*),
      // all sub-paths should work automatically
      // Remove hash fragment if present to avoid issues
      const currentUrl = window.location.href.split("#")[0];
      const loginOptions = {
        redirectUri: currentUrl,
        ...options,
      };

      console.log(
        "[Keycloak] Redirecting to login page with redirect URI:",
        loginOptions.redirectUri
      );
      await keycloak.login(loginOptions);
    } catch (error) {
      console.error("[Keycloak] Login failed:", error);
      triggerEvent("onAuthError", error);
    }
  }

  /**
   * Logout user
   * @param {Object} options - Logout options
   * @returns {Promise<void>}
   */
  async function logout(options = {}) {
    console.log("[Keycloak] Logout requested");

    if (!keycloak) {
      console.error("[Keycloak] Keycloak instance not available");
      return;
    }

    try {
      // Use current page URL for logout - if base URL is whitelisted with wildcard (*),
      // all sub-paths should work automatically
      // Remove hash fragment if present
      const currentUrl = window.location.href.split("#")[0];
      const logoutOptions = {
        redirectUri: currentUrl,
        ...options,
      };

      authenticated = false;
      userInfo = null;
      stopIntervals();

      console.log(
        "[Keycloak] Logging out with redirect URI:",
        logoutOptions.redirectUri
      );
      await keycloak.logout(logoutOptions);
      triggerEvent("onAuthLogout");
    } catch (error) {
      console.error("[Keycloak] Logout failed:", error);
    }
  }

  /**
   * Check if user is authenticated
   * @returns {boolean}
   */
  function isAuthenticated() {
    return authenticated;
  }

  /**
   * Get user information
   * @returns {Object|null}
   */
  function getUserInfo() {
    return userInfo;
  }

  /**
   * Get access token
   * @returns {string|null}
   */
  function getToken() {
    return keycloak ? keycloak.token : null;
  }

  /**
   * Get Keycloak instance
   * @returns {Object|null}
   */
  function getInstance() {
    return keycloak;
  }

  /**
   * Register event listener
   * @param {string} event - Event name
   * @param {Function} callback - Callback function
   */
  function on(event, callback) {
    if (eventListeners[event]) {
      eventListeners[event].push(callback);
    }
  }

  /**
   * Unregister event listener
   * @param {string} event - Event name
   * @param {Function} callback - Callback function
   */
  function off(event, callback) {
    if (eventListeners[event]) {
      eventListeners[event] = eventListeners[event].filter(
        (cb) => cb !== callback
      );
    }
  }

  /**
   * Trigger event
   * @param {string} event - Event name
   * @param {*} data - Event data
   */
  function triggerEvent(event, data) {
    if (eventListeners[event]) {
      eventListeners[event].forEach((callback) => {
        try {
          callback(data);
        } catch (error) {
          console.error(`[Keycloak] Error in ${event} callback:`, error);
        }
      });
    }
  }

  // Public API
  return {
    init: init,
    login: login,
    logout: logout,
    isAuthenticated: isAuthenticated,
    getUserInfo: getUserInfo,
    getToken: getToken,
    getInstance: getInstance,
    updateToken: updateToken,
    on: on,
    off: off,
  };
})();

// Make available globally
if (typeof window !== "undefined") {
  window.KeycloakAuth = KeycloakAuth;
}
