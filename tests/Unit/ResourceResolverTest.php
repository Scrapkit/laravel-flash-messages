<?php

declare(strict_types=1);

use Scrapkit\FlashMessages\Resolvers\ResourceResolver;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\Invoice;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\Order;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\TaxDocument;
use Scrapkit\FlashMessages\Tests\Fixtures\Models\User;

beforeEach(function () {
    $this->resolver = app(ResourceResolver::class);
});

it('resolves a declared masculine resource from the app language file', function () {
    $resolved = $this->resolver->resolve(new User);

    expect($resolved->key)->toBe('user')
        ->and($resolved->singular)->toBe('utente')
        ->and($resolved->plural)->toBe('utenti')
        ->and($resolved->gender)->toBe('m')
        ->and($resolved->label(1))->toBe('utente')
        ->and($resolved->label(5))->toBe('utenti')
        ->and($resolved->label(null))->toBe('utente');
});

it('accepts an FQCN string and resolves feminine metadata', function () {
    $resolved = $this->resolver->resolve(Invoice::class);

    expect($resolved->key)->toBe('invoice')
        ->and($resolved->gender)->toBe('f')
        ->and($resolved->label(2))->toBe('fatture');
});

it('honours the ProvidesFlashResource contract to remap the key', function () {
    $resolved = $this->resolver->resolve(new TaxDocument);

    expect($resolved->key)->toBe('invoice')
        ->and($resolved->singular)->toBe('fattura')
        ->and($resolved->gender)->toBe('f');
});

it('falls back to headline/plural/masculine for an undeclared resource', function () {
    $resolved = $this->resolver->resolve(new Order);

    expect($resolved->key)->toBe('order')
        ->and($resolved->singular)->toBe('Order')
        ->and($resolved->plural)->toBe('Orders')
        ->and($resolved->gender)->toBe('m');
});

it('never throws on an arbitrary class string', function () {
    $resolved = $this->resolver->resolve('App\\Models\\SalesReport');

    expect($resolved->key)->toBe('sales_report')
        ->and($resolved->singular)->toBe('Sales Report')
        ->and($resolved->gender)->toBe('m');
});
