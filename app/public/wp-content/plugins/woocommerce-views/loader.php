<?php

define( 'WOOCOMMERCE_VIEWS_PLUGIN_PATH', __DIR__ );
define( 'WOOCOMMERCE_VIEWS_LEGACY_PATH', __DIR__ . '/library/toolset/woocommerce-views/' );
define( 'WOOCOMMERCE_VIEWS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WC_VIEWS_FILE', __DIR__ . '/views-woocommerce.php' );

require_once __DIR__ . '/vendor/autoload.php';
require_once WOOCOMMERCE_VIEWS_PLUGIN_PATH . '/library/toolset/woocommerce-views/plugin.php';
