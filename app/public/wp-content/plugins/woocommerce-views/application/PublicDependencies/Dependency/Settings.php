<?php

namespace WooViews\PublicDependencies\Dependency;

/**
 * Class Settings
 *
 * @package WooViews\PublicDependencies\Dependency
 */
class Settings implements IGeneral {

	/**
	 * Loads settings page public dependencies.
	 */
	public function load_dependencies() {
		add_action( 'load-toolset_page_toolset-settings', static function () {
			wp_register_script(
				'woocommerce_views-settings-js',
				WV_BUNDLED_SCRIPT_PATH . '/settings.js',
				[],
				WC_VIEWS_VERSION,
				true
			);

			wp_enqueue_script( 'woocommerce_views-settings-js' );
		} );
	}
}
