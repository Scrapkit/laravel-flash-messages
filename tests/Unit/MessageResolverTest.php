<?php

declare(strict_types=1);

use Scrapkit\FlashMessages\FlashMessage;
use Scrapkit\FlashMessages\Resolvers\MessageResolver;

function renderMessage(FlashMessage $message): string
{
    return app(MessageResolver::class)->resolve($message);
}

function makeMessage(string $key, array $replacements, ?int $count, string $gender, string $level = 'success'): FlashMessage
{
    return new FlashMessage(
        level: $level,
        key: $key,
        replacements: $replacements,
        count: $count,
        context: ['gender' => $gender],
    );
}

it('renders the masculine singular with participle agreement', function () {
    $message = makeMessage('flash::crud.created.success', ['resource' => 'utente'], 1, 'm');

    expect(renderMessage($message))->toBe('Utente creato con successo.');
});

it('renders the feminine plural with participle agreement', function () {
    $message = makeMessage('flash::crud.created.success', ['resource' => 'fatture'], 3, 'f');

    expect(renderMessage($message))->toBe('3 fatture create con successo.');
});

it('falls back to the flat key when no gender variant exists', function () {
    $message = makeMessage('flash::crud.created.error', ['resource' => 'utente'], 1, 'm', 'error');

    expect(renderMessage($message))->toBe('Impossibile creare utente.');
});

it('uses the flat English keys under the en locale', function () {
    app()->setLocale('en');

    $message = makeMessage('flash::crud.created.success', ['resource' => 'user'], 1, 'm');

    expect(renderMessage($message))->toBe('User created successfully.');
});

it('degrades to the key itself for a missing translation and never throws', function () {
    $message = makeMessage('flash::crud.frobnicated.success', ['resource' => 'x'], 1, 'm');

    expect(renderMessage($message))->toBe('flash::crud.frobnicated.success');
});
