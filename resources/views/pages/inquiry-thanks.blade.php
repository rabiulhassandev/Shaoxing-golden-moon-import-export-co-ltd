<x-layouts.app title="Thank You">
    <section class="bg-navy-900">
        <div class="mx-auto max-w-3xl px-4 py-24 text-center sm:px-6 lg:px-8">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-gold-500/15">
                <svg class="h-10 w-10 text-gold-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m5 13 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.2"
                          stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>

            <h1 class="mt-8 font-serif text-3xl font-semibold text-gold-300 sm:text-4xl">
                Thank You for Your Inquiry
            </h1>

            <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-white/75">
                We have received your submission. A dedicated sourcing specialist will review your
                requirements and contact you within 24 business hours.
            </p>

            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <x-ui.button :href="route('fabrics.index')">Browse Our Catalog</x-ui.button>
                <x-ui.button :href="route('quality')" variant="secondary">View Quality Standards</x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.app>
