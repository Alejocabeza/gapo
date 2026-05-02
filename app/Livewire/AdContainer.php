<?php

namespace App\Livewire;

use Livewire\Component;

class AdContainer extends Component
{
    public string $position = 'header'; // header, footer, side-left, side-right, sidebar

    public function render()
    {
        return view('livewire.ad-container');
    }
}
