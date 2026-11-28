/**
 * BLe-Smart Shop — Main JS Entry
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
