<?php

declare(strict_types=1);

use Inertia\Inertia;
use Scrapkit\FlashMessages\Integrations\Inertia\ShareFlashMessages;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\User;

it('builds a payload with structural fields and the resolved message', function () {
    flash()->created(new User);

    $payload = (new ShareFlashMessages)->toArray();

    expect($payload)->toHaveCount(1)
        ->and($payload[0]['key'])->toBe('flash::crud.created.success')
        ->and($payload[0]['replacements'])->toBe(['resource' => 'utente'])
        ->and($payload[0]['message'])->toBe('Utente creato con successo.');
});

it('registers the flash prop as a shared inertia value', function () {
    flash()->created(new User);

    $shared = Inertia::getShared('flash');

    expect($shared)->toBeCallable()
        ->and(value($shared))->toBeArray()->toHaveCount(1);
});

it('omits the resolved message when resolve is disabled', function () {
    config()->set('flash-messages.inertia.resolve', false);

    flash()->created(new User);

    $payload = (new ShareFlashMessages)->toArray();

    expect($payload[0])->not->toHaveKey('message')
        ->and($payload[0]['key'])->toBe('flash::crud.created.success');
});
