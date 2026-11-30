# Admin-managed banners, category filter, and CMS pages for the storefront

This branch wires up the new UX layer of the Blesmart storefront: a hero-banner carousel and promo-banner carousel driven by admin-managed records, DB-backed product categories with filter pills on the shop page, editable static pages (privacy policy, terms, about, delivery) via a Quill rich-text editor, and a handful of shop/cart/order fixes. The main risks are concentrated in two places: the CMS pipeline from admin editor to public page has no HTML sanitization, and the banner link-destination field accepts arbitrary strings including `javascript:` URIs.

**Watch for:**

- `javascript:` URI injection via banner `link_value` with `link_type=url` — confirmed exploitable, renders unfiltered in `<a href>` on the home page
- Stored XSS in admin page editor: `{!! old('content', $page->content) !!}` executes saved markup when any admin opens the edit view
- Raw `{!! $content !!}` on public pages with no server-side sanitization; Quill 1.3.7's `link` toolbar module does not block `javascript:` href values
- Direct `env()` call in `OrderController` breaks in production when config is cached

**Verdict**: NEEDS_CHANGES

---

## High-level view

The banner models (`HeroBanner`, `PromoBanner`) expose a computed `link_url` accessor that short-circuits for `link_type=tag|cat` through `route()` calls, but falls through to `$this->link_value` as-is for `link_type=url`. Validation only enforces `nullable|string|max:255` on that field — no format constraint. The home view renders both banner types as `<a href="{{ $banner->link_url }}">`, and while `{{ }}` escapes HTML entities, it doesn't neutralise a `javascript:` URI that contains no special HTML characters. Any admin who can reach the promo- or hero-banner edit forms can persist a XSS payload that fires for every home-page visitor.

The CMS pipeline for static pages stores Quill-generated HTML as-is (confirmed by the comment "HTML is saved directly" in the editor view) and re-emits it via `{!! $content !!}` both on the public pages and back into the admin edit form. Quill 1.3.7's `link` toolbar allows `javascript:` URIs without restriction, so a malicious link inserted through the editor — or injected via any earlier path — will execute when the edit view loads in an admin session.

The view composer in `AppServiceProvider` caches cart and wishlist data per request via the app container, but the `navCategories` query (`ProductCategory::ordered()->get()`) is built outside that cache and fires on every single view render including every `@include` partial. On the home page, which renders four product carousels each containing multiple `@include('partials._product-card')` calls, this fires the same categories query dozens of times per page load.

The `ShopController` search passes `$request->q` directly into a `LIKE "%{$q}%"` clause. PDO binding protects against SQL injection, but `%` and `_` in the search term are interpreted as wildcards rather than literals. A query consisting entirely of `%` characters degrades to a full-table scan on every LIKE column simultaneously. This is a performance attack surface, not a data-security one.

`OrderController::process()` calls `env('SHOP_WHATSAPP_NUMBER')` directly. In a production deployment where `php artisan config:cache` has run, `env()` returns `null` for all variables — the fallback phone number is then hardcoded into every order notification. The same controller leaks the current stock count of any product in a 422 error response body.

---

<details>
<summary>Issues (7)</summary>

