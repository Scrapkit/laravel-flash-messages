<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Enums;

/**
 * The outcome (severity) of a flash message. The backing value is the
 * translation-key segment used to build `flash::crud.{operation}.{level}`.
 */
enum Level: string
{
    case Success = 'success';
    case Error = 'error';
    case Warning = 'warning';
    case Info = 'info';
}
