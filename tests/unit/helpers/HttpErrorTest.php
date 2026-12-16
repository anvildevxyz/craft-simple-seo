<?php

namespace anvildev\simpleseo\tests\unit\helpers;

use anvildev\simpleseo\helpers\HttpError;
use PHPUnit\Framework\TestCase;
use yii\web\NotFoundHttpException;

/**
 * The sitemap and robots routes 404 through this helper. On Craft 6 a Yii
 * 404 from a site URL rule renders as a 500, so there the helper must hand
 * out Symfony's exception, which Laravel renders as a 404. The suite runs on
 * both vendors, so each run pins the branch for the Craft it runs on.
 *
 * @author Anvil Dev
 * @since 1.0.6
 */
class HttpErrorTest extends TestCase
{
    // Const Properties
    // =========================================================================

    private const SYMFONY_NOT_FOUND = 'Symfony\Component\HttpKernel\Exception\NotFoundHttpException';

    // Public Methods
    // =========================================================================

    public function testNotFoundIsA404ForTheRunningCraft(): void
    {
        $exception = HttpError::notFound();

        if (class_exists(self::SYMFONY_NOT_FOUND)) {
            $this->assertInstanceOf(self::SYMFONY_NOT_FOUND, $exception);
            $this->assertSame(404, $exception->getStatusCode());

            return;
        }

        $this->assertInstanceOf(NotFoundHttpException::class, $exception);
        $this->assertSame(404, $exception->statusCode);
    }

    public function testEveryCallReturnsAFreshException(): void
    {
        $this->assertNotSame(HttpError::notFound(), HttpError::notFound());
    }
}
