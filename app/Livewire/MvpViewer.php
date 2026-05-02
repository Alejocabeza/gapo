<?php

namespace App\Livewire;

use App\Models\MvpPlan;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MvpViewer extends Component
{
    public MvpPlan $mvpPlan;

    public function mount(int $id)
    {
        $this->mvpPlan = MvpPlan::withoutGlobalScope('available')
            ->with('painPoint')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.mvp-viewer')
            ->layout('layouts.app', ['title' => 'Plan MVP - ' . $this->mvpPlan->painPoint->source]);
    }

    public function getStatusColor(): string
    {
        return match ($this->mvpPlan->status) {
            MvpPlan::STATUS_PENDING => 'bg-slate-100 text-slate-700',
            MvpPlan::STATUS_GENERATING => 'bg-amber-100 text-amber-700',
            MvpPlan::STATUS_COMPLETED => 'bg-emerald-100 text-emerald-700',
            MvpPlan::STATUS_FAILED => 'bg-rose-100 text-rose-700',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public function getStatusLabel(): string
    {
        return match ($this->mvpPlan->status) {
            MvpPlan::STATUS_PENDING => 'Pendiente',
            MvpPlan::STATUS_GENERATING => 'Generando...',
            MvpPlan::STATUS_COMPLETED => 'Completado',
            MvpPlan::STATUS_FAILED => 'Error',
            default => $this->mvpPlan->status,
        };
    }
}
