{{--
    Company facts below are demo placeholders. Stage 5 swaps them for the
    site_settings record so they become editable from the Filament panel.
--}}
@php
    $quickLinks = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About Us', 'route' => 'about'],
        ['label' => 'Fabric Showroom', 'route' => 'fabrics.index'],
        ['label' => 'Sourcing Process', 'route' => 'sourcing-process'],
        ['label' => 'Quality & Compliance', 'route' => 'quality'],
        ['label' => 'News', 'route' => 'news.index'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp

<footer class="bg-navy-950 text-white/75">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div>
            <div class="flex items-center gap-3">
                <x-site.logo-mark class="h-9 w-9 shrink-0 text-gold-500" />
                <span class="font-serif text-sm leading-tight font-semibold text-white">
                    Shaoxing Golden Moon
                    <span class="block text-[0.7rem] font-normal text-gold-300">Import &amp; Export Co., Ltd.</span>
                </span>
            </div>

            <p class="mt-5 text-sm leading-relaxed">
                A fabric sourcing partner for international buyers, connecting global designers and brands
                with vetted mills across China.
            </p>

            <div class="mt-5 flex gap-3">
                <a href="#" aria-label="LinkedIn"
                   class="flex h-9 w-9 items-center justify-center border border-navy-700 text-white/70 transition-colors hover:border-gold-500 hover:text-gold-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm7 0h3.8v1.7h.05A4.2 4.2 0 0 1 17.5 8.7c3 0 3.5 1.9 3.5 4.5V21h-4v-6.5c0-1.4-.5-2.3-1.7-2.3-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V21h-4V9Z" />
                    </svg>
                </a>

                <a href="#" aria-label="Facebook"
                   class="flex h-9 w-9 items-center justify-center border border-navy-700 text-white/70 transition-colors hover:border-gold-500 hover:text-gold-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.2-1.5 1.5-1.5h1.6V3.6c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2.2H7.4V13h2.7v8h3.4Z" />
                    </svg>
                </a>

                <a href="#" aria-label="YouTube"
                   class="flex h-9 w-9 items-center justify-center border border-navy-700 text-white/70 transition-colors hover:border-gold-500 hover:text-gold-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8C22 15.2 22 12 22 12s0-3.2-.4-4.8ZM10 15.2V8.8l5.2 3.2-5.2 3.2Z" />
                    </svg>
                </a>
            </div>
        </div>

        <div>
            <h2 class="font-serif text-base font-semibold text-gold-300">Quick Links</h2>

            <ul class="mt-5 space-y-2.5 text-sm">
                @foreach ($quickLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" class="transition-colors hover:text-gold-300">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="font-serif text-base font-semibold text-gold-300">Contact Us</h2>

            <address class="mt-5 space-y-3 text-sm not-italic">
                <p>No. 123, Keqiao Textile City Road,<br>Shaoxing, Zhejiang, China, 312030</p>
                <p>
                    <a href="tel:+8657588889999" class="transition-colors hover:text-gold-300">+86-575-8888-9999</a>
                </p>
                <p>
                    <a href="mailto:info@example.com" class="transition-colors hover:text-gold-300">info@example.com</a>
                </p>
                <p>
                    <a href="mailto:sales@example.com" class="transition-colors hover:text-gold-300">sales@example.com</a>
                </p>
            </address>
        </div>

        <div>
            <h2 class="font-serif text-base font-semibold text-gold-300">Newsletter</h2>

            <p class="mt-5 text-sm leading-relaxed">
                Fabric trends, new arrivals and sourcing insight — a few times a year, never more.
            </p>

            {{-- Visual scaffold only; Stage 4 replaces this with the Livewire newsletter component. --}}
            <form class="mt-5 flex flex-col gap-3 sm:flex-row lg:flex-col">
                <label for="newsletter-email" class="sr-only">Email address</label>

                <input type="email" id="newsletter-email" name="email" placeholder="Your email address"
                       class="min-w-0 flex-1 border border-navy-700 bg-navy-900 px-4 py-3 text-sm text-white placeholder:text-white/40 focus:border-gold-500 focus:outline-none">

                <x-ui.button type="submit" size="sm" class="shrink-0">Subscribe</x-ui.button>
            </form>
        </div>
    </div>

    <div class="border-t border-navy-800">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-xs sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>&copy; {{ now()->year }} Shaoxing Golden Moon Import &amp; Export Co., Ltd. All rights reserved.</p>

            <div class="flex gap-5">
                <a href="#" class="transition-colors hover:text-gold-300">Privacy Policy</a>
                <a href="#" class="transition-colors hover:text-gold-300">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
