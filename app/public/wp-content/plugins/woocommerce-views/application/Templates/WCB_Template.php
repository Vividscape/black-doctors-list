<?php

namespace WooViews\Templates;

class WCB_Template implements ITemplate {

	public function get_single_path() {
		return $this->get_full_template_path( 'single-product.php' );
	}


	public function get_archive_path() {
		return $this->get_full_template_path( 'archive-product.php' );
	}


	private function get_full_template_path( $template ) {
		$template_path = sprintf( '%s/library/toolset/woocommerce-views/templates/%s', WOOCOMMERCE_VIEWS_PLUGIN_PATH, $template );
		if ( file_exists( $template_path ) ) {
			return $template_path;
		}

		return null;
	}
}
