<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Tests\Fixtures\Models;

use Scrapkit\FlashMessages\Contracts\ProvidesFlashResource;

/**
 * Implements the contract to map its own basename onto the `invoice` resource
 * key, so its metadata (feminine) comes from `invoice` rather than a snaked
 * `tax_document`.
 */
final class TaxDocument implements ProvidesFlashResource
{
    public function flashResourceKey(): string
    {
        return 'invoice';
    }
}
