<?php

namespace App\Livewire;

use App\Jobs\GenerateMvpPlan;
use App\Models\MvpPlan;
use App\Models\PainPoint;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UserReservations extends Component
{
    public $reservations = [];

    public $mvpPlans = [];

    public function mount()
    {
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.user-reservations');
    }

    protected function loadData(): void
    {
        $user = Auth::user();

        $this->reservations = $user->painPoints()
            ->withoutGlobalScope('available')
            ->where('is_reserved', true)
            ->with('mvpPlans')
            ->orderBy('updated_at', 'desc')
            ->get();

        $this->mvpPlans = $user->mvpPlans()
            ->with('painPoint')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function generateMvp(int $painPointId)
    {
        $user = Auth::user();

        // Verificar límite mensual
        $currentMonth = now()->startOfMonth();
        $monthlyPlans = $user->mvpPlans()
            ->where('created_at', '>=', $currentMonth)
            ->count();

        if ($monthlyPlans >= 5) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Has alcanzado el límite de 5 planes MVP este mes',
            ]);

            return;
        }

        $painPoint = PainPoint::withoutGlobalScope('available')
            ->where('id', $painPointId)
            ->where('user_id', $user->id)
            ->where('is_reserved', true)
            ->first();

        if (! $painPoint) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Dolencia no encontrada',
            ]);

            return;
        }

        // Create MVP plan
        $mvpPlan = MvpPlan::create([
            'pain_point_id' => $painPoint->id,
            'user_id' => $user->id,
            'plan_content' => [],
            'status' => MvpPlan::STATUS_PENDING,
        ]);

        // Dispatch job
        GenerateMvpPlan::dispatch($painPoint->id, $user->id);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Plan MVP generado. Te notificaremos cuando esté listo.',
        ]);

        $this->loadData();
    }

    public function getStatusColor(string $status): string
    {
        return match ($status) {
            'pending' => 'bg-gray-100 text-gray-700',
            'generating' => 'bg-yellow-100 text-yellow-700',
            'completed' => 'bg-green-100 text-green-700',
            'failed' => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'Pendiente',
            'generating' => 'Generando',
            'completed' => 'Completado',
            'failed' => 'Fallido',
            default => $status,
        };
    }
}
