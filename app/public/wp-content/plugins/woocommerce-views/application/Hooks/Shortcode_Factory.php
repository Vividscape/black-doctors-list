<?php

namespace WooViews\Hooks;

use WooViews\Hooks\Shortcodes\Product_Stock;

/**
 * Class Shortcode_Factory
 *
 * @package WooViews\Hooks
 */
class Shortcode_Factory {

	/**
	 * @return IHook[]
	 */
	public function create( ) {
		$dic = apply_filters( 'toolset_dic', false );
		return [ $dic->make( Product_Stock::class ) ];
	}

}
