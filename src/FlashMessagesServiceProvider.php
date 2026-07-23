<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages;

use Illuminate\Http\RedirectResponse;
use Scrapkit\FlashMessages\Integrations\Inertia\ShareFlashMessages;
use Scrapkit\FlashMessages\Resolvers\MessageResolver;
use Scrapkit\FlashMessages\Resolvers\ResourceResolver;
use Scrapkit\FlashMessages\Support\FlashConfig;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class FlashMessagesServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('flash-messages')
            ->hasConfigFile();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(ResourceResolver::class);
        $this->app->singleton(MessageResolver::class);

        // FlashManager holds no per-request state (it resolves the current
        // session store lazily), so a singleton is safe and Octane-friendly.
        $this->app->singleton(FlashManager::class);
    }

    public function packageBooted(): void
    {
        // Registered manually under the `flash::` namespace rather than via
        // hasTranslations(), which would derive `flash-messages::`.
        $this->loadTranslationsFrom($this->package->basePath('/../resources/lang'), 'flash');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                $this->package->basePath('/../resources/lang') => $this->app->langPath('vendor/flash'),
            ], 'flash-messages-translations');
        }

        if (FlashConfig::macrosEnabled()) {
            $this->registerRedirectMacros();
        }

        ShareFlashMessages::register();
    }

    /**
     * `return to_route('users.index')->flashCreated($user);`
     *
     * Each macro pushes a success message and returns the redirect for
     * chaining. Other outcomes use the fluent builder before the return.
     */
    private function registerRedirectMacros(): void
    {
        RedirectResponse::macro('flashCreated', function (object|string $resource, ?int $count = null): RedirectResponse {
            /** @var RedirectResponse $this */
            app(FlashManager::class)->created($resource, $count)->push();

            return $this;
        });

        RedirectResponse::macro('flashUpdated', function (object|string $resource, ?int $count = null): RedirectResponse {
            /** @var RedirectResponse $this */
            app(FlashManager::class)->updated($resource, $count)->push();

            return $this;
        });

        RedirectResponse::macro('flashDeleted', function (object|string $resource, ?int $count = null): RedirectResponse {
            /** @var RedirectResponse $this */
            app(FlashManager::class)->deleted($resource, $count)->push();

            return $this;
        });

        RedirectResponse::macro('flashRestored', function (object|string $resource, ?int $count = null): RedirectResponse {
            /** @var RedirectResponse $this */
            app(FlashManager::class)->restored($resource, $count)->push();

            return $this;
        });

        RedirectResponse::macro('flashForceDeleted', function (object|string $resource, ?int $count = null): RedirectResponse {
            /** @var RedirectResponse $this */
            app(FlashManager::class)->forceDeleted($resource, $count)->push();

            return $this;
        });
    }
}
