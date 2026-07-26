<x-layouts.app
    title="Fabric Showroom"
    description="Browse the Shaoxing Golden Moon fabric range by fibre, pattern and weight, and request a free sample.">

    <x-ui.page-hero
        title="Our Fabric Collection"
        intro="Browse the range by fibre, pattern and weight, then request a free sample of anything that fits your brief."
        :breadcrumbs="[['label' => 'Fabric Showroom']]" />

    <livewire:fabric-catalog />
</x-layouts.app>
