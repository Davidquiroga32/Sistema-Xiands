<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Se intenta cada hora desde las 2 a. m., pero solo se hace una copia al día:
// si el servidor estaba apagado o Backblaze falló, se recupera en la hora siguiente.
Schedule::command('respaldo:base-datos')
    ->hourly()
    ->between('2:00', '23:59')
    ->environments('production')
    ->withoutOverlapping(30);
