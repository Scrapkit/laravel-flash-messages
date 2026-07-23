<?php

declare(strict_types=1);

use Scrapkit\FlashMessages\FlashMessage;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\Invoice;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\User;

it('accumulates multiple messages within one request', function () {
    flash()->created(new User);
    flash()->deleted(Invoice::class, count: 3);

    $messages = flash()->messages();

    expect($messages)->toHaveCount(2)
        ->and((string) $messages[0])->toBe('Utente creato con successo.')
        ->and((string) $messages[1])->toBe('3 fatture eliminate con successo.');
});

it('returns the messages as DTOs from all()', function () {
    flash()->created(new User);

    expect(flash()->all())
        ->toHaveCount(1)
        ->each->toBeInstanceOf(FlashMessage::class);
});

it('serialises to copy-stable arrays', function () {
    flash()->created(new User);

    $array = flash()->toArray();

    expect($array)->toHaveCount(1)
        ->and($array[0])->toMatchArray([
            'level' => 'success',
            'key' => 'flash::crud.created.success',
            'replacements' => ['resource' => 'utente'],
            'count' => null,
        ])
        ->and($array[0]['context'])->toMatchArray([
            'operation' => 'created',
            'gender' => 'm',
            'resourceKey' => 'user',
            'modelId' => 7,
        ])
        ->and($array[0])->not->toHaveKey('message');
});

it('starts empty', function () {
    expect(flash()->messages())->toHaveCount(0)
        ->and(flash()->all())->toBe([])
        ->and(flash()->toArray())->toBe([]);
});
