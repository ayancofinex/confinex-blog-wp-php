// API Configuration
const API_CONFIG = {
  // Base URLs
  BASE_URL: "https://marketdata.cofinex.io",
  TRADING_URL: "https://india.cofinex.io",

  // API Endpoints
  ENDPOINTS: {
    SPOT_SUMMARY: "/spot/v1/summary",
    // Add more endpoints here as needed
    // FUTURES_SUMMARY: '/futures/v1/summary',
    // ORDERBOOK: '/spot/v1/orderbook',
  },

  // Request Configuration
  REQUEST_CONFIG: {
    method: "GET",
    headers: {
      "Content-Type": "application/json",
    },
    // Timeout in milliseconds
    timeout: 10000,
  },

  // Search Configuration
  SEARCH: {
    // Minimum characters to trigger search
    MIN_CHARS: 1,
    // Debounce delay in milliseconds
    DEBOUNCE_DELAY: 300,
    // Maximum results to display
    MAX_RESULTS: 10,
  },
};

// Helper function to build full API URL
API_CONFIG.getUrl = function (endpoint) {
  return this.BASE_URL + (this.ENDPOINTS[endpoint] || endpoint);
};

// Helper function to build trading pair URL
API_CONFIG.getTradingUrl = function (baseCurrency, quoteCurrency) {
  return `${this.TRADING_URL}/market/spot/${baseCurrency}-${quoteCurrency}/`;
};
