<?php

namespace App\Livewire;

use App\Models\PainPoint;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PainPointCard extends Component
{
    public PainPoint $painPoint;

    public bool $showViabilityScore = false;

    protected $listeners = [
        'refresh' => '$refresh',
    ];

    public function render()
    {
        return view('livewire.pain-point-card');
    }

    public function getSourceColor(): string
    {
        return match ($this->painPoint->source) {
            'reddit' => 'bg-orange-100 text-orange-700',
            'twitter' => 'bg-sky-100 text-sky-700',
            'tiktok' => 'bg-pink-100 text-pink-700',
            'instagram' => 'bg-purple-100 text-purple-700',
            'facebook' => 'bg-blue-100 text-blue-700',
            'hackernews' => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function getSourceIcon(): string
    {
        return match ($this->painPoint->source) {
            'reddit' => 'reddit',
            'twitter' => 'twitter',
            'tiktok' => 'tiktok',
            'instagram' => 'instagram',
            'facebook' => 'facebook',
            'hackernews' => 'hackernews',
            default => 'globe',
        };
    }

    public function getViabilityLabel(): string
    {
        $score = $this->painPoint->score_v;
        if ($score >= 7) {
            return 'Alta';
        }
        if ($score >= 4) {
            return 'Media';
        }

        return 'Baja';
    }

    public function getViabilityColor(): string
    {
        $score = $this->painPoint->score_v;
        if ($score >= 7) {
            return 'bg-green-100 text-green-700';
        }
        if ($score >= 4) {
            return 'bg-yellow-100 text-yellow-700';
        }

        return 'bg-red-100 text-red-700';
    }

    public function reserve()
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        // Verificar límite de reservas
        $user = auth()->user();
        $activeReservations = $user->painPoints()
            ->where('is_reserved', true)
            ->count();

        if ($activeReservations >= 3) {
            $this->dispatch('toast', ['type' => 'error', 'message' => 'Has alcanzado el límite de 3 reservas activas']);

            return;
        }

        try {
            DB::transaction(function () use ($user) {
                $this->painPoint->refresh();

                if ($this->painPoint->is_reserved) {
                    throw new \Exception('Ya reservada');
                }

                $this->painPoint->update([
                    'is_reserved' => true,
                    'user_id' => $user->id,
                ]);

                // Dispatch broadcast event
                \App\Events\PainPointReserved::dispatch($this->painPoint);
            });

            $this->dispatch('toast', ['type' => 'success', 'message' => '¡Dolencia reservada exitosamente!']);
            $this->dispatch('refresh');
        } catch (\Exception $e) {
            $this->dispatch('toast', ['type' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
