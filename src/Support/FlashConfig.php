<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Support;

/**
 * Typed accessors for the package configuration. Centralising the reads keeps
 * the untyped `config()` return values contained and lets the rest of the code
 * stay strictly typed.
 */
final class FlashConfig
{
    public static function sessionKey(): string
    {
        $key = config('flash-messages.session_key', 'flash.messages');

        return is_string($key) && $key !== '' ? $key : 'flash.messages';
    }

    /**
     * The name of the app language file that holds resource metadata,
     * e.g. `flash-resources` → `lang/{locale}/flash-resources.php`.
     */
    public static function resourcesKey(): string
    {
        $key = config('flash-messages.resources_key', 'flash-resources');

        return is_string($key) && $key !== '' ? $key : 'flash-resources';
    }

    public static function defaultLevel(): string
    {
        $level = config('flash-messages.default_level', 'success');

        return is_string($level) && $level !== '' ? $level : 'success';
    }

    public static function dismissible(): bool
    {
        return (bool) config('flash-messages.dismissible', true);
    }

    public static function macrosEnabled(): bool
    {
        return (bool) config('flash-messages.macros', true);
    }

    public static function helperEnabled(): bool
    {
        return (bool) config('flash-messages.helper', true);
    }

    public static function inertiaEnabled(): bool
    {
        return (bool) config('flash-messages.inertia.enabled', true);
    }

    public static function inertiaProp(): string
    {
        $prop = config('flash-messages.inertia.prop', 'flash');

        return is_string($prop) && $prop !== '' ? $prop : 'flash';
    }

    public static function inertiaResolve(): bool
    {
        return (bool) config('flash-messages.inertia.resolve', true);
    }
}
