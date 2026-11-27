<?php

/**
 * @defgroup plugins_generic_mathJaxRender MathJax for OJS Plugin
 */

/**
 * @file index.php
 *
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * @ingroup plugins_generic_mathJaxRender
 * @brief Wrapper for the MathJax for OJS plugin. OJS's PluginRegistry loads
 *        each generic plugin by including its index.php and using the returned
 *        object, so this thin wrapper is required for the plugin to appear in
 *        the plugin manager list.
 *
 *        This package is for OJS 3.3. On OJS 3.4 and later the plugin stays
 *        off (OJS 3.4 and 3.5 accept null from this file) and the site keeps
 *        working. The check asks for a class that OJS 3.4+ has always loaded by
 *        now and that OJS 3.3 does not have, WITHOUT autoloading (second
 *        argument false): on 3.3 an autoload attempt can reach another plugin's
 *        broad autoloader and end in a "Cannot declare class" error.
 */

if (class_exists('PKP\\core\\PKPApplication', false)) {
	return null;
}

require_once('MathJaxRenderPlugin.inc.php');

return new MathJaxRenderPlugin();
