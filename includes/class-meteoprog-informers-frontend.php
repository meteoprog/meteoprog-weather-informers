<?php
/**
 * Frontend Renderer for Meteoprog Weather Widgets.
 *
 * Handles all frontend integration points:
 * - Shortcode [meteoprog_informer id="..."].
 * - Placeholder replacement {meteoprog_informer_UUID}.
 * - Template helper function meteoprog_informer($id).
 * - Enqueuing loader.js via local wrapper script.
 *
 * Compatible with PHP 5.6+ and WordPress 4.9+.
 *
 * @package    MeteoprogWeatherInformers
 * @subpackage Frontend
 * @since      1.0.0
 * @author     meteoprog
 * @license    GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Meteoprog_Informers_Frontend
 *
 * Responsible for rendering Meteoprog weather informers on the frontend
 * via shortcodes, placeholders, and template functions.
 */
class Meteoprog_Informers_Frontend {

	/**
	 * API instance.
	 *
	 * @var Meteoprog_Informers_API
	 */
	private $api;

	/**
	 * Option name for default informer ID.
	 *
	 * @var string
	 */
	private $opt_default_id = 'meteoprog_default_informer_id';

	/**
	 * Cached default informer ID.
	 *
	 * @var string|null
	 */
	private static $default_id_cache = null;

	/**
	 * Queued informer IDs for the global data layer.
	 *
	 * @var string[]
	 */
	private $queued_ids = array();

	/**
	 * Informer IDs already printed into the data layer on this page.
	 *
	 * @since 1.0.5
	 * @var string[]
	 */
	private $printed_ids = array();

	/**
	 * Number of data layer <script> blocks printed on this page.
	 *
	 * @since 1.0.5
	 * @var int
	 */
	private $data_layer_blocks = 0;

	/**
	 * Whether a preconnect hint for the CDN has already been output on this page.
	 *
	 * @since 1.0.5
	 * @var bool
	 */
	private $preconnect_printed = false;

	/**
	 * Allowed informer ID format (Meteoprog informer IDs are UUIDs).
	 *
	 * Must match VALID_ID in assets/js/loader-fallback.js.
	 *
	 * @since 1.0.5
	 * @var string
	 */
	const ID_PATTERN = '/^[A-Za-z0-9_-]{1,64}$/';

	/**
	 * Meteoprog CDN origin used for resource hints.
	 *
	 * @since 1.0.5
	 * @var string
	 */
	const CDN_ORIGIN = 'https://cdn.meteoprog.net';

