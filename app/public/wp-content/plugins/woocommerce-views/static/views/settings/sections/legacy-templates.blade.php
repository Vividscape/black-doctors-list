<div id="wcb_template_switch_container">
	<p class="notice notice-warning"><b>{{ $model['theme_name'] }}</b><?php  esc_html_e( ' is currently overriding some of our templates and your Toolset Product Archives or Product Content Templates might not be used.', 'woocommerce-views' ); ?></p>

	@if($model['is_theme_archive'])
		<div>
			<label>Loaded Products Archive Template: <input type="text" value="{!! $model['archive_template_path'] !!}" size="80" disabled="disabled"></label>
		</div>
	@endif

	@if($model['is_theme_single'])
		<div>
			<label>Loaded Single Product Template: <input type="text" value="{!! $model['archive_template_path'] !!}" size="80" disabled="disabled" /></label>
		</div>
	@endif
	<div>
		{!! $model['nonce_field'] !!}
		<button type="button" id="js-wcb-switch-templates" name="wcb-switch-templates" class="button-secondary form-button button">
			<?php esc_html_e('Switch To Use Toolset WooCommerce Blocks Templates', 'woocommerce-views'); ?>
		</button>
	</div>
</div>
<div id="wcb_template_switch_success_container" style="display: none;">
	<b>Switch completed successfully:</b> Toolset Product Archives and Product Content Templates can be used now.
</div>
