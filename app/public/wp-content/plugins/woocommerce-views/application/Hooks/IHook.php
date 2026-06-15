<?php

namespace WooViews\Hooks;

interface IHook {

	/**
	 * Registers the Hook
	 *
	 * @return mixed
	 */
	public function register();


	/**
	 * Defines the hook registration logic
	 *
	 * @return mixed
	 */
	public function define();
}
