<?php
/**
 * Base class for plugin modules which can be initialized.
 *
 * @package Lumen_Blocks
 */

namespace Lumen_Blocks;

/**
 * Plugin module extended by other classes.
 */
abstract class Plugin_Module {
	/**
	 * Initialize the module.
	 */
	abstract public function init();
}
