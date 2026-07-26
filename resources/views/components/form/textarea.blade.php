<textarea
    {{ $attributes->merge(['rows' => 5])->class([
        'w-full border border-gold-500/50 bg-white px-3.5 py-2.5 text-sm text-navy-900',
        'placeholder:text-navy-700/40',
        'focus:border-gold-500 focus:ring-1 focus:ring-gold-500 focus:outline-none',
        'aria-invalid:border-red-700',
    ]) }}>{{ $slot }}</textarea>
