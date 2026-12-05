/* global window, document */
/*!
 * Meteoprog Weather Widget — loader wrapper.
 * https://meteoprog.com
 *
 * Part of the Meteoprog Weather Widget WordPress plugin.
 * Licensed under the GNU General Public License v2 or later.
 *
 * Enqueued by the plugin only on pages that contain at least one informer.
 * It loads the Meteoprog loader (https://cdn.meteoprog.net, documented in the
 * plugin readme under "External Services") once per page, asynchronously, and
 * makes sure the loader sees every informer on the page:
 *
 * - The loader URL comes from MeteoprogLoaderConfig, printed by the plugin before
 *   this file and filterable with 'meteoprog_loader_url'. An empty URL disables
 *   loading. If the config has not arrived (an optimization or security plugin
 *   delayed or blocked inline scripts), the default URL is used once the page
 *   has fully loaded.
 * - The loader reads window.meteoprogDataLayer only once. The inline data layer
 *   printed by the plugin is the primary source; this file also adds every
 *   informer container found in the DOM (div#meteoprogData_{id}), so widgets work
 *   even if that inline script runs late or not at all.
 * - The loader is inserted only once, even if this file is executed twice.
 */

( function ( window, document ) {
	'use strict';

	var DEFAULT_LOADER_URL = 'https://cdn.meteoprog.net/informerv4/1/loader.js';
	var LOADER_ELEMENT_ID = 'meteoprog-cdn-loader';
	var CONTAINER_PREFIX = 'meteoprogData_';
	var VALID_ID = /^[A-Za-z0-9_-]{1,64}$/;

	/**
	 * Resolve the loader URL.
	 *
	 * @param {boolean} allowDefault Use the default URL if the config is missing.
	 * @return {string} Loader URL, or an empty string if nothing should be loaded (yet).
	 */
	function getLoaderUrl( allowDefault ) {
		var config = window.MeteoprogLoaderConfig;

		if ( config && typeof config === 'object' ) {
			// Present config wins, including an empty URL (loading disabled by a filter).
			return typeof config.url === 'string' ? config.url : '';
		}

		return allowDefault ? DEFAULT_LOADER_URL : '';
	}

	/**
	 * Check whether the data layer already contains an informer ID.
	 *
	 * @param {Array}  layer Data layer.
	 * @param {string} id    Informer ID.
	 * @return {boolean} True if present.
	 */
	function hasId( layer, id ) {
		var i;

		for ( i = 0; i < layer.length; i++ ) {
			if ( layer[ i ] && layer[ i ].id === id ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Add informer containers present in the DOM to the data layer.
	 *
	 * IDs that are already in the data layer or do not look like informer IDs
	 * are skipped.
	 *
	 * @return {void}
	 */
	function syncDataLayer() {
		var layer = window.meteoprogDataLayer;
		var nodes, id, i;

		if ( Object.prototype.toString.call( layer ) !== '[object Array]' ) {
			layer = [];
			window.meteoprogDataLayer = layer;
		}

		nodes = document.querySelectorAll( 'div[id^="' + CONTAINER_PREFIX + '"]' );

		for ( i = 0; i < nodes.length; i++ ) {
			id = nodes[ i ].id.substring( CONTAINER_PREFIX.length );

			if ( VALID_ID.test( id ) && ! hasId( layer, id ) ) {
				layer.push( { id: id } );
			}
		}
	}

	/**
	 * Sync the data layer and insert the loader, once per page.
	 *
	 * @param {boolean} allowDefault Use the default URL if the config is missing.
	 * @return {void}
	 */
	function injectLoader( allowDefault ) {
		var url, script;

		// The loader renders every data layer entry on each run: insert it only once.
		if ( document.getElementById( LOADER_ELEMENT_ID ) ) {
			return;
		}

		url = getLoaderUrl( allowDefault );

		if ( url === '' ) {
			return;
		}

		try {
			syncDataLayer();
		} catch ( e ) {
			// The inline data layer printed by the plugin is still in place: load anyway.
		}

		script = document.createElement( 'script' );
		script.id = LOADER_ELEMENT_ID;
		script.src = url;
		script.async = true;

		( document.head || document.documentElement ).appendChild( script );
	}

	function onReady() {
		injectLoader( document.readyState === 'complete' );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', onReady );
	} else {
		onReady();
	}

	// Last chance: the config may have been delayed, or DOMContentLoaded missed.
	window.addEventListener( 'load', function () {
		injectLoader( true );
	} );
}( window, document ) );
