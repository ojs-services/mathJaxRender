<?php

/**
 * @file plugins/generic/mathJaxRender/index.php
 *
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * @brief Wrapper for the MathJax for OJS plugin (OJS 3.4 / 3.5).
 *
 * OJS 3.4 and 3.5 load the namespaced plugin class directly and fall back to
 * this file only when the class loader does not know it yet. That happens when
 * this package is uploaded to a site upgraded from OJS 3.3: earlier in the same
 * request OJS looked the class up before the files were in place. The explicit
 * require below covers it.
 *
 * OJS 3.3 always loads plugins through this file, so this is also where a
 * package installed on the wrong OJS line is stopped: there the namespaced
 * class cannot load, and a fatal error here would break the whole site, its
 * command-line tools included. OJS 3.3 gets an inert placeholder that adds no
 * hooks and tells the administrator in the plugin list which package to
 * install instead.
 *
 * The line check asks for a class that OJS 3.4+ has always loaded by now and
 * that OJS 3.3 does not have, WITHOUT autoloading (second argument false): on
 * 3.3 an autoload attempt can reach another plugin's broad autoloader and end
 * in a "Cannot declare class" error.
 */

if (!class_exists('PKP\\core\\PKPApplication', false)) {
    // OJS 3.3: wrong package.
    // tara-yoksay: P04 this branch only runs on OJS 3.3, where import() exists
    import('lib.pkp.classes.plugins.GenericPlugin');
    // tara-yoksay: P06 OJS 3.3 placeholder class (global name on purpose)
    if (!class_exists('MathJaxRenderPlugin', false)) {
        class MathJaxRenderPlugin extends GenericPlugin
        {
            public function register($category, $path, $mainContextId = null)
            {
                parent::register($category, $path, $mainContextId);
                return true; // listed, but adds no hooks: the site is not touched
            }

            public function getDisplayName()
            {
                return 'MathJax for OJS (wrong package)';
            }

            public function getDescription()
            {
                // no angle brackets: the plugin list prints this as HTML
                return 'This package is for OJS 3.4 and 3.5 and does nothing on this site. '
                    . 'Delete it and install the OJS 3.3 package (the file whose name starts with mathJaxRender-ojs3.3-).';
            }
        }
    }
    return new MathJaxRenderPlugin();
}

if (!class_exists('APP\\plugins\\generic\\mathJaxRender\\MathJaxRenderPlugin', false)) {
    require_once __DIR__ . '/MathJaxRenderPlugin.php';
}

return new \APP\plugins\generic\mathJaxRender\MathJaxRenderPlugin();
