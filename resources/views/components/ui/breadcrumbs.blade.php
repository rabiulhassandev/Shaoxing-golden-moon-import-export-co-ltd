@props([
    // [['label' => 'Fabric Showroom', 'href' => '/fabrics'], ['label' => 'Premium Gold Brocade']]
    'items' => [],
])

<nav {{ $attributes->class('text-xs tracking-wide') }} aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-2 text-white/60">
        <li>
            <a href="{{ route('home') }}" class="transition-colors hover:text-gold-300">Home</a>
        </li>

        @foreach ($items as $item)
            <li aria-hidden="true" class="text-gold-500">/</li>

            <li>
                @if (! empty($item['href']) && ! $loop->last)
                    <a href="{{ $item['href'] }}" class="transition-colors hover:text-gold-300">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="text-gold-300" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
