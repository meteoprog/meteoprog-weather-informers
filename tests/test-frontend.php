<?php
/**
 * Frontend Tests for Meteoprog Weather Widgets.
 *
 * Covers shortcode rendering, placeholder replacement,
 * loader script enqueueing, and global template function behavior.
 *
 * @package    MeteoprogWeatherInformers
 * @subpackage Tests
 * @since      1.0.0
 * @author     meteoprog
 * @license    GPL-2.0-or-later
 */

class FrontendTest extends WP_Compat_TestCase {

    private $api;
    private $frontend;

    /**
     * @before
     */
    public function reset_static_cache_before_each_test() {
        Meteoprog_Informers_Frontend::flush_cached_default_id();
    }

    /**
     * @before
     * Runs automatically before each test. Replaces setUp()/set_up() to avoid
     * signature conflicts between PHPUnit 5.7 (PHP 5.6) and Yoast Polyfills.
     */
    public function prepare_environment() {
        // Frontend context: older WP test suites keep the screen set by an earlier
        // test (set_current_screen( 'dashboard' )), which makes is_admin() true.
        unset( $GLOBALS['current_screen'] );

        // Create a mock object for the API dependency
        $this->api = $this->getMockBuilder(stdClass::class)->getMock();


        if ( ! defined( 'METEOPROG_PLUGIN_VERSION' ) ) {
            define( 'METEOPROG_PLUGIN_VERSION', 'test-version' );
        }

        // Instantiate the frontend class with the mocked API
        $this->frontend = new Meteoprog_Informers_Frontend($this->api);
        
        // Store the frontend instance in a global variable.
        // This is required for the global function meteoprog_informer() to work.
        $GLOBALS['meteoprog_weather_informers_instance'] = $this->frontend;
    }


    // -------------------------------------------------------------------------
    // Basic existence tests
    // -------------------------------------------------------------------------

    /**
     * Ensure the frontend class exists and can be autoloaded.
     */
    public function test_class_exists() {
        $this->assertTrue(class_exists('Meteoprog_Informers_Frontend'));
    }

    // -------------------------------------------------------------------------
    // Shortcode rendering tests
    // -------------------------------------------------------------------------

    /**
     * Test shortcode output without the "id" attribute.
     */
    public function test_shortcode_no_id() {
        $output = do_shortcode('[meteoprog_informer]');
        $this->assertStringContainsString('ID not set', $output);
    }

    /**
     * Test shortcode output with the "id" attribute.
     */
    public function test_shortcode_with_id() {
        $output = do_shortcode('[meteoprog_informer id="123"]');
        $this->assertStringContainsString('meteoprogData_123', $output);
    }

    /**
     * Test shortcode() output when no ID attribute is given
     * but a default informer ID is set in options.
     *
     * Expected behavior: the shortcode should render HTML
     * containing that default ID.
     */
    public function test_shortcode_uses_default_id_when_no_attribute() {
        // 1. Set a known default informer ID
        update_option('meteoprog_default_informer_id', 'foo');

        // 2. Run the shortcode without "id" attribute
        $output = do_shortcode('[meteoprog_informer]');

        // 3. Assert that the output contains the default ID
        $this->assertStringContainsString(
            'meteoprogData_foo',
            $output,
            'Shortcode should render informer HTML using the default informer ID.'
        );
    }

    // -------------------------------------------------------------------------
    // Placeholder replacement filter
    // -------------------------------------------------------------------------

    /**
     * Test that placeholders {meteoprog_informer_ID} are correctly replaced
     * inside the_content filter.
     */
    public function test_replace_placeholders() {
        $content  = 'Hello {meteoprog_informer_777} world';
        $filtered = apply_filters('the_content', $content);

        $this->assertNotEquals($content, $filtered);
        $this->assertStringContainsString('meteoprogData_777', $filtered);
    }

