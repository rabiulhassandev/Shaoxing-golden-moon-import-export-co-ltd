<div class="border-t-4 border-gold-500 bg-white p-6 shadow-2xl shadow-navy-950/30 sm:p-8">
    <h2 class="text-center font-serif text-2xl font-semibold text-gold-700 sm:text-3xl">Global Inquiry Form</h2>

    {{-- Step indicator --}}
    <ol class="mt-5 flex items-center justify-center gap-3 text-sm" aria-label="Form progress">
        <li @class(['font-semibold text-gold-700' => $step === 1, 'text-navy-700/60' => $step !== 1])
            @if ($step === 1) aria-current="step" @endif>
            Step 1: Details
        </li>

        <li aria-hidden="true" class="h-px w-10 bg-gold-500/60"></li>

        <li @class(['font-semibold text-gold-700' => $step === 2, 'text-navy-700/60' => $step !== 2])
            @if ($step === 2) aria-current="step" @endif>
            Step 2: Requirements
        </li>
    </ol>

    @if ($this->requestedFabric)
        <p class="mt-5 border border-gold-500/40 bg-cream-100 px-4 py-3 text-sm text-navy-900">
            Requesting a sample of <span class="font-semibold">{{ $this->requestedFabric->name }}</span>.
        </p>
    @endif

    <form wire:submit="submit" class="mt-6 space-y-5">

        {{-- Step 1 --}}
        <div @class(['space-y-5', 'hidden' => $step !== 1])>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.field label="Full Name" for="fullName" required>
                    <x-form.input wire:model.blur="fullName" id="fullName" autocomplete="name"
                                  :aria-invalid="$errors->has('fullName') ? 'true' : 'false'" />
                </x-form.field>

                <x-form.field label="Company Name" for="companyName" required>
                    <x-form.input wire:model.blur="companyName" id="companyName" autocomplete="organization"
                                  :aria-invalid="$errors->has('companyName') ? 'true' : 'false'" />
                </x-form.field>

                <x-form.field label="Email" for="email" required
                              hint="We reply here — please double-check it.">
                    <x-form.input wire:model.blur="email" id="email" type="email" autocomplete="email"
                                  :aria-invalid="$errors->has('email') ? 'true' : 'false'" />
                </x-form.field>

                <x-form.field label="Country / Region" for="countryRegion" required>
                    <x-form.input wire:model.blur="countryRegion" id="countryRegion" autocomplete="country-name"
                                  :aria-invalid="$errors->has('countryRegion') ? 'true' : 'false'" />
                </x-form.field>
            </div>

            <div class="flex justify-end pt-2">
                <x-ui.button wire:click="nextStep" wire:loading.attr="disabled">
                    Continue
                    <x-ui.icon name="arrow-right" class="h-4 w-4" />
                </x-ui.button>
            </div>
        </div>

        {{-- Step 2 --}}
        <div @class(['space-y-5', 'hidden' => $step !== 2])>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.field label="Fabric Interest" for="fabricInterest" required>
                    <x-form.select wire:model="fabricInterest" id="fabricInterest"
                                   :aria-invalid="$errors->has('fabricInterest') ? 'true' : 'false'">
                        <option value="">Please select…</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach

                        <option value="{{ \App\Livewire\InquiryForm::CUSTOM_ORDER }}">Custom Order</option>
                    </x-form.select>
                </x-form.field>

                <x-form.field label="Estimated Order Volume (Meters)" for="estimatedVolumeMeters"
                              hint="Approximate is fine.">
                    <x-form.input wire:model.blur="estimatedVolumeMeters" id="estimatedVolumeMeters"
                                  type="number" min="1" inputmode="numeric"
                                  :aria-invalid="$errors->has('estimatedVolumeMeters') ? 'true' : 'false'" />
                </x-form.field>
            </div>

            <x-form.field label="Message / Specific Requirements" for="message" required>
                <x-form.textarea wire:model.blur="message" id="message"
                                 placeholder="Composition, weight, width, target price, delivery window…"
                                 :aria-invalid="$errors->has('message') ? 'true' : 'false'" />
            </x-form.field>

            @if ($this->basketFabrics->isNotEmpty())
                <div class="border border-gold-500/40 bg-cream-100 p-4">
                    <p class="text-sm font-semibold text-navy-900">
                        {{ $this->basketFabrics->count() }}
                        {{ Str::plural('fabric', $this->basketFabrics->count()) }} from your quote list
                    </p>

                    <ul class="mt-2 space-y-1 text-sm text-navy-700">
                        @foreach ($this->basketFabrics as $basketFabric)
                            <li>{{ $basketFabric->name }} <span class="text-navy-700/60">— {{ $basketFabric->specSummary() }}</span></li>
                        @endforeach
                    </ul>

                    <p class="mt-2 text-xs text-navy-700/70">These are attached to your inquiry automatically.</p>
                </div>
            @endif

            <div>
                <label for="consent" class="flex cursor-pointer items-start gap-2.5 text-sm text-navy-900">
                    <input type="checkbox" wire:model="consent" id="consent"
                           class="mt-0.5 h-4 w-4 shrink-0 accent-gold-500"
                           aria-invalid="{{ $errors->has('consent') ? 'true' : 'false' }}">
                    <span>I agree to the Privacy Policy &amp; Terms.</span>
                </label>

                @error('consent')
                    <p class="mt-1.5 text-xs text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                <x-ui.button wire:click="previousStep" variant="outline" type="button">
                    <x-ui.icon name="arrow-left" class="h-4 w-4" />
                    Back
                </x-ui.button>

                <x-ui.button type="submit" wire:loading.attr="disabled" class="min-w-48">
                    <span wire:loading.remove wire:target="submit">Send Inquiry</span>
                    <span wire:loading wire:target="submit">Sending…</span>
                </x-ui.button>
            </div>
        </div>
    </form>
</div>
