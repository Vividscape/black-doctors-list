<?php
namespace WooViews\Settings\Persistence\Models;

class AModel {

	/**
	 * @param string $string
	 *
	 * @return bool
	 */
	protected  function map_yes_no_to_bool( $string ) {
		if ( $string === 'yes' ) {
			return true;
		}

		return false;
	}


	/**
	 * @param bool $bool
	 *
	 * @return string
	 */
	protected function map_bool_to_yes_no( $bool ) {
		if ( $bool === true ) {
			return 'yes';
		}

		return 'no';
	}
}
