<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Resolvers;

/**
 * Immutable result of resolving a model/FQCN into the pieces the message
 * resolver needs: the lookup key, the singular/plural human labels and the
 * grammatical gender used to pick the participle agreement.
 */
final readonly class ResolvedResource
{
    /**
     * @param  string  $gender  'm' or 'f'
     */
    public function __construct(
        public string $key,
        public string $singular,
        public string $plural,
        public string $gender,
    ) {}

    /**
     * The human label for the given cardinality (1 → singular, else plural).
     */
    public function label(?int $count): string
    {
        return ($count ?? 1) === 1 ? $this->singular : $this->plural;
    }
}
