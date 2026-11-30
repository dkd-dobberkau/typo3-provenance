<?php

declare(strict_types=1);

use CmsProvenance\Provenance\WellKnown\WellKnownRouter;

return [
    'frontend' => [
        'cms-provenance/well-known' => [
            'target' => WellKnownRouter::class,
            'after' => ['typo3/cms-frontend/site'],
            // Answers are public and cacheable, so they are produced before
            // any logged-in user or preview simulation (ADMCMD_simTime) can
            // change what the request sees.
            'before' => [
                'typo3/cms-frontend/backend-user-authentication',
                'typo3/cms-frontend/authentication',
                'typo3/cms-frontend/preview-simulator',
                'typo3/cms-frontend/base-redirect-resolver',
            ],
        ],
    ],
];
