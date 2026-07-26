<x-layouts.app title="Fabric Details">
    <x-ui.page-hero
        title="Fabric Details and Technical Specs"
        :breadcrumbs="[
            ['label' => 'Fabric Showroom', 'href' => route('fabrics.index')],
            ['label' => 'Fabric Details'],
        ]" />

    <x-scaffold-note stage="4">
        Still to build: image gallery, the technical specification table (composition, weight, width, MOQ,
        lead time), Request Sample and Add to Quote actions, and the Related Fabrics row.
    </x-scaffold-note>
</x-layouts.app>
