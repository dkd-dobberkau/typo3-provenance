<?php

declare(strict_types=1);

namespace CmsProvenance\Provenance\Tests\Functional\WellKnown;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\MiddlewareStackResolver;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Well-known answers are public and cacheable, so they are produced before
 * any backend or frontend user, or the preview simulation that depends on
 * them (ADMCMD_simTime), can change what the request sees.
 */
final class MiddlewareOrderTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'cms-provenance/provenance',
    ];

    #[Test]
    public function wellKnownRunsBeforeAuthenticationAndPreview(): void
    {
        $stack = $this->get(MiddlewareStackResolver::class)->resolve('frontend');
        // TYPO3 13 returns an array, TYPO3 14 an ArrayObject.
        $position = array_flip(array_keys($stack instanceof \ArrayObject ? $stack->getArrayCopy() : $stack));
        $router = $position['cms-provenance/well-known'];
        // Orientation-independent: "runs before X" means X lies on the same side as the page resolver.
        $direction = $position['typo3/cms-frontend/page-resolver'] <=> $router;

        foreach (['typo3/cms-frontend/backend-user-authentication', 'typo3/cms-frontend/authentication', 'typo3/cms-frontend/preview-simulator'] as $later) {
            self::assertSame($direction, $position[$later] <=> $router, $later);
        }
        self::assertSame(-$direction, $position['typo3/cms-frontend/site'] <=> $router);
    }
}
