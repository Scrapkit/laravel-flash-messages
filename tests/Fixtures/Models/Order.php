<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Tests\Fixtures\Models;

/**
 * Deliberately NOT declared in the fixture flash-resources, to exercise the
 * "ugly but never broken" fallback (headline + Str::plural + gender m).
 */
final class Order {}
