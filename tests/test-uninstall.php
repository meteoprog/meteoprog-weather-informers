<?php
/**
 * Uninstall / Data Removal Tests for Meteoprog Weather Widgets.
 *
 * Covers:
 * - meteoprog_informers_on_uninstall(): removes only informer cache transients,
 *   keeps the API key and default informer settings.
 * - meteoprog_delete_all_plugin_data(): removes plugin options and cache transients.
 * - Neither function touches unrelated options (including names that would
 *   match if "_" were treated as a LIKE wildcard).
 *
 * @package    MeteoprogWeatherInformers
 * @subpackage Tests
 * @since      1.0.5
 * @author     meteoprog
 * @license    GPL-2.0-or-later
 */

class UninstallTest extends WP_Compat_TestCase {

    /**
     * Cache transient rows created by the plugin (value + timeout).
     *
     * @var string[]
     */
    private $cache_rows = array(
        '_transient_meteoprog_informers_cache_abc123',
        '_transient_timeout_meteoprog_informers_cache_abc123',
        '_transient_meteoprog_informers_cache_def456',
        '_transient_timeout_meteoprog_informers_cache_def456',
    );

    /**
     * Unrelated rows that must never be deleted.
     *
     * The last two would be matched by the old unescaped LIKE patterns,
     * because "_" is a single-character wildcard in SQL LIKE.
     *
     * @var string[]
     */
    private $foreign_rows = array(
        '_transient_other_plugin_cache',
        'meteoprog_unrelated_option',
        '_transient_meteoprogXinformers_cache_zzz',
        '_transient_timeout_meteoprogXinformers_cache_zzz',
    );

    /**
     * Seed options table before each test.
     *
     * @before
     */
    public function seed_options() {
        foreach ( array_merge( $this->cache_rows, $this->foreign_rows ) as $name ) {
            add_option( $name, 'value', '', 'no' );
        }
        add_option( 'meteoprog_api_key', 'test-key', '', 'no' );
        add_option( 'meteoprog_default_informer_id', 'test-informer-id', '', 'no' );
    }

    /**
     * Remove seeded options after each test.
     *
     * The DB transaction is rolled back by WP_UnitTestCase, but the options
     * object cache is not, so delete through the API to keep other tests isolated.
     *
     * @after
     */
    public function cleanup_options() {
        $names = array_merge(
            $this->cache_rows,
            $this->foreign_rows,
            array( 'meteoprog_api_key', 'meteoprog_default_informer_id' )
        );
        foreach ( $names as $name ) {
            delete_option( $name );
            // Rows removed by direct SQL are not cleared from the cache by delete_option().
            wp_cache_delete( $name, 'options' );
        }
        wp_cache_delete( 'alloptions', 'options' );
        wp_cache_delete( 'notoptions', 'options' );
    }

    /**
     * Check whether a row exists directly in the options table (bypassing caches).
     *
     * @param string $name Option name.
     * @return bool
     */
    private function row_exists( $name ) {
        global $wpdb;
        $count = $wpdb->get_var(
            $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name = %s", $name )
        );
        return (int) $count > 0;
    }

    public function test_uninstall_removes_cache_transients() {
        meteoprog_informers_on_uninstall();

        foreach ( $this->cache_rows as $name ) {
            $this->assertFalse( $this->row_exists( $name ), "Expected $name to be deleted on uninstall" );
        }
    }

    public function test_uninstall_keeps_plugin_settings() {
        meteoprog_informers_on_uninstall();

        $this->assertTrue( $this->row_exists( 'meteoprog_api_key' ) );
        $this->assertTrue( $this->row_exists( 'meteoprog_default_informer_id' ) );
    }

    public function test_uninstall_keeps_unrelated_options() {
        meteoprog_informers_on_uninstall();

        foreach ( $this->foreign_rows as $name ) {
            $this->assertTrue( $this->row_exists( $name ), "Expected $name to be kept on uninstall" );
        }
    }

    public function test_delete_all_removes_options_and_cache_transients() {
        meteoprog_delete_all_plugin_data();

        $this->assertFalse( $this->row_exists( 'meteoprog_api_key' ) );
        $this->assertFalse( $this->row_exists( 'meteoprog_default_informer_id' ) );
        foreach ( $this->cache_rows as $name ) {
            $this->assertFalse( $this->row_exists( $name ), "Expected $name to be deleted" );
        }
    }

    public function test_delete_all_keeps_unrelated_options() {
        meteoprog_delete_all_plugin_data();

        foreach ( $this->foreign_rows as $name ) {
            $this->assertTrue( $this->row_exists( $name ), "Expected $name to be kept" );
        }
    }
}
