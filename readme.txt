=== Weather Widget & Forecast by Meteoprog ===
Contributors: meteoprog
Tags: weather, weather widget, weather forecast, local weather, live weather
Requires at least: 4.9
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add live local weather widgets and forecasts to WordPress. Gutenberg, Elementor, shortcodes. Free, unlimited, no API limits.

== Description ==

Meteoprog Weather Widgets lets you add live local weather widgets and weather forecasts to your WordPress site.

Widgets are free, unlimited, and easy to embed using Gutenberg, Elementor, shortcodes, or legacy widgets.

**Features:**
* Easy setup with free informer API key.
* Widgets are fully customizable via Meteoprog dashboard.
* Supports Gutenberg block: **Meteoprog Weather Widget** (in the *Widgets* category).
* ✅ Legacy Widget (WordPress 4.9–5.7) for classic widget screen.
* Supports shortcodes:
  - `[meteoprog_informer id="YOUR_INFORMER_ID"]`
  - `[meteoprog_informer]` (uses default widget)
* Supports placeholders in content:
  - `{meteoprog_informer_YOUR_INFORMER_ID}`
  - `{meteoprog_informer}` (uses default widget)
* Default widget option: set once in admin, use everywhere.
* Admin preview with "Copy" buttons.
* Responsive admin interface (mobile-friendly).
* WP-CLI support for managing keys, defaults, and cache.
* ✅ Legacy support: works on WordPress 4.9+ and PHP 5.6+ (also tested on PHP 8.3–8.6).

**Integrations:**
* ✅ **Gutenberg Block** — modern block with dynamic informer selector (REST API).
* ✅ **Shortcodes Ultimate** — custom integration with dropdown and admin preview.
* ✅ **Elementor** — native widget in the Elementor editor.
* ✅ **Legacy Widget** — for WP 4.9–5.7 classic widget screens.
* ✅ **Shortcodes & Placeholders** — for flexible embedding in content and templates.
* ✅ **WP-CLI** — manage API keys, defaults, and cache from the command line.
* ✅ **REST API** — exposes `/wp-json/meteoprog/v1/informers` (secured by `edit_posts`) for block integration.

== Installation ==