    /**
     * Test that the {meteoprog_informer} placeholder (without ID)
     * is replaced using the default informer ID.
     */
    public function test_placeholder_without_id_uses_default() {
        update_option('meteoprog_default_informer_id', 'bar');
        Meteoprog_Informers_Frontend::flush_cached_default_id();

        $content  = 'Header {meteoprog_informer} Footer';
        $filtered = apply_filters('the_content', $content);

        $this->assertStringContainsString('meteoprogData_bar', $filtered);
    }

    /**
     * Test that multiple placeholders are replaced correctly in one content string.
     */
    public function test_multiple_placeholders_replaced() {
        update_option('meteoprog_default_informer_id', 'bar');
        Meteoprog_Informers_Frontend::flush_cached_default_id();

        $content = '{meteoprog_informer_111} middle {meteoprog_informer} end {meteoprog_informer_222}';
        $filtered = apply_filters('the_content', $content);

        $this->assertStringContainsString('meteoprogData_111', $filtered);
        $this->assertStringContainsString('meteoprogData_bar', $filtered);
        $this->assertStringContainsString('meteoprogData_222', $filtered);
    }

    /**
     * Test that malformed placeholders like {meteoprog_informer_} are ignored gracefully.
     */
    public function test_malformed_placeholder_ignored() {
        $content = 'Start {meteoprog_informer_} End';
        $filtered = apply_filters('the_content', $content);

        // Expect original text or at least no fatal errors
        $this->assertStringContainsString('{meteoprog_informer_}', $filtered);
    }

    // -------------------------------------------------------------------------
    // Script enqueueing
    // -------------------------------------------------------------------------

    /**
     * Test that enqueue_loader() registers and enqueues the loader.js script
     * when build_html() is called (realistic frontend usage).
     */
    public function test_enqueue_loader_registers_script() {
        global $wp_scripts;

        if ( ! $wp_scripts ) {
            wp_scripts(); // initialize global scripts registry
        }

        wp_dequeue_script('meteoprog-loader');

        // Explicitly call enqueue_loader() — build_html no longer does this
        $this->frontend->enqueue_loader();

        $this->assertTrue(
            wp_script_is('meteoprog-loader', 'registered'),
            'Loader script should be registered when enqueue_loader() is called.'
        );

        $this->assertTrue(
            wp_script_is('meteoprog-loader', 'enqueued'),
            'Loader script should be enqueued when enqueue_loader() is called.'
        );
    }

    /**
     * Test that enqueue_loader() does NOT register or enqueue the loader script
     * when Elementor editor mode is active.
     *
     * In this scenario, we need to ensure that:
     *  - Elementor mode is simulated as active (via a mocked is_elementor_editor()).
     *  - No previously registered scripts or hooks interfere with the test.
     *  - enqueue_loader() respects Elementor mode and exits early without registering the script.
     *
     * Implementation notes:
     *  - We remove all actions attached to `wp_enqueue_scripts` to detach the original
     *    frontend instance created in prepare_environment().
     *  - We reset the global `$wp_scripts` registry to avoid false positives caused
     *    by scripts registered in previous tests. This mirrors the approach used
     *    in the WordPress Core test suite.
     *  - We use a mock object built without calling the original constructor to
     *    avoid triggering hook registrations.
     */
    public function test_enqueue_loader_skips_in_elementor_mode() {
        // Clean up any hooks and previously registered scripts
        remove_all_actions('wp_enqueue_scripts');
        $GLOBALS['wp_scripts'] = null; // Reset the global scripts registry

        // Build a mock WITHOUT calling the original constructor
        $frontendMock = $this->getMockBuilder(Meteoprog_Informers_Frontend::class)
            ->disableOriginalConstructor()
            ->setMethods(['is_elementor_editor'])
            ->getMock();

        // Inject API dependency manually to avoid undefined property notices
        $ref = new ReflectionClass(Meteoprog_Informers_Frontend::class);
        $prop = $ref->getProperty('api');
        $this->make_accessible($prop);
        $prop->setValue($frontendMock, $this->api);

        // Simulate Elementor editor mode
        $frontendMock->method('is_elementor_editor')->willReturn(true);

        // Execute the method under test
        $frontendMock->enqueue_loader();

        // Verify that no script was registered or enqueued
        $this->assertFalse(
            wp_script_is('meteoprog-loader', 'registered'),
            'Loader script should not be registered in Elementor editor mode.'
        );
        $this->assertFalse(
            wp_script_is('meteoprog-loader', 'enqueued'),
            'Loader script should not be enqueued in Elementor editor mode.'
        );
    }

