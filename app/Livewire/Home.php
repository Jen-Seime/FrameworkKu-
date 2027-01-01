<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.public')]
#[Title('Beranda')]
class Home extends Component
{
    public function render(): View
    {
        return view('livewire.home');
    }
}
