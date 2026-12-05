# Meteoprog Weather Widget

[![CI/CD](https://github.com/meteoprog/meteoprog-weather-informers/actions/workflows/ci.yml/badge.svg)](https://github.com/meteoprog/meteoprog-weather-informers/actions)
[![License: GPL v2 or later](https://img.shields.io/badge/License-GPLv2%2B-blue.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
[![PHP](https://img.shields.io/badge/PHP-5.6%20--%208.6-777bb3.svg?logo=php)](https://www.php.net/)
[![WordPress](https://img.shields.io/badge/WordPress-4.9%20--%207.2-blue.svg?logo=wordpress)](https://wordpress.org/)
[![Dockerized](https://img.shields.io/badge/Docker-ready-blue.svg?logo=docker)](https://hub.docker.com/)
[![Release](https://img.shields.io/github/v/release/meteoprog/meteoprog-weather-informers)](https://github.com/meteoprog/meteoprog-weather-informers/releases)
[![Last commit](https://img.shields.io/github/last-commit/meteoprog/meteoprog-weather-informers.svg)](https://github.com/meteoprog/meteoprog-weather-informers/commits/main)

This repository contains the **Meteoprog Weather Widget** WordPress plugin. It provides modern and legacy weather widgets (informers) from [Meteoprog](https://www.meteoprog.com), fully compatible with Gutenberg, Elementor, Shortcodes Ultimate, REST API, and WP-CLI.

---

## 🧪 Try it now — Live Demo

Experience the **Meteoprog Weather Widget** instantly in your browser — no setup required!

[![Try in WordPress Playground](https://img.shields.io/badge/Try%20in%20Playground-21759B?logo=wordpress&logoColor=white&style=for-the-badge)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/meteoprog/meteoprog-weather-informers/refs/heads/main/.wordpress-org/blueprints/blueprint.json)

---

## 🧩 Plugin Overview

* **WordPress versions:** 4.9 → 7.2
* **PHP versions:** 5.6 → 8.6
* **Integrations:** Gutenberg, Elementor, Shortcodes Ultimate, WP-CLI, REST API
* **Compatibility:** Works on classic and block widgets, async frontend loader, optimized for Core Web Vitals.
* **API Requirement:** Requires a **free informer API key** from [https://billing.meteoprog.com/informer](https://billing.meteoprog.com/informer?utm_source=github&utm_medium=readme).

Widgets will not display without a valid key linked to your website domain.

---

## ⚙️ Repository Structure

```
.
├── assets/                # JS and CSS for admin, blocks, and frontend
├── includes/              # Core classes and integrations
├── views/                 # Admin UI templates and partials
├── tests/                 # PHPUnit test suite (WP_Compat_TestCase)
├── docker/                # Dockerfiles for PHP 5.6–8.6
├── Makefile               # Test, lint, build, and dist automation
├── languages/             # POT template for GlotPress
├── readme.txt             # WordPress.org readme
├── README.md              # GitHub readme (this file)
└── dist/                  # Built distributable ZIPs
```

---

## 🧪 Test Matrix

All PHP × WordPress combinations are tested using Docker via the Makefile. The following environments are covered:

| PHP | WordPress                                |
| --- | ---------------------------------------- |
| 5.6 | 4.9                                      |
| 7.4 | 5.8 – 5.9                                |
| 8.1 | 6.2 – 7.2                                |
| 8.3 | 6.2 – 7.2 / latest / nightly (daily scheduled) |
| 8.4 | 6.8.5 – 7.2 / latest / nightly           |
| 8.5 | 7.1 – 7.2 / latest / nightly             |
| 8.6 | 7.2 / nightly                            |

Each suite spins up a temporary WordPress install inside Docker, installs PHPUnit + Yoast Polyfills, runs tests, and tears down the DB automatically.

---

## 🧪 Local Testing

You can run individual test suites or the full test matrix locally using Docker and Makefile targets.

**Run a specific test (PHP 8.3 + WordPress 7.2):**
```bash
make test-php83-wp72
```

**Run all test suites sequentially (verbose output):**
```bash
make testall
```

---

#### 🧩 Available Test Targets

| PHP Version | WordPress Versions |
|--------------|--------------------|
| **5.6** | `wp49` |
| **7.4** | `wp58`, `wp59` |
| **8.1** | `wp62`, `wp66`, `wp675`, `wp685`, `wp694`, `wp70`, `wp71`, `wp72`, `latest` |
| **8.3** | `wp62`, `wp66`, `wp675`, `wp685`, `wp694`, `wp70`, `wp71`, `wp72`, `latest`, `nightly` |
| **8.4** | `wp685`, `wp694`, `wp70`, `wp71`, `wp72`, `latest`, `nightly` |
| **8.5** | `wp71`, `wp72`, `latest`, `nightly` |
| **8.6** | `wp72`, `nightly` |

Each test target automatically starts a dedicated MariaDB container, runs PHPUnit, and then stops the database container.  

Example:  
```bash
make test-php81-wp70
# Equivalent to:
# start-db php81-wp70
# stop-db
```

---

### 🧰 Useful Makefile Commands

| Command | Description |
|----------|-------------|
| `make i18n-pot` | Generate translation template (`.pot`) |
| `make phpcs` | Run PHPCS / WPCS checks |
| `make plugin-check` | Run WordPress Plugin Check tool |
| `make testall` | Run all test suites sequentially with detailed output |

---

📘 **Note:**  
For CI, tests are executed in parallel across the full matrix (PHP 5.6 → 8.6, WordPress 4.9 → 7.2), but local runs use sequential mode (`make testall`) for clarity.

---

### 🧩 Plugin Check Validation

Run the official [WordPress Plugin Check](https://github.com/WordPress/plugin-check) locally to ensure compliance with Plugin Directory guidelines:

```bash
make test-plugin-check
```

This command runs `wp plugin-check` inside Docker and verifies:

* Proper plugin headers and text domain
* Correct use of escaping and sanitization functions
* No usage of disallowed APIs
* GPL license and translation readiness

---

### 🔍 Additional QA Checks

* **🧩 Plugin Check:** runs automatically in CI (`make test-plugin-check`) to verify plugin headers, i18n, sanitization, and GPL compliance.
* **🧹 Static Analysis:** enforces WordPress Coding Standards (WPCS), detects deprecated APIs, and ensures proper escaping/sanitization.
* **🌙 Nightly & Latest Tests:** cover PHP 8.3 (latest + nightly) 8.4 (nightly) and 8.6 (nightly) to ensure forward compatibility with upcoming WordPress releases and daily stability checks.
* **📅 Daily Schedule:** all nightly and latest builds (PHP 8.3/8.4/8.6) also run automatically every day at 03:00 UTC to validate the latest published release.

---

## 🧰 Linting and Standards

WordPress Coding Standards (WPCS) are enforced through Docker:

```bash
make phpcs-check   # run static analysis
make phpcs-fix     # auto-fix formatting
```

These use `dealerdirect/phpcodesniffer-composer-installer`, `wp-coding-standards/wpcs`, and `phpcompatibility/phpcompatibility-wp`.

---

## 🌐 i18n / Localization

Run POT generation with:

```bash
make i18n-pot
```

This updates `languages/meteoprog-weather-informers.pot` with metadata ready for translate.wordpress.org.

---

## 🚀 Distribution Build

Generate a clean distributable ZIP inside Docker:

```bash
make dist-docker
```

The `.distignore` excludes all development files (tests, docker, node_modules, etc.). The result appears in `/dist/` as `meteoprog-weather-informers.zip`.

---

## 🧱 Continuous Integration

GitHub Actions workflow (`.github/workflows/ci.yml`) runs tests for all supported PHP and WordPress versions using a matrix build strategy. It mirrors local Makefile logic, ensuring every push and PR passes:

* ✅ Build Docker images per PHP version
* ✅ Run unit tests for each WP version
* ✅ Run PHPCS linting
* ✅ Run Plugin Check validation
* ✅ Run nightly and latest scheduled builds daily
* ✅ Upload coverage reports (optional)

---

## 🧩 The widget does not appear on my site. What should I do?

If the **Meteoprog Weather Widget** or shortcode does not appear on your site, try the following steps before opening an issue.  
This section includes common causes and fixes for optimization plugins and caching tools.

---

### 1. ✅ Check your API key
Go to **Settings → Meteoprog Widgets** and make sure your **Informer API key** is valid.  
Create or verify it here: [https://billing.meteoprog.com/informer](https://billing.meteoprog.com/informer?utm_source=github&utm_medium=readme&utm_campaign=meteoprog-weather-widgets)

### 2. 🔑 Verify informer ID and domain
Ensure the informer ID is active and created for **the same domain** as your website.  
Informers are domain-bound for security reasons.

Example:
```php
[meteoprog_informer id="12345"]
```

### 3. ⚙️ Check caching or optimization plugins
The plugin works with optimization tools such as **WP Rocket**, **Autoptimize** or **LiteSpeed Cache** without extra configuration.  
Its small local script `assets/js/loader-fallback.js` finds every informer container on the page (`div#meteoprogData_{id}`)
and loads the Meteoprog CDN loader itself, so widgets appear even if inline scripts are deferred, moved or combined.

- **"Delay JavaScript" modes** (WP Rocket, LiteSpeed Cache and others): the widget appears only after the first user interaction
  (scroll, click, key press). This is expected. To show it immediately, exclude the scripts below from delaying.
- **The widget never appears**: make sure the optimizer does not remove or break the plugin's scripts.
  Exclude them from delaying/combining/minifying:
  ```
  meteoprog-weather-informers/assets/js/loader-fallback.js
  cdn.meteoprog.net
  ```
  or, if your tool excludes by inline script ID, all scripts whose ID starts with `meteoprog-`
  (`meteoprog-data-layer`, `meteoprog-loader-js`, `meteoprog-loader-js-before`).
- **Page cache**: after adding an informer or changing its settings, clear the page cache so visitors get the updated page.

### 4. 🧩 Check browser console
If you see errors related to `cdn.meteoprog.net`, the widget may be blocked by an ad blocker or script filter.

### 5. 💬 Need help?
Open an issue with your environment details:  
👉 [https://github.com/meteoprog/meteoprog-weather-informers/issues](https://github.com/meteoprog/meteoprog-weather-informers/issues)

---

📘 *This section is referenced directly from the WordPress.org plugin page (`readme.txt`).  
If you’re reading this on GitHub — you’re already viewing the full, always-up-to-date version.*

---

## 📜 License

GPLv2 or later — see [license.txt](license.txt)

---

**© 2026 Meteoprog — [https://www.meteoprog.com](https://www.meteoprog.com)**