	/**
	 * Constructor.
	 *
	 * @param Meteoprog_Informers_API $api API instance.
	 */
	public function __construct( $api ) {
		$this->api = $api;

		// Register shortcode [meteoprog_informer id="..."].
		add_shortcode( 'meteoprog_informer', array( $this, 'shortcode' ) );

		// Register content filter for {meteoprog_informer_UUID} placeholders.
		add_filter( 'the_content', array( $this, 'replace_placeholders' ) );

		// Enable shortcode parsing in legacy Text Widgets.
		add_filter( 'widget_text', 'do_shortcode' );

		// Register global template helper function meteoprog_informer($id).
		add_action( 'init', array( $this, 'register_template_function' ) );

		// Print data layer in the <head> only if informers are present on the page.
		// Block themes render the whole template before wp_head, so all IDs are known here.
		add_action( 'wp_head', array( $this, 'print_data_layer' ) );

		// Classic themes render post content and sidebars after wp_head, so IDs queued
		// later are printed in the footer, before footer scripts (wp_print_footer_scripts
		// runs at priority 20) load the loader.
		add_action( 'wp_footer', array( $this, 'print_data_layer' ), 5 );

		// Add preconnect/dns-prefetch resource hints for CDN if informers are present.
		add_filter( 'wp_resource_hints', array( $this, 'add_resource_hints' ), 10, 2 );
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string HTML output or comment.
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'id' => null ), $atts );
		$id   = ( ! empty( $atts['id'] ) ) ? $atts['id'] : $this->get_default_informer_id();

		if ( ! $id ) {
			return '<!-- Meteoprog Weather Widget: ID not set -->';
		}

		// Enqueue loader exactly when widget HTML is generated.
		$this->enqueue_loader();

		return $this->build_html( $id );
	}

	/**
	 * Replace placeholders like {meteoprog_informer_UUID} or {meteoprog_informer}.
	 *
	 * @param string $content Post content.
	 * @return string Filtered content.
	 */
	public function replace_placeholders( $content ) {
		return preg_replace_callback(
			'/\{meteoprog_informer(?:_([A-Za-z0-9\-]+))?\}/',
			function ( $matches ) {
				// If UUID is provided → use it.
				if ( ! empty( $matches[1] ) ) {

					// Enqueue loader exactly when widget HTML is generated.
					$this->enqueue_loader();

					return $this->build_html( $matches[1] );
				}

				// Otherwise fallback to default informer ID.
				$default_id = $this->get_default_informer_id();

				if ( ! $default_id ) {
					return '<!-- Meteoprog Weather Widget: default ID not set -->';
				}

				// Enqueue loader exactly when widget HTML is generated.
				$this->enqueue_loader();

				return $this->build_html( $default_id );
			},
			$content
		);
	}

	/**
	 * Print the Meteoprog data layer.
	 *
	 * Hooked to both wp_head and wp_footer. Outputs a <script> block that initializes
	 * the global window.meteoprogDataLayer array and adds informer IDs to it (skipping
	 * IDs already present, e.g. added by loader-fallback.js from the DOM).
	 * Each ID is printed only once per page: wp_head prints the IDs rendered before
	 * the <head> (block themes), wp_footer prints the IDs rendered after it
	 * (classic themes: post content, sidebars, template calls).
	 * Nothing is printed if no informer was rendered via build_html().
	 *
	 * @since 1.0.0
	 * @since 1.0.5 Also runs on wp_footer, prints only IDs not printed yet, push is idempotent.
	 *
	 * @return void
	 */
	public function print_data_layer() {
		$pending = array_values( array_diff( $this->queued_ids, $this->printed_ids ) );

		if ( empty( $pending ) ) {
			return;
		}

		$this->printed_ids = array_merge( $this->printed_ids, $pending );
		++$this->data_layer_blocks;

		$script_id = ( 1 === $this->data_layer_blocks )
			? 'meteoprog-data-layer'
			: 'meteoprog-data-layer-' . $this->data_layer_blocks;

		echo "<!-- Meteoprog Weather Widget: Data Layer -->\n";
		echo '<script id="' . esc_attr( $script_id ) . "\">\n";
		// Push is idempotent: loader-fallback.js may already have added the same IDs
		// from the DOM if an optimization plugin runs inline scripts late.
		echo "(function (layer) {\n";
		echo "function add(id) { for (var i = 0; i < layer.length; i++) { if (layer[i] && layer[i].id === id) { return; } } layer.push({ id: id }); }\n";

		foreach ( $pending as $id_js ) {
			// Push each informer ID into the global data layer.
			echo 'add("' . esc_js( $id_js ) . "\");\n";
		}
		echo "})(window.meteoprogDataLayer = window.meteoprogDataLayer || []);\n";
		echo "</script>\n";
	}

	/**
	 * Build the HTML container for a Meteoprog informer.
	 *
	 * This method does not enqueue any scripts — it only generates the HTML markup
	 * for the informer container and registers the informer ID for inclusion in
	 * the global data layer (printed in wp_head or, if rendered later, in wp_footer).
	 *
	 * The loader script should be enqueued separately before calling this method.
	 *
	 * @param string $id Informer UUID.
	 * @return string HTML markup for the informer container.
	 */
	public function build_html( $id ) {

		$id = is_scalar( $id ) ? trim( (string) $id ) : '';

		// Only informer-ID-shaped values: they end up in CDN URLs and element IDs.
		if ( ! preg_match( self::ID_PATTERN, $id ) ) {
			return '';
		}

		$id_js  = esc_js( $id );
		$div_id = 'meteoprogData_' . $id_js;

		// Register informer ID for the data layer.
		if ( ! in_array( $id_js, $this->queued_ids, true ) ) {
			$this->queued_ids[] = $id_js;
		}

		$html  = "\n<!-- Meteoprog Weather Widget -->\n";
		$html .= $this->maybe_body_preconnect();
		$html .= '<div id="' . esc_attr( $div_id ) . "\"></div>\n";

		return $html;
	}

	/**
	 * Return a preconnect hint for the CDN if the <head> did not get one.
	 *
	 * Classic themes render the content after wp_head, so the wp_resource_hints
	 * preconnect (see add_resource_hints()) is skipped there. The first informer
	 * rendered after wp_head outputs the hint itself (rel=preconnect is allowed
	 * in <body>). Not output outside a regular frontend page render.
	 *
	 * @since 1.0.5
	 *
	 * @return string Link tag or empty string.
	 */
	private function maybe_body_preconnect() {
		if ( $this->preconnect_printed || ! did_action( 'wp_head' ) || doing_action( 'wp_head' ) ) {
			return '';
		}

		if ( is_admin() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return '';
		}

		$this->preconnect_printed = true;

		return '<link rel="preconnect" href="' . esc_url( self::CDN_ORIGIN ) . "\" />\n";
	}

	/**
	 * Enqueue the Meteoprog loader script via a local wrapper file.
	 *
	 * The loader is enqueued only on frontend requests where at least one informer
	 * is rendered (via shortcode, placeholder, or template function), and never
	 * inside the Elementor editor.
	 *
	 * Instead of embedding the external loader directly, a local wrapper script
	 * (assets/js/loader-fallback.js) is enqueued. This wrapper asynchronously
	 * loads the external Meteoprog loader, whose URL and version are passed from
	 * PHP to JavaScript as window.MeteoprogLoaderConfig, printed right before the
	 * wrapper via wp_add_inline_script(). Both values are filterable via
	 * the 'meteoprog_loader_url' and 'meteoprog_loader_version' filters.
	 *
	 * Note: 'meteoprog_loader_version' is reserved. The value is passed to
	 * JavaScript as MeteoprogLoaderConfig.version, but the wrapper does not use it
	 * yet: the external loader is requested without a version parameter and its
	 * freshness is controlled by the CDN cache headers. The filter is kept for
	 * backward compatibility.
	 *
	 * This approach allows site owners to proxy or override the CDN URL to meet
	 * CSP or corporate security requirements, while remaining fully compliant
	 * with WordPress.org plugin review guidelines.
	 *
	 * @return void
	 */
	public function enqueue_loader() {

		// Do not enqueue inside Elementor editor.
		if ( $this->is_elementor_editor() ) {
			return;
		}

		// Avoid duplicate enqueue if it's already enqueued.
		if ( wp_script_is( 'meteoprog-loader', 'enqueued' ) ) {
			return;
		}

		// Register the script if it's not registered yet.
		if ( ! wp_script_is( 'meteoprog-loader', 'registered' ) ) {
			$path = plugin_dir_path( __DIR__ ) . 'assets/js/loader-fallback.js';
			$ver  = file_exists( $path ) ? filemtime( $path ) : METEOPROG_PLUGIN_VERSION;

			wp_register_script(
				'meteoprog-loader',
				plugin_dir_url( __DIR__ ) . 'assets/js/loader-fallback.js',
				array(),
				$ver,
				true
			);
		}

		// Pass external loader URL and version to the wrapper (filterable).
		// The version is reserved and currently not used by loader-fallback.js.
		$external_url = apply_filters(
			'meteoprog_loader_url',
			'https://cdn.meteoprog.net/informerv4/1/loader.js'
		);

		$external_version = apply_filters(
			'meteoprog_loader_version',
			METEOPROG_PLUGIN_VERSION
		);

		$config = array(
			'url'     => esc_url_raw( $external_url ),
			'version' => esc_attr( $external_version ),
		);

		// Explicit window property (not a `var`), so it stays global even if an
		// optimization plugin wraps inline scripts in a function. Added only once.
		if ( ! $this->has_loader_config() ) {
			wp_add_inline_script(
				'meteoprog-loader',
				'window.MeteoprogLoaderConfig = ' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
				'before'
			);
		}

		wp_enqueue_script( 'meteoprog-loader' );
	}

	/**
	 * Check whether the loader config has already been attached to the wrapper.
	 *
	 * @since 1.0.5
	 *
	 * @return bool
	 */
	private function has_loader_config() {
		$before = wp_scripts()->get_data( 'meteoprog-loader', 'before' );

		if ( ! is_array( $before ) ) {
			return false;
		}

		foreach ( $before as $code ) {
			if ( is_string( $code ) && false !== strpos( $code, 'window.MeteoprogLoaderConfig' ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Add resource hints (e.g., preconnect) for the external Meteoprog CDN.
	 *
	 * This improves performance by initiating early connections to the CDN,
	 * but only on frontend requests where at least one informer is actually used.
	 *
	 * @param string[] $urls          URLs for resource hints.
	 * @param string   $relation_type Relation type (e.g. preconnect, dns-prefetch).
	 * @return string[] Filtered URLs.
	 */
	public function add_resource_hints( $urls, $relation_type ) {
		if ( is_admin() ) {
			return $urls;
		}

		// Add preconnect only if there are queued informer IDs on this page.
		// In classic themes informers are rendered later: see maybe_body_preconnect().
		if ( 'preconnect' === $relation_type && ! empty( $this->queued_ids ) ) {
			$urls[]                   = self::CDN_ORIGIN;
			$this->preconnect_printed = true;
		}

		return $urls;
	}

	/**
	 * Register global template function meteoprog_informer($id).
	 *
	 * This allows developers to call meteoprog_informer() in theme templates.
	 */
	public function register_template_function() {
		if ( ! function_exists( 'meteoprog_informer' ) ) {
			/**
			 * Template helper function for rendering informer by ID.
			 *
			 * @param string|null $id Informer ID (optional). Defaults to saved option.
			 * @return string HTML output.
			 */
			function meteoprog_informer( $id = null ) {
				$frontend = meteoprog_get_frontend_instance();

				if ( ! $frontend ) {
					return '<!-- no instance -->';
				}

				if ( ! $id ) {
					// We can't use $this here — call get_option() directly.
					$id = get_option( 'meteoprog_default_informer_id', '' );
				}
				if ( ! $id ) {
					return '<!-- no informer ID -->';
				}

				// Enqueue loader exactly when widget HTML is generated.
				$frontend->enqueue_loader();

				return $frontend->build_html( $id );
			}
		}
	}

	/**
	 * Determine whether the current request is running inside the Elementor editor.
	 *
	 * @return bool True if Elementor editor mode is active, false otherwise.
	 */
	protected function is_elementor_editor() {
		return function_exists( 'meteoprog_is_elementor_editor_mode' )
			&& meteoprog_is_elementor_editor_mode();
	}

	/**
	 * Get and cache the default informer ID for this request.
	 *
	 * @return string Default informer ID.
	 */
	private function get_default_informer_id() {
		if ( null === self::$default_id_cache ) {
			self::$default_id_cache = get_option( $this->opt_default_id, '' );
		}
		return self::$default_id_cache;
	}

	/**
	 * Flush cached default informer ID.
	 *
	 * @return void
	 */
	public static function flush_cached_default_id() {
		self::$default_id_cache = null;
	}
}
