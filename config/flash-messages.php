<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Session key
    |--------------------------------------------------------------------------
    |
    | The session flash-bag key under which FlashMessage DTOs accumulate.
    |
    */

    'session_key' => 'flash.messages',

    /*
    |--------------------------------------------------------------------------
    | Resource metadata file
    |--------------------------------------------------------------------------
    |
    | Name of the application language file that declares per-resource
    | singular/plural/gender, e.g. `lang/{locale}/flash-resources.php`:
    |
    |   'invoice' => ['singular' => 'fattura', 'plural' => 'fatture', 'gender' => 'f'],
    |
    */

    'resources_key' => 'flash-resources',

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    |
    | The initial outcome for the CRUD verbs and whether messages are marked
    | dismissible by default.
    |
    */

    'default_level' => 'success',

    'dismissible' => true,

    /*
    |--------------------------------------------------------------------------
    | Public API surface
    |--------------------------------------------------------------------------
    |
    | Toggle the global `flash()` helper and the RedirectResponse macros
    | (flashCreated, flashUpdated, …).
    |
    */

    'helper' => true,

    'macros' => true,

    /*
    |--------------------------------------------------------------------------
    | Inertia integration
    |--------------------------------------------------------------------------
    |
    | Registered only when inertiajs/inertia-laravel is installed. `resolve`
    | additionally attaches the rendered `message` string (in the current
    | locale) to each shared entry; the key + replacements are always present
    | for frontends that translate on their own.
    |
    */

    'inertia' => [
        'enabled' => true,
        'prop' => 'flash',
        'resolve' => true,
    ],

];
