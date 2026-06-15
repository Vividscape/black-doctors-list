<?php
/*
  Plugin Name: Toolset WooCommerce Blocks
  Plugin URI: https://toolset.com/course/custom-woocommerce-site/?utm_source=plugin&utm_medium=gui&utm_campaign=woocommerceblocks
  Description: Lets you add e-commerce functionality to any site, running any theme.
  Author: OnTheGoSystems
  Author URI: http://www.onthegosystems.com
  Version: 3.1.6
  WC tested up to: 9.0.2
 */



define( 'WC_VIEWS_VERSION', '3.1.6' );

require_once 'loader.php';

/**
 * Init WooCommerce Views.
 */
$bootstrap = new \WooViews\Bootstrap();
$bootstrap->init();

/**
 * Init Blocks.
 */
$bootstrap_blocks = new \WooViews\BootstrapBlocks();
$bootstrap_blocks->init();
