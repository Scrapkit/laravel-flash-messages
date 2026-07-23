<?php

declare(strict_types=1);

use Illuminate\Http\RedirectResponse;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\Invoice;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\User;

it('flashCreated pushes a success message and returns the redirect', function () {
    $redirect = redirect('/users')->flashCreated(new User);

    expect($redirect)->toBeInstanceOf(RedirectResponse::class)
        ->and(flash()->messages())->toHaveCount(1)
        ->and((string) flash()->messages()->first())->toBe('Utente creato con successo.');
});

it('flashDeleted supports bulk counts', function () {
    redirect('/invoices')->flashDeleted(Invoice::class, 5);

    expect((string) flash()->messages()->first())->toBe('5 fatture eliminate con successo.');
});

it('registers a macro for every CRUD verb', function () {
    expect(RedirectResponse::hasMacro('flashCreated'))->toBeTrue()
        ->and(RedirectResponse::hasMacro('flashUpdated'))->toBeTrue()
        ->and(RedirectResponse::hasMacro('flashDeleted'))->toBeTrue()
        ->and(RedirectResponse::hasMacro('flashRestored'))->toBeTrue()
        ->and(RedirectResponse::hasMacro('flashForceDeleted'))->toBeTrue();
});
