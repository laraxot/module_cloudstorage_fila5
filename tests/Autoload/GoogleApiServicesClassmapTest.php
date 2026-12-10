<?php

declare(strict_types=1);

/*
 * #45: google/apiclient-services (circa 38.000 classi) resta fuori dalla classmap
 * (`autoload.exclude-from-classmap` nel composer.json di radice). Dentro, costava
 * circa 31 MB a ogni boot. Le classi si caricano comunque via PSR-4.
 *
 * Sta fuori da Unit/ e Feature/ apposta: non serve avviare l'applicazione ne' un database.
 */
it('keeps the google api services out of the classmap but still loadable', function (): void {
    $classmap = require dirname(__DIR__, 4).'/vendor/composer/autoload_classmap.php';

    expect($classmap)
        // controllo positivo: la classmap e' quella ottimizzata, non una vuota
        ->toHaveKey(Illuminate\Foundation\Application::class)
        ->not->toHaveKey(Google\Service\Drive::class)
        ->and(class_exists(Google\Service\Drive::class))->toBeTrue();
});