1. Upload plugin to `/wp-content/plugins/` or install via Plugins → Add New.
2. Activate the plugin in the WordPress admin.
3. Go to *Settings → Meteoprog Widgets*.
4. Enter your **Informer API key** from [https://billing.meteoprog.com](https://billing.meteoprog.com/?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets).
5. Refresh the informer list.
6. Insert widgets with Gutenberg block, Elementor, Shortcodes Ultimate, Legacy Widget, shortcodes, or placeholders.

== Frequently Asked Questions ==

= Do I need an API key? =
Yes. This plugin uses a **separate Informer API key** for widgets.

It is **NOT the same** as the Meteoprog Weather API key.

Informer API keys are **always free** and have **no usage limits**.

You can create your free informer key here:
[https://billing.meteoprog.com/informer](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets)

= Where do I get the API key? =
You can generate a **widget (informer) API key** at [https://billing.meteoprog.com/informer](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets).

= Is this the same key as the Meteoprog Weather API? =
**No.**  
Informer API keys are **different**.  
The Meteoprog Weather API requires a separate subscription.  
Informer API keys are **free, unlimited, and without limits.**

= What shortcodes are available? =
You can use the following shortcodes:

* `[meteoprog_informer id="YOUR_INFORMER_ID"]`  
  → Embed a specific informer by its ID.

* `[meteoprog_informer]`  
  → Embed the **default informer** (set in plugin settings).

You can also use placeholders directly in post/page content:

* `{meteoprog_informer_YOUR_INFORMER_ID}`  
  → Replaced with the widget matching the ID.

* `{meteoprog_informer}`  
  → Replaced with the **default informer**.

= Does it support the old "Legacy Widgets" system? =
Yes. For older WordPress versions (4.9–5.7) the plugin registers a **Legacy Widget** that you can add via *Appearance → Widgets*.  
On modern WordPress (5.8+) we recommend using the **Gutenberg block (Meteoprog Weather Widget)**, but the Legacy Widget remains for maximum backward compatibility.

= What PHP versions are supported? =
The plugin works with PHP versions from 5.6 up to 8.3 inclusive.

= Can I use multiple widgets? =
Yes. Create multiple informers at [https://billing.meteoprog.com/informer](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets), then insert them with their IDs.

= What if I want one default widget everywhere? =
You can set a "Default Widget" in plugin settings. Then just use `[meteoprog_informer]` or `{meteoprog_informer}` without ID.

= Can I use it in the Gutenberg editor? =
Yes. Use the block **Meteoprog Weather Widget** from the *Widgets* category.

= Does it support Elementor? =
Yes. The plugin includes a **native Elementor widget** that you can insert from the Elementor panel.

= Does it support Shortcodes Ultimate? =
Yes. The plugin integrates with **Shortcodes Ultimate**, adding a custom *Meteoprog Weather* shortcode with a dropdown and live preview.

= The widget does not appear on my site. What should I do? =
For the most up-to-date troubleshooting guide (with screenshots, code examples, and plugin-specific tips),  
please refer to the extended documentation on GitHub:

👉 [https://github.com/meteoprog/meteoprog-weather-informers?tab=readme-ov-file#-the-widget-does-not-appear-on-my-site-what-should-i-do](https://github.com/meteoprog/meteoprog-weather-informers?tab=readme-ov-file#-the-widget-does-not-appear-on-my-site-what-should-i-do)

= Does it support WP-CLI? =
Yes. Example commands:

- `wp meteoprog-weather-informers set-key <key>` — set API key  
- `wp meteoprog-weather-informers get-key` — show current API key (masked)  
- `wp meteoprog-weather-informers set-default <id>` — set default informer  
- `wp meteoprog-weather-informers get-default` — show default informer  
- `wp meteoprog-weather-informers refresh` — clear cache and reload informers  
- `wp meteoprog-weather-informers clear-cache` — clear cache only  

= Will the informer slow down my site? =
The impact is minimal. Scripts are loaded only on pages that contain an informer.

The plugin enqueues a small **local script** `loader-fallback.js` in the footer.  
After the page has been parsed, it loads the Meteoprog `loader.js` from the CDN **asynchronously**, so it does not block rendering.  
The widgets appear after the main content, similar to YouTube or Twitter embeds.

The plugin also works with caching and optimization plugins (WP Rocket, LiteSpeed Cache, Autoptimize and others), including "delay JavaScript" modes. With such modes the widget may appear only after the first user interaction.

= My site uses a Content Security Policy (CSP). What should I allow? =
Allow the Meteoprog CDN and the web font it uses:

* `script-src` and `connect-src`: `https://cdn.meteoprog.net`
* `img-src`: `https://cdn.meteoprog.net`
* `style-src`: `'unsafe-inline'` (the widget styles are injected inline)
* `font-src`: `https://fonts.gstatic.com`

The plugin prints a small inline script with the informer IDs. If your policy blocks inline scripts, the widgets still load: the plugin also finds them on the page.  
To serve the loader from your own domain or proxy, use the `meteoprog_loader_url` filter.


= Development & Testing =

The source code is available on [GitHub](https://github.com/meteoprog/meteoprog-weather-informers).

This plugin is developed in the open and tested automatically via **GitHub Actions CI**.  
The continuous integration pipeline runs automated builds across multiple WordPress (4.9–7.2) and PHP (5.6–8.6) versions, ensuring full backward compatibility and stable operation on both legacy and modern environments.

We welcome issues and pull requests on GitHub.



== Privacy ==
This plugin itself does not collect or store any personal data. However, when the widget is displayed on the frontend, visitors’ browsers load the widget script from the Meteoprog CDN, which receives standard request information (IP address, User-Agent, Referrer).

The CDN may also set technical cookies required for content delivery or security. These cookies are managed by Meteoprog and are subject to their privacy policy.

This plugin adds a suggested section to WordPress's default Privacy Policy page, explaining what data is transmitted when widgets are displayed.

== Links ==
* [Meteoprog Homepage](https://www.meteoprog.com) — main weather portal
* [Meteoprog Informer Dashboard](https://billing.meteoprog.com/informer) — create and manage your free informers
* [GitHub repository](https://github.com/meteoprog/meteoprog-weather-informers)


== External Services ==

This plugin connects to the Meteoprog services to display widgets.

1. https://billing.meteoprog.com — used by the plugin to fetch your informer list via a secure API request (Authorization header with your informer API key and site domain).

2. https://cdn.meteoprog.net — the visitor’s browser loads a small JavaScript file from the Meteoprog CDN to render the widgets. As with any CDN, the visitor’s IP address and browser information are transmitted as part of the HTTPS request. This is standard browser behavior.

3. https://fonts.gstatic.com (Google Fonts) — the widget styles loaded from the Meteoprog CDN use the Roboto web font, so the visitor’s browser downloads font files from Google’s font servers. Google receives the visitor’s IP address and browser information as part of these requests. Google Privacy Policy: https://policies.google.com/privacy

The first two services are provided by Meteoprog and are subject to its terms and privacy policy:

* Terms of Use (User Agreement): https://billing.meteoprog.com/p/user_agreement
* Privacy Policy: https://billing.meteoprog.com/p/privacy_policy

No personal data is collected or stored by the plugin itself.
   

== Screenshots ==

1. Main settings screen: add your API key, create and preview weather informers.
2. Plugin interface in WordPress admin with shortcode and placeholder examples.


== Changelog ==

= 1.0.5 =
* 🐞 Fixed: weather widgets did not appear in classic (non-block) themes such as Twenty Twenty-One.
* 🛡 More robust with optimization and caching plugins that delay, reorder or block inline scripts.
* ⚡ Faster first widget display in classic themes (preconnect to the CDN).
* 📝 External Services and privacy text now mention Google Fonts used by the widget styles; new FAQ about Content Security Policy.
* 🆕 Confirmed full compatibility with WordPress 7.1 and 7.2.
* 🛠 Updated "Tested up to" to 7.2.
* ✅ Tested on PHP 8.5 and 8.6.
* 🔒 Data cleanup now uses prepared SQL queries; only the plugin's own cache entries are removed.
* 📝 Added Terms of Use and Privacy Policy links to the External Services section.

= 1.0.4 =
* 🆕 Confirmed full compatibility with WordPress 7.0.
* 🛠 Updated "Tested up to" to 7.0.

= 1.0.3 =
* 🆕 Confirmed full compatibility with WordPress 6.9.
* 🛠 Updated "Tested up to" to 6.9.
* 🔒 Disabled HTML editing mode in the block editor.
* 🧹 Internal cleanup for upcoming iframe mode.
* 🛡 Prefixed admin template variables for Plugin Check compliance.

= 1.0.2 =
* 🐞 Fixed issue where `[su_meteoprog_informer]` without an ID rendered an empty informer block when no default informer was set.
* ⚙️ Improved data layer generation — prevents empty IDs in `<head>` output.
* 🧹 Minor internal code cleanup for Shortcodes Ultimate integration.

= 1.0.1 =
* 🧩 Removed filtered 5-star reviews link (WP.org guideline compliance)
* ⚙️ Updated "Requires PHP" to 7.0 in plugin header and readme
* 🗒️ Added note explaining required `su_` prefix for Shortcodes Ultimate integration
* 🕹️ Maintains backward compatibility with PHP 5.6 (legacy mode)

= 1.0 =
* Initial release.
* ✅ Gutenberg block (**Meteoprog Weather Widget**) with REST API integration.
* ✅ Shortcodes Ultimate integration with dropdown and preview.
* ✅ Elementor widget integration.
* ✅ Legacy Widget, shortcode, and placeholder support.
* ✅ Default widget option.
* ✅ Responsive admin UI.
* ✅ WP-CLI integration (optional).
* ✅ REST API endpoint `/wp-json/meteoprog/v1/informers`.
* ✅ Legacy WordPress/PHP support (4.9+, PHP 5.6+; tested on PHP 8.3/8.4).

== Upgrade Notice ==

= 1.0.5 =
🐞 Fixes widgets not appearing in classic (non-block) themes. Compatibility update for WordPress 7.1 and 7.2.

= 1.0.4 =
Compatibility update for WordPress 7.0. No functional changes required.

= 1.0.3 =
Compatibility update for WordPress 6.9. No functional changes required.

= 1.0.2 =
🐞 Fixed issue with empty `[su_meteoprog_informer]` blocks when no default informer ID is configured.

= 1.0.1 =
🧩 Minor update for WordPress.org review compliance and metadata corrections.

= 1.0 =
First stable release.


