<?php

namespace App\Livewire;

use App\Models\PainPoint;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PainPointFeed extends Component
{
    use WithPagination;

    #[Url]
    public string $source = '';

    #[Url]
    public string $search = '';

    public int $perPage = 20;

    public function updatedSource(): void
    {
        $this->resetPage();
        $this->perPage = 20;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
        $this->perPage = 20;
    }

    public function render()
    {
        $query = PainPoint::query()
            ->orderBy('score_v', 'desc')
            ->orderBy('created_at', 'desc');

        // Filter by source
        if ($this->source) {
            $query->fromSource($this->source);
        }

        // Search filter
        if ($this->search) {
            $query->where('raw_text', 'like', '%'.$this->search.'%');
        }

        $painPoints = $query->paginate($this->perPage);

        // Sidebar ads (only for non-subscribers)
        $showAds = ! auth()->check() || ! auth()->user()->is_subscribed;

        return view('livewire.pain-point-feed', [
            'painPoints' => $painPoints,
            'showAds' => $showAds,
        ]);
    }

    public function loadMore(): void
    {
        $this->perPage += 20;
    }

    public function getSources(): array
    {
        return [
            ['value' => '', 'label' => 'Todas las fuentes'],
            ['value' => 'reddit', 'label' => 'Reddit'],
            ['value' => 'twitter', 'label' => 'Twitter/X'],
            ['value' => 'tiktok', 'label' => 'TikTok'],
            ['value' => 'instagram', 'label' => 'Instagram'],
            ['value' => 'facebook', 'label' => 'Facebook'],
            ['value' => 'hackernews', 'label' => 'Hacker News'],
        ];
    }
}
