<?php

declare(strict_types=1);

use Scrapkit\FlashMessages\Facades\Flash;
use Scrapkit\FlashMessages\FlashManager;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\User;

it('exposes flash() returning the manager singleton', function () {
    expect(flash())->toBeInstanceOf(FlashManager::class)
        ->and(flash())->toBe(app(FlashManager::class));
});

it('proxies the manager through the Flash facade', function () {
    Flash::created(new User);

    expect(Flash::messages())->toHaveCount(1)
        ->and((string) Flash::messages()->first())->toBe('Utente creato con successo.');
});
