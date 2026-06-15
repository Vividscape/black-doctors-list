<?php

namespace WooViews\Templates;

interface ITemplate {

	/**
	 * Single product template path
	 *
	 * @return string|null
	 */
	public function get_single_path();


	/**
	 * Product archive template path
	 *
	 * @return string|null
	 */
	public function get_archive_path();
}
