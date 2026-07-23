<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Facades;

use Illuminate\Support\Facades\Facade;
use Scrapkit\FlashMessages\FlashManager;

/**
 * @method static \Scrapkit\FlashMessages\PendingFlash created(object|string $resource, ?int $count = null)
 * @method static \Scrapkit\FlashMessages\PendingFlash updated(object|string $resource, ?int $count = null)
 * @method static \Scrapkit\FlashMessages\PendingFlash deleted(object|string $resource, ?int $count = null)
 * @method static \Scrapkit\FlashMessages\PendingFlash restored(object|string $resource, ?int $count = null)
 * @method static \Scrapkit\FlashMessages\PendingFlash forceDeleted(object|string $resource, ?int $count = null)
 * @method static \Scrapkit\FlashMessages\PendingFlash for(object|string $resource)
 * @method static void push(\Scrapkit\FlashMessages\FlashMessage $message)
 * @method static \Illuminate\Support\Collection<int, \Scrapkit\FlashMessages\FlashMessage> messages()
 * @method static array<int, \Scrapkit\FlashMessages\FlashMessage> all()
 * @method static array<int, array<string, mixed>> toArray()
 *
 * @see FlashManager
 */
final class Flash extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FlashManager::class;
    }
}
