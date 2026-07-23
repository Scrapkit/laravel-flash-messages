<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Enums;

/**
 * The CRUD operation a flash message describes. The backing value is the
 * translation-key segment used to build `flash::crud.{operation}.{level}`.
 */
enum Operation: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Deleted = 'deleted';
    case Restored = 'restored';
    case ForceDeleted = 'forceDeleted';
}
