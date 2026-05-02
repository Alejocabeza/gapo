<?php

namespace App\Livewire\Admin;

use App\Models\AiUsageLog;
use App\Models\PainPoint;
use App\Models\ScrapingHealth;
use App\Models\SourceConfig;
use App\Models\Subscription;
use App\Models\User;
use Laravel\Pennant\Feature;
use Livewire\Component;

class HealthDashboard extends Component
{
    public function render()
    {
        // Only allow staff
        if (auth()->guest() || Feature::inactive('is-staff')) {
            abort(403, 'Unauthorized access to Admin Dashboard');
        }

        $scrapingHealth = ScrapingHealth::all();
        $sourceConfigs = SourceConfig::all();
        
        $stats = [
            'total_users' => User::count(),
            'total_pain_points' => PainPoint::withoutGlobalScope('available')->count(),
            'reserved_pain_points' => PainPoint::withoutGlobalScope('available')->where('is_reserved', true)->count(),
            'active_circuit_breakers' => ScrapingHealth::where('is_paused_until', '>', now())->count(),
            'ai_credits_total' => AiUsageLog::sum('credits_consumed'),
            'ai_credits_month' => AiUsageLog::thisMonth()->sum('credits_consumed'),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
        ];

        $latestSubscriptions = Subscription::with(['user', 'plan'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('livewire.admin.health-dashboard', [
            'scrapingHealth' => $scrapingHealth,
            'sourceConfigs' => $sourceConfigs,
            'stats' => $stats,
            'latestSubscriptions' => $latestSubscriptions,
        ])->layout('layouts.app', ['title' => 'Admin - Monitor de Salud']);
    }

    public function resetHealth(int $id): void
    {
        $health = ScrapingHealth::findOrFail($id);
        $health->recordSuccess();
        
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => "Salud de {$health->source} reiniciada correctamente.",
        ]);
    }

    public function toggleSource(int $id): void
    {
        $source = SourceConfig::findOrFail($id);
        $source->is_enabled = !$source->is_enabled;
        $source->save();

        $this->dispatch('toast', [
            'type' => 'info',
            'message' => "Fuente {$source->platform_name} " . ($source->is_enabled ? 'activada' : 'desactivada') . ".",
        ]);
    }
}
