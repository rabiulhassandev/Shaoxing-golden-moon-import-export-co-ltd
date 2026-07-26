<?php

namespace App\Livewire;

use App\Support\QuoteBasket;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class QuoteBasketBadge extends Component
{
    public int $count = 0;

    public function mount(QuoteBasket $basket): void
    {
        $this->count = $basket->count();
    }

    #[On('quote-basket-updated')]
    public function refreshCount(QuoteBasket $basket): void
    {
        $this->count = $basket->count();
    }

    public function render(): View
    {
        return view('livewire.quote-basket-badge');
    }
}
