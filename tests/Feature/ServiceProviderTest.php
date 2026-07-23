<?php

declare(strict_types=1);

use Scrapkit\FlashMessages\FlashManager;
use Scrapkit\FlashMessages\Resolvers\MessageResolver;
use Scrapkit\FlashMessages\Resolvers\ResourceResolver;

it('binds the manager and resolvers as singletons', function () {
    expect(app(FlashManager::class))->toBeInstanceOf(FlashManager::class)
        ->and(app(FlashManager::class))->toBe(app(FlashManager::class))
        ->and(app(ResourceResolver::class))->toBe(app(ResourceResolver::class))
        ->and(app(MessageResolver::class))->toBe(app(MessageResolver::class));
});

it('merges the package configuration', function () {
    expect(config('flash-messages.session_key'))->toBe('flash.messages')
        ->and(config('flash-messages.resources_key'))->toBe('flash-resources')
        ->and(config('flash-messages.inertia.prop'))->toBe('flash');
});

it('registers the shipped translations under the flash namespace', function () {
    expect(trans('flash::crud.created.success.m'))
        ->toBe(':Resource creato con successo.|:Count :resource creati con successo.');

    app()->setLocale('en');

    expect(trans('flash::crud.created.success'))
        ->toBe(':Resource created successfully.|:Count :resource created successfully.');
});
