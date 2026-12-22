<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages;

use Illuminate\Session\Store;
use Illuminate\Support\Collection;
use Scrapkit\FlashMessages\Enums\Level;
use Scrapkit\FlashMessages\Enums\Operation;
use Scrapkit\FlashMessages\Resolvers\ResourceResolver;
use Scrapkit\FlashMessages\Support\FlashConfig;

/**
 * Entry point and session boundary for flash messages.
 *
 * The CRUD verbs open a fluent {@see PendingFlash} builder; {@see push()} is
 * the single place that writes to the session; the reader methods expose what
 * was flashed. It is resolved fresh from the container on each `flash()` /
 * facade call, so it always sees the current request's session store (safe
 * under Octane).
 */
final class FlashManager
{
    public function __construct(
        private readonly ResourceResolver $resources,
    ) {}

    public function created(object|string $resource, ?int $count = null): PendingFlash
    {
        return $this->for($resource)->created($count);
    }

    public function updated(object|string $resource, ?int $count = null): PendingFlash
    {
        return $this->for($resource)->updated($count);
    }

    public function deleted(object|string $resource, ?int $count = null): PendingFlash
    {
        return $this->for($resource)->deleted($count);
    }

    public function restored(object|string $resource, ?int $count = null): PendingFlash
    {
        return $this->for($resource)->restored($count);
    }

    public function forceDeleted(object|string $resource, ?int $count = null): PendingFlash
    {
        return $this->for($resource)->forceDeleted($count);
    }

    /**
     * Start a builder targeting a resource without committing to an operation
     * yet, e.g. `flash()->for(Order::class)->restored()->warning()`.
     */
    public function for(object|string $resource): PendingFlash
    {
        return new PendingFlash(
            manager: $this,
            resources: $this->resources,
            operation: null,
            resource: $resource,
            level: $this->defaultLevel(),
            dismissible: FlashConfig::dismissible(),
        );
    }

    /**
     * Append a message to the session flash bag. Reads the current bag,
     * appends, and re-flashes the whole array so multiple messages accumulate
     * within one request and survive the redirect.
     */
    public function push(FlashMessage $message): void
    {
        $store = $this->store();
        $key = FlashConfig::sessionKey();

        $existing = $store->get($key, []);
        $messages = is_array($existing) ? $existing : [];
        $messages[] = $message;

        $store->flash($key, $messages);
    }

    /**
     * The flashed messages as a collection of DTOs. A session stored as JSON
     * gives them back as arrays; anything else is ignored.
     *
     * @return Collection<int, FlashMessage>
     */
    public function messages(): Collection
    {
        $existing = $this->store()->get(FlashConfig::sessionKey(), []);
        $messages = is_array($existing) ? $existing : [];

        return collect($messages)
            ->map(static fn (mixed $message): mixed => is_array($message) ? FlashMessage::fromArray($message) : $message)
            ->filter(static fn (mixed $message): bool => $message instanceof FlashMessage)
            ->values();
    }

    /**
     * @return array<int, FlashMessage>
     */
    public function all(): array
    {
        return $this->messages()->all();
    }

    /**
     * Structural array form (copy-stable), one entry per message.
     *
     * @return array<int, array<string, mixed>>
     */
    public function toArray(): array
    {
        return $this->messages()
            ->map(static fn (FlashMessage $message): array => $message->toArray())
            ->all();
    }

    private function defaultLevel(): Level
    {
        return Level::tryFrom(FlashConfig::defaultLevel()) ?? Level::Success;
    }

    private function store(): Store
    {
        /** @var Store $store */
        $store = app('session.store');

        return $store;
    }
}
