<?php

declare(strict_types=1);

namespace Scrapkit\FlashMessages\Resolvers;

use Illuminate\Contracts\Translation\Translator;
use Scrapkit\FlashMessages\FlashMessage;

/**
 * Renders a {@see FlashMessage} into a localized string.
 *
 * Gender agreement lives here (principle 4): the resolver tries the
 * gender-specific key `…{level}.{gender}` and falls back to the flat
 * `…{level}` key, so languages without agreement (English) never need fake
 * gender arrays. Pluralisation uses the `singular|plural` `trans_choice`
 * syntax. A missing or misconfigured key degrades to the key string — ugly,
 * but never broken and never throwing.
 */
final class MessageResolver
{
    public function __construct(
        private readonly Translator $translator,
    ) {}

    public function resolve(FlashMessage $message): string
    {
        $key = $this->keyForGender($message);

        // Guard against a key that points to an array (e.g. a language file
        // missing the gender variant we fell back from): choice() would choke
        // on a non-string line. Degrade to the key instead of throwing.
        if (! is_string($this->translator->get($key))) {
            return $message->key;
        }

        return $this->translator->choice($key, $message->count ?? 1, $message->replacements);
    }

    /**
     * The gender-specific key when it exists, otherwise the flat key.
     */
    private function keyForGender(FlashMessage $message): string
    {
        $gender = $message->context['gender'] ?? null;

        if (! is_string($gender) || $gender === '') {
            return $message->key;
        }

        $genderKey = $message->key.'.'.$gender;

        return $this->has($genderKey) ? $genderKey : $message->key;
    }

    /**
     * Replicates Translator::has() without depending on the concrete class: a
     * key is present when it resolves to something other than itself.
     */
    private function has(string $key): bool
    {
        return $this->translator->get($key) !== $key;
    }
}
