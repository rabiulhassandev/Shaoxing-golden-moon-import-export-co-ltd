@props([
    'heading' => 'Ready to Start Your Sourcing Journey? Contact Us Today for a Quote.',
    'action' => 'Get in Touch',
    'href' => null,
])

<section {{ $attributes->class('bg-navy-900') }}>
    <div class="mx-auto flex max-w-7xl flex-col items-center gap-6 px-4 py-10 sm:px-6 lg:flex-row lg:justify-between lg:px-8">
        <p class="text-center font-serif text-xl font-medium text-white lg:text-left">
            {{ $heading }}
        </p>

        <x-ui.button :href="$href ?? route('contact')" class="shrink-0">
            {{ $action }}
        </x-ui.button>
    </div>
</section>
