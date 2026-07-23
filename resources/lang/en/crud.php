<?php

declare(strict_types=1);

/*
 * CRUD flash messages (namespace flash::).
 *
 * English has no participle agreement, so every outcome is a flat string with
 * no gender array — the resolver's gender lookup simply misses and falls back
 * to these keys. `singular|plural` trans_choice syntax; `:resource` is the
 * resolved label, `:count` the cardinality.
 */

return [

    'created' => [
        'success' => ':Resource created successfully.|:Count :resource created successfully.',
        'error' => 'Could not create :resource.|Could not create :count :resource.',
        'warning' => ':Resource created with warnings.|:Count :resource created with warnings.',
        'info' => 'Finished creating :resource.|Finished creating :count :resource.',
    ],

    'updated' => [
        'success' => ':Resource updated successfully.|:Count :resource updated successfully.',
        'error' => 'Could not update :resource.|Could not update :count :resource.',
        'warning' => ':Resource updated with warnings.|:Count :resource updated with warnings.',
        'info' => 'Finished updating :resource.|Finished updating :count :resource.',
    ],

    'deleted' => [
        'success' => ':Resource deleted successfully.|:Count :resource deleted successfully.',
        'error' => 'Could not delete :resource.|Could not delete :count :resource.',
        'warning' => ':Resource deleted with warnings.|:Count :resource deleted with warnings.',
        'info' => 'Finished deleting :resource.|Finished deleting :count :resource.',
    ],

    'restored' => [
        'success' => ':Resource restored successfully.|:Count :resource restored successfully.',
        'error' => 'Could not restore :resource.|Could not restore :count :resource.',
        'warning' => ':Resource restored with warnings.|:Count :resource restored with warnings.',
        'info' => 'Finished restoring :resource.|Finished restoring :count :resource.',
    ],

    'forceDeleted' => [
        'success' => ':Resource permanently deleted.|:Count :resource permanently deleted.',
        'error' => 'Could not permanently delete :resource.|Could not permanently delete :count :resource.',
        'warning' => ':Resource permanently deleted with warnings.|:Count :resource permanently deleted with warnings.',
        'info' => 'Finished permanently deleting :resource.|Finished permanently deleting :count :resource.',
    ],

];
