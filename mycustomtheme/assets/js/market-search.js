/**
 * Market Search Module
 * Handles API calls and search functionality for trading pairs
 */

class MarketSearch {
  constructor() {
    this.marketData = [];
    this.isLoading = false;
    this.lastFetchTime = null;

    // DOM Elements
    this.$searchBox = null;
    this.$searchInput = null;
    this.$searchDropdown = null;
    this.$searchIcon = null;

    this.init();
  }

  /**
   * Initialize the search functionality
   */
  init() {
    // Wait for DOM to be ready
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", () => this.setup());
    } else {
      this.setup();
    }
  }

  /**
   * Setup DOM elements and event listeners
   */
  setup() {
    console.log("Market Search: Setup called");

    // Check if jQuery is available
    if (typeof jQuery === "undefined") {
      console.error("Market Search: jQuery is not loaded!");
      return;
    }

    // Check if API_CONFIG is available
    if (typeof API_CONFIG === "undefined") {
      console.error("Market Search: API_CONFIG is not loaded!");
      return;
    }

    console.log("Market Search: jQuery and API_CONFIG available");
    console.log("Market Search: API URL:", API_CONFIG.getUrl("SPOT_SUMMARY"));

    // Get all search boxes (desktop, tablet, and mobile modal)
    this.$searchBoxes = jQuery(".search-box");

    if (!this.$searchBoxes.length) {
      console.warn("Market Search: Search boxes not found");
      return;
    }

    console.log(
      "Market Search: Found",
      this.$searchBoxes.length,
      "search boxes"
    );

    // Load initial data
    console.log("Market Search: Starting initial data load...");
    this.loadMarketData();

    // Setup event listeners for each search box
    this.$searchBoxes.each((index, element) => {
      this.setupEventListeners(jQuery(element));
    });

    // Setup global click outside handler (only once)
    this.setupGlobalHandlers();
  }

  /**
   * Setup event listeners for a specific search box
   */
  setupEventListeners($searchBox) {
    const $searchInput = $searchBox.find('input[type="search"]');
    const $searchDropdown = $searchBox.find(".search-dropdown");
    const $searchIcon = $searchBox.find("i");

    console.log("Setting up search box:", {
      input: $searchInput.length,
      dropdown: $searchDropdown.length,
      icon: $searchIcon.length,
    });

    if (!$searchInput.length || !$searchDropdown.length) {
      console.warn("Search box missing elements");
      return;
    }

    let debounceTimer;

    // Search input event
    $searchInput.on("input", (e) => {
      clearTimeout(debounceTimer);
      const query = e.target.value.trim();

      if (query.length >= API_CONFIG.SEARCH.MIN_CHARS) {
        debounceTimer = setTimeout(() => {
          this.search(query, $searchBox);
        }, API_CONFIG.SEARCH.DEBOUNCE_DELAY);
      } else {
        this.hideDropdown($searchDropdown);
      }
    });

    // Focus event - show dropdown if there's a value
    $searchInput.on("focus", (e) => {
      const query = e.target.value.trim();
      if (query.length >= API_CONFIG.SEARCH.MIN_CHARS) {
        this.search(query, $searchBox);
      }
    });

    // Store references for loading state
    $searchBox.data("input", $searchInput);
    $searchBox.data("icon", $searchIcon);
    $searchBox.data("dropdown", $searchDropdown);
  }

  /**
   * Setup global event handlers (only once)
   */
  setupGlobalHandlers() {
    // Click outside to close all dropdowns
    jQuery(document).on("click", (e) => {
      if (!jQuery(e.target).closest(".search-box").length) {
        this.$searchBoxes.each((index, element) => {
          const $box = jQuery(element);
          const $dropdown = $box.data("dropdown");
          if ($dropdown) {
            this.hideDropdown($dropdown);
          }
        });
      }
    });
  }

  /**
   * Show loading state
   */
  showLoading() {
    this.isLoading = true;

    // Update all search boxes
    this.$searchBoxes.each((index, element) => {
      const $box = jQuery(element);
      const $input = $box.data("input");
      const $icon = $box.data("icon");

      if ($input) $input.attr("placeholder", "Loading...");
      if ($icon)
        $icon.removeClass("bi-search").addClass("bi-arrow-repeat spinner");
    });
  }

  /**
   * Hide loading state
   */
  hideLoading() {
    this.isLoading = false;

    // Update all search boxes
    this.$searchBoxes.each((index, element) => {
      const $box = jQuery(element);
      const $input = $box.data("input");
      const $icon = $box.data("icon");

      if ($input) $input.attr("placeholder", "Search trading pairs...");
      if ($icon)
        $icon.removeClass("bi-arrow-repeat spinner").addClass("bi-search");
    });
  }

  /**
   * Load market data from API (no caching)
   */
  async loadMarketData() {
    try {
      console.log("Market Search: loadMarketData() called");

      // Show loading state
      this.showLoading();
      console.log("Market Search: Loading state shown");

      // Fetch from API
      const url = API_CONFIG.getUrl("SPOT_SUMMARY");
      console.log("Market Search: Fetching from URL:", url);

      const response = await fetch(url, API_CONFIG.REQUEST_CONFIG);
      console.log("Market Search: Response received, status:", response.status);

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const result = await response.json();
      console.log("Market Search: Data received, code:", result.code);

      if (result.code === "200" && result.data) {
        // Filter out pairs with zero volume or price
        this.marketData = result.data.filter(
          (item) => item.last_price > 0 && item.base_volume > 0
        );

        console.log(
          "Market Search: Loaded",
          this.marketData.length,
          "trading pairs"
        );
        this.lastFetchTime = Date.now();
      } else {
        console.warn("Market Search: Unexpected response format", result);
      }

      this.hideLoading();
      console.log("Market Search: Loading complete");
    } catch (error) {
      console.error("Market Search: Error loading market data:", error);
      this.hideLoading();

      // Update all search boxes to show error
      if (this.$searchBoxes) {
        this.$searchBoxes.each((index, element) => {
          const $box = jQuery(element);
          const $input = $box.data("input");
          if ($input) $input.attr("placeholder", "Error loading data");
        });
      }

      // Retry after 5 seconds
      setTimeout(() => {
        this.loadMarketData();
      }, 5000);
    }
  }

  /**
   * Search through market data
   */
  search(query, $searchBox) {
    const $dropdown = $searchBox.data("dropdown");

    console.log(
      "Search called with query:",
      query,
      "Dropdown found:",
      !!$dropdown
    );

    if (!this.marketData.length) {
      console.log("No market data available");
      this.showDropdown([], $dropdown);
      return;
    }

    const searchQuery = query.toUpperCase();

    // Filter results
    const results = this.marketData
      .filter((item) => {
        const baseCurrency = item.base_currency.toUpperCase();
        const quoteCurrency = item.quote_currency.toUpperCase();
        const tradingPair = `${baseCurrency}/${quoteCurrency}`;

        return (
          baseCurrency.includes(searchQuery) ||
          quoteCurrency.includes(searchQuery) ||
          tradingPair.includes(searchQuery)
        );
      })
      .slice(0, API_CONFIG.SEARCH.MAX_RESULTS);

    console.log("Search results found:", results.length);
    this.showDropdown(results, $dropdown);
  }

  /**
   * Show dropdown with results
   */
  showDropdown(results, $dropdown) {
    if (!$dropdown) return;

    if (!results.length) {
      $dropdown
        .html(
          `
        <ul>
          <li class="search-dropdown-item text-center py-3">
            <span style="color: var(--text-secondary);">No results found</span>
          </li>
        </ul>
      `
        )
        .show();
      return;
    }

    const html = results.map((item) => this.createItemHtml(item)).join("");
    $dropdown.html(`<ul>${html}</ul>`).show();
  }

  /**
   * Hide dropdown
   */
  hideDropdown($dropdown) {
    if ($dropdown) {
      $dropdown.hide();
    }
  }

  /**
   * Create HTML for a single search result item
   */
  createItemHtml(item) {
    const tradingPair = `${item.base_currency}/${item.quote_currency}`;
    const tradingPairName = `${item.base_currency} / ${item.quote_currency}`;
    const lastPrice = parseFloat(item.last_price).toFixed(2);
    const priceChange = parseFloat(item.price_change_percent_24h);
    const priceChangeFormatted =
      priceChange >= 0
        ? `+${priceChange.toFixed(2)}%`
        : `${priceChange.toFixed(2)}%`;
    const priceChangeClass = priceChange >= 0 ? "text-success" : "text-danger";

    // Build URL
    const url = API_CONFIG.getTradingUrl(
      item.base_currency,
      item.quote_currency
    );

    return `
      <li class="search-dropdown-item">
        <a href="${url}">
          <div class="d-flex">
            <div class="col-8">
              <div class="trading-pairs">${tradingPair}</div>
              <div class="trading-pairs-name">${tradingPairName}</div>
            </div>
            <div class="col-4">
              <div class="last-price">${lastPrice}</div>
              <div class="price-change-percentage ${priceChangeClass}">
                ${priceChangeFormatted}
              </div>
            </div>
          </div>
        </a>
      </li>
    `;
  }

  /**
   * Refresh market data
   */
  refresh() {
    this.loadMarketData();
  }
}

// Initialize on page load
let marketSearch;
jQuery(document).ready(function ($) {
  console.log("Market Search: Initializing...");
  marketSearch = new MarketSearch();
  console.log("Market Search: Initialized successfully");
});

// Auto-refresh every 30 seconds
setInterval(() => {
  if (marketSearch && !marketSearch.isLoading) {
    marketSearch.loadMarketData();
  }
}, 30000);
