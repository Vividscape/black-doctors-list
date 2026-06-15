<?php

namespace WooViews\Hooks;

use WooViews\Hooks\Legacy\Remove_Sorting_Fields;
use WooViews\Settings\Persistence\Models\Global_Settings;

class Legacy_Factory {

	/**
	 * @return IHook[]
	 */
	public function create() {
		return [ new Remove_Sorting_Fields(new Global_Settings()) ];
	}

}
