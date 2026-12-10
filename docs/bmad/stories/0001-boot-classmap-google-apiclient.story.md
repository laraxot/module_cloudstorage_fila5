---
title: "Boot: le classi di google/apiclient-services escono dalla classmap"
status: done
date: 2026-12-02
module: CloudStorage
related:
  - ../../../tests/Autoload/GoogleApiServicesClassmapTest.php
qmd: "composer classmap google apiclient-services memoria boot autoload exclude-from-classmap issue 45"
---

# Boot: le classi di google/apiclient-services escono dalla classmap

## Context and Problem Statement

Il boot consuma gran parte dei 128 MB del server (laraxot/module_quaeris_fila5#45). La causa
singola piu' grossa e' la classmap di Composer: oltre meta' delle entry viene da
`google/apiclient-services`, che serve solo `GetGoogleDriveFilesAction`. Come si toglie quel
costo senza perdere la funzione Drive?

## Decision Drivers

- memoria di ogni richiesta, non di una sola pagina
- nessun cambio di dipendenze ne' di `composer.lock`
- le due pagine Drive devono continuare a funzionare

## Considered Options

- `autoload.exclude-from-classmap` nel `composer.json` di radice
- `Google\Task\Composer::cleanup` per cancellare da `vendor/` i servizi non usati
- rendere `google/apiclient` opzionale, o togliere la funzione Drive

## Decision Outcome

Chosen: **`exclude-from-classmap`**, because toglie la memoria con quattro righe, non tocca
dipendenze ne' lock, e le classi restano caricabili via PSR-4.

### Consequences

- Good, because dopo `vendor/autoload.php` si passa da 53,0 a 22,0 MB reali (da 30,7 a 15,0 MB
  emalloc) e la classmap da 65.626 a 27.720 entry (da 9,68 a 3,56 MB).
- Bad, because le classi Google si risolvono via PSR-4 (un accesso al filesystem in piu', solo
  nelle pagine Drive) e un deploy con `--classmap-authoritative` le renderebbe introvabili.
  Oggi nessun workflow usa quel flag.
- Neutral, because il pacchetto resta su disco (215 MB). Nei moduli si usa solo
  `Google\Service\Drive`: `Google\Task\Composer::cleanup` puo' togliere il resto, ma cambia
  `extra` e quindi il lock.

### Confirmation

Misurato il 2026-12-02 in un worktree, PHP 8.4 CLI, prima e dopo `composer dump-autoload`;
`Google\Client`, `Google\Service\Drive`, `Drive\DriveFile` e l'alias `Google_Service_Drive`
si caricano; `composer validate` pulito. Il test
`tests/Autoload/GoogleApiServicesClassmapTest.php` non e' stato eseguito in locale (Pest e'
vietato su questa macchina): il suo esito va letto nel log di CI per nome, non dal colore del job.

## Acceptance Criteria

- [x] `google/apiclient-services` fuori dalla classmap, classi ancora caricabili
- [x] Verificato chi usa il pacchetto: solo `GetGoogleDriveFilesAction`, chiamata da
      `GDriveFileListPage` e `GoogleDriveFileListPage`; non reso opzionale
- [x] `JSON_PRETTY_PRINT` sul payload intero: gia' risolto da #175, `PersistJsonPayloadAction`
      scrive solo il file di stato
- [ ] `artisan optimize` nel deploy: `deploy.sh` e' vuoto, serve chi rilascia
- [ ] Nuova misura sotto Apache con opcache caldo e 128 MB: serve accesso al server
- [ ] Percorso asincrono per i lotti grandi: cambia la risposta dell'API, dopo la misura
- [ ] Guardia di memoria al limite di produzione sul percorso di import

## Esito

Primo punto chiuso e misurato. La issue resta aperta per i riquadri non spuntati.
