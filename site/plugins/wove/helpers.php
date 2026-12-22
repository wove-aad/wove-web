<?php

use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Cms\Pages;

/**
 * Content helpers for the templates. Each one reads a page the same way
 * everywhere, so templates stay short and the content model lives in one
 * place (docs/content-model.md lists the fields).
 */

/** The listed children of a section page, newest first. */
function wove_list(string $parent, string $template): Pages
{
	$page = page($parent);
	if (!$page) return new Pages();
	return $page->children()->listed()->filterBy('intendedTemplate', $template)->sortBy('date', 'desc');
}

function wove_projects(): Pages { return wove_list('work', 'project'); }
function wove_posts(): Pages { return wove_list('wove-mind', 'post'); }
function wove_clients(): Pages { return page('clients')?->children()->listed() ?? new Pages(); }
function wove_areas(): Pages { return page('impact-areas')?->children()->listed() ?? new Pages(); }
function wove_service_pages(): Pages { return page('services')?->children()->listed() ?? new Pages(); }
function wove_people(): Pages { return page('people')?->children()->listed()->filterBy('intendedTemplate', 'person') ?? new Pages(); }

/** Announcements: short news with no page of their own, newest first. */
function wove_announcements(): Pages
{
	return page('announcements')?->children()->listed()->sortBy('date', 'desc') ?? new Pages();
}

/** The cover image, or the page's first image. */
function wove_cover(Page $page): ?File
{
	return $page->cover()->toFile() ?? $page->images()->first();
}

/** Service slugs from the services tags: labs, strategy, brand, digital. */
function wove_services(Page $page): array
{
	$valid = ['labs', 'strategy', 'brand', 'digital'];
	return array_values(array_intersect(array_map('strtolower', $page->services()->split(',')), $valid));
}

/** The impact area of a project, client or post: its own, or its client's. */
function wove_area(Page $page): ?Page
{
	if ($page->intendedTemplate()->name() === 'impact-area') return $page;
	return $page->area()->toPage() ?? $page->client()->toPage()?->area()->toPage();
}

/** The colour class for an impact area, e.g. area-public-services. */
function wove_area_class(?Page $area): string
{
	$keys = ['public-services', 'circular-economy', 'data-privacy', 'arts-culture', 'education', 'mission-led', 'futures'];
	if (!$area) return '';
	$key = $area->colour()->or($area->slug())->value();
	return in_array($key, $keys, true) ? 'area-' . $key : '';
}

/** Minutes to read a post's text, at 220 words a minute. */
function wove_reading_time(Page $page): string
{
	$words = str_word_count(strip_tags($page->text()->toBlocks()->toHtml()));
	return max(1, (int) round($words / 220)) . ' min read';
}

/** Options for the project card snippet. */
function wove_project_card(Page $p, string $size = 'default'): array
{
	return [
		'url'     => $p->url(),
		'title'   => $p->title()->value(),
		'client'  => $p->client()->toPage()?->title()->value(),
		'meta'    => $p->summary()->value(),
		'service' => wove_services($p)[0] ?? null,
		'image'   => wove_cover($p),
		'size'    => $size,
	];
}

/** Options for the post card snippet. The card style follows from the data. */
function wove_post_card(Page $p, ?string $style = null): array
{
	$author = $p->author()->toPage();
	$series = $p->series()->value() ?: null;
	return [
		'url'          => $p->url(),
		'title'        => $p->title()->value(),
		'service'      => wove_services($p)[0] ?? null,
		'author'       => $author?->title()->value(),
		'authorMeta'   => wove_reading_time($p),
		'avatar'       => $author ? wove_cover($author) : null,
		'image'        => $p->cover()->toFile(),
		'series'       => $series,
		'seriesColour' => $p->seriesColour()->or('lime')->value(),
		'style'        => $style,
	];
}

/** Testimonial items from a pages field (testimonials list). */
function wove_testimonials(Pages $pages): array
{
	return $pages->map(fn ($t) => [
		'quote'  => $t->quote()->value(),
		'name'   => $t->name()->value(),
		'client' => $t->client()->toPage()?->title()->value() ?? '',
	])->values();
}

/** The person to contact from a page, falling back to the site's default. */
function wove_contact(Page $page): array
{
	$person = $page->contact()->toPage() ?? site()->contact()->toPage();
	return [
		'prompt' => $page->contactPrompt()->or('Have a project in mind?')->value(),
		'name'   => $person ? $person->title()->value() . ($person->role()->isNotEmpty() ? ', ' . $person->role()->value() : '') : null,
		'avatar' => $person ? wove_cover($person) : null,
		'button' => [
			'label' => $person ? 'Talk to ' . explode(' ', $person->title()->value())[0] : 'Talk to us',
			'url'   => page('contact')?->url() ?? url('contact'),
		],
	];
}

/**
 * Where an old sector or tag address goes: the impact area with the same
 * slug, a mapped one, or the impact areas page. Only known slugs pass through.
 */
function wove_old_area(string $slug): string
{
	$map = option('wove.oldAreas', []);
	$slug = $map[$slug] ?? $slug;
	return wove_areas()->find($slug)?->url() ?? (page('impact-areas')?->url() ?? url());
}
