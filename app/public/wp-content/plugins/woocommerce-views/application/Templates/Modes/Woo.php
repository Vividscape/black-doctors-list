<?php

namespace WooViews\Templates\Modes;

use WooViews\Templates\Types;

class Woo implements IMode {

	public function is_loadable( $template = Types::SINGLE ) {
		return true;
	}


	public function get_type() {
		return Types::WOO;
	}


	public function get_assigned_resource( $type ) {
		return null;
	}
}
