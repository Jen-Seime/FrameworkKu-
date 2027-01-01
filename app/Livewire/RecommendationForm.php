<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.public')]
#[Title('Rekomendasi')]
class RecommendationForm extends Component
{
    public function render(): View
    {
        return view('livewire.recommendation-form');
    }
}
