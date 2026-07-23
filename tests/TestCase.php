<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Tests;

use Illuminate\Foundation\Application;
use Inertia\ServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Scrapkit\FlashMessages\FlashMessagesServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        // Start the array-driver session so direct flash()/push() calls work
        // outside an HTTP request.
        $this->app['session']->driver()->start();
    }

    /**
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return array_values(array_filter([
            ServiceProvider::class,
            FlashMessagesServiceProvider::class,
        ], static fn (string $provider): bool => class_exists($provider)));
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $config = $app['config'];

        $config->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        $config->set('app.locale', 'it');
        $config->set('app.fallback_locale', 'en');
        $config->set('cache.default', 'array');
        $config->set('session.driver', 'array');

        // The host application's resource metadata lives here in the tests.
        $app->useLangPath(__DIR__.'/Fixtures/lang');
    }
}
