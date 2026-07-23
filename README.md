# Flash Messages

Messaggi flash convenzionati per le operazioni CRUD di Laravel, tradotti in
modo **lazy** e con **accordo di genere** fin dal core.

Il messaggio diventa una funzione di tre assi:

```
operazione (created, updated, deleted, restored, forceDeleted)
  × esito (success, error, warning, info)
  × risorsa (model o FQCN) + cardinalità (1 o N)
```

Il DTO conserva la **chiave** di traduzione e i replacement, mai il testo già
tradotto: la risoluzione avviene al rendering. Così il messaggio resta corretto
se il locale cambia tra il flash e il render, il frontend può tradurre da sé, e
le asserzioni nei test restano stabili rispetto ai cambi di copy.

## Requisiti

- PHP `^8.3`
- Laravel 11, 12 o 13

## Installazione

```bash
composer require scrapkit/laravel-flash-messages
```

Config e traduzioni funzionano out-of-the-box. Per personalizzarle:

```bash
php artisan vendor:publish --tag=flash-messages-translations
# la config si pubblica con il tag standard del package tools
```

## Uso

### Helper fluente

```php
flash()->created($user);                  // success, singolo
flash()->updated(Invoice::class);         // solo FQCN, senza istanza
flash()->deleted(User::class, count: 5);  // bulk
flash()->created($user)->failed();        // vira l'esito a error (un solo messaggio)
flash()->for(Order::class)->restored()->warning();
```

Il builder è fluente e **immutabile**: ogni modificatore restituisce una nuova
istanza e *soppianta* la precedente, quindi una catena produce **un solo**
messaggio. Il messaggio viene accodato in sessione automaticamente alla
distruzione dell'oggetto (fine dello statement per un valore non assegnato)
oppure, per un controllo deterministico, con `push()`:

```php
$pending = flash()->created($user);   // differito finché $pending vive…
$pending->push();                     // …o subito (idempotente)
```

Modificatori disponibili: `success()`, `error()`/`failed()`, `warning()`,
`info()`, `count()`, `dismissible()`, `id()`, `with()` (replacement extra),
`context()`.

### Macro su RedirectResponse

```php
return to_route('users.index')->flashCreated($user);
```

Una macro per ogni verbo: `flashCreated`, `flashUpdated`, `flashDeleted`,
`flashRestored`, `flashForceDeleted`. Per esiti diversi da success usa il
builder prima del return:

```php
flash()->created($user)->failed();
return back();
```

### Facade

```php
use Scrapkit\FlashMessages\Facades\Flash;

Flash::created($user);
Flash::messages();   // Collection<FlashMessage>
```

### Lettura

```php
flash()->messages();  // Collection<FlashMessage>
flash()->all();       // FlashMessage[]
flash()->toArray();   // array strutturale, copy-stable
```

## Risoluzione della risorsa

La chiave della risorsa è, in ordine:

1. `flashResourceKey()` se il model implementa il contratto opzionale
   `Scrapkit\FlashMessages\Contracts\ProvidesFlashResource`;
2. altrimenti `Str::snake(class_basename($model))` (es. `Invoice` → `invoice`).

I metadati (singolare/plurale/genere) vengono letti dal file di lingua
**dell'applicazione**, default `lang/{locale}/flash-resources.php`:

```php
return [
    'user'    => ['singular' => 'utente',  'plural' => 'utenti',  'gender' => 'm'],
    'invoice' => ['singular' => 'fattura', 'plural' => 'fatture', 'gender' => 'f'],
];
```

Se la risorsa non è dichiarata il messaggio esce **brutto ma mai rotto**, senza
eccezioni: singolare = `Str::headline(class_basename())`, plurale =
`Str::plural(...)`, genere `m`.

## Traduzioni e accordo di genere

Il pacchetto spedisce solo i verbi CRUD, sotto il namespace `flash::`
(`resources/lang/it/crud.php`, `resources/lang/en/crud.php`).

Il resolver cerca `flash::crud.{operation}.{level}.{gender}` e, se assente,
ricade sulla chiave piatta `flash::crud.{operation}.{level}`. Così le lingue con
accordo del participio (italiano: *utente creato* / *fattura creata*) lo
dichiarano solo dove serve, mentre l'inglese resta piatto senza array di genere
fittizi. La cardinalità usa la sintassi `singolare|plurale` di `trans_choice`.

## Inertia

Se `inertiajs/inertia-laravel` è installato, i messaggi vengono condivisi come
prop Inertia (default `flash`) — nessuna configurazione richiesta. Ogni voce
espone `key` + `replacements` (per i frontend che traducono da sé) e, se
`inertia.resolve` è attivo, anche `message` risolto nel locale corrente.

Il core non dipende da Inertia/Blade/Livewire: l'unico adapter vive in
`src/Integrations/` ed è un no-op quando la dipendenza non c'è.

## Configurazione

```php
return [
    'session_key'   => 'flash.messages',
    'resources_key' => 'flash-resources',
    'default_level' => 'success',
    'dismissible'   => true,
    'helper'        => true,
    'macros'        => true,
    'inertia'       => ['enabled' => true, 'prop' => 'flash', 'resolve' => true],
];
```

## Testing

```bash
composer test      # Pest
composer analyse   # PHPStan livello 8
composer format    # Laravel Pint
```

## Licenza

MIT. Vedi [LICENSE.md](LICENSE.md).
