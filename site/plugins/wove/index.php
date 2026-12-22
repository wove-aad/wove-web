<?php

use Kirby\Cms\App;

/**
 * Wove site helpers. Keep this small: one function per job.
 */
App::plugin('wove/site', []);

/**
 * An /assets/… path with ?v= set to the file's last change, so browsers
 * fetch a stylesheet or script again after a deploy.
 */
function wove_asset(string $path): string
{
	$file = kirby()->root('index') . $path;
	return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}
