<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Tests\Fixtures\Models;

/**
 * Masculine, declared in the fixture flash-resources, exposes getKey() so
 * modelId lands in the DTO context.
 */
final class User
{
    public function __construct(public int $id = 7) {}

    public function getKey(): int
    {
        return $this->id;
    }
}
