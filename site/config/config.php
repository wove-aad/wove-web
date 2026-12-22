<?php
/**
 * Kirby configuration: https://getkirby.com/docs/reference/system/options
 * Tracked in git on purpose. Never put secrets here: read them with getenv().
 * Local overrides go in config.localhost.php or config.127.0.0.1.php, which
 * stay out of git (the /site/config/* rule in .gitignore).
 */
return [
    'debug' => false,
    'auth' => [
      'methods' => ['password', 'password-reset']
    ],
    'blocks' => [
        'fieldsets' => [
            'text' => [
                'label' => 'Text',
                'type' => 'group',
                'fieldsets' => [
                    'heading' => [
                        'extends' => 'blocks/heading',
                        'fields' => [
                            'customId' => [
                                'label' => 'Custom ID',
                                'type' => 'text'
                            ],
                            'customClass' => [
                                'label' => 'Custom style / class',
                                'type' => 'text'
                            ],
                            'level' => [
                                'options' => [
                                    'h2',
                                    'h3',
                                    'h4',
                                    'h5'
                                ]
                            ]
                        ]
                    ],
                    'text' => [
                        'extends' => 'blocks/text',
                        'nodes' => [
                            'heading',
                            'bulletList',
                            'orderedList'
                        ]
                    ],
                    'list',
                    'quote',
                    'line',
                ]
            ],
            'media' => [
                'label' => 'Media',
                'type' => 'group',
                'fieldsets' => [
                    'image',
                    'gallery',
                    'video',
                ]
            ],
        ]
    ],
    'sitemap.ignore' => ['error', 'announcements', 'testimonials'],
    'routes' => [
        // Old addresses from the 2026 site. 301 so search engines move with them.
        ['pattern' => 'team', 'action' => fn () => go('people', 301)],
        ['pattern' => 'our-work', 'action' => fn () => go('work', 301)],
        ['pattern' => 'sector', 'action' => fn () => go('impact-areas', 301)],
        ['pattern' => 'sector/(:any)', 'action' => fn ($slug) => go(wove_old_area($slug), 301)],
        ['pattern' => 'tag/(:any)', 'action' => fn ($slug) => go(wove_old_area($slug), 301)],
        ['pattern' => 'work/helping-citizens-in-ireland-transition-towards-a-circular-economy', 'action' => fn () => go('work/circular-ie', 301)],
        ['pattern' => 'services/(:any)/(:all)', 'action' => fn ($service) => go('services/' . $service, 301)],
        [
            'pattern' => 'robots.txt',
            'action'  => function () {
                return new Kirby\Cms\Response(snippet('robots', [], true), 'text/plain');
            }
        ],
        [
            'pattern' => 'sitemap.xml',
            'action'  => function () {
                $ignore = kirby()->option('sitemap.ignore', ['error']);
                $pages  = site()->index()->listed()->filter(fn ($p) => !in_array($p->uri(), $ignore));
                return new Kirby\Cms\Response(snippet('sitemap', compact('pages'), true), 'application/xml');
            }
        ],
        [
            // Component preview for checking the build. Signed-in Panel users or local only.
            'pattern' => 'components',
            'action'  => function () {
                $kirby = kirby();
                if ($kirby->user() === null && $kirby->environment()->isLocal() === false) {
                    return false;
                }
                return new Kirby\Cms\Page([
                    'slug'     => 'components',
                    'template' => 'components',
                    'content'  => ['title' => 'Components', 'robots' => 'noindex,nofollow'],
                ]);
            }
        ],
    ],
];
