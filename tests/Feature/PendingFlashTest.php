<?php

declare(strict_types=1);

use Scrapkit\FlashMessages\Tests\Fixtures\Models\Invoice;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\Order;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\User;

it('auto-pushes a single success message at the end of the statement', function () {
    flash()->created(new User);

    $messages = flash()->messages();

    expect($messages)->toHaveCount(1)
        ->and($messages->first()->level)->toBe('success')
        ->and((string) $messages->first())->toBe('Utente creato con successo.');
});

it('collapses a chain to one message carrying the final outcome', function () {
    flash()->created(new User)->failed();

    $messages = flash()->messages();

    expect($messages)->toHaveCount(1)
        ->and($messages->first()->level)->toBe('error')
        ->and((string) $messages->first())->toBe('Impossibile creare utente.');
});

it('supports for()->operation()->outcome() and pushes once', function () {
    flash()->for(Order::class)->restored()->warning();

    $messages = flash()->messages();

    expect($messages)->toHaveCount(1)
        ->and($messages->first()->level)->toBe('warning')
        ->and((string) $messages->first())->toBe('Attenzione durante il ripristino di Order.');
});

it('defers the push while an assigned builder is still alive', function () {
    $pending = flash()->created(new User);

    expect(flash()->messages())->toHaveCount(0);

    unset($pending);

    expect(flash()->messages())->toHaveCount(1);
});

it('pushes explicitly and is idempotent', function () {
    $pending = flash()->created(new User);

    $pending->push();
    $pending->push();

    expect(flash()->messages())->toHaveCount(1);

    unset($pending);

    expect(flash()->messages())->toHaveCount(1);
});

it('renders a bulk feminine plural for a count', function () {
    flash()->deleted(Invoice::class, count: 3);

    expect((string) flash()->messages()->first())->toBe('3 fatture eliminate con successo.');
});

it('applies extra replacements and flags through the fluent modifiers', function () {
    flash()->created(new User)->dismissible(false)->id('welcome')->with(['extra' => 'x']);

    $message = flash()->messages()->first();

    expect($message->dismissible)->toBeFalse()
        ->and($message->id)->toBe('welcome')
        ->and($message->replacements)->toMatchArray(['resource' => 'utente', 'extra' => 'x']);
});
