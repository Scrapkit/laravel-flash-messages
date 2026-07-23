<?php

declare(strict_types=1);

use Scrapkit\FlashMessages\FlashMessage;

it('renders itself lazily through __toString in the current locale', function () {
    $message = new FlashMessage(
        level: 'success',
        key: 'flash::crud.created.success',
        replacements: ['resource' => 'utente'],
        count: 1,
        context: ['gender' => 'm'],
    );

    expect((string) $message)->toBe('Utente creato con successo.');
});

it('exposes a copy-stable structural array that never contains rendered text', function () {
    $message = new FlashMessage(
        level: 'success',
        key: 'flash::crud.created.success',
        replacements: ['resource' => 'utente'],
        count: 1,
        context: ['operation' => 'created', 'level' => 'success', 'gender' => 'm', 'resourceKey' => 'user', 'modelId' => 7],
        dismissible: true,
        id: 'abc',
    );

    expect($message->toArray())->toBe([
        'level' => 'success',
        'key' => 'flash::crud.created.success',
        'replacements' => ['resource' => 'utente'],
        'count' => 1,
        'context' => ['operation' => 'created', 'level' => 'success', 'gender' => 'm', 'resourceKey' => 'user', 'modelId' => 7],
        'dismissible' => true,
        'id' => 'abc',
    ]);

    expect($message->toArray())->not->toHaveKey('message');
});

it('serialises to json using the structural array', function () {
    $message = new FlashMessage('info', 'flash::crud.updated.info', ['resource' => 'fattura'], null);

    expect(json_decode(json_encode($message), true))->toMatchArray([
        'level' => 'info',
        'key' => 'flash::crud.updated.info',
        'replacements' => ['resource' => 'fattura'],
    ]);
});
