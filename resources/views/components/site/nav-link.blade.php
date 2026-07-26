@props(['active' => false])

<a {{ $attributes->class([
    'px-4 py-2 text-sm font-medium tracking-wide transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300',
    'bg-gold-500 text-navy-950' => $active,
    'text-white/85 hover:bg-navy-800 hover:text-white' => ! $active,
]) }}>
    {{ $slot }}
</a>
