<x-app-layout :title="__('meta.tariff.show.title', ['name' => $tariff->name])" :description="__('meta.tariff.show.description', ['name' => $tariff->name])">
    <x-block.base-container>
        <div class="max-w-5xl mx-auto px-2 py-4 sm:p-6 lg:p-8">
            <div class="mt-4 md:mt-6 lg:mt-8 py-4 sm:py-6 lg:py-8 mb-4 sm:mb-6 lg:mb-8 text-center">
                <div class="text-slate-800 dark:text-slate-200 font-black text-lg sm:text-xl md:text-3xl lg:text-4xl mb-2 sm:mb-4 lg:mb-6">
                    {{ __('Pricing plans for teams of all sizes') }}</div>
                <div class="max-w-3xl mx-auto text-slate-600 dark:text-slate-500 sm:text-lg lg:text-xl">
                    {{ __('Choose a tariff plan according to your company request. For all questions, please contact support') }}
                </div>
            </div>
        </div>

        <x-block.big-card
            class="max-w-md mx-auto{{ $tariff->name == 'Subscription' || $tariff->name == 'Enterprise' ? ' bg-slate-900! border-2 border-indigo-500 ' : ' ' }}px-8 py-10 sm:px-10 sm:py-12 lg:px-14 lg:py-18 space-y-4 sm:space-y-8">
            <div class="{{ $tariff->name == 'Subscription' || $tariff->name == 'Enterprise' ? 'text-slate-200' : 'text-slate-800 dark:text-slate-200' }} font-black text-lg md:text-2xl">
                {{ $tariff->name }}</div>
            <div class="text-slate-500 text-sm md:text-base">
                {{ __($tariff->description) }}</div>
            <div
                class="h-9 flex items-end {{ $tariff->name == 'Subscription' || $tariff->name == 'Enterprise' ? 'text-slate-500' : 'text-slate-600' }} md:text-lg">
                <span
                    class="{{ $tariff->name == 'Subscription' || $tariff->name == 'Enterprise' ? 'text-slate-200' : 'text-slate-800 dark:text-slate-200' }} font-bold text-2xl sm:text-3xl lg:text-4xl">{{ $tariff->price * 30 }}</span>
                /{{ __('month') }}
            </div>
            <div class="space-y-2 sm:space-y-4">
                @if ($tariff->name == 'Subscription')
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-slate-200" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500">{{ __('Possibility to sort ads by price') }}</div>
                    </div>
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-slate-200" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500">{{ __('Price change alerts') }}</div>
                    </div>
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-slate-200" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500">{{ __('Viewing errors or deficiencies in contracts') }}
                        </div>
                    </div>
                @else
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-indigo-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500"><span class="text-slate-800 dark:text-slate-200 text-base sm:text-lg lg:text-xl">{{ $tariff->max_ads }}</span>
                            {{ trans_choice('other.ads', $tariff->max_ads) }}</div>
                    </div>
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-indigo-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500"><span class="text-slate-800 dark:text-slate-200 text-base sm:text-lg lg:text-xl">{{ $tariff->max_offices }}</span>
                            {{ trans_choice('other.offices', $tariff->max_offices) }}</div>
                    </div>
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-indigo-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500"><span class="text-slate-800 dark:text-slate-200 text-base sm:text-lg lg:text-xl">{{ $tariff->max_hostings }}</span>
                            {{ trans_choice('other.hostings', $tariff->max_hostings) }}</div>
                    </div>
                @endif
                @if ($tariff->can_have_phone)
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-indigo-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500">{{ __('Phone number') }}</div>
                    </div>
                @endif
                @if ($tariff->can_create_insight)
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-indigo-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500">{{ __('Guide creating') }}</div>
                    </div>
                @endif
                @if ($tariff->priority_moderation)
                    <div class="flex items-center">
                        <svg class="mr-4 shrink-0 w-4 h-4 text-indigo-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                        </svg>
                        <div class="text-sm text-slate-500">{{ __('Priority moderation') }}</div>
                    </div>
                @endif
            </div>
        </x-block.big-card>

        <x-block.big-card class="p-4 sm:p-8 md:p-12 mt-8">
            <div class="text-center text-slate-800 dark:text-slate-200 text-lg md:text-xl lg:text-2xl mb-6 lg:mb-10">
                {{ __('Pay the tariff') }}</div>

            <form method="post" action="{{ route('tariff.pay', ['tariff' => $tariff->id]) }}" class="space-y-4 sm:space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4">
                    @foreach ($payments as $payment)
                        <div>
                            <input class="sr-only peer" type="radio" name="method_id" id="method_{{ $payment->value }}" value="{{ $payment->value }}"
                                required @checked($loop->first)>

                            <x-block.card
                                class="w-full group hover:shadow-lg peer-checked:shadow-lg text-slate-800 dark:text-slate-200 peer-checked:text-indigo-600 dark:peer-checked:text-emerald-400">
                                <label for="method_{{ $payment->value }}" class="cursor-pointer flex flex-col items-center w-full h-full">
                                    <div class="h-6 sm:h-8 text-slate-800 dark:text-slate-200">@include($payment->icon())</div>
                                    <div class="mt-2 text-sm sm:text-base font-black">{{ $payment->label() }}</div>
                                    <div class="mt-1 text-xs text-center">{{ $payment->description() }}</div>
                                </label>
                            </x-block.card>
                        </div>
                    @endforeach
                </div>

                <x-buttons.primary-button class="block w-full sm:w-max ml-auto">{{ __('Pay') }}</x-buttons.primary-button>
            </form>
        </x-block.big-card>
    </x-block.base-container>
</x-app-layout>
