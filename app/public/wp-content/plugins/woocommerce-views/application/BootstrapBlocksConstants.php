<?php

if ( ! defined( 'WV_BUNDLED_SCRIPT_PATH' ) ) {
	define( 'WV_BUNDLED_SCRIPT_PATH', WOOCOMMERCE_VIEWS_PLUGIN_URL . 'public/js' );
	define( 'WV_HMR_RUNNING', false );
} else {
	define( 'WV_HMR_RUNNING', true );
}
