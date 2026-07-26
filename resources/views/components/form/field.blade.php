@props([
    'label',
    'for',
    'required' => false,
    'hint' => null,
])

<div>
    <label for="{{ $for }}" class="block text-sm font-medium text-navy-900">
        {{ $label }}

        @if ($required)
            <span class="text-red-700" aria-hidden="true">*</span>
            <span class="sr-only">(required)</span>
        @endif
    </label>

    @if ($hint)
        <p id="{{ $for }}-hint" class="mt-1 text-xs text-navy-700/70">{{ $hint }}</p>
    @endif

    <div class="mt-1.5">
        {{ $slot }}
    </div>

    @error($for)
        <p class="mt-1.5 text-xs text-red-700" role="alert">{{ $message }}</p>
    @enderror
</div>
