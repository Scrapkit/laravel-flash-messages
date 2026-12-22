# Changelog

Tutte le modifiche rilevanti a `scrapkit/laravel-flash-messages` sono
documentate in questo file.

Il formato segue [Keep a Changelog](https://keepachangelog.com/it/1.0.0/) e il
progetto aderisce al [Semantic Versioning](https://semver.org/lang/it/).

## [1.0.1] - 2026-12-22

### Fixed

- I messaggi non vanno più persi dopo un redirect quando la sessione è salvata
  in JSON (`session.serialization`, il default dello skeleton di Laravel 13).

## [1.0.0] - 2026-07-25

Prima release stabile. Nessun cambiamento di codice rispetto alla 0.1.0: l'API
pubblica è stata revisionata e viene congelata. Da qui in avanti ogni breaking
change richiede una MAJOR, e ciò che viene rimosso passa prima da una
deprecation in una MINOR.

## [0.1.0] - 2026-07-23

### Added

- DTO `FlashMessage` (`final readonly`): conserva chiave di traduzione,
  replacement e contesto; risoluzione lazy via `__toString()`, `toArray()`
  strutturale e copy-stable.
- Builder fluente e immutabile `PendingFlash` con auto-push alla distruzione e
  `push()` idempotente; verbi CRUD (`created`, `updated`, `deleted`,
  `restored`, `forceDeleted`) ed esiti (`success`, `error`/`failed`, `warning`,
  `info`).
- `FlashManager` + Facade `Flash` + helper globale `flash()`.
- Macro su `RedirectResponse`: `flashCreated`, `flashUpdated`, `flashDeleted`,
  `flashRestored`, `flashForceDeleted`.
- Risoluzione della risorsa con contratto opzionale `ProvidesFlashResource` e
  fallback senza eccezioni; metadati letti da `lang/{locale}/flash-resources.php`.
- Accordo di genere nel resolver con fallback alla chiave piatta; traduzioni
  `it` e `en` sotto il namespace `flash::`.
- Adapter Inertia opzionale in `src/Integrations/`, guardato da `class_exists`.
