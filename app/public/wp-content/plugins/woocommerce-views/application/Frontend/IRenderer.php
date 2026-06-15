<?php

namespace WooViews\Frontend;

interface IRenderer {

	/**
	 * Returns rendered view HTML
	 *
	 * @param $view
	 * @param $model
	 *
	 * @return string
	 */
	public function render( $view, $model );
}
