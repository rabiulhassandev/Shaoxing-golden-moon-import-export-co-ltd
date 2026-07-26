@php
    $contactRows = array_values(array_filter([
        $settings->address_line_1 ? [
            'icon' => 'map-pin',
            'label' => 'Address',
            'value' => trim($settings->address_line_1 . ', ' . ($settings->address_line_2 ?? '')),
            'href' => null,
        ] : null,
        $settings->phone ? [
            'icon' => 'phone',
            'label' => 'Phone',
            'value' => $settings->phone,
            'href' => 'tel:' . preg_replace('/[^+\d]/', '', $settings->phone),
        ] : null,
        $settings->fax ? [
            'icon' => 'printer',
            'label' => 'Fax',
            'value' => $settings->fax,
            'href' => null,
        ] : null,
        $settings->email ? [
            'icon' => 'envelope',
            'label' => 'General enquiries',
            'value' => $settings->email,
            'href' => 'mailto:' . $settings->email,
        ] : null,
        $settings->sales_email ? [
            'icon' => 'envelope-open',
            'label' => 'Sales',
            'value' => $settings->sales_email,
            'href' => 'mailto:' . $settings->sales_email,
        ] : null,
    ]));
@endphp

<x-layouts.app
    title="Contact"
    description="Contact Shaoxing Golden Moon Import & Export Co., Ltd. — tell us what you are sourcing and a specialist will reply within one business day.">

    <x-ui.page-hero
        title="Contact Our Global Office"
        intro="Tell us what you are sourcing and a specialist will come back to you within one business day."
        :breadcrumbs="[['label' => 'Contact']]" />

    <section class="bg-navy-900 pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-2 lg:gap-16">

                {{-- Headquarters --}}
                <div>
                    <h2 class="font-serif text-2xl font-semibold tracking-wide text-gold-300 uppercase">
                        {{ $settings->company_name ?? 'Shaoxing' }} Headquarters
                    </h2>

                    <dl class="mt-8 space-y-6">
                        @foreach ($contactRows as $row)
                            <div class="flex gap-4">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-500/15 text-gold-300">
                                    <x-ui.icon :name="$row['icon']" class="h-5 w-5" />
                                </div>

                                <div>
                                    <dt class="text-xs tracking-wide text-white/50 uppercase">{{ $row['label'] }}</dt>
                                    <dd class="mt-0.5 text-sm text-white/85">
                                        @if ($row['href'])
                                            <a href="{{ $row['href'] }}" class="transition-colors hover:text-gold-300">
                                                {{ $row['value'] }}
                                            </a>
                                        @else
                                            {{ $row['value'] }}
                                        @endif
                                    </dd>
                                </div>
                            </div>
                        @endforeach
                    </dl>

                    <div class="mt-10 border-t border-navy-700 pt-8">
                        <h3 class="font-serif text-lg font-semibold text-gold-300">What happens next</h3>

                        <ol class="mt-4 space-y-3 text-sm text-white/70">
                            <li class="flex gap-3">
                                <span class="font-semibold text-gold-500">1.</span>
                                A sourcing specialist reviews your brief and confirms feasibility.
                            </li>
                            <li class="flex gap-3">
                                <span class="font-semibold text-gold-500">2.</span>
                                We shortlist qualities and quote against your volume and delivery window.
                            </li>
                            <li class="flex gap-3">
                                <span class="font-semibold text-gold-500">3.</span>
                                Hangers and lab dips are couriered for approval before any bulk commitment.
                            </li>
                        </ol>
                    </div>
                </div>

                {{-- Form --}}
                <div>
                    <livewire:inquiry-form :fabric="request()->query('fabric')" />
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
