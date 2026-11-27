/**
 * ACMESGA 2K27 - Dynamic Subdirectory Base Path Resolver
 * Ensures zero broken links whether hosted at root domain (/) or college subdirectory (/ACMESGA/)
 */

(function () {
  'use strict';

  // Detect current execution context
  const path = window.location.pathname;
  let detectedBase = './';

  // Check if hosted under /ACMESGA/ or /ACMESGA-2027/ or /acmesga-website/ (case-insensitive)
  const acmesgaMatch = path.match(/^(.*\/acmesga[^\/]*\/)/i);
  if (acmesgaMatch) {
    detectedBase = acmesgaMatch[1];
  }

  window.ACMESGA_CONFIG = window.ACMESGA_CONFIG || {};
  window.ACMESGA_CONFIG.basePath = detectedBase;

  // Helper method to resolve URLs relative to detected base
  window.resolveUrl = function (relativeUrl) {
    if (!relativeUrl) return '';
    if (relativeUrl.startsWith('http://') || relativeUrl.startsWith('https://') || relativeUrl.startsWith('mailto:') || relativeUrl.startsWith('tel:') || relativeUrl.startsWith('#')) {
      return relativeUrl;
    }
    // Clean leading slash
    const cleanRel = relativeUrl.replace(/^\//, '');
    return window.ACMESGA_CONFIG.basePath + cleanRel;
  };
})();
