<?php

declare(strict_types=1);

/*
 * CRUD flash messages (namespace flash::).
 *
 * `success` carries the gender variants (m/f) because the past participle must
 * agree with the resource. The other outcomes use infinitive/noun phrasings
 * that don't require agreement, so they stay flat — the resolver falls back
 * from `…{level}.{gender}` to the flat `…{level}` key automatically.
 *
 * Each string uses the `singular|plural` trans_choice syntax; `:resource` is
 * the resolved label (singular or plural depending on count), `:count` the
 * cardinality. `:Resource`/`:Count` capitalise automatically.
 */

return [

    'created' => [
        'success' => [
            'm' => ':Resource creato con successo.|:Count :resource creati con successo.',
            'f' => ':Resource creata con successo.|:Count :resource create con successo.',
        ],
        'error' => 'Impossibile creare :resource.|Impossibile creare :count :resource.',
        'warning' => 'Attenzione durante la creazione di :resource.|Attenzione durante la creazione di :count :resource.',
        'info' => 'Creazione di :resource completata.|Creazione di :count :resource completata.',
    ],

    'updated' => [
        'success' => [
            'm' => ':Resource aggiornato con successo.|:Count :resource aggiornati con successo.',
            'f' => ':Resource aggiornata con successo.|:Count :resource aggiornate con successo.',
        ],
        'error' => 'Impossibile aggiornare :resource.|Impossibile aggiornare :count :resource.',
        'warning' => 'Attenzione durante l\'aggiornamento di :resource.|Attenzione durante l\'aggiornamento di :count :resource.',
        'info' => 'Aggiornamento di :resource completato.|Aggiornamento di :count :resource completato.',
    ],

    'deleted' => [
        'success' => [
            'm' => ':Resource eliminato con successo.|:Count :resource eliminati con successo.',
            'f' => ':Resource eliminata con successo.|:Count :resource eliminate con successo.',
        ],
        'error' => 'Impossibile eliminare :resource.|Impossibile eliminare :count :resource.',
        'warning' => 'Attenzione durante l\'eliminazione di :resource.|Attenzione durante l\'eliminazione di :count :resource.',
        'info' => 'Eliminazione di :resource completata.|Eliminazione di :count :resource completata.',
    ],

    'restored' => [
        'success' => [
            'm' => ':Resource ripristinato con successo.|:Count :resource ripristinati con successo.',
            'f' => ':Resource ripristinata con successo.|:Count :resource ripristinate con successo.',
        ],
        'error' => 'Impossibile ripristinare :resource.|Impossibile ripristinare :count :resource.',
        'warning' => 'Attenzione durante il ripristino di :resource.|Attenzione durante il ripristino di :count :resource.',
        'info' => 'Ripristino di :resource completato.|Ripristino di :count :resource completato.',
    ],

    'forceDeleted' => [
        'success' => [
            'm' => ':Resource eliminato definitivamente.|:Count :resource eliminati definitivamente.',
            'f' => ':Resource eliminata definitivamente.|:Count :resource eliminate definitivamente.',
        ],
        'error' => 'Impossibile eliminare definitivamente :resource.|Impossibile eliminare definitivamente :count :resource.',
        'warning' => 'Attenzione durante l\'eliminazione definitiva di :resource.|Attenzione durante l\'eliminazione definitiva di :count :resource.',
        'info' => 'Eliminazione definitiva di :resource completata.|Eliminazione definitiva di :count :resource completata.',
    ],

];
