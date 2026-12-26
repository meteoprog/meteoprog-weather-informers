=== Weather Widget & Forecast by Meteoprog ===
Contributors: meteoprog
Tags: weather, weather widget, weather forecast, forecast, weather block
Requires at least: 4.9
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add live local weather widgets and weather forecasts to WordPress. Gutenberg, Elementor, shortcodes. Free, unlimited, no API limits.

== Description ==

**Meteoprog Weather Widget** adds live local weather and weather forecasts to your WordPress site. Show the weather for any city, or let the widget detect each visitor's location automatically.

Widgets are free, unlimited, and easy to embed using Gutenberg, Elementor, shortcodes, or legacy widgets.

👉 [Try the live demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/meteoprog/meteoprog-weather-informers/refs/heads/main/.wordpress-org/blueprints/blueprint.json) in your browser, no installation needed.

**Choose a weather widget for any place on your site:**

* **Maximum** — a detailed weather forecast, for example for a separate weather page.
* **Standard** — a weather block for posts, pages and sidebars.
* **Simple** — a tiny widget for a navigation bar or sidebar.

**Features:**

* Current weather, hourly and multi-day weather forecast.
* Temperature in °C or °F, wind, humidity, precipitation, pressure, UV index.
* Over 2,150,000 locations worldwide.
* 35+ widget languages, with automatic detection of the visitor's language.
* Your own style: size, colors, light or dark background, borders and shadows.
* Default widget: set it once in the admin, use it everywhere.
* Admin preview with "Copy" buttons for shortcodes and placeholders.
* Responsive admin interface (mobile-friendly).
* Loads asynchronously, and only on pages that contain a widget.
* ✅ Legacy support: works on WordPress 4.9+ and PHP 5.6+ (tested up to PHP 8.6).

You create and customize widgets in the free Meteoprog dashboard, where they are called **informers**. When you change a widget there, you do not need to edit your pages.

**Integrations:**

* ✅ **Gutenberg Block** — select a widget from the list in the block editor.
* ✅ **Elementor** — native widget in the Elementor editor.
* ✅ **Shortcodes Ultimate** — custom integration with dropdown and admin preview.
* ✅ **Shortcodes & Placeholders** — `[meteoprog_informer id="YOUR_INFORMER_ID"]` or `{meteoprog_informer_YOUR_INFORMER_ID}` for flexible embedding in content and templates.
* ✅ **Legacy Widget** — for WordPress 4.9–5.7 classic widget screens.
* ✅ **WP-CLI** — manage API keys, defaults, and cache from the command line.
* ✅ **REST API** — `/wp-json/meteoprog/v1/informers` (secured by `edit_posts`) for block integration.

**Development:**

