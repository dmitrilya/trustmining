<x-block.card class="lg:col-span-1" name="Payment for advertising">
    <form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data" x-data="bannerPayment({
        bannerGroups: @js($bannerGroups),
        payments: @js($payments),
        durationPresets: @js($durationPresets)
    })" x-init="setGroup(selectedBannerGroup);
    $watch('selectedBannerGroup', value => setGroup(value));"
        @submit.prevent="submitForm($event)" class="space-y-4 sm:space-y-6">
        @csrf

        <input type="hidden" name="banner_group_id" :value="groupId">
        <input type="hidden" name="starts_at" :value="startsAt">
        <input type="hidden" name="duration_months" :value="durationMonths">
        <input type="hidden" name="method_id" :value="methodId">

        <div class="flex gap-1">
            <template x-for="(label, index) in steps" :key="index">
                <div class="h-1.5 flex-1 rounded-full transition-all duration-300" :class="step == index ? 'flex-6 bg-emerald-500' : 'flex-1 bg-indigo-500/10'">
                </div>
            </template>
        </div>

        <section x-show="step === 0" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div>
                <h3 class="text-lg text-slate-800 dark:text-slate-200">{{ __('Choosing a placement') }}</h3>
                <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                    {{ __('Review the existing page templates on the site and the placement of banners across different screen sizes, then select the option that works best') }}
                </p>
            </div>
        </section>

        <section x-show="step === 1" x-cloak class="space-y-4 sm:space-y-6" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div>
                <h3 class="text-lg text-slate-800 dark:text-slate-200">{{ __('Offering start date') }}</h3>
                <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                    {{ __('Select the date on which your ad will appear on the platform') }}
                </p>
            </div>

            <div class="flex flex-col gap-2">
                <template x-for="item in availableDates" :key="item.date">
                    <label>
                        <x-block.card class="cursor-pointer transition-all duration-300" x-bind:class="startsAt === item.date ? 'border-indigo-500!' : ''">
                            <input type="radio" name="start_date_choice" :value="item.date" x-model="startsAt" class="sr-only">

                            <div class="min-w-0 flex-1">
                                <div class="text-slate-800 dark:text-slate-200" x-text="item.label"></div>

                                <div class="mt-1 text-xs text-slate-500" x-text="item.caption"></div>
                            </div>
                        </x-block.card>
                    </label>
                </template>
            </div>
        </section>

        <section x-show="step === 2" x-cloak class="space-y-4 sm:space-y-6" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div>
                <h3 class="text-lg text-slate-800 dark:text-slate-200">{{ __('Duration of the advertisement') }}</h3>
                <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                    {{ __('The longer the stay, the lower the cost per day') }}
                </p>
            </div>

            <input type="hidden" x-model.number="durationMonths">

            <div class="flex flex-col gap-2">
                <template x-for="preset in durationPresets" :key="preset.months">
                    <button type="button" @click="durationMonths = preset.months">
                        <x-block.card class="cursor-pointer transition-all duration-300"
                            x-bind:class="durationMonths === preset.months ? 'border-indigo-500!' : ''">
                            <div class="text-lg"
                                x-text="preset.months + ' ' + window.pluralize(preset.months, ['{{ trans_choice('time.months', 1) }}', '{{ trans_choice('time.months', 2) }}', '{{ trans_choice('time.months', 5) }}'])">
                            </div>
                            <div class="mt-1 text-sm" :class="preset.discount ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500'"
                                x-text="preset.discount ? '{{ __('Discount') }} ' + preset.discount + '%' : '{{ __('Without a discount') }}'"></div>
                        </x-block.card>
                    </button>
                </template>
            </div>

            <x-block.card class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">{{ __('Price without discount') }}</span>
                    <span x-text="formatPrice(basePrice)"></span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">{{ __('Discount') }}</span>
                    <span class="text-emerald-600 dark:text-emerald-400" x-text="'−' + discount + '%'"></span>
                </div>

                <div class="pt-2 border-t border-slate-300 dark:border-slate-700 flex justify-between items-center">
                    <span>{{ __('In total') }}</span>
                    <span class="text-xl font-bold" x-text="formatPrice(finalPrice)"></span>
                </div>

                <div class="text-xs text-slate-500">
                    {{ __('Accommodation available from') }}
                    <span x-text="formatDate(startsAt)"></span>
                    {{ __('to') }}
                    <span x-text="formatDate(endsAt)"></span>
                </div>
            </x-block.card>
        </section>

        <section x-show="step === 3" x-cloak class="space-y-4 sm:space-y-6" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div>
                <h3 class="text-lg text-slate-800 dark:text-slate-200">{{ __('Advertising images') }}</h3>
                <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                    {{ __('Upload images for the selected ad group. Follow the specified aspect ratios.') }}
                </p>
            </div>

            <div class="flex flex-col gap-2">
                <template x-for="format in formats" :key="format.id">
                    <x-inputs.file-input ::id="'images_' + format.id" ::name="'images[' + format.id + ']'" class="mt-1 block w-full" accept=".png,.jpg,.jpeg,.webp"
                        x-label="'max. 5MB, ' + format.aspect_width + ':' + format.aspect_height" @change="setFile($event, format.id)" />
                </template>
            </div>
        </section>

        <section x-show="step === 4" x-cloak class="space-y-4 sm:space-y-6" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div>
                <h3 class="text-lg text-slate-800 dark:text-slate-200">{{ __('Advertising campaign') }}</h3>
                <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                    {{ __('Specify the name of the advertising campaign and the link the banner should lead to') }}
                </p>
            </div>

            <div>
                <x-inputs.input-label for="banner_name" :value="__('Campaign name')" />
                <x-inputs.text-input id="banner_name" name="name" x-model="name" type="text" autocomplete="off" />
                <x-inputs.input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <x-inputs.input-label for="banner_url" :value="__('Banner link')" />
                <x-inputs.text-input id="banner_url" name="url" x-model="url" type="text" autocomplete="off" placeholder="https://example.com" />
                <x-inputs.input-error :messages="$errors->get('url')" />
            </div>
        </section>

        <section x-show="step === 5" x-cloak class="space-y-4 sm:space-y-6" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div>
                <h3 class="text-lg text-slate-800 dark:text-slate-200">{{ __('Payment method') }}</h3>
                <p class="mt-2 text-xs text-slate-600 dark:text-slate-400">
                    {{ __('Choose a convenient payment method for your order') }}
                </p>
            </div>

            <div class="flex flex-col gap-2">
                <template x-for="payment in payments" :key="payment.value">
                    <label>
                        <x-block.card class="cursor-pointer transition-all duration-300"
                            x-bind:class="methodId === payment.value ? 'border-indigo-500!' : ''">
                            <input type="radio" :value="payment.value" x-model.number="methodId" class="sr-only">

                            <div class="min-w-0 flex-1">
                                <div class="text-slate-800 dark:text-slate-200" x-text="payment.label"></div>

                                <div class="mt-1 text-xs text-slate-500" x-text="payment.description"></div>
                            </div>
                        </x-block.card>
                    </label>
                </template>
            </div>

            <x-block.card class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">{{ __('Price without discount') }}</span>
                    <span x-text="formatPrice(basePrice)"></span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">{{ __('Discount') }}</span>
                    <span class="text-emerald-600 dark:text-emerald-400" x-text="'−' + discount + '%'"></span>
                </div>

                <div class="pt-2 border-t border-slate-300 dark:border-slate-700 flex justify-between items-center">
                    <span>{{ __('In total') }}</span>
                    <span class="text-xl font-bold" x-text="formatPrice(finalPrice)"></span>
                </div>

                <div class="text-xs text-slate-500">
                    {{ __('Accommodation available from') }}
                    <span x-text="formatDate(startsAt)"></span>
                    {{ __('to') }}
                    <span x-text="formatDate(endsAt)"></span>
                </div>
            </x-block.card>
        </section>

        <div class="flex items-center gap-2">
            <button type="button" x-show="step > 1" @click="step--" class="text-sm text-slate-500 transition hover:text-rose-600 dark:hover:text-rose-400">
                {{ __('Back') }}
            </button>

            <button type="button" x-show="step > 0 && step < steps.length - 1" @click="nextStep()" :disabled="!canContinue()"
                class="ml-auto text-sm disabled:cursor-not-allowed"
                :class="canContinue() ? 'text-slate-800 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-emerald-400 transition' : 'text-slate-500'">
                {{ __('Next') }}
            </button>

            <button type="submit" x-show="step === steps.length - 1" :disabled="!canSubmit()" class="ml-auto text-sm disabled:cursor-not-allowed"
                :class="canSubmit() ? 'text-slate-800 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-emerald-400 transition' : 'text-slate-500'">
                {{ __('Proceed to payment') }}
            </button>
        </div>
    </form>
</x-block.card>
