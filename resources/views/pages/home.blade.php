<x-layouts.app
    description="Shaoxing Golden Moon Import & Export Co., Ltd. sources premium fabrics from vetted Chinese mills for international B2B buyers.">

    <section class="relative overflow-hidden bg-navy-900">
        <div class="relative mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
            <p class="text-xs font-semibold tracking-[0.2em] text-gold-300 uppercase">Fabric sourcing from China</p>

            <h1 class="mt-5 max-w-3xl font-serif text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                Your Renowned Partner in Premium Global Fabric Sourcing
            </h1>

            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/75">
                We connect international designers and brands with audited mills across China — matched on
                specification, verified on quality, delivered on schedule.
            </p>

            <div class="mt-10 flex flex-wrap gap-4">
                <x-ui.button :href="route('fabrics.index')" size="lg">Explore Our Showroom</x-ui.button>
                <x-ui.button :href="route('contact')" variant="secondary" size="lg">Request a Quote</x-ui.button>
            </div>
        </div>
    </section>

    <x-scaffold-note stage="4">
        Homepage sections still to build: Who We Are, Fabric Showroom, Global Presence, Key Service Highlights.
    </x-scaffold-note>

    <x-ui.cta-band />
</x-layouts.app>