The source code is available on [GitHub](https://github.com/meteoprog/meteoprog-weather-informers). The plugin is tested automatically on WordPress 4.9–7.2 and PHP 5.6–8.6. Issues and pull requests are welcome.

== Installation ==

1. Install the plugin via *Plugins → Add New* or upload it to `/wp-content/plugins/`, then activate it.
2. Get your free **Informer API key** at [https://billing.meteoprog.com/informer](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets).
3. Create a widget (informer) there. Its domain must exactly match the domain of your site, otherwise the widget is not displayed.
4. In WordPress, open *Settings → Meteoprog Widgets* and save the API key. Click *Refresh list* if you do not see your widget.
5. Insert the widget with the Gutenberg block, Elementor, Shortcodes Ultimate, Legacy Widget, a shortcode, or a placeholder.

== Frequently Asked Questions ==

= Do I need an API key? =
Yes. The plugin uses an **Informer API key**. It is **always free** and has **no usage limits**.

You can create it here:
[https://billing.meteoprog.com/informer](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets)

= Is this the same key as the Meteoprog Weather API? =
**No.** The Meteoprog Weather API uses a different key and requires a separate subscription. You do not need it for this plugin.

= How do I change the city, language or design of a widget? =
Edit the widget in the [Meteoprog dashboard](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets). You do not need to change anything on your pages.

= The widget does not appear on my site. What should I do? =
Check the most common causes:

* **Domain.** The widget must be created for exactly the same domain as your site. It does not work on another domain, for example on a local or staging copy.
* **API key and ID.** Your widget must be in the list in *Settings → Meteoprog Widgets*, and the ID on the page must be the same.
* **Cache.** Clear the page cache after you add a widget.
* **"Delay JavaScript" in optimization plugins.** The widget appears only after the first scroll, click or key press. To show it immediately, exclude `loader-fallback.js` and `cdn.meteoprog.net` from the delay.
* **Ad blockers.** They may block `cdn.meteoprog.net`.

See also the [extended troubleshooting guide on GitHub](https://github.com/meteoprog/meteoprog-weather-informers?tab=readme-ov-file#-the-widget-does-not-appear-on-my-site-what-should-i-do).

= What shortcodes are available? =
* `[meteoprog_informer id="YOUR_INFORMER_ID"]` — a specific widget.
* `[meteoprog_informer]` — the **default widget** from the plugin settings.

You can also use placeholders directly in post and page content:

* `{meteoprog_informer_YOUR_INFORMER_ID}` — a specific widget.
* `{meteoprog_informer}` — the **default widget**.

= Can I use multiple widgets? =
Yes. Create several informers and insert them with their IDs. To show the same weather twice on one page, create a second informer: each ID is displayed only once per page.

= What if I want one default widget everywhere? =
You can set a "Default Widget" in plugin settings. Then just use `[meteoprog_informer]` or `{meteoprog_informer}` without ID.

= Can I use it in the Gutenberg editor? =
Yes. Use the block **Meteoprog Weather Widget** from the *Widgets* category.

= Does it support Elementor? =
Yes. Use the native **Meteoprog Weather Widget** from the *Meteoprog Widgets* group in the Elementor panel.

= Does it support Shortcodes Ultimate? =
Yes. The plugin adds a *Meteoprog Weather* shortcode with a dropdown and live preview.

= Does it support the old "Legacy Widgets" system? =
Yes. On WordPress 4.9–5.7 add the widget via *Appearance → Widgets*. On WordPress 5.8+ we recommend the Gutenberg block.

= What PHP versions are supported? =
The plugin works with PHP versions from 5.6 up to 8.6 inclusive.

PHP 7.0 or newer is recommended. On PHP 5.6 the plugin can be used with old WordPress versions (4.9–5.1): WordPress 5.2 and newer checks the "Requires PHP" value and does not activate the plugin on PHP older than 7.0.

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

1. Live weather widgets in a post on the front end: Simple, Standard and Maximum templates, on desktop and mobile.
2. Step 1: design widgets for your site's domain in the free builder at billing.meteoprog.com: location, language, data, units, colors, size.
3. Step 2: Settings → Meteoprog Widgets. Save the free API key, choose a default widget, copy a shortcode or placeholder, preview a widget.
4. Step 3: the Meteoprog Weather Widget block and its widget selector. The editor shows an info card; the live widget is rendered on the front end.
5. Elementor widget with its settings panel. Also available: shortcode, Shortcodes Ultimate shortcode, placeholder in post content, legacy widget.
6. For developers: WP-CLI commands for the API key, default widget and cache, the `meteoprog_informer()` template tag, and the read-only REST list.

== Changelog ==

= 1.0.5 =
* 🐞 Fixed: weather widgets did not appear in classic (non-block) themes such as Twenty Twenty-One.
* 🛡 More robust with optimization and caching plugins that delay, reorder or block inline scripts.
* ⚡ Faster first widget display in classic themes (preconnect to the CDN).
* 📝 External Services and privacy text now mention Google Fonts used by the widget styles; new FAQ about Content Security Policy.
* 🆕 Confirmed full compatibility with WordPress 7.1 and 7.2 ("Tested up to" 7.2).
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

