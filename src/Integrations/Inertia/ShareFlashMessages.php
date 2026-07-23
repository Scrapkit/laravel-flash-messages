<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Integrations\Inertia;

use Inertia\Inertia;
use Scrapkit\FlashMessages\FlashManager;
use Scrapkit\FlashMessages\FlashMessage;
use Scrapkit\FlashMessages\Support\FlashConfig;

/**
 * Optional Inertia adapter. Kept in Integrations/ so the core never references
 * Inertia — this class is the only place that does, and it is a no-op unless
 * inertiajs/inertia-laravel is installed and the integration is enabled.
 */
final class ShareFlashMessages
{
    /**
     * Register the flash messages as a shared Inertia prop. The closure runs
     * when the Inertia response is built, so it reads the session (and resolves
     * copy) in the current locale — resolution stays lazy.
     */
    public static function register(): void
    {
        if (! FlashConfig::inertiaEnabled() || ! class_exists(Inertia::class)) {
            return;
        }

        Inertia::share(FlashConfig::inertiaProp(), static fn (): array => (new self)->toArray());
    }

    /**
     * The shared payload: one entry per message. Structural `key`+`replacements`
     * are always present (for frontends that translate themselves); the
     * rendered `message` is added too unless disabled.
     *
     * @return array<int, array<string, mixed>>
     */
    public function toArray(): array
    {
        $resolve = FlashConfig::inertiaResolve();

        return app(FlashManager::class)
            ->messages()
            ->map(static function (FlashMessage $message) use ($resolve): array {
                $data = $message->toArray();

                if ($resolve) {
                    $data['message'] = (string) $message;
                }

                return $data;
            })
            ->all();
    }
}
