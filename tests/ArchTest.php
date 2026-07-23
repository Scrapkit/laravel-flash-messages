<?php

declare(strict_types=1);

arch('no debugging functions in production code')
    ->expect(['dd', 'dump', 'ray', 'var_dump', 'print_r'])
    ->each->not->toBeUsed();

arch('php preset')->preset()->php();

arch('security preset')->preset()->security();

arch('strict types everywhere')
    ->expect('Scrapkit\FlashMessages')
    ->toUseStrictTypes();

arch('concrete classes are final')
    ->expect('Scrapkit\FlashMessages')
    ->classes()
    ->toBeFinal();

arch('contracts are interfaces')
    ->expect('Scrapkit\FlashMessages\Contracts')
    ->toBeInterfaces();

arch('the flash message DTO is immutable')
    ->expect('Scrapkit\FlashMessages\FlashMessage')
    ->toBeReadonly();

arch('the resolved resource value object is immutable')
    ->expect('Scrapkit\FlashMessages\Resolvers\ResolvedResource')
    ->toBeReadonly();

arch('the core is framework-adapter agnostic')
    ->expect('Scrapkit\FlashMessages')
    ->not->toUse('Inertia\Inertia')
    ->ignoring('Scrapkit\FlashMessages\Integrations');
