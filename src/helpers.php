<?php
use IvanDevprat\PrintLog\PrintLog;

// Only works if project doesn't have a print_log() function already.
if ( ! function_exists( 'print_log' ) ) {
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
	function print_log( mixed $var, bool $use_type = false ) {
		return PrintLog::log( $var, $use_type );
	}
}
