# Changelog

All notable changes to **Meteoprog Weather Widget** will be documented in this file.  
This project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [v1.0.5] - 2026-12-27

* 🐞 Fixed: informers did not appear in classic (non-block) themes such as Twenty Twenty-One. The content is rendered after `wp_head` there, so the data layer was empty; IDs rendered after the `<head>` are now printed on `wp_footer` (priority 5, before footer scripts), each ID once per page. Covered by new tests in `tests/test-frontend.php`.
* 🛡 More robust with optimization / caching plugins (WP Rocket, Autoptimize, LiteSpeed Cache, etc.): `assets/js/loader-fallback.js` now waits for the DOM and adds every informer container found on the page to `window.meteoprogDataLayer` before loading the CDN loader, so widgets work even if inline scripts are delayed, reordered or blocked. The inline data layer push is now idempotent (no duplicate widgets).
* 🛡 `loader-fallback.js` rewritten: reads the config when the page is ready and falls back to the default loader URL on `window.load` if an optimizer delayed or blocked the inline config; an empty URL from `meteoprog_loader_url` still disables loading; the loader is inserted only once per page; only informer-ID-shaped container IDs are taken from the DOM; WordPress JS coding standards.
* 🔧 Loader config is printed with `wp_add_inline_script()` as `window.MeteoprogLoaderConfig` (instead of `wp_localize_script()` with a `var`), attached only once.
* 🔒 `build_html()` accepts only informer-ID-shaped values (`[A-Za-z0-9_-]{1,64}`), the same rule as in `loader-fallback.js`.
* ⚡ Classic themes: the first informer rendered after `wp_head` outputs a `preconnect` hint to the CDN (the head hint is only possible when informers are rendered before `wp_head`).
* 📝 readme.txt / privacy policy text: disclosed Google Fonts (`fonts.gstatic.com`) used by the widget styles; new FAQ entry about Content Security Policy; corrected the performance FAQ.
* 🆕 Confirmed full compatibility with WordPress 7.1 and 7.2.
* 🛠 Updated "Tested up to" to 7.2.
* ✅ Tested on PHP 8.5 and 8.6 (new Docker images, Makefile targets and CI jobs).
* 🔒 Uninstall / data removal: transient cleanup now uses `$wpdb->prepare()` with `$wpdb->esc_like()`; "_" is no longer treated as a LIKE wildcard, so unrelated options are never matched. Covered by new `tests/test-uninstall.php`.
* 🧪 Tests: `setAccessible()` is called only on PHP < 8.1 (deprecated in PHP 8.5).
* 📝 readme.txt: added Terms of Use and Privacy Policy links to the External Services section.
* 🧪 CI: added WordPress 7.1 / 7.2 to the test matrix; pinned WP-CLI 2.12.0 for the PHP 5.6 test image (WP-CLI 3.x requires PHP 7.2.24+).
* 📝 readme.txt rewritten for non-technical site owners: a plain-language description, step-by-step installation, 25 FAQ answers, and the Privacy and External Services sections. The Content Security Policy answer now also lists `data:` for `img-src` and the CDN for `font-src`.
* 🎨 WordPress.org page: new banner, animated icon and six screenshots (screenshots are now JPEG).
* 🌍 WordPress.org page: localized screenshots and banners for Dutch, Japanese, Polish, Romanian, Russian, Spanish, Turkish and Ukrainian.
* 📝 README.md and CONTRIBUTING.md rewritten; inaccurate descriptions of the tests and CI corrected.
* 🔧 CI: the manual assets workflow now removes obsolete files from the WordPress.org SVN assets directory and sets MIME types; WordPress 7.2 test targets use the final release instead of RC4; the test suite install is retried when a download is broken.

## [v1.0.4] - 2026-06-03

* 🆕 Confirmed full compatibility with WordPress 7.0.
* 🛠 Updated "Tested up to" to 7.0.

## [v1.0.3] - 2025-12-12

* 🆕 Confirmed full compatibility with WordPress 6.9.
* 🛠 Updated "Tested up to" to 6.9.
* 🔒 Disabled HTML editing mode in the block editor.
* 🧹 Internal cleanup for upcoming iframe mode.
* 🛡 Prefixed admin template variables for Plugin Check compliance.

## [v1.0.2] - 2025-10-29
* 🐞 Fixed issue where `[su_meteoprog_informer]` without an ID rendered an empty informer block when no default informer was set.
* ⚙️ Improved data layer generation — prevents empty IDs in `<head>` output.
* 🧹 Minor internal code cleanup for Shortcodes Ultimate integration.

## [v1.0.1] - 2025-10-27
* 🧩 Removed filtered 5-star reviews link (WP.org guideline compliance)
* ⚙️ Updated "Requires PHP" to 7.0 in plugin header and readme
* 🗒️ Added note explaining required `su_` prefix for Shortcodes Ultimate integration
* 🕹️ Maintains backward compatibility with PHP 5.6 (legacy mode)

## [v1.0] - 2025-10-19
### Added
- Initial public release.
- ✅ Gutenberg block (**Meteoprog Weather Widget**) with REST API integration.
- ✅ Elementor widget with live informer selector.
- ✅ Shortcodes Ultimate integration with dropdown and preview.
- ✅ Legacy widget for WP 4.9–5.7.
- ✅ Shortcodes and placeholders support.
- ✅ Admin page with API key, informer list, and default widget option.
- ✅ WP-CLI integration (set/get key, clear cache, etc.).
- ✅ REST API endpoint `/wp-json/meteoprog/v1/informers`.
- ✅ Responsive admin UI.
- ✅ Full backward compatibility (WordPress 4.9+, PHP 5.6+; tested up to PHP 8.4).
- ✅ Automated CI/CD: PHPUnit, PHPCS (WPCS), Plugin Check, multi-version testing.

---

[v1.0.5]: https://github.com/meteoprog/meteoprog-weather-informers/releases/tag/v1.0.5
[v1.0.4]: https://github.com/meteoprog/meteoprog-weather-informers/releases/tag/v1.0.4
[v1.0.3]: https://github.com/meteoprog/meteoprog-weather-informers/releases/tag/v1.0.3
[v1.0.2]: https://github.com/meteoprog/meteoprog-weather-informers/releases/tag/v1.0.2
[v1.0.1]: https://github.com/meteoprog/meteoprog-weather-informers/releases/tag/v1.0.1
[v1.0]: https://github.com/meteoprog/meteoprog-weather-informers/releases/tag/v1.0
