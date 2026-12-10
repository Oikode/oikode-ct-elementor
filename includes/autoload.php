<?php
/**
 * Autoloader: Oikode\CtElementor\<Name> -> includes/class-okcte-<name>.php
 * Oikode\CtElementor\<Dir>\<Name> -> <dir>/class-okcte-<name>.php
 *
 * @package Oikode\CtElementor
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register( function ( string $class ) {
	$prefix = 'Oikode\\CtElementor\\';
	if ( strpos( $class, $prefix ) !== 0 ) {
		return;
	}

	$relative = substr( $class, strlen( $prefix ) );
	$parts    = explode( '\\', $relative );
	$name     = array_pop( $parts );

	$dirs = [ 'admin', 'includes' ];
	$base = OKCTE_DIR . 'includes/';
	if ( $parts && in_array( strtolower( $parts[0] ), $dirs, true ) ) {
		$base = OKCTE_DIR . strtolower( array_shift( $parts ) ) . '/';
	}
	if ( $parts ) {
		$base .= strtolower( implode( '/', $parts ) ) . '/';
	}

	$kebab = strtolower( (string) preg_replace( '/(?<!^)[A-Z]/', '-$0', $name ) );
	$kebab = str_replace( '_', '-', $kebab );

	$file = $base . 'class-okcte-' . $kebab . '.php';
	if ( is_readable( $file ) ) {
		require_once $file;
	}
} );