    // -------------------------------------------------------------------------
    // Global template function tests
    // -------------------------------------------------------------------------

    /**
     * Test that the global function meteoprog_informer() works and uses the frontend instance.
     */
    public function test_global_function_meteoprog_informer() {
        $output = meteoprog_informer('abc');
        $this->assertStringContainsString('meteoprogData_abc', $output);
    }

    /**
     * Test that the shortcode is properly registered in the global shortcode registry.
     */
    public function test_shortcode_registered() {
        $this->assertArrayHasKey(
            'meteoprog_informer',
            $GLOBALS['shortcode_tags'],
            'Shortcode meteoprog_informer not registered'
        );
    }

    /**
     * Test that the_content filter is registered for placeholder replacement.
     */
    public function test_placeholder_filter_registered() {
        $this->assertNotFalse(
            has_filter('the_content', [$this->frontend, 'replace_placeholders']),
            'the_content filter not registered for placeholder replacement'
        );
    }

    // -------------------------------------------------------------------------
    // HTML rendering
    // -------------------------------------------------------------------------

    /**
     * Test build_html() output when the loader flag is set to true.
     * It should contain both the data placeholder and the loader script.
     */
    public function test_build_html_with_loader() {
        $output = $this->frontend->build_html('xyz');
        $this->assertStringContainsString('meteoprogData_xyz', $output);
    }

        /**
     * Test that print_data_layer() outputs the expected JavaScript block
     * with all queued informer IDs.
     */
    public function test_print_data_layer_outputs_script() {
        // Queue some IDs by rendering informer HTML
        $this->frontend->build_html('aaa');
        $this->frontend->build_html('bbb');

        ob_start();
        $this->frontend->print_data_layer();
        $output = ob_get_clean();

        $this->assertStringContainsString('window.meteoprogDataLayer', $output);
        $this->assertStringContainsString('aaa', $output);
        $this->assertStringContainsString('bbb', $output);
    }

    /**
     * Test that calling meteoprog_informer() without an ID
     * and without a saved default returns an HTML comment.
     */
    public function test_global_function_without_id_returns_comment() {
        update_option('meteoprog_default_informer_id', '');
        $output = meteoprog_informer();
        $this->assertStringContainsString('no informer ID', $output);
    }

    // -------------------------------------------------------------------------
    // Template function registration
    // -------------------------------------------------------------------------

    /**
     * Test that register_template_function() registers the global helper function meteoprog_informer().
     */
    public function test_register_template_function_creates_global_function() {
        // Force execution of the registration method
        $this->frontend->register_template_function();
        $this->assertTrue(function_exists('meteoprog_informer'));
    }

    /**
     * Test that calling meteoprog_informer() without a global instance
     * returns a "no instance" message.
     */
    public function test_global_function_without_instance() {
        unset($GLOBALS['meteoprog_weather_informers_instance']);
        $output = meteoprog_informer('abc');
        $this->assertStringContainsString('no instance', $output);
    }

