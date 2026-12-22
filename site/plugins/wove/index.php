<?php

use Kirby\Cms\App;

/**
 * Wove site helpers. Keep this small: one function per job.
 * Content helpers for the templates are in helpers.php.
 */
App::plugin('wove/site', [
	'options' => ['cache.contact' => true],
]);

require_once __DIR__ . '/helpers.php';

/**
 * An /assets/… path with ?v= set to the file's last change, so browsers
 * fetch a stylesheet or script again after a deploy.
 */
function wove_asset(string $path): string
{
	$file = kirby()->root('index') . $path;
	return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}
