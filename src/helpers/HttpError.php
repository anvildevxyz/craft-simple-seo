<?php

namespace anvildev\simpleseo\helpers;

use yii\web\NotFoundHttpException;

/**
 * HTTP error exceptions that render with the right status on Craft 5 and
 * Craft 6.
 *
 * On Craft 6 a site URL rule runs through the Yii adapter's site-route
 * fallback (`HandleYiiSiteRouteFallback`), which does not catch Yii's
 * `HttpException`. Laravel then renders a Yii 404 as a 500. Laravel does
 * know Symfony's HTTP exceptions, so on Craft 6 the 404 is Symfony's. On
 * Craft 5 there is no Symfony HttpKernel, and Yii's exception is the right
 * one.
 *
 * @author Anvil Dev
 * @since 1.0.6
 */
final class HttpError
{
    // Const Properties
    // =========================================================================

    /**
     * Symfony's 404 exception, present wherever Laravel is (Craft 6). A
     * string, so this class loads on Craft 5 too.
     */
    private const SYMFONY_NOT_FOUND = 'Symfony\Component\HttpKernel\Exception\NotFoundHttpException';

    // Public Methods
    // =========================================================================

    /**
     * A "404 Not Found" exception for the running Craft version. The caller
     * throws it.
     */
    public static function notFound(): \Throwable
    {
        $class = self::SYMFONY_NOT_FOUND;

        if (class_exists($class) && is_a($class, \Throwable::class, true)) {
            return new $class();
        }

        return new NotFoundHttpException();
    }
}
