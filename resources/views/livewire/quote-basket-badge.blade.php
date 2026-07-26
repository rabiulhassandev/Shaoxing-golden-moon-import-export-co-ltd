<div>
    @if ($count > 0)
        <a href="{{ route('contact') }}"
           class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gold-300 transition-colors hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300">
            <x-ui.icon name="clipboard-document-list" class="h-5 w-5" />

            <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-gold-500 px-1.5 text-xs font-bold text-navy-950">
                {{ $count }}
            </span>

            <span class="sr-only">{{ $count }} {{ Str::plural('fabric', $count) }} shortlisted for a quote</span>
        </a>
    @endif
</div>
