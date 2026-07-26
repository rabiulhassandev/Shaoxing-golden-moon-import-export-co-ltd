<div>
    <x-ui.button
        wire:click="toggle"
        wire:loading.attr="disabled"
        :variant="$inBasket ? 'primary' : 'secondary'"
        :size="$size"
        :aria-pressed="$inBasket ? 'true' : 'false'">

        <x-ui.icon :name="$inBasket ? 'check' : 'plus'" class="h-4 w-4" />

        {{ $inBasket ? 'Added to Quote' : 'Add to Quote' }}
    </x-ui.button>
</div>
