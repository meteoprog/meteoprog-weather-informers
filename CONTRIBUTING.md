# Contributing

Thank you for helping with **Meteoprog Weather Widget**. Pull requests for bug fixes, documentation and new features are welcome.

## Before you start

- **Larger changes:** open an [issue](https://github.com/meteoprog/meteoprog-weather-informers/issues) first, so that we can agree on the approach before you write the code.
- **Security problems:** do not open a public issue. See [SECURITY.md](SECURITY.md).
- **Translations:** the plugin is translated on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/meteoprog-weather-informers/). Suggest strings there: no pull request is needed.
- **Questions about using the plugin:** ask in the [support forum on WordPress.org](https://wordpress.org/support/plugin/meteoprog-weather-informers/).

## How to contribute

1. **Fork** the repository and create a branch from `main`:

   ```bash
   git checkout -b fix/short-description
   ```

2. **Make your change.** The code must:
   - run on PHP 5.6 and WordPress 4.9: no typed properties, arrow functions, `??=`, `match` or other newer syntax;
   - follow the WordPress Coding Standards;
   - keep every user-facing string translatable, with the text domain `meteoprog-weather-informers`;
   - escape output, sanitize input, and check nonces and capabilities;
   - come with a test in `tests/` when it changes behavior.

3. **Run the checks.** You need Docker and `make`; see [Development](README.md#development) in the README.

   ```bash
   make phpcs-check        # code style and PHP compatibility
   make test-php83-wp72    # the test suite on PHP 8.3 + WordPress 7.2
   ```

   If you changed PHP syntax or WordPress API calls, also run the oldest combination, `make test-php56-wp49`. `make testall` runs 27 combinations and takes much longer: CI covers the rest for you.

4. **Open a pull request** against `main`. Say what changed, why, and how you tested it.

## What CI checks

Every pull request is checked by GitHub Actions:

- the tests on ten PHP and WordPress combinations ([list](README.md#continuous-integration-and-releases));
- the code style (`make phpcs-check`);
- the official Plugin Check;
- generation of the translation template.

Tests against the latest WordPress release and the nightly build do not run on pull requests. They run after the merge and every day.

## Commit messages

One line with a lower-case prefix: `fix:`, `feat:`, `docs:`, `ci:`, `refactor:`, `assets:` or `release:`. For example: `fix: show the widget in classic themes`.

## Releases

Releases are made by the maintainers: see [Continuous integration and releases](README.md#continuous-integration-and-releases) in the README.

## Code of conduct

Please follow the [Code of Conduct](CODE_OF_CONDUCT.md).

## License

All contributions are licensed under **GPLv2 or later**.
