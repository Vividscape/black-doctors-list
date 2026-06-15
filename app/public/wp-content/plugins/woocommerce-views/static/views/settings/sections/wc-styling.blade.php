<input type="checkbox" id="wcb_frontend_sorting_enabled" name="wcb_use_woocommerce_styling"
	@if($model['use_woocommerce_styling'] == 'yes') checked @endif"/>
<label
	for="wcb_use_woocommerce_styling"><?php esc_html_e( 'Add a container DIV around the post body for WooCommerce styling', 'woocommerce-view' ); ?></label>
<p class="description"><?php esc_html_e( 'Allows you to add a container with classes that help display WooCommerce elements correctly. Normally, you should leave this option selected, unless you are going to add these classes manually.', 'woocommerce-views' ); ?></p>

{!! $model['nonce_field'] !!}
