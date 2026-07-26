{{--
    Renders a Heroicon by bare name, e.g. <x-ui.icon name="truck" />.
    Icons ship with Filament via blade-ui-kit/blade-heroicons.
--}}
@props([
    'name' => null,
    'class' => 'h-6 w-6',
])

@if ($name)
    @svg('heroicon-o-' . $name, $class)
@endif