    /**
     * Test resource hints behavior for CDN preconnect.
     */
    public function test_add_resource_hints() {

        $urls = $this->frontend->add_resource_hints(array(), 'preconnect');
        $this->assertNotContains(
            'https://cdn.meteoprog.net',
            $urls,
            'Preconnect hint should not be added when no informers are queued.'
        );

        $this->frontend->build_html('abc123'); 
        $urls = $this->frontend->add_resource_hints(array(), 'preconnect');
        $this->assertContains(
            'https://cdn.meteoprog.net',
            $urls,
            'Preconnect hint should be added when informers are queued.'
        );

        set_current_screen('dashboard');
        $urls_admin = $this->frontend->add_resource_hints(array(), 'preconnect');
        $this->assertNotContains(
            'https://cdn.meteoprog.net',
            $urls_admin,
            'Preconnect hint should not be added in admin screens.'
        );
    }

    /**
     * Test that external loader URL and version can be filtered
     * via 'meteoprog_loader_url' and 'meteoprog_loader_version' filters.
     */
    public function test_loader_url_and_version_filters() {
        // Reset global scripts for a clean state.
        $GLOBALS['wp_scripts'] = null;
        wp_scripts();

        add_filter( 'meteoprog_loader_url', function( $url ) {
            return 'https://example.com/custom-loader.js';
        } );

        add_filter( 'meteoprog_loader_version', function( $ver ) {
            return '9.9.9';
        } );

        $this->frontend->enqueue_loader();

        $before = wp_scripts()->get_data( 'meteoprog-loader', 'before' );
        $data   = is_array( $before ) ? implode( "\n", $before ) : '';

        $this->assertNotEmpty(
            $data,
            'Inline config for meteoprog-loader should not be empty.'
        );
        $this->assertStringContainsString( 'window.MeteoprogLoaderConfig = {', $data );

        // Escape expected URL the same way wp_json_encode does.
        $expected_json = json_encode([
            'url'     => 'https://example.com/custom-loader.js',
            'version' => '9.9.9',
        ], JSON_UNESCAPED_SLASHES);

        // Normalize slashes for cross-version compatibility.
        $normalized_data = str_replace('\/', '/', $data);

        $this->assertStringContainsString(
            $expected_json,
            $normalized_data,
            'Filtered loader URL and version should appear in localized script data.'
        );
    }

    /**
     * Ensure enqueue_loader() is idempotent and does not enqueue twice.
     */
    public function test_enqueue_loader_idempotent() {
        $GLOBALS['wp_scripts'] = null;
        wp_scripts();

        $this->frontend->enqueue_loader();
        $data_first = wp_scripts()->get_data( 'meteoprog-loader', 'before' );

        // Call again — should not change data or register twice
        $this->frontend->enqueue_loader();
        $data_second = wp_scripts()->get_data( 'meteoprog-loader', 'before' );

        // Even if the script was dequeued in between, the config is attached only once.
        wp_dequeue_script( 'meteoprog-loader' );
        $this->frontend->enqueue_loader();
        $data_third = wp_scripts()->get_data( 'meteoprog-loader', 'before' );

        // WP < 5.x may keep a leading `false` in the 'before' array, so count config entries.
        $configs = array_filter(
            (array) $data_third,
            function ( $code ) {
                return is_string( $code ) && false !== strpos( $code, 'window.MeteoprogLoaderConfig' );
            }
        );
        $this->assertCount( 1, $configs, 'Loader config must be attached only once.' );

        $this->assertSame(
            $data_first,
            $data_second,
            'enqueue_loader() should be idempotent and not duplicate localization or enqueue.'
        );
    }

    // -------------------------------------------------------------------------
    // Data layer: classic themes render content after wp_head (since 1.0.5)
    // -------------------------------------------------------------------------

    /**
     * The data layer must also be hooked to wp_footer, before footer scripts
     * (wp_print_footer_scripts runs at priority 20) load the loader.
     */
    public function test_print_data_layer_hooked_to_head_and_footer() {
        $this->assertNotFalse( has_action( 'wp_head', array( $this->frontend, 'print_data_layer' ) ) );

        $footer_priority = has_action( 'wp_footer', array( $this->frontend, 'print_data_layer' ) );
        $this->assertNotFalse( $footer_priority );
        $this->assertLessThan( 20, $footer_priority );
    }

