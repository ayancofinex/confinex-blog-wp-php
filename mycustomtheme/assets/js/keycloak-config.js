/**
 * Keycloak Configuration Module
 * Contains all Keycloak-related configuration settings
 */

const KeycloakConfig = (function() {
  'use strict';

  // Keycloak server and realm configuration
  const config = {
    url: 'https://auth.cofinex.io',
    // url: 'http://localhost:8080', // Uncomment for local development
    realm: 'Cofinex',
    clientId: 'cofinex-exchange'
  };

  // Keycloak initialization options
  const initOptions = {
    // Check for existing SSO session on page load (no redirect if not logged in)
    onLoad: 'check-sso',
    checkLoginIframe: false, // Disabled to avoid CSP issues
    pkceMethod: 'S256',
    responseMode: 'fragment',
    flow: 'standard',
    silentCheckSsoRedirectUri: undefined,
    enableLogging: true
  };

  /**
   * Get base redirect URI (origin only - whitelisted in Keycloak)
   * This ensures all redirects use the whitelisted base URL
   * @returns {string} Base redirect URI
   */
  function getBaseRedirectUri() {
    if (typeof window !== 'undefined') {
      return window.location.origin + '/';
    }
    return '/';
  }

  /**
   * Get the complete Keycloak configuration
   * @returns {Object} Keycloak configuration object
   */
  function getConfig() {
    return {
      url: config.url,
      realm: config.realm,
      clientId: config.clientId
    };
  }

  /**
   * Get initialization options
   * @returns {Object} Initialization options
   */
  function getInitOptions() {
    const options = { ...initOptions };
    
    // Do NOT set silentCheckSsoRedirectUri to avoid iframe CSP issues
    // This will use redirect-based SSO check instead
    
    return options;
  }

  /**
   * Get token refresh interval in milliseconds
   * @returns {number} Refresh interval (default: 60 seconds)
   */
  function getTokenRefreshInterval() {
    return 60000; // 60 seconds
  }

  /**
   * Get token minimum validity in seconds
   * @returns {number} Minimum validity (default: 70 seconds)
   */
  function getTokenMinValidity() {
    return 70;
  }

  /**
   * Get authentication state check interval in milliseconds
   * @returns {number} Check interval (default: 1 second)
   */
  function getAuthCheckInterval() {
    return 1000;
  }

  // Public API
  return {
    getConfig: getConfig,
    getInitOptions: getInitOptions,
    getBaseRedirectUri: getBaseRedirectUri,
    getTokenRefreshInterval: getTokenRefreshInterval,
    getTokenMinValidity: getTokenMinValidity,
    getAuthCheckInterval: getAuthCheckInterval
  };
})();

// Make available globally
if (typeof window !== 'undefined') {
  window.KeycloakConfig = KeycloakConfig;
}

