@props([
    'label',
    'last' => false,
])

<div @class(['border-t border-navy-700 px-5 py-4', 'pb-5' => $last]) x-data="{ open: true }">
    <button type="button" @click="open = ! open" :aria-expanded="open ? 'true' : 'false'"
            class="flex w-full items-center justify-between text-left">
        <span class="font-serif text-base font-semibold text-gold-300">{{ $label }}</span>

        <svg class="h-4 w-4 text-gold-300 transition-transform" :class="open || 'rotate-180'"
             viewBox="0 0 12 12" fill="none" aria-hidden="true">
            <path d="M2.5 7.5 6 4l3.5 3.5" stroke="currentColor" stroke-width="1.5"
                  stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>

    <div x-show="open" x-transition.origin.top class="mt-3 space-y-2.5">
        {{ $slot }}
    </div>
</div>
