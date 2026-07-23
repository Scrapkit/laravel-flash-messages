<?php

declare(strict_types=1);

use Scrapkit\FlashMessages\FlashManager;

if (! function_exists('flash')) {
    /**
     * Access the flash-message manager.
     *
     * Resolved fresh from the container so it always sees the current request's
     * session store.
     */
    function flash(): FlashManager
    {
        return app(FlashManager::class);
    }
}