    /**
     * Classic theme order: wp_head runs before the content is rendered, so the
     * IDs must be printed later, in the footer.
     */
    public function test_data_layer_printed_in_footer_when_rendered_after_head() {
        // wp_head: nothing rendered yet.
        ob_start();
        $this->frontend->print_data_layer();
        $head = ob_get_clean();
        $this->assertSame( '', $head );

        // Content rendered after wp_head.
        $this->frontend->build_html( 'late-id' );

        // wp_footer.
        ob_start();
        $this->frontend->print_data_layer();
        $footer = ob_get_clean();

        $this->assertStringContainsString( 'id="meteoprog-data-layer"', $footer );
        $this->assertStringContainsString( 'add("late-id");', $footer );
    }

    /**
     * Each ID is printed only once per page; the footer block prints only IDs
     * rendered after the head block and gets its own unique element ID.
     */
    public function test_data_layer_prints_each_id_once() {
        $this->frontend->build_html( 'aaa' );

        ob_start();
        $this->frontend->print_data_layer();
        $head = ob_get_clean();

        // Same ID rendered again, plus a new one.
        $this->frontend->build_html( 'aaa' );
        $this->frontend->build_html( 'bbb' );

        ob_start();
        $this->frontend->print_data_layer();
        $footer = ob_get_clean();

        ob_start();
        $this->frontend->print_data_layer();
        $third = ob_get_clean();

        $this->assertStringContainsString( 'id="meteoprog-data-layer"', $head );
        $this->assertStringContainsString( '"aaa"', $head );
        $this->assertStringNotContainsString( '"bbb"', $head );

        $this->assertStringContainsString( 'id="meteoprog-data-layer-2"', $footer );
        $this->assertStringContainsString( '"bbb"', $footer );
        $this->assertStringNotContainsString( '"aaa"', $footer );

        $this->assertSame( '', $third );
    }

    /**
     * End to end on wp_footer: a shortcode rendered after wp_head ends up in the
     * data layer, which is printed before the loader script tag.
     */
    public function test_footer_data_layer_printed_before_loader_script() {
        $GLOBALS['wp_scripts'] = null;
        wp_scripts();

        $this->frontend->shortcode( array( 'id' => 'footer-id' ) );

        // Keep only the callbacks under test on wp_footer (core and theme callbacks
        // may emit deprecation notices); hooks are restored after each test.
        $layer_priority   = has_action( 'wp_footer', array( $this->frontend, 'print_data_layer' ) );
        $scripts_priority = has_action( 'wp_footer', 'wp_print_footer_scripts' );
        $this->assertNotFalse( $layer_priority );
        $this->assertNotFalse( $scripts_priority );
        remove_all_actions( 'wp_footer' );
        add_action( 'wp_footer', array( $this->frontend, 'print_data_layer' ), $layer_priority );
        add_action( 'wp_footer', 'wp_print_footer_scripts', $scripts_priority );

        ob_start();
        do_action( 'wp_footer' );
        $footer = ob_get_clean();

        $GLOBALS['wp_scripts'] = null;

        $layer_pos  = strpos( $footer, 'add("footer-id");' );
        $loader_pos = strpos( $footer, 'loader-fallback.js' );

        $this->assertNotFalse( $layer_pos, 'Data layer with footer-id not printed on wp_footer.' );
        $this->assertNotFalse( $loader_pos, 'Loader script not printed on wp_footer.' );
        $this->assertLessThan( $loader_pos, $layer_pos, 'Data layer must be printed before the loader script.' );
    }

    /**
     * The inline data layer must not add an ID twice: loader-fallback.js may have
     * already added it from the DOM if an optimizer runs inline scripts late.
     */
    public function test_data_layer_push_is_idempotent() {
        $this->frontend->build_html( 'dup-id' );

        ob_start();
        $this->frontend->print_data_layer();
        $output = ob_get_clean();

        $this->assertStringContainsString( 'layer[i].id === id', $output );
        $this->assertStringContainsString( 'add("dup-id");', $output );
        $this->assertStringContainsString( '(window.meteoprogDataLayer = window.meteoprogDataLayer || [])', $output );
    }

