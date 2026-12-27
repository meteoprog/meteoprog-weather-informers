# Meteoprog Weather Widget for WordPress

[![Meteoprog Weather Widget: build your own weather widget for WordPress](.wordpress-org/banner-1544x500.png)](https://wordpress.org/plugins/meteoprog-weather-informers/)

[![WordPress.org version](https://img.shields.io/wordpress/plugin/v/meteoprog-weather-informers?label=WordPress.org)](https://wordpress.org/plugins/meteoprog-weather-informers/)
[![Tested up to WordPress](https://img.shields.io/wordpress/plugin/tested/meteoprog-weather-informers?label=WordPress)](https://wordpress.org/plugins/meteoprog-weather-informers/)
[![PHP 5.6 to 8.6](https://img.shields.io/badge/PHP-5.6%20--%208.6-777bb3.svg?logo=php)](#requirements)
[![CI/CD](https://github.com/meteoprog/meteoprog-weather-informers/actions/workflows/ci.yml/badge.svg)](https://github.com/meteoprog/meteoprog-weather-informers/actions/workflows/ci.yml)
[![License: GPL v2 or later](https://img.shields.io/badge/License-GPLv2%2B-blue.svg)](license.txt)

**Meteoprog Weather Widget** is a free WordPress weather plugin. It adds live local weather and a weather forecast (hourly, and daily for up to 3 days) to a site with a Gutenberg block, an Elementor widget or a shortcode. It shows the weather for any of 2,150,000+ locations worldwide, or shows each visitor the weather where they are, with no location permission pop-up.

It is the official weather plugin of [Meteoprog](https://www.meteoprog.com), a weather forecast service. The plugin, the Meteoprog account and the widgets are free, the widgets have no usage limits, and the weather data is included: no key from another weather provider is needed.

[![Install from WordPress.org](https://img.shields.io/badge/Install%20from%20WordPress.org-21759B?logo=wordpress&logoColor=white&style=for-the-badge)](https://wordpress.org/plugins/meteoprog-weather-informers/) [![Try the live demo](https://img.shields.io/badge/Try%20the%20live%20demo-3858E9?logo=wordpress&logoColor=white&style=for-the-badge)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/meteoprog/meteoprog-weather-informers/refs/heads/main/.wordpress-org/blueprints/blueprint.json)

Or install it inside your WordPress admin: open *Plugins → Add Plugin*, search for "Meteoprog", click *Install Now* and then *Activate*. The demo opens in WordPress Playground, in your browser: nothing to install.

**Site owners:** the [plugin page on WordPress.org](https://wordpress.org/plugins/meteoprog-weather-informers/) has the full description, the installation steps and the FAQ. The widget does not appear? Go to [troubleshooting](#-the-widget-does-not-appear-on-my-site-what-should-i-do). The rest of this page is for developers and contributors.

![Weather widgets in a post: Simple, Standard and Maximum templates, on desktop and mobile](.wordpress-org/screenshot-1.jpg)

## Contents

- [How it works](#how-it-works)
- [Ways to add a widget](#ways-to-add-a-widget)
- [For developers](#for-developers)
- [Requirements](#requirements)
- [Development](#development)
- [Continuous integration and releases](#continuous-integration-and-releases)
- [Translations](#translations)
- [Troubleshooting](#-the-widget-does-not-appear-on-my-site-what-should-i-do)
- [Privacy and external services](#privacy-and-external-services)
- [Support](#support)
- [License](#license)

## How it works

1. **Design.** Create a widget in the free [Meteoprog widget builder](https://billing.meteoprog.com/informer?utm_source=github&utm_medium=readme&utm_campaign=meteoprog-weather-widgets): choose the city, language, data and colors. Enter your site address there: a widget works only on the site it was created for.
2. **Connect.** Copy the API key for widgets (a code that connects the plugin to your account) from your Meteoprog account and paste it on the plugin settings page (*Settings → Meteoprog Widgets*). Your widgets appear in the list on that page.
3. **Insert.** Add a widget to a post, page or sidebar with a block, Elementor or a shortcode.

| 1. Design | 2. Connect | 3. Insert |
|---|---|---|
| ![Design a widget in the Meteoprog builder](.wordpress-org/screenshot-2.jpg) | ![The plugin settings page with the API key and the widget list](.wordpress-org/screenshot-3.jpg) | ![The Meteoprog Weather Widget block in the editor](.wordpress-org/screenshot-4.jpg) |

When you change a widget in the builder later, it changes on every page by itself.

Three templates (Simple, Standard, Maximum), 35+ widget languages, Celsius or Fahrenheit, your own colors and width.

Good to know before you start:

- The widget shows Meteoprog links and branding. They are part of the widget and cannot be removed. The plugin itself adds no links to your site.
- The daily forecast covers up to 3 days. Weather maps, radar and alerts are not part of the widget.
- The builder address contains "billing", and the Meteoprog site also sells a separate product for developers, the Meteoprog Weather API. Widgets do not need it.
- In the Meteoprog builder and on some plugin screens, widgets are called **informers**. The word means the same thing.

## Ways to add a widget

| Where | How |
|---|---|
| Block editor (Gutenberg) | The *Meteoprog Weather Widget* block with a list of your widgets |
| Elementor | The *Meteoprog Weather Widget* in the *Meteoprog Widgets* group |
| Shortcode | `[meteoprog_informer id="YOUR_INFORMER_ID"]`, or `[meteoprog_informer]` for the default widget |
| Shortcodes Ultimate | The *Meteoprog Weather* shortcode, `[su_meteoprog_informer id="YOUR_INFORMER_ID"]` |
| Placeholder in post or page text | `{meteoprog_informer_YOUR_INFORMER_ID}`, or `{meteoprog_informer}` for the default widget |
| Classic widgets screen | The Legacy Widget (WordPress 4.9–5.7, or newer versions with the Classic Widgets plugin) |
| Theme template | The `meteoprog_informer()` template tag, see below |

`YOUR_INFORMER_ID` is the widget ID, for example `4652b306-9784-43fa-8aab-641f48e89659`. The plugin settings page has buttons that copy the complete shortcode or placeholder.

A widget is shown only once on a page. For a second copy, create a second widget.

![Elementor widget, shortcode, placeholder and Legacy Widget](.wordpress-org/screenshot-5.jpg)

## For developers

### Template tag

`meteoprog_informer()` returns the widget HTML, so print it with `echo`. Without an ID it returns the default widget. Call it before `wp_footer()`.

```php
<?php
if ( function_exists( 'meteoprog_informer' ) ) {
	echo meteoprog_informer( 'YOUR_INFORMER_ID' );
}
```

### WP-CLI

```bash
wp meteoprog-weather-informers set-key <key>      # set the API key (saved without a check)
wp meteoprog-weather-informers get-key            # show the current API key (masked)
wp meteoprog-weather-informers set-default <id>   # set the default widget
wp meteoprog-weather-informers get-default        # show the default widget
wp meteoprog-weather-informers refresh            # clear the cache and reload the widget list
wp meteoprog-weather-informers clear-cache        # clear the cache only
```

### REST API

`GET /wp-json/meteoprog/v1/informers` returns the list of your widgets. It is read-only and available to logged-in users who can edit posts (`edit_posts`). Each item has `informer_id` and `domain`. The block uses this route. It is not listed in the REST index.

### Filters

| Filter | What it changes |
|---|---|
| `meteoprog_loader_url` | The address of the widget loader (default: `https://cdn.meteoprog.net/informerv4/1/loader.js`), for example to serve it from your own domain or proxy |
| `meteoprog_loader_version` | The version value passed with the loader address (default: the plugin version). Reserved: the loader does not use it yet |
| `meteoprog_debug_mode` | Switches the local debug mode, in which the widget list comes from built-in sample data instead of a request to Meteoprog (for development only) |

### How the widget loads

For each widget the plugin prints a container, `<div id="meteoprogData_{id}">`, and adds a small local script, `assets/js/loader-fallback.js`, to the footer. After the page has been parsed, this script finds the containers and loads the Meteoprog loader from `cdn.meteoprog.net` asynchronously, so it does not block rendering. Scripts are added only on pages that contain a widget.

## Requirements

- **WordPress:** 4.9–7.2.
- **PHP:** the code runs on 5.6–8.6 and is tested on 5.6, 7.4, 8.1 and 8.3–8.6. The plugin header says `Requires PHP: 7.0`, so WordPress 5.2 and newer does not activate it on older PHP. PHP 5.6 works only with WordPress 4.9–5.1.
- A free Meteoprog account and its API key for widgets.

## Development

You need Docker, `make`, a Unix shell (Linux or macOS) and an internet connection: every run rebuilds part of the PHP image and downloads WordPress and PHPUnit. No local PHP, Composer or WordPress is required. Run the commands from the repository root; results are printed to the terminal.

### Repository layout

```
.
├── meteoprog-weather-informers.php   # Plugin header and version
├── plugin.php                        # Bootstrap
├── includes/                         # Classes: admin, API, block, CLI, Elementor, front end,
│                                     # legacy widget; helper functions; Shortcodes Ultimate
├── views/                            # Admin page templates
├── assets/                           # JS and CSS: admin page, block, front-end loader
├── languages/                        # POT template (translations: translate.wordpress.org)
├── tests/                            # PHPUnit tests
├── docker/                           # Dockerfiles for PHP 5.6, 7.4, 8.1, 8.3, 8.4, 8.5, 8.6
├── .wordpress-org/                   # WordPress.org page assets and the Playground blueprint
├── .github/workflows/                # CI, release and deploy workflows
├── Makefile                          # Tests, code style, Plugin Check, POT, ZIP build
├── readme.txt                        # WordPress.org readme
├── CHANGELOG.md
└── README.md                         # This file
```

### Try a change in WordPress

Clone the repository into `wp-content/plugins/` of a WordPress site and activate the plugin.

A real widget works only on the site address it was created for, so on a local site the plugin marks it "Domain mismatch" and it does not work. To work on the admin screens, the block or the shortcode output without a Meteoprog account, add `define( 'METEOPROG_DEBUG', true );` to `wp-config.php`: the plugin then accepts any API key and lists sample widgets instead of asking Meteoprog. The sample IDs are not real widgets, so no weather is displayed. Never use this setting on a live site.

### Tests

Each test target starts a MariaDB container, installs the given WordPress version and the test suite, runs PHPUnit and stops the database.

```bash
make test-php83-wp72    # one combination: PHP 8.3 + WordPress 7.2
make testall            # 27 combinations, one after another
```

A target always runs the whole suite in `tests/`; there is no option for a single file. After a failed test run the database container keeps running: stop it with `make stop-db`.

Available targets, as `make test-<php>-<wp>`:

| PHP | WordPress |
|---|---|
| `php56` | `wp49` |
| `php74` | `wp58`, `wp59` |
| `php81` | `wp62`, `wp66`, `wp675`, `wp685`, `wp694`, `wp70`, `wp71`, `wp72`, `latest` |
| `php83` | `wp62`, `wp66`, `wp675`, `wp685`, `wp694`, `wp70`, `wp71`, `wp72`, `latest`, `nightly` |
| `php84` | `wp685`, `wp694`, `wp70`, `wp71`, `wp72`, `latest`, `nightly` |
| `php85` | `wp71`, `wp72`, `latest`, `nightly` |
| `php86` | `wp72`, `nightly` |

The `latest` target uses the current WordPress release; `nightly` uses the development build.

### Other commands

| Command | What it does |
|---|---|
| `make phpcs-check` | Checks the code against the WordPress Coding Standards (WordPress-Extra, WordPress-Docs) and PHPCompatibilityWP for PHP 5.6–8.4 |
| `make phpcs-fix` | Fixes what can be fixed automatically |
| `make test-plugin-check` | Builds the ZIP and runs the official [Plugin Check](https://wordpress.org/plugins/plugin-check/) against it on the latest WordPress; the log is written to `plugin-check.log` |
| `make i18n-pot` | Regenerates `languages/meteoprog-weather-informers.pot` |
| `make dist-docker` | Builds `dist/meteoprog-weather-informers.zip` without development files (see `.distignore`) |

### Contributing

Pull requests are welcome: see [CONTRIBUTING.md](CONTRIBUTING.md). Keep the code compatible with PHP 5.6 and WordPress 4.9, follow the WordPress Coding Standards, and run `make phpcs-check` and `make test-php83-wp72` before you open a pull request against `main`; CI runs the other combinations.

To report a security problem, do not open a public issue: see [SECURITY.md](SECURITY.md).

## Continuous integration and releases

The workflow in [`.github/workflows/ci.yml`](.github/workflows/ci.yml) runs on every push to `main`, on pull requests and on version tags. It:

- generates the POT file.
- runs the tests on ten combinations: PHP 5.6 with WordPress 4.9; PHP 7.4 with 5.8; PHP 8.1, 8.3 and 8.4, each with 7.1 and 7.2; PHP 8.5 and 8.6 with 7.2.
- checks the code style (`make phpcs-check`).
- runs Plugin Check.

Tests against the latest WordPress release (PHP 8.3) and the nightly build (PHP 8.3, 8.4 and 8.6) run on pushes and every day at 03:00 UTC, but not on pull requests. The daily run tests the latest released version of the plugin. These jobs are allowed to fail: they warn about upcoming WordPress changes.

**A release is a Git tag `vX.Y.Z`.** The workflow checks that the tag matches `Version:` in the plugin header, builds the ZIP, creates a GitHub Release and deploys the plugin to the WordPress.org SVN repository. Before the tag, raise the version in `Version:` and `METEOPROG_PLUGIN_VERSION` (`meteoprog-weather-informers.php`) and in `Stable tag:` (`readme.txt`), and add the changes to [CHANGELOG.md](CHANGELOG.md) and to the changelog in `readme.txt`.

Two workflows are started by hand: one redeploys the latest GitHub Release to WordPress.org, the other updates the banners, icons and screenshots there from `.wordpress-org/`.

## Translations

The plugin is translated on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/meteoprog-weather-informers/). The repository keeps only the POT template. Language packs exist for Dutch, Japanese, Polish, Romanian, Russian, Spanish, Turkish and Ukrainian. To add or improve a translation, suggest strings there: no pull request is needed.

Banners and screenshots for the WordPress.org page are localized too: `.wordpress-org/` has a set for each of these eight languages.

## 🧩 The widget does not appear on my site. What should I do?

Look at the published page, not the editor: the editor always shows an info card instead of the weather. Then open the plugin settings page (*Settings → Meteoprog Widgets*) and find the widget in the list:

- If its row has a *Preview* button, click it. If the weather appears, your API key and the domain are fine: skip step 2 and check steps 1, 3, 4, 5 and 6.
- If the row is marked "Domain mismatch", there is no *Preview* button: go to step 2.
- If the widget is not in the list, or the list is empty, go to step 3.

The [FAQ on WordPress.org](https://wordpress.org/plugins/meteoprog-weather-informers/#faq) covers the same cases more briefly. You can skip the parts marked "For developers".

### 1. Is a widget chosen?

A block left on "Default widget (from settings)", or a shortcode without a widget ID (`[meteoprog_informer]`), shows nothing until you choose a default widget on the plugin settings page (under *Default Widget*) and click *Save*.

### 2. Does the domain match?

The plugin settings page must show "Domain OK" for the widget. "Domain mismatch" means that the widget was created for another address. In the builder, enter exactly the address from *Settings → General → Site Address (URL)*, including `https://`. `www.example.com` and `example.com` are different addresses. Then click *Refresh list* on the plugin settings page. If you created a new widget instead, it has a new ID: choose it again in every block and shortcode.

A widget does not work on a local or test (staging) copy of the site.

### 3. Is the widget in your list, with the right ID?

The widget must be in the list on the plugin settings page, and the ID in your shortcode must match the ID in that list:

```
[meteoprog_informer id="4652b306-9784-43fa-8aab-641f48e89659"]
```

A new widget can take up to 3 minutes to appear in the list. To see it at once, click *Refresh list*.

If the plugin says "Invalid API key", check three things: use the API key for widgets (the Informer API key), not the Meteoprog Weather API key; create at least one widget first; copy the whole key, without spaces. The same message appears when your site cannot connect to `billing.meteoprog.com`. In that case, wait a few minutes and try again, or ask your hosting provider whether your site is allowed to connect to this address.

### 4. Is the same widget on the page twice?

Each widget is shown only once on a page, sidebar and footer included. For a second copy, create a second widget.

### 5. Do you see the code instead of the widget?

If the page shows `[meteoprog_informer ...]`, check on the *Plugins* screen that the plugin is active. If it is, the shortcode is in a place where WordPress does not run shortcodes: put it in a Shortcode block or a Text widget.

If the page shows `{meteoprog_informer...}`, the placeholder is outside the text of a post or page, or it has no real widget ID. Use the shortcode instead.

### 6. Caching and optimization plugins

The plugin works with WP Rocket, LiteSpeed Cache, Autoptimize and similar tools.

- **Page cache.** After you add a widget or change its settings, clear the page cache of your caching plugin, hosting or CDN.
- **"Delay JavaScript".** With this option the widget appears only after the visitor scrolls, clicks or presses a key. To show it immediately, exclude the two addresses below from the delay.
- **The widget never appears.** Make sure the optimization plugin does not remove the Meteoprog scripts. In its settings, exclude these from delaying, combining and minifying:

  ```
  meteoprog-weather-informers/assets/js/loader-fallback.js
  cdn.meteoprog.net
  ```

  For developers: if your tool excludes inline scripts by ID, exclude the IDs that start with `meteoprog-` (`meteoprog-data-layer`, `meteoprog-loader-js`, `meteoprog-loader-js-before`).

### 7. Ad blockers and Content Security Policy

Turn off the ad blocker in your browser for your site and reload the page. If the widget appears, the ad blocker was hiding it.

For developers: errors in the browser console that mention `cdn.meteoprog.net` mean that the browser blocks the widget, because of an ad blocker or a Content Security Policy. If your site sends a Content Security Policy header, allow:

- `script-src` and `connect-src`: `https://cdn.meteoprog.net`
- `img-src`: `https://cdn.meteoprog.net data:`
- `style-src`: `'unsafe-inline'` (the widget styles are injected inline; this allows all inline styles on your site)
- `font-src`: `https://cdn.meteoprog.net https://fonts.gstatic.com`

You do not need to allow inline scripts: if your policy blocks them, the widgets still load. Only the `meteoprog_loader_url` filter needs them.

### 8. Still not working?

Ask in the [support forum on WordPress.org](https://wordpress.org/support/plugin/meteoprog-weather-informers/), or send a request from the Informers section of your Meteoprog account. Write:

- the address of the page;
- how you added the widget (block, shortcode, Elementor, another way);
- what the plugin settings page shows for the widget;
- your caching or optimization plugins;
- your WordPress and PHP versions (*Tools → Site Health → Info*).

## Privacy and external services

The plugin itself does not collect or store personal data about visitors and sets no cookies. In the WordPress database it stores only your API key, the default widget setting and a short-lived cache of your widget list. The API key and the default widget setting stay after the plugin is deleted, unless you first click *Delete Data* under the plugin name on the *Plugins* screen (while the plugin is still active) and confirm.

To display widgets the plugin uses external services:

- **Meteoprog account service** (`billing.meteoprog.com`): your site requests the list of your widgets and sends your API key, the site domain and the plugin version. Only your server contacts this service; it receives no data about your visitors.
- **Meteoprog CDN** (`cdn.meteoprog.net`): the visitor's browser loads the widget script, styles and weather data.
- **Google Fonts** (`fonts.gstatic.com`): the visitor's browser downloads the Roboto font used by the widget.

The visitor's browser sends the visitor's IP address and browser information (User-Agent) directly to the Meteoprog CDN and to Google, and may send the address of the page (Referrer). Requests to Meteoprog also contain the widget ID. If a widget uses "Location by visitor IP address", Meteoprog uses the IP address to choose the location: this is why no location permission pop-up is needed. Meteoprog's servers may also set technical cookies.

The plugin does not ask visitors for consent: the widget loads as soon as the page is displayed. The full description, with links to the terms and privacy policies, is in the "Privacy" and "External Services" sections of [readme.txt](readme.txt).

## Support

- Questions about using the plugin: the [support forum on WordPress.org](https://wordpress.org/support/plugin/meteoprog-weather-informers/).
- Help with creating and setting up a widget: Meteoprog support is free. Send a request from the Informers section of your Meteoprog account.
- Bugs and feature requests: [GitHub issues](https://github.com/meteoprog/meteoprog-weather-informers/issues). Security problems: do not open an issue, see [SECURITY.md](SECURITY.md).

Is the widget working on your site? An honest [review on WordPress.org](https://wordpress.org/support/plugin/meteoprog-weather-informers/reviews/#new-post) helps other site owners decide. If it is not working yet, write to the support forum first so that we can help.

## License

GPLv2 or later, see [license.txt](license.txt).

© Meteoprog, [meteoprog.com](https://www.meteoprog.com)
