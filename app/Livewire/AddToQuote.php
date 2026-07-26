<?php

namespace App\Livewire;

use App\Models\Fabric;
use App\Support\QuoteBasket;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class AddToQuote extends Component
{
    public Fabric $fabric;

    public bool $inBasket = false;

    public string $size = 'md';

    public function mount(QuoteBasket $basket): void
    {
        $this->inBasket = $basket->has($this->fabric->getKey());
    }

    public function toggle(QuoteBasket $basket): void
    {
        $this->inBasket = $basket->toggle($this->fabric->getKey());

        $this->dispatch('quote-basket-updated');
    }

    public function render(): View
    {
        return view('livewire.add-to-quote');
    }
}
