<?php
namespace IvanDevprat\PrintLog;

/**
 * Debugging helper function that dumps readable variables to the PHP error log.
 *
 * @package IvanDevprat\PrintLog
 */
class PrintLog {

	/**
	 * Logs any variable as readable dump to the PHP error log for debugging.
	 * Shortcut for the error log function coupled with either print_r or var_dump depending
	 * if you need the type or not.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $var The variable to be logged.
	 * @param bool  $use_type Optional. If you need to display type, set to true. Defaults to false.
	 * @return bool true on success.
	 */
	public static function log( mixed $var, bool $use_type = false ): bool {
		if ( $use_type ) {
			ob_start();
			var_dump( $var );
			return error_log( ob_get_clean() );
		}
		return error_log( print_r( $var, true ) );
	}
}