    /**
     * loader-fallback.js must add informer containers found in the DOM to the data
     * layer (after DOMContentLoaded) before injecting the CDN loader, using the same
     * container ID prefix as build_html().
     */
    public function test_loader_fallback_syncs_data_layer_from_dom() {
        $js = file_get_contents( dirname( __DIR__ ) . '/assets/js/loader-fallback.js' );

        $html = $this->frontend->build_html( 'prefix-check' );
        $this->assertStringContainsString( 'id="meteoprogData_prefix-check"', $html );

        $this->assertStringContainsString( "var CONTAINER_PREFIX = 'meteoprogData_';", $js );
        $this->assertStringContainsString( 'querySelectorAll( \'div[id^="\' + CONTAINER_PREFIX', $js );
        $this->assertStringContainsString( 'DOMContentLoaded', $js );
        $this->assertLessThan(
            strpos( $js, "document.createElement( 'script' )" ),
            strpos( $js, 'syncDataLayer();' ),
            'Data layer must be synced before the CDN loader is injected.'
        );
    }

    // -------------------------------------------------------------------------
    // Informer ID validation and body preconnect (since 1.0.5)
    // -------------------------------------------------------------------------

    /**
     * build_html() accepts only informer-ID-shaped values.
     */
    public function test_build_html_rejects_invalid_ids() {
        $invalid = array( '', '   ', '../x', 'a b', 'a/b', 'a?b', '<b>1</b>', '"x"', str_repeat( 'a', 65 ), array( 'x' ), null );

        foreach ( $invalid as $id ) {
            $this->assertSame( '', $this->frontend->build_html( $id ), 'Invalid ID accepted: ' . var_export( $id, true ) );
        }

        $this->assertStringContainsString(
            'id="meteoprogData_50874052-0750-4e57-8424-d67d170492f3"',
            $this->frontend->build_html( ' 50874052-0750-4e57-8424-d67d170492f3 ' )
        );
        $this->assertStringContainsString( 'id="meteoprogData_123"', $this->frontend->build_html( 123 ) );
    }

    /**
     * PHP and JS must use the same informer ID pattern.
     */
    public function test_id_pattern_matches_loader_fallback() {
        $js = file_get_contents( dirname( __DIR__ ) . '/assets/js/loader-fallback.js' );

        $this->assertStringContainsString(
            'var VALID_ID = ' . Meteoprog_Informers_Frontend::ID_PATTERN . ';',
            $js
        );
    }

    /**
     * Classic themes: the first informer rendered after wp_head outputs a
     * preconnect hint itself, only once per page.
     */
    public function test_body_preconnect_after_wp_head() {
        $GLOBALS['wp_actions']['wp_head'] = 1;

        $first  = $this->frontend->build_html( 'first' );
        $second = $this->frontend->build_html( 'second' );

        $this->assertStringContainsString( '<link rel="preconnect" href="https://cdn.meteoprog.net" />', $first );
        $this->assertStringNotContainsString( 'preconnect', $second );
    }

    /**
     * No body preconnect before wp_head (block themes use the head hint) or if
     * the head hint has already been added.
     */
    public function test_no_body_preconnect_when_head_handles_it() {
        unset( $GLOBALS['wp_actions']['wp_head'] );
        $this->assertStringNotContainsString( 'preconnect', $this->frontend->build_html( 'before-head' ) );

        // wp_head: resource hints run with a queued informer.
        $urls = $this->frontend->add_resource_hints( array(), 'preconnect' );
        $this->assertContains( 'https://cdn.meteoprog.net', $urls );

        $GLOBALS['wp_actions']['wp_head'] = 1;
        $this->assertStringNotContainsString( 'preconnect', $this->frontend->build_html( 'after-head' ) );
    }
}
