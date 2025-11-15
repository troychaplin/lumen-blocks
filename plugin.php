<?php
/**
 * Plugin Name:       Lumen Blocks
 * Description:       A configuration for the Lumen block theme.
 * Requires at least: 6.6
 * Requires PHP:      7.0
 * Version:           0.1.0
 * Author:            Troy Chaplin
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lumen-blocks
 *
 * @package Lumen_Blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Include our bundled autoload if not loaded globally.
if ( ! class_exists( Lumen_Blocks\Plugin_Paths::class ) && file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
}

if ( ! class_exists( Lumen_Blocks\Plugin_Paths::class ) ) {
	wp_trigger_error( 'Lumen Blocks Plugin: Composer autoload file not found. Please run `composer install`.', E_USER_ERROR );
	return;
}

// Instantiate our modules.
$lumen_blocks_modules = array(
	new Lumen_Blocks\Register_Blocks( __DIR__ . '/build' ),
	new Lumen_Blocks\Enqueues( __DIR__ . '/build' ),
);


foreach ( $lumen_blocks_modules as $lumen_blocks_module ) {
	if ( is_a( $lumen_blocks_module, Lumen_Blocks\Plugin_Module::class ) ) {
		$lumen_blocks_module->init();
	}
}
