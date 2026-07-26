@props([
    'value',
    'label',
    'hint' => null,
    // Rendered server-side so a shared filter URL shows the right boxes ticked
    // before Livewire boots.
    'checked' => false,
])

<label class="flex cursor-pointer items-start gap-2.5 text-sm text-white/85 transition-colors hover:text-white">
    <input type="checkbox" value="{{ $value }}" @checked($checked)
        {{ $attributes->class([
            'mt-0.5 h-4 w-4 shrink-0 accent-gold-500',
            'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300',
        ]) }}>

    <span>
        {{ $label }}

        @if ($hint)
            <span class="block text-xs text-white/40">{{ $hint }}</span>
        @endif
    </span>
</label>
