<?php

declare(strict_types=1);

use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Scrapkit\FlashMessages\FlashMessage;
use Scrapkit\FlashMessages\Integrations\Inertia\ShareFlashMessages;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\Invoice;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\User;

function useSession(string $serialization): void
{
    $store = new Store('session', new ArraySessionHandler(120), null, $serialization);
    $store->start();

    app()->instance('session.store', $store);
}

/**
 * Save the session and read it back from its handler into a new store, as the
 * request after a redirect does. The same store would keep the objects in
 * memory.
 */
function startNextRequest(string $serialization): void
{
    /** @var Store $store */
    $store = app('session.store');
    $store->save();

    $next = new Store($store->getName(), $store->getHandler(), $store->getId(), $serialization);
    $next->start();

    app()->instance('session.store', $next);
}

it('keeps every message, in order, across a redirect', function (string $serialization) {
    useSession($serialization);

    flash()->created(new User)->warning()->dismissible(false)->id('abc');
    flash()->deleted(Invoice::class, count: 3);
    flash()->push(new FlashMessage('info', 'Profile updated.', []));
    $flashed = flash()->all();

    startNextRequest($serialization);

    expect($flashed)->toHaveCount(3)
        ->and(flash()->all())->toEqual($flashed)
        ->and((new ShareFlashMessages)->toArray()[1]['message'])->toBe('3 fatture eliminate con successo.');
})->with(['json', 'php']);

it('appends to messages already read back from the session', function (string $serialization) {
    useSession($serialization);

    flash()->created(new User);
    startNextRequest($serialization);
    flash()->deleted(Invoice::class);
    startNextRequest($serialization);

    expect(flash()->messages()->pluck('key')->all())
        ->toBe(['flash::crud.created.success', 'flash::crud.deleted.success']);
})->with(['json', 'php']);

it('ignores malformed entries', function (mixed $entry) {
    app('session.store')->flash('flash.messages', [
        $entry,
        ['level' => 'success', 'key' => 'Saved.', 'replacements' => []],
    ]);

    expect(flash()->messages()->pluck('key')->all())->toBe(['Saved.']);
})->with([
    'not an array' => ['Saved.'],
    'empty' => [[]],
    'missing key' => [['level' => 'success', 'replacements' => []]],
    'wrong type' => [['level' => 'success', 'key' => 1, 'replacements' => []]],
    'wrong optional type' => [['level' => 'success', 'key' => 'Lost.', 'replacements' => [], 'count' => 'many']],
]);
