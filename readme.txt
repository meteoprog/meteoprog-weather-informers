=== Weather Widget & Forecast by Meteoprog ===
Contributors: meteoprog
Tags: weather, weather widget, weather forecast, forecast, weather block
Requires at least: 4.9
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Local weather widget and weather forecast for any city or by visitor location. Gutenberg, Elementor, shortcode. Free with a free Meteoprog account.

== Description ==

**Meteoprog Weather Widget** adds live local weather and a weather forecast (hourly, and daily for up to 3 days) to your WordPress site. Show the weather for any of 2,150,000+ locations worldwide, or show each visitor the weather where they are, with no location permission pop-up.

It is the official weather plugin of [Meteoprog](https://www.meteoprog.com), a weather forecast service. You design a widget once in the Meteoprog widget builder. When you change it there later, it changes on every page of your site by itself: you do not need to edit your pages.

A hotel, an event page or a local news site can show the weather for its own town. A blog with readers in many places can show each visitor the weather where they are.

**What it costs:** nothing. The plugin, the Meteoprog account, the widgets and the API key for widgets (a code that connects the plugin to your account) are free, and the widgets have no usage limits. The Meteoprog site also sells a separate product for developers, the Meteoprog Weather API. Widgets do not need it.

**What you need:** a free Meteoprog account and the API key from it. The weather data is included: you do not need an account or a key from another weather data provider. You do not need any programming skills.

**Good to know:** the widget shows Meteoprog links and branding. They are part of the widget that Meteoprog delivers and cannot be removed. The plugin itself adds no links or credits to your site.

**How it works:**

1. **Design.** Create a widget in the free [Meteoprog widget builder](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets): choose the city, language, data and colors.
2. **Connect.** Copy your API key from your Meteoprog account and paste it on the plugin settings page (*Settings → Meteoprog Widgets*). Your widgets appear in WordPress.
3. **Insert.** Add a widget to any post, page or sidebar with a block, Elementor or a shortcode.

👉 [See example widgets on a demo site](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/meteoprog/meteoprog-weather-informers/refs/heads/main/.wordpress-org/blueprints/blueprint.json) in your browser, no installation needed.

**Three weather widget templates for any place on your site:**

* **Simple** — the current temperature and a weather icon, for a navigation bar or sidebar.
* **Standard** — the current weather with a text description, for posts, pages and sidebars.
* **Maximum** — hourly and daily (up to 3 days) weather forecasts with wind, humidity and other details, for a separate weather page.

**Features:**

* Current weather. In the Maximum template, also an hourly forecast with sunrise and sunset markers and a daily weather forecast for up to 3 days.
* Temperature in Celsius (°C) or Fahrenheit (°F), wind speed, humidity, chance of precipitation, pressure, UV index.
* The weather for one city, or for each visitor's own location (detected by IP address).
* 35+ widget languages (right-to-left Arabic included), with automatic detection of the visitor's language.
* Your own style: width from 140 to 500 pixels, text colors, light or dark icons, a solid background or one that changes with the weather and time of day, rounded corners, border and shadow.
* Several widgets on one page, each with its own widget ID (the same widget is shown only once per page).
* Minimal impact on page speed: the widget loads after your content (asynchronously), and only on pages that contain a widget.
* Default widget: choose it once on the plugin settings page, then use it on any page.
* The plugin settings page: a widget preview and buttons that copy the shortcode or the placeholder.
* Responsive: the plugin settings page also works on phones and tablets.
* ✅ Legacy support: works on WordPress 4.9+ and PHP 5.6+ (tested up to PHP 8.6).

In the Meteoprog widget builder, widgets are called **informers**. You will see this word on some plugin screens. It means the same thing.

**Ways to add a widget:**

* ✅ **Block editor (Gutenberg)** — add the *Meteoprog Weather Widget* block and choose a widget from the list.
* ✅ **Elementor** — add the *Meteoprog Weather Widget* from the *Meteoprog Widgets* group and choose a widget from the list.
* ✅ **Shortcode** — a short code in square brackets that you paste where the widget should be: `[meteoprog_informer id="YOUR_INFORMER_ID"]`. `YOUR_INFORMER_ID` is your widget ID. Copy the complete shortcode from the plugin settings page. It works in posts, pages and Text widgets.
* ✅ **Shortcodes Ultimate** — a *Meteoprog Weather* shortcode with a dropdown list of your widgets.
* ✅ **Legacy Widget** — for the classic widgets screen (WordPress 4.9–5.7, or newer versions with the Classic Widgets plugin).
* ✅ **Placeholder** — `{meteoprog_informer_YOUR_INFORMER_ID}`, typed directly in the text of a post or page. It works only there.

**Next step:** install the plugin and follow the steps in the Installation section. If you get stuck, widget support from Meteoprog is free: see "Where can I get help?" in the FAQ.

**For developers:**

* ✅ **Template tag** — `meteoprog_informer()` for theme templates.
* ✅ **WP-CLI** — commands to manage the API key, the default widget and the cache from the command line.
* ✅ **REST API** — `/wp-json/meteoprog/v1/informers`, a read-only list of your widgets for users who can edit posts (`edit_posts`). The block uses it.
* ✅ **Filter** — `meteoprog_loader_url` to serve the widget loader from your own domain or proxy.

**Development:**

The source code is available on [GitHub](https://github.com/meteoprog/meteoprog-weather-informers). Automated tests run on WordPress versions from 4.9 to 7.2 and PHP versions from 5.6 to 8.6. Issues and pull requests are welcome.

== Installation ==

1. In WordPress, open *Plugins → Add Plugin* (*Add New* in older versions), search for "Meteoprog", click *Install Now* and then *Activate*. Or upload the plugin folder to `/wp-content/plugins/` and activate it.
2. Create a free account in the [Meteoprog widget builder](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets). The address contains "billing", and the site also offers paid plans. They are for a different product, the Meteoprog Weather API. Widgets do not need a paid plan.
3. Create a widget there. Choose a template, a city and a language.
4. Where the builder asks for the domain (your site address), enter the full address with `https://`, for example `https://www.example.com`. To see your exact address, open *Settings → General* in WordPress and copy *Site Address (URL)*. The widget works only on that address.
5. Open your widget list at [https://billing.meteoprog.com/informers](https://billing.meteoprog.com/informers?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets) and copy the API key for widgets (the Informer API key). The builder also gives you HTML code for the widget. You do not need it in WordPress: the plugin adds the widget for you.
6. In WordPress, open *Settings → Meteoprog Widgets*. Scroll down to the *API Key* field, paste the key and click *Save API Key*. After saving, only part of the key is shown. If you see "Invalid API key", check that your account already has a widget (step 3): a key from an account without widgets is not accepted. For other causes, see the "Invalid API key" question in the FAQ.
7. Check the *Your Widgets (Informers)* list on the same page. Your widget is there with a green "Domain OK" mark. Click *Preview* in its row to see the live weather right away. If the widget is not in the list, click *Refresh list*. If it shows "Domain mismatch", see the FAQ.
8. Add the widget to a page. Open the page in the editor, click **+**, type "Meteoprog" and choose the *Meteoprog Weather Widget* block. The block has a list called *Select Meteoprog Weather Informer*. It is set to "Default widget (from settings)". Change it to the line that starts with your site address and ends with "[OK]". If there is no such line, go back to step 7. The editor shows an info card instead of the weather: this is normal. Publish the page (or save it, if it is already published).
9. Open the page on your site. The live weather widget appears there.

Instead of the block, you can use the shortcode. On the plugin settings page, click the *Shortcode* button in the *Copy* column, or select and copy the shortcode text next to it. Then paste it into a post, page or Text widget.

You can also use Elementor, Shortcodes Ultimate, the Legacy Widget or a placeholder: see "Ways to add a widget" in the Description.

== Frequently Asked Questions ==

= Is the plugin really free? =
Yes. The plugin, the Meteoprog account, the widgets and the API key for widgets are free, and the widgets have no usage limits. You do not need a paid plan. Paid plans at `billing.meteoprog.com` are for a different product, the Meteoprog Weather API.

The widget includes Meteoprog links and branding, for example the "METEOPROG.com" label at the bottom of the Standard and Maximum templates. They cannot be removed or replaced with your own branding.

= Why do I need an account on another site? =
The widgets are created and stored in the [Meteoprog widget builder](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets), not in WordPress. The free account keeps your widgets, and the API key lets the plugin list them in WordPress.

= What is an API key and where do I get it? =
It is a code that connects the plugin to your free Meteoprog account. Open your widget list at [https://billing.meteoprog.com/informers](https://billing.meteoprog.com/informers?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets) and copy the API key for widgets (the Informer API key). Then paste it on the plugin settings page (*Settings → Meteoprog Widgets*) and click *Save API Key*.

It is not the key for the paid Meteoprog Weather API. You do not need that one.

= How do I add a weather widget to a page, sidebar or footer? =
* **Block editor (Gutenberg):** click **+**, add the *Meteoprog Weather Widget* block from the *Widgets* category and choose your widget in the list inside the block.
* **Elementor:** add the *Meteoprog Weather Widget* from the *Meteoprog Widgets* group.
* **Sidebar or footer:** copy the shortcode from the plugin settings page. Open *Appearance → Widgets* and add a Shortcode block. On the classic widgets screen, add a Text widget instead. Paste the shortcode there. If your theme has no *Appearance → Widgets* menu, open *Appearance → Editor* and add the Shortcode block to the sidebar or footer there.
* **Classic editor or another page builder:** paste the same shortcode where the widget should be.

= I see an info card instead of the weather in the editor. Is something wrong? =
No. The block editor and Elementor show an info card with the text "Preview is visible only on frontend" (the frontend is the public side of your site). Visitors see the live widget on the published page. You can also preview a widget on the plugin settings page: the *Preview* button is shown for widgets with "Domain OK".

= What shortcodes and placeholders are available? =
* `[meteoprog_informer id="YOUR_INFORMER_ID"]` — shortcode, for posts, pages and Text widgets.
* `{meteoprog_informer_YOUR_INFORMER_ID}` — placeholder, only in the text of a post or page. In other places, use the shortcode.

Replace `YOUR_INFORMER_ID` with the widget ID shown on the plugin settings page, or copy the complete shortcode from that page.

Without an ID (`[meteoprog_informer]`, `{meteoprog_informer}`), both show the default widget.

= What is the default widget for? =
It is the widget shown wherever no specific widget is chosen: in a shortcode or placeholder without an ID, and with the "Default widget (from settings)" option in the block, Elementor and Shortcodes Ultimate. Choose it on the plugin settings page under *Default Widget* and click *Save*. If no default widget is chosen, nothing is shown in these places.

= How do I change the city, language or design of a widget? =
Edit the widget in the [Meteoprog widget builder](https://billing.meteoprog.com/informer?utm_source=wp-plugin&utm_medium=readme&utm_campaign=meteoprog-weather-widgets). You do not need to change anything on your pages.

The width of a widget is set in pixels, from 140 to 500. A flexible width (100%) is not available.

= Can the widget show the weather for the visitor's own location? =
Yes. In the builder, select "Location by visitor IP address". Each visitor then sees the weather for their own location. The location is found from the visitor's IP address, so it is approximate. The visitor is never asked to share a precise (GPS) location. You can also select "Auto-detect visitor language".

= Does the widget show a 7-day forecast, weather maps or alerts? =
No. The most detailed template, Maximum, shows an hourly forecast and a daily forecast for up to 3 days. The Simple and Standard templates show the current weather. No template has weather maps, precipitation radar, weather alerts, air quality data or a forecast for 7 days or more.

= Can I show more than one widget, for example for several cities? =
Yes. Create a separate widget for each city or design and insert each one. Each widget is shown only once on a page; to show the same weather twice, create a second widget.

A new widget can take up to 3 minutes to appear in the lists in WordPress. To see it at once, click *Refresh list* on the plugin settings page.

In WordPress, widgets are listed by domain and ID, not by name. The dropdown lists show only the beginning and the end of the ID. Use the *Preview* button on the plugin settings page to see which widget has which ID.

= Does it work with Elementor, Shortcodes Ultimate and other page builders? =
* **Elementor:** yes. Add the *Meteoprog Weather Widget* from the *Meteoprog Widgets* group in the Elementor panel.
* **Shortcodes Ultimate:** yes. The plugin adds a *Meteoprog Weather* shortcode with a dropdown list of your widgets. It inserts `[su_meteoprog_informer id="YOUR_INFORMER_ID"]`; without `id` the default widget is used. The live widget appears on the published page, not in the editor.
* **Other page builders:** yes, with the shortcode. Paste it into the page builder's shortcode or text element.

The plugin is tested with the block editor, Elementor and Shortcodes Ultimate.

= Can I use the Legacy Widget on the classic widgets screen? =
Yes. On WordPress 4.9–5.7, or on newer versions with the Classic Widgets plugin, add the *Meteoprog Weather Widget* in *Appearance → Widgets* and paste the widget ID from the plugin settings page into the *Informer ID* field. Leave the field empty to use the default widget. On WordPress 5.8 and newer, use a Shortcode block instead (see "How do I add a weather widget to a page, sidebar or footer?").

= The widget does not appear on my site. What should I do? =
Check the most common causes:

* **No widget chosen.** A block left on "Default widget (from settings)", or a shortcode without an ID, shows nothing until you choose a default widget on the plugin settings page (under *Default Widget*) and click *Save*.
* **Domain.** The plugin settings page must show "Domain OK" for the widget. For "Domain mismatch", see the separate question below. A widget does not work on another domain, for example on a local or test (staging) copy of the site.
* **API key and widget ID.** Your widget must be in the list on the plugin settings page, and the ID in your shortcode must match the ID in that list. Click *Refresh list* if you have just created the widget.
* **Same widget twice.** Each widget is shown only once on a page, sidebar and footer included. For a second copy, create a second widget.
* **Code shown as text.** First check on the *Plugins* screen that the plugin is active. If it is active and the page shows `[meteoprog_informer ...]`, the shortcode is in a place where WordPress does not run shortcodes. Put it in a Shortcode block or a Text widget. If the page shows `{meteoprog_informer...}`, the placeholder is outside the text of a post or page, or it has no real widget ID. Use the shortcode instead.
* **Cache.** If your site uses a caching plugin, or your hosting or CDN caches pages, clear that cache after you add a widget.
* **"Delay JavaScript" in optimization plugins.** With this option the widget may appear only after the visitor scrolls, clicks or presses a key. To show it immediately, exclude `loader-fallback.js` and `cdn.meteoprog.net` from the delay.
* **Ad blockers.** They may block `cdn.meteoprog.net`. Turn yours off and reload the page to check.

See also the [extended troubleshooting guide on GitHub](https://github.com/meteoprog/meteoprog-weather-informers?tab=readme-ov-file#-the-widget-does-not-appear-on-my-site-what-should-i-do).

= The plugin says "Invalid API key". What should I do? =
* Use the API key for widgets (the Informer API key), not the Meteoprog Weather API key.
* Create at least one widget in the builder first. A key from an account without widgets is not accepted.
* Copy the whole key, without spaces.
* Wait a few minutes and try again. The same message appears when your site cannot connect to `billing.meteoprog.com` or the service answers with an error. If that does not help, ask your hosting provider whether your site is allowed to connect to this address.

The messages "Failed to refresh informer list" and "No widgets found" have the same causes. They concern only the list in WordPress: widgets already on your pages stay where they are.

In the block editor, "Failed to load informers. Check your API key." means that the editor could not get the list from your own site, for example because a security plugin blocks the WordPress REST API. The key may be correct.

= What does "Domain mismatch" mean? =
The widget was created for a different address than this site. In WordPress, open *Settings → General* and find *Site Address (URL)*, for example `https://www.example.com`. Edit the widget in the builder and enter exactly this address, or create a new widget with it. Then click *Refresh list* on the plugin settings page.

The part after `https://` must match exactly: `www.example.com` and `example.com` are different. It does not matter whether the address starts with `http://` or `https://`. But an address saved without either of them (for example `www.example.com`) is shown as "Domain mismatch" on the plugin settings page: add `https://` in the builder.

If you created a new widget, it has a new ID. Choose the new widget in every block and Elementor widget, and replace the ID in every shortcode, placeholder and Legacy Widget. Where the default widget is used, just choose the new widget as the default widget on the plugin settings page. When you move your site to a new address, change the address of each widget in the builder in the same way.

= Will the widget slow down my site? =
The impact is minimal. The widget scripts load only on pages that contain a widget. Your content is displayed first and the widget appears after it, like an embedded YouTube video.

The plugin works with caching and optimization plugins (WP Rocket, LiteSpeed Cache, Autoptimize and others). For "Delay JavaScript" options, see "The widget does not appear on my site" above.

For developers: the plugin adds a small local script, `loader-fallback.js`, to the footer. After the page has been parsed, this script loads the Meteoprog `loader.js` from the CDN asynchronously, so it does not block rendering.

= What happens if Meteoprog is down? =
Your pages still load and show no error. Only the space for the widget stays empty until the service is available again.

During this time, some pages can take up to 15 seconds longer to load. This affects pages that contain the Elementor widget. If the Shortcodes Ultimate plugin is active, the delay can affect any page of the site. The block, the shortcode and the placeholder cause no delay. After a failed attempt the plugin waits 3 minutes before it tries again, so most page views are not delayed.

= Do I need to mention the widget in my privacy policy? =
We recommend it. The plugin itself does not collect or store any data about your visitors, but the widget is loaded from Meteoprog's servers and its font from Google Fonts. These services receive the visitor's IP address and browser information, and may receive the address of the page. Meteoprog may also set technical cookies. See "Privacy" and "External Services" at the end of the Description.

Privacy laws differ from place to place. Some require you to tell visitors about such services, or to ask for their consent before the widget loads. The plugin does not ask for consent: the widget loads as soon as the page is displayed.

The plugin adds suggested text to the WordPress Privacy Policy Guide (*Settings → Privacy*). Use it as a starting point and add the details from the "Privacy" section.

= What is left on my site after I delete the plugin? =
When you delete the plugin, its cache is removed. The API key and the default widget setting stay in the database, so you do not have to enter them again if you reinstall the plugin.

To remove them too, click the red *Delete Data* link under the plugin name on the *Plugins* screen and confirm with *Yes, delete everything*. Do this while the plugin is still active: the link disappears after deactivation.

Shortcodes in posts, pages and widgets, and placeholders in posts and pages, stay there and are shown as plain text. A Meteoprog block shows nothing, and the editor marks it as an unsupported block. Remove all of these by hand.

Your Meteoprog account and the widgets in it are not changed.

= What PHP versions are supported? =
The plugin works with PHP versions from 5.6 up to 8.6 inclusive. PHP 7.0 or newer is recommended.

On PHP 5.6, the plugin can be used only with old WordPress versions (4.9–5.1). WordPress 5.2 and newer reads the "Requires PHP" value and does not activate the plugin on PHP older than 7.0.

= For developers: how do I add a widget to a theme template? =
Use the template tag. It returns the widget HTML, so print it with `echo`:

`<?php if ( function_exists( 'meteoprog_informer' ) ) { echo meteoprog_informer( 'YOUR_INFORMER_ID' ); } ?>`

Without an ID, it returns the default widget. Call it before `wp_footer()`.

= For developers: does it support WP-CLI? =
Yes. Example commands:

* `wp meteoprog-weather-informers set-key <key>` — set the API key (it is saved without a check).
* `wp meteoprog-weather-informers get-key` — show the current API key (masked).
* `wp meteoprog-weather-informers set-default <id>` — set the default widget.
* `wp meteoprog-weather-informers get-default` — show the default widget.
* `wp meteoprog-weather-informers refresh` — clear the cache and reload the widget list.
* `wp meteoprog-weather-informers clear-cache` — clear the cache only.

= For developers: my site uses a Content Security Policy (CSP). What should I allow? =
Allow the Meteoprog CDN and the web font that the widget uses:

* `script-src` and `connect-src`: `https://cdn.meteoprog.net`
* `img-src`: `https://cdn.meteoprog.net data:`
* `style-src`: `'unsafe-inline'` (the widget styles are injected inline)
* `font-src`: `https://cdn.meteoprog.net https://fonts.gstatic.com`

The plugin prints small inline scripts: one with the loader address and one or two with the widget IDs. If your policy blocks inline scripts, the widgets still load: the plugin also finds them on the page.

To serve the loader from your own domain or proxy, use the `meteoprog_loader_url` filter. The new address is passed in an inline script, so this filter needs inline scripts to be allowed.

= Where can I get help? =
Ask in the plugin's [support forum](https://wordpress.org/support/plugin/meteoprog-weather-informers/) on WordPress.org. Widget support from Meteoprog is free too: you can send a request from your widget list (the Informers section of your Meteoprog account), and the support team will help you install and set up the widget. Developers can also open an issue on [GitHub](https://github.com/meteoprog/meteoprog-weather-informers/issues).

== Privacy ==
The plugin itself does not collect or store personal data about your visitors and sets no cookies. In the WordPress database it stores only your API key, the default widget setting and a short-lived cache of your widget list. To get your widget list, your site sends your API key, your site domain and the plugin version to Meteoprog.

When a widget is displayed on your site, the visitor's browser loads the widget from Meteoprog's servers (`cdn.meteoprog.net`) and the widget font from Google Fonts. The visitor's browser sends the visitor's IP address and browser information (User-Agent) directly to Meteoprog and Google, and may send the address of the page (Referrer). Requests to Meteoprog also contain the widget ID. If a widget uses "Location by visitor IP address", Meteoprog uses the IP address to choose the location for the forecast. The details for each service are in "External Services" below.

Meteoprog's servers may also set technical cookies in the visitor's browser. They are used for content delivery or security, are managed by Meteoprog and are covered by its privacy policy.

The plugin adds suggested text to the WordPress Privacy Policy Guide (*Settings → Privacy*). It is a short summary. Add the other details from this section yourself.

To remove the data stored by the plugin, see "What is left on my site after I delete the plugin?" in the FAQ.

== External Services ==

The plugin connects to the following external services to display widgets.

1. [Meteoprog account service](https://billing.meteoprog.com), https://billing.meteoprog.com — the plugin requests the list of your widgets from this service over HTTPS. This happens on the server in these cases: the API key is saved; an administrator opens the plugin settings page; a user who can edit posts uses the Meteoprog block in the block editor or opens the Elementor editor; the list is refreshed (the *Refresh list* button or the WP-CLI `refresh` command); a page with the Elementor widget is displayed. If the Shortcodes Ultimate plugin is active, it can also happen when any page of the site is requested. The response is cached for 3 minutes. The request contains your API key (in the Authorization header), your site domain (so that Meteoprog knows which site is asking) and the plugin version. It contains no data about your visitors.

2. Meteoprog CDN (Meteoprog's servers that deliver the widget), https://cdn.meteoprog.net — when a page with a widget is displayed, or when an administrator clicks *Preview* on the plugin settings page, the browser loads the widget script, styles and weather data from the Meteoprog CDN. The requests made by the widget script contain the widget ID. As with any CDN, the visitor's IP address and browser information are transmitted as part of the HTTPS request, and the address of the page may be transmitted too. If the widget uses "Location by visitor IP address", the IP address is used to choose the location. The CDN may set technical cookies (see "Privacy").

3. [Google Fonts](https://fonts.google.com), font files from https://fonts.gstatic.com — when a widget is displayed, the visitor's browser downloads the Roboto web font used by the widget styles from Google's font servers. Google receives the visitor's IP address and browser information as part of these requests, and may receive the address of the page.

The first two services are provided by Meteoprog and are subject to its terms and privacy policy:

* [Terms of Use (User Agreement)](https://billing.meteoprog.com/p/user_agreement)
* [Privacy Policy](https://billing.meteoprog.com/p/privacy_policy)

Google Fonts is provided by Google:

* [Google Fonts API Terms of Service](https://developers.google.com/fonts/terms)
* [Google Privacy Policy](https://policies.google.com/privacy)

== Links ==
* [Meteoprog homepage](https://www.meteoprog.com) — main weather portal
* [Meteoprog widget builder](https://billing.meteoprog.com/informer) — create and manage your free widgets
* [GitHub repository](https://github.com/meteoprog/meteoprog-weather-informers)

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

