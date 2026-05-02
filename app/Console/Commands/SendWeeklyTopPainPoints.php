<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use App\Mail\WeeklyTopPainPoints;
use App\Models\PainPoint;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

#[Signature('app:send-weekly-top-pain-points')]
#[Description('Envía las 5 mejores dolencias de la semana a los suscriptores activos.')]
class SendWeeklyTopPainPoints extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Identificando las mejores oportunidades de la semana...');

        // 1. Obtener las 5 mejores dolencias de la semana
        $topPainPoints = PainPoint::available()
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('score_v', 'desc')
            ->limit(5)
            ->get();

        if ($topPainPoints->isEmpty()) {
            $this->warn('No se encontraron dolencias nuevas esta semana.');
            return;
        }

        $this->info("Encontradas {$topPainPoints->count()} dolencias top.");

        // 2. Enviar a todos los suscriptores activos
        $subscriberCount = 0;

        User::where('is_subscribed', true)
            ->chunk(100, function ($subscribers) use ($topPainPoints, &$subscriberCount) {
                foreach ($subscribers as $subscriber) {
                    Mail::to($subscriber->email)->send(new WeeklyTopPainPoints($topPainPoints));
                    $subscriberCount++;
                }
            });

        $this->info("Email enviado correctamente a {$subscriberCount} suscriptores.");
    }
}