1. **`javascript:` URI in banner hrefs** — `HeroBanner::getLinkUrlAttribute()` and `PromoBanner::getLinkUrlAttribute()` return `$this->link_value` raw for `link_type=url`. Validation has no URL format constraint. Add `'url'` rule (Laravel's built-in URL validator) or a regex that rejects non-HTTP(S) schemes to the `link_value` rule when `link_type` is `url`.

2. **Stored XSS in admin page editor** — `{!! old('content', $page->content) !!}` in `resources/views/admin/pages/edit.blade.php` renders saved HTML into the DOM when the edit view loads. Any `<script>` tag or `javascript:` link in the saved content executes in an admin session. Add DOMPurify client-side before initialising Quill, or strip on the server with HTMLPurifier before saving.

3. **Raw HTML on public pages without sanitization** — `{!! $privacy !!}`, `{!! $terms !!}`, `{!! $about !!}`, `{!! $delivery !!}` render DB content as markup with no server-side sanitization. Quill 1.3.7 permits `javascript:` hrefs via its `link` toolbar. Run content through HTMLPurifier (or `League\HTMLToMarkdown`) on save so the stored value is safe to emit raw.

4. **Quill CDN loaded without SRI** — `admin/pages/edit.blade.php` loads Quill 1.3.7 from `cdn.quilljs.com` without an `integrity` attribute. A CDN compromise would execute arbitrary JS in every admin page-editing session. Add `integrity="sha384-…"` and `crossorigin="anonymous"` to both the stylesheet `<link>` and the script `<script>` tags, or bundle Quill locally.

5. **`env()` in production-hostile path** — `OrderController::process()` calls `env('SHOP_WHATSAPP_NUMBER')` directly. With a cached config this returns `null` and the hardcoded fallback number is used silently. Move to a `config/services.php` entry and call `config('services.whatsapp.number')`.

6. **navCategories query not cached in view composer** — `AppServiceProvider` caches cart/wishlist data per request via the app container but runs `ProductCategory::ordered()->get()` on every view render outside that cache. On the home page this fires the same query for each partial include. Extend the same container-binding pattern to cover `navCategories`.

7. **Unescaped LIKE wildcards in shop search** — `ShopController::index()` builds `LIKE "%{$q}%"` from raw user input. `%` and `_` are not escaped, so a search string of `%%` or `____` forces a full-table scan on three columns simultaneously. Escape with `str_replace(['%', '_'], ['\\%', '\\_'], $q)` before interpolating.

</details>

---

<details>
<summary>Details</summary>

### `javascript:` URI injection via banner link destinations

Both `HeroBanner::getLinkUrlAttribute()` and `PromoBanner::getLinkUrlAttribute()` return `$this->link_value` as-is for `link_type=url`. The admin forms validate `link_value` as `nullable|string|max:255` with no URL scheme restriction.

The home view renders:

```blade
<a href="{{ $banner->link_url }}" class="hero-cta font-rubik">
```

`{{ }}` HTML-entity-encodes the value. `javascript:alert(1)` contains no HTML special characters, so it passes through unmodified and the browser executes the script on click. Any admin who can reach the banner edit forms — or whose session is hijacked — can ship a persistent XSS payload to every home-page visitor.

Add `Rule::when(fn($r) => $r->link_type === 'url', ['url'])` to the `link_value` validation rule. Laravel's `url` rule rejects any scheme other than `http`/`https`.

### Stored XSS in the admin page editor

`resources/views/admin/pages/edit.blade.php` initialises the Quill editor by injecting the saved content raw into a `<div>`:

```blade
<div id="quill-editor">{!! old('content', $page->content) !!}</div>
```

The browser parses this as live HTML before Quill attaches. Any `<script>` tag or event-handler attribute already in the content will execute in the admin's session on page load — full session context, CSRF token accessible via `window.App`, cookies in scope.

The public side (`{!! $privacy !!}` etc.) faces the same exposure for site visitors. The severity is lower there because only an authenticated admin can write the content, but any path that gets untrusted HTML into `site_pages.content` — including the Quill `javascript:` link issue above — becomes a site-wide XSS.

The standard fix is server-side sanitization on save. HTMLPurifier with a reasonable allow-list (the same elements Quill can produce: headings, paragraphs, lists, links with http/https only, bold, italic, underline) sanitizes the content once at write time, so reading and rendering are safe everywhere.

### `navCategories` query fires on every partial render

The view composer binds cart/wishlist state to the app container so it's computed once per request:

```php
if (! app()->bound($cacheKey)) {
    // ... DB queries
    app()->instance($cacheKey, compact(...));
}
$view->with(array_merge(app($cacheKey), compact('navCategories')));
```

`navCategories` is built outside that guard and fires fresh on every `$view->with()` call. Twenty products on the home page means twenty category queries. Extend the same container-binding guard to include `navCategories`.

### Unescaped LIKE wildcards in shop search

`ShopController::index()` builds:

```php
$sq->where('item_name', 'like', "%{$q}%")
   ->orWhere('item_brand', 'like', "%{$q}%")
   ->orWhere('item_description', 'like', "%{$q}%");
```

`%` and `_` in `$q` are interpreted as wildcards, not literals. A search string of `%` matches every row; `%a%b%c%` forces a multi-wildcard scan across three columns simultaneously. This is a performance attack surface, not a data-security one — PDO binding prevents SQL injection, but it doesn't escape LIKE metacharacters. Escape with `str_replace(['%', '_'], ['\\%', '\\_'], $q)` before interpolating.

### `env()` and stock disclosure in OrderController

`env('SHOP_WHATSAPP_NUMBER', '+237...')` returns `null` after `config:cache` runs in production, silently substituting the hardcoded number into every order notification. Move to a `config/services.php` entry and call `config('services.whatsapp.number')`.

The 422 error response from a stock failure exposes the product's current inventory count:

```php
throw new \Exception(
    ($product?->item_name ?? 'A product') .
    " only has {$product?->stock_quantity} unit(s) in stock."
);
```

This is returned verbatim in the JSON `error` field, telling any authenticated user the exact inventory count for any product they attempt to over-order. Return a generic "insufficient stock" message to the client and log the detail server-side.

### Test coverage shape

`tests/Feature/ShopTest.php` (97 lines added) covers category and tag filter routing, search, sort, and pagination — the happy paths for `ShopController`. Not tested: the LIKE wildcard edge case, the `brand` filter, results when `cat` slug doesn't exist in the DB (currently silently ignored, not 404), and anything from the new admin controllers (categories, promo banners, hero banners, page editor). The order processing path is also untested despite the stock-locking logic being new in this branch.

</details>

---

<details>
<summary>File map</summary>

| File                                                   | What changed                                                                         |
| ------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `app/Models/HeroBanner.php`                            | New model: `active` scope, `link_url` and `image_url` accessors                      |
| `app/Models/PromoBanner.php`                           | New model: same shape as HeroBanner, minus `label`/`description`/`theme`             |
| `app/Models/ProductCategory.php`                       | New model: slug auto-generation on create, `ordered()` scope, `products` relation    |
| `app/Models/SitePage.php`                              | New model: `getContent()` and `findBySlug()` helpers                                 |
| `app/Models/Product.php`                               | Added `category_id` to fillable, `category` relation, `formattedSavings` accessor    |
| `app/Http/Controllers/HomeController.php`              | Fetches and passes `heroBanners` and `promoBanners` to home view                     |
| `app/Http/Controllers/PageController.php`              | Loads four `SitePage` slugs and passes to two public views                           |
| `app/Http/Controllers/ShopController.php`              | New controller: search, category/tag/brand filters, sort, paginated product grid     |
| `app/Http/Controllers/Admin/CategoryController.php`    | New CRUD for product categories; slug generated on create only                       |
| `app/Http/Controllers/Admin/HeroBannerController.php`  | New CRUD with image upload and toggle endpoint                                       |
| `app/Http/Controllers/Admin/PromoBannerController.php` | New CRUD; identical image handling pattern to HeroBannerController                   |
| `app/Http/Controllers/Admin/PageController.php`        | New admin CRUD for site pages; content saved raw with no sanitization                |
| `app/Http/Controllers/OrderController.php`             | Stock-locking transaction; WhatsApp URL generation; stock count disclosure in 422    |
| `app/Http/Controllers/CartController.php`              | Adds `cart_total_quantity` (extra DB query) to updateQuantity response               |
| `app/Providers/AppServiceProvider.php`                 | View composer on `'*'`; request-scoped cart/wishlist cache; uncached `navCategories` |
| `routes/web.php`                                       | Adds shop, page, admin category/banner/page routes                                   |
| `resources/views/home/index.blade.php`                 | Hero and promo banner carousels; product section carousels                           |
| `resources/views/shop/index.blade.php`                 | New shop page with filter pills, brand select, paginated grid                        |
| `resources/views/pages/about-delivery.blade.php`       | Tabbed view, renders `{!! $about !!}` and `{!! $delivery !!}`                        |
| `resources/views/pages/privacy-terms.blade.php`        | Tabbed view, renders `{!! $privacy !!}` and `{!! $terms !!}`                         |
| `resources/views/admin/pages/edit.blade.php`           | Quill 1.3.7 editor; raw content in editor init; no SRI on CDN assets                 |
| `resources/views/admin/hero-banners/edit.blade.php`    | Banner create/edit form; link type/value UI                                          |
| `resources/views/admin/promo-banners/edit.blade.php`   | Same as hero banner form; gradient preview                                           |
| `database/migrations/*`                                | Migrations for site_pages, product_categories, promo_banners, hero_banners           |
| `tests/Feature/ShopTest.php`                           | Shop filter/search tests; no coverage for admin controllers or order processing      |

Full diff: `git diff main`

</details>
