<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Enviar el top 5 de dolencias semanalmente cada lunes
Schedule::command('app:send-weekly-top-pain-points')->weeklyOn(1, '08:00');

// Liberar dolencias de suscripciones vencidas diariamente
Schedule::command('app:release-expired-reservations')->daily();
