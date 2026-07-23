<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Contracts;

/**
 * Optional contract a model may implement to control the key under which its
 * resource metadata (singular/plural/gender) is looked up in the app's
 * `flash-resources` language file.
 *
 * Implementing it is never required: models that don't get
 * `Str::snake(class_basename($model))` as their key.
 */
interface ProvidesFlashResource
{
    /**
     * The resource key, e.g. 'invoice'.
     */
    public function flashResourceKey(): string;
}
