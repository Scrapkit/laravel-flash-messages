<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Resolvers;

use Illuminate\Support\Str;
use Scrapkit\FlashMessages\Contracts\ProvidesFlashResource;
use Scrapkit\FlashMessages\Support\FlashConfig;

/**
 * Turns a model instance or FQCN into a {@see ResolvedResource}.
 *
 * Metadata (singular/plural/gender) is read from the host application's
 * language file — default `lang/{locale}/flash-resources.php` — so hosts localise
 * their own domain vocabulary. When a resource is not declared the output is
 * ugly but never broken, and never throws.
 */
final class ResourceResolver
{
    public function resolve(object|string $resource): ResolvedResource
    {
        $key = $this->keyFor($resource);
        $basename = class_basename($resource);

        $fallbackSingular = Str::headline($basename);

        $meta = $this->metadataFor($key);

        $singular = $this->stringOr($meta['singular'] ?? null, $fallbackSingular);
        $plural = $this->stringOr($meta['plural'] ?? null, Str::plural($singular));
        $gender = $this->genderOr($meta['gender'] ?? null);

        return new ResolvedResource($key, $singular, $plural, $gender);
    }

    /**
     * The resource key: the contract when a model implements it, otherwise the
     * snake_case basename (e.g. `App\Models\Invoice` → `invoice`).
     */
    public function keyFor(object|string $resource): string
    {
        if ($resource instanceof ProvidesFlashResource) {
            return $resource->flashResourceKey();
        }

        return Str::snake(class_basename($resource));
    }

    /**
     * @return array<string, mixed>
     */
    private function metadataFor(string $key): array
    {
        $file = FlashConfig::resourcesKey();
        $meta = trans("{$file}.{$key}");

        return is_array($meta) ? $meta : [];
    }

    private function stringOr(mixed $value, string $fallback): string
    {
        return is_string($value) && $value !== '' ? $value : $fallback;
    }

    private function genderOr(mixed $value): string
    {
        return $value === 'f' ? 'f' : 'm';
    }
}
