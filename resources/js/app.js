/**
 * Blesmart — Main JS Entry
 *
 * Bootstrap 5 is imported here and exported to window so that
 * inline scripts (e.g. `new bootstrap.Modal(...)`) work without
 * needing a separate CDN script tag.
 *
 * jQuery, Owl Carousel JS and Isotope remain as CDN scripts in the
 * layout because they are synchronous dependencies of inline
 * <script> blocks that run during HTML parsing.  By the time any
 * event handler or $(document).ready() callback actually uses
 * `bootstrap`, this module has already executed (ES modules are
 * deferred and run before DOMContentLoaded).
 */
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// Initialise Bootstrap tooltips for any element that declares
// data-bs-toggle="tooltip" (e.g. the savings-badge on product cards).
// Re-runs after the DOM is fully built so carousel-rendered cards are covered too.
document.addEventListener('DOMContentLoaded', () => {
    const initTooltips = (root = document) =>
        root.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            // Avoid double-initialising if Owl clones the element
            if (! bootstrap.Tooltip.getInstance(el)) {
                new bootstrap.Tooltip(el, { trigger: 'hover focus' });
            }
        });

    initTooltips();

    // Owl Carousel fires 'initialized.owl.carousel' after it clones slides,
    // so re-scan when any carousel is ready.
    document.addEventListener('initialized.owl.carousel', () => initTooltips());
});
