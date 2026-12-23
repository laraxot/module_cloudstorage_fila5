# CloudStorage — storage cloud per Laraxot

Modulo di storage su Google Cloud Storage per le applicazioni Laraxot: file, provider, quote, condivisioni e upload gestiti come modelli del modulo.

## Perché esiste

Le app Laraxot devono conservare file fuori dal server applicativo: CloudStorage è il mattoncino per farlo su GCS con quote e condivisioni tracciate, invece di chiamate sparse al provider.

## Cosa fa

- Modelli verificati in `app/Models`: `CloudStorageFile`, `CloudStorageProvider`, `CloudStorageQuota`, `CloudStorageShare`, `CloudStorageUpload`.
- Dipendenze reali: `spatie/laravel-google-cloud-storage ^2.3` e `google/apiclient ^2.18`.
- Struttura modulo: `config/`, `database/`, `lang/`, `resources/`, `routes/`, `tests/`, `docs/`.

## Confini — cosa non fa

- Non è il modulo Media: documenti e firma vivono in Media (confine Marco 23/12/2026); CloudStorage è il livello storage/provider, da verificare il confine esatto con Media.
- Provider diversi da Google Cloud Storage da verificare: le dipendenze dichiarate sono solo GCS.
- Credenziali e bucket sono responsabilità dell’app ospite.

## Stack e requisiti

- Laravel con Filament (provider Filament dichiarato in `module.json`).
- Account e bucket Google Cloud Storage.
- `composer.json`: nome ancora `laraxot/module_cloudstorage_fila3`, licenza non dichiarata — da allineare.

## Installazione e uso

Si installa come modulo nwidart in una base Laraxot e si configura il provider GCS con le credenziali dell’app ospite. Dettagli da verificare in `docs/`.

## Documentazione

Documentazione in `docs/` (il README di root mancava: questo lo sostituisce).

## Sviluppo

- Branch di lavoro: `develop`.
- Prima di modificare: leggere `docs/` se presente e rispettare le convenzioni Laraxot (moduli grandi e chiari, niente duplicati di dominio).
- Contributi via issue e pull request su GitHub, con descrizione del cambiamento e verifica effettuata.

## Licenza

Nessuna licenza dichiarata in root: da verificare prima di riuso o redistribuzione.
