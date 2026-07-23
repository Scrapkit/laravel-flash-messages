<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages;

use Scrapkit\FlashMessages\Enums\Level;
use Scrapkit\FlashMessages\Enums\Operation;
use Scrapkit\FlashMessages\Resolvers\ResourceResolver;
use Throwable;

/**
 * Fluent, value-immutable builder for a single flash message.
 *
 * Every fluent call returns a NEW instance and marks its parent as
 * *superseded*, so a chain such as `flash()->created($user)->failed()` produces
 * exactly one message. The message is pushed automatically when the object is
 * destroyed (end of statement for an un-assigned temporary), or eagerly and
 * idempotently via {@see push()}.
 *
 * Contract: superseding prevents the double-push of an un-pushed chain; an
 * explicit {@see push()} is intentional and always wins (subject only to
 * idempotency).
 *
 * @phpstan-type Replacements array<string, int|string>
 */
final class PendingFlash
{
    private bool $superseded = false;

    private bool $pushed = false;

    /**
     * @param  Replacements  $extraReplacements
     * @param  array<string, int|string|null>  $extraContext
     */
    public function __construct(
        private readonly FlashManager $manager,
        private readonly ResourceResolver $resources,
        private readonly ?Operation $operation,
        private readonly object|string|null $resource,
        private readonly Level $level,
        private readonly ?int $count = null,
        private readonly bool $dismissible = true,
        private readonly ?string $id = null,
        private readonly array $extraReplacements = [],
        private readonly array $extraContext = [],
    ) {}

    // Operations (used after for(); the manager exposes resource-first variants).

    public function created(?int $count = null): self
    {
        return $this->withOperation(Operation::Created, $count);
    }

    public function updated(?int $count = null): self
    {
        return $this->withOperation(Operation::Updated, $count);
    }

    public function deleted(?int $count = null): self
    {
        return $this->withOperation(Operation::Deleted, $count);
    }

    public function restored(?int $count = null): self
    {
        return $this->withOperation(Operation::Restored, $count);
    }

    public function forceDeleted(?int $count = null): self
    {
        return $this->withOperation(Operation::ForceDeleted, $count);
    }

    // Outcome modifiers.

    public function success(): self
    {
        return $this->withLevel(Level::Success);
    }

    public function error(): self
    {
        return $this->withLevel(Level::Error);
    }

    /** Reads naturally on a failed operation; an alias of {@see error()}. */
    public function failed(): self
    {
        return $this->error();
    }

    public function warning(): self
    {
        return $this->withLevel(Level::Warning);
    }

    public function info(): self
    {
        return $this->withLevel(Level::Info);
    }

    // Other modifiers.

    public function for(object|string $resource): self
    {
        return $this->derive(resource: $resource, resourceProvided: true);
    }

    public function count(?int $count): self
    {
        return $this->derive(count: $count, countProvided: true);
    }

    public function dismissible(bool $dismissible = true): self
    {
        return $this->derive(dismissible: $dismissible);
    }

    public function id(?string $id): self
    {
        return $this->derive(id: $id, idProvided: true);
    }

    /**
     * Extra translation replacements merged on top of the resource label.
     *
     * @param  Replacements  $replacements
     */
    public function with(array $replacements): self
    {
        return $this->derive(extraReplacements: array_merge($this->extraReplacements, $replacements));
    }

    /**
     * Extra context values merged into the DTO's context array.
     *
     * @param  array<string, int|string|null>  $context
     */
    public function context(array $context): self
    {
        return $this->derive(extraContext: array_merge($this->extraContext, $context));
    }

    /**
     * Build the DTO and append it to the session. Idempotent (a no-op once
     * pushed) and a no-op while no operation has been chosen. Explicit calls
     * push even if this instance was superseded — that is deliberate intent.
     */
    public function push(): self
    {
        if ($this->pushed || $this->operation === null) {
            return $this;
        }

        $this->pushed = true;
        $this->manager->push($this->toMessage());

        return $this;
    }

    public function __destruct()
    {
        if ($this->pushed || $this->superseded || $this->operation === null) {
            return;
        }

        try {
            $this->push();
        } catch (Throwable) {
            // Auto-push runs at object destruction; a destructor must never let
            // a teardown-time failure escape. Explicit push() surfaces errors
            // normally for the caller to handle.
        }
    }

    private function withOperation(Operation $operation, ?int $count): self
    {
        return $this->derive(
            operation: $operation,
            operationProvided: true,
            count: $count ?? $this->count,
            countProvided: true,
        );
    }

    private function withLevel(Level $level): self
    {
        return $this->derive(level: $level);
    }

    /**
     * Clone this builder with the given overrides, marking this instance as
     * superseded so only the newest builder in a chain auto-pushes.
     *
     * @param  array<string, int|string>|null  $extraReplacements
     * @param  array<string, int|string|null>|null  $extraContext
     */
    private function derive(
        ?Operation $operation = null,
        bool $operationProvided = false,
        object|string|null $resource = null,
        bool $resourceProvided = false,
        ?Level $level = null,
        ?int $count = null,
        bool $countProvided = false,
        ?bool $dismissible = null,
        ?string $id = null,
        bool $idProvided = false,
        ?array $extraReplacements = null,
        ?array $extraContext = null,
    ): self {
        $this->superseded = true;

        return new self(
            manager: $this->manager,
            resources: $this->resources,
            operation: $operationProvided ? $operation : $this->operation,
            resource: $resourceProvided ? $resource : $this->resource,
            level: $level ?? $this->level,
            count: $countProvided ? $count : $this->count,
            dismissible: $dismissible ?? $this->dismissible,
            id: $idProvided ? $id : $this->id,
            extraReplacements: $extraReplacements ?? $this->extraReplacements,
            extraContext: $extraContext ?? $this->extraContext,
        );
    }

    private function toMessage(): FlashMessage
    {
        /** @var Operation $operation Guarded non-null by push(). */
        $operation = $this->operation;

        $key = sprintf('flash::crud.%s.%s', $operation->value, $this->level->value);

        $replacements = $this->extraReplacements;
        $gender = 'm';
        $resourceKey = null;

        if ($this->resource !== null) {
            $resolved = $this->resources->resolve($this->resource);
            $replacements = array_merge(['resource' => $resolved->label($this->count)], $replacements);
            $gender = $resolved->gender;
            $resourceKey = $resolved->key;
        }

        $context = array_merge([
            'operation' => $operation->value,
            'level' => $this->level->value,
            'gender' => $gender,
            'resourceKey' => $resourceKey,
            'modelId' => $this->modelId(),
        ], $this->extraContext);

        return new FlashMessage(
            level: $this->level->value,
            key: $key,
            replacements: $replacements,
            count: $this->count,
            context: $context,
            dismissible: $this->dismissible,
            id: $this->id,
        );
    }

    private function modelId(): int|string|null
    {
        $resource = $this->resource;

        if (is_object($resource) && method_exists($resource, 'getKey')) {
            $id = $resource->getKey();

            return is_int($id) || is_string($id) ? $id : null;
        }

        return null;
    }
}
