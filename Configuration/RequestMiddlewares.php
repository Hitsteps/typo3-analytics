<?php

declare(strict_types=1);

/*
 * This file is part of the Hitsteps TYPO3 extension.
 *
 * Registered frontend middleware: rewrites the final HTML response.
 * The dependency order puts us after the page render is prepared (so the
 * response body holds the generated HTML) and after the CSP headers middleware
 * (so we do not break CSP header handling), but before the last pass-through
 * middlewares. Backend requests never touch the frontend stack.
 */

return [
    'frontend' => [
        'hitsteps/typo3-analytics/loader' => [
            'target' => \Hitsteps\Typo3Analytics\Middleware\HitstepsLoader::class,
            'after' => [
                'typo3/cms-frontend/tsfe',
                'typo3/cms-frontend/prepare-tsfe-rendering',
                'typo3/cms-frontend/shortcut-and-mountpoint-redirect',
                'typo3/cms-frontend/csp-headers',
            ],
            'before' => [
                'typo3/cms-core/response-propagation',
            ],
        ],
    ],
];
