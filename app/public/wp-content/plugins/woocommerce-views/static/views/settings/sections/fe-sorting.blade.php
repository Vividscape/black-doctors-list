<p class="notice notice-warning"><?php  _e( '<strong>This is a legacy option</strong> - If you unset it, you cannot turn it on again. Once unset the sorting will default to the settings specified in the WordPress Archives assigned to product archives.', 'woocommerce-views' ); ?></p>

<input type="checkbox" id="wcb_frontend_sorting_enabled" name="wcb_frontend_sorting_enabled"
	@if($model['frontend_sorting_enabled'] == 'yes') checked @endif/>
<label
	for="wcb_frontend_sorting_enabled"><?php esc_html_e( 'Use default WooCommerce sorting and pagination for product archives.', 'woocommerce-view' ); ?></label>
<p class="description"><?php esc_html_e( 'By default, use WooCommerce built-in sorting and pagination in product archives. If you want to build your own sorting or pagination solution using Toolset front-end sorting controls, then un-check this setting.', 'woocommerce-views' ); ?></p>
