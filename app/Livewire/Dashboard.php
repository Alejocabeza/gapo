<?php

namespace App\Livewire;

use App\Jobs\GenerateMvpPlan;
use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $user;

    public $activeReservations = [];

    public $mvpPlans = [];

    public $subscription = null;

    public $monthlyMvpLimit = 0;

    public $reservationLimit = 0;

    public $currentMonthMvpCount = 0;

    public function mount()
    {
        $this->user = Auth::user();
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }

    protected function loadData(): void
    {
        // Load active reservations
        $this->activeReservations = $this->user->painPoints()
            ->withoutGlobalScope('available')
            ->where('is_reserved', true)
            ->with('mvpPlans')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Load MVP plans
        $this->mvpPlans = $this->user->mvpPlans()
            ->with('painPoint')
            ->orderBy('created_at', 'desc')
            ->get();

        // Load subscription
        $this->subscription = $this->user->activeSubscription;

        // Get dynamic limits from User model
        $limits = $this->user->getPlanLimits();
        $this->reservationLimit = $limits['reservations'];
        $this->monthlyMvpLimit = $limits['mvps'];

        // Count MVP plans this month
        $this->currentMonthMvpCount = $this->user->mvpPlans()
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();
    }

    public function getQuotaPercentage(): int
    {
        if ($this->monthlyMvpLimit === 0) {
            return 100;
        }

        return (int) min(100, ($this->currentMonthMvpCount / $this->monthlyMvpLimit) * 100);
    }

    public function canGenerateMvp(): bool
    {
        return $this->user->canGenerateMvpPlan();
    }

    public function generateMvpPlan(int $painPointId)
    {
        if (! $this->canGenerateMvp()) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Has alcanzado el límite de planes MVP de tu suscripción actual.',
            ]);

            return;
        }

        $painPoint = PainPoint::withoutGlobalScope('available')
            ->where('id', $painPointId)
            ->where('user_id', $this->user->id)
            ->where('is_reserved', true)
            ->first();

        if (! $painPoint) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Dolencia no encontrada o no reservada',
            ]);

            return;
        }

        // Create MVP plan
        $mvpPlan = MvpPlan::create([
            'pain_point_id' => $painPoint->id,
            'user_id' => $this->user->id,
            'plan_content' => [],
            'status' => MvpPlan::STATUS_PENDING,
        ]);

        // Dispatch job
        GenerateMvpPlan::dispatch($painPoint->id, $this->user->id);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Plan MVP en generación. Te notificaremos cuando esté listo.',
        ]);

        $this->loadData();
    }
}
