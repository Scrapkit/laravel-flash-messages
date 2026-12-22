<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages;

use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;
use Scrapkit\FlashMessages\Resolvers\MessageResolver;
use Stringable;

/**
 * Immutable, session-safe description of a single flash message.
 *
 * It deliberately stores the translation KEY and its replacements, never the
 * rendered text. Resolution happens at render time (see {@see __toString()}),
 * which keeps the message correct when the locale changes between the request
 * that flashed it and the one that renders it, lets a frontend translate on its
 * own, and keeps {@see toArray()} stable against copy changes for test
 * assertions.
 *
 * @implements Arrayable<string, mixed>
 */
final readonly class FlashMessage implements Arrayable, JsonSerializable, Stringable
{
    /**
     * @param  string  $level  success|error|warning|info
     * @param  string  $key  full translation key, e.g. 'flash::crud.created.success'
     * @param  array<string, int|string>  $replacements  e.g. ['resource' => 'fattura']
     * @param  array<string, int|string|null>  $context  operation, level, resourceKey, gender, modelId
     */
    public function __construct(
        public string $level,
        public string $key,
        public array $replacements,
        public ?int $count = null,
        public array $context = [],
        public bool $dismissible = true,
        public ?string $id = null,
    ) {}

    /**
     * Rebuild a message from its {@see toArray()} form, which is what a session
     * stored as JSON gives back. Null when the data does not describe a
     * message.
     *
     * @internal
     *
     * @param  array<mixed>  $data
     */
    public static function fromArray(array $data): ?self
    {
        $level = $data['level'] ?? null;
        $key = $data['key'] ?? null;
        $replacements = $data['replacements'] ?? null;
        $count = $data['count'] ?? null;
        $context = $data['context'] ?? [];
        $dismissible = $data['dismissible'] ?? true;
        $id = $data['id'] ?? null;

        if (! is_string($level) || ! is_string($key) || ! is_array($replacements)
            || ! (is_int($count) || $count === null)
            || ! is_array($context)
            || ! is_bool($dismissible)
            || ! (is_string($id) || $id === null)) {
            return null;
        }

        /** @var array<string, int|string> $replacements */
        /** @var array<string, int|string|null> $context */
        return new self($level, $key, $replacements, $count, $context, $dismissible, $id);
    }

    /**
     * Resolve the translation now, in the current locale. Never throws: a
     * missing key degrades to the key string itself.
     */
    public function __toString(): string
    {
        return app(MessageResolver::class)->resolve($this);
    }

    /**
     * Structural, copy-stable representation: the key and replacements, never
     * the rendered text. Safe to assert on in tests and to hand to a frontend.
     *
     * @return array{level: string, key: string, replacements: array<string, int|string>, count: int|null, context: array<string, int|string|null>, dismissible: bool, id: string|null}
     */
    public function toArray(): array
    {
        return [
            'level' => $this->level,
            'key' => $this->key,
            'replacements' => $this->replacements,
            'count' => $this->count,
            'context' => $this->context,
            'dismissible' => $this->dismissible,
            'id' => $this->id,
        ];
    }

    /**
     * @return array{level: string, key: string, replacements: array<string, int|string>, count: int|null, context: array<string, int|string|null>, dismissible: bool, id: string|null}
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
