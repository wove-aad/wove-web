<?php
/**
 * An image through the picture snippet, or a neutral placeholder when there's
 * no file yet. Options: image (File|null), ratio (float), sizes, widths,
 * class, loading, fetchpriority, alt.
 */
$ratio = $ratio ?? null;
$class = trim('media ' . ($class ?? ''));
if (($image ?? null) instanceof Kirby\Cms\File) {
  snippet('picture', [
    'file'          => $image,
    'ratio'         => $ratio,
    'sizes'         => $sizes ?? '100vw',
    'widths'        => $widths ?? [320, 480, 640, 960, 1280, 1920],
    'class'         => $class,
    'alt'           => $alt ?? $image->alt()->value() ?? '',
    'loading'       => $loading ?? 'lazy',
    'fetchpriority' => $fetchpriority ?? null,
  ]);
} else {
  $style = $ratio ? ' style="--ratio: ' . round($ratio, 4) . '"' : '';
  echo '<span class="' . html($class) . ' media--placeholder" aria-hidden="true"' . $style . '></span>';
}
