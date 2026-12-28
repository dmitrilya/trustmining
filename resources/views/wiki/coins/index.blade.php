<x-home-layout :title="__('meta.wiki.coins.title')" :description="__('meta.wiki.coins.description')" :header="__('meta.wiki.coins.header')">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" href="{{ route('wiki') }}" :name="__('meta.wiki.header')" />
        <x-breadcrumbs.breadcrumb position="2" :name="__('Coins')" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <div x-data="{ search: '' }">
        <div class="relative z-0 max-w-xs group mb-6 ml-auto">
            <input type="text" id="coin-search" placeholder=" " @input="search = $el.value" autocomplete="off" :value="search"
                class="block py-2.5 px-0 w-full text-slate-800 bg-transparent border-0 border-b-2 border-slate-300 appearance-none dark:text-slate-200 dark:border-slate-700 dark:focus:border-indigo-500 focus:outline-none focus:ring-0 focus:border-indigo-500 peer" />
            <label for="coin-search"
                class="flex items-center absolute text-sm text-slate-600 dark:text-slate-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-left peer-focus:inset-s-0 peer-focus:text-indigo-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                <svg class="w-3 h-3 mr-2" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
                {{ __('Coin') }}
            </label>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2">
            @foreach ($coins as $coin)
                <x-block.card x-show="search === '' || '{{ $coin->name . ' ' . $coin->abbreviation }}'.toLowerCase().indexOf(search.toLowerCase()) !== -1"
                    class="justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <img alt="{{ $coin->name }} icon" class="w-8 sm:w-10"
                                src="{{ Storage::url('public/coins/64/' . $coin->abbreviation . '.webp') }}" />
                            <div class="w-full">
                                <div class="flex justify-between">
                                    <div class="font-bold text-slate-800 dark:text-slate-200">
                                        {{ $coin->abbreviation }}
                                    </div>

                                    <div>
                                        <span
                                            class="font-black xxs:text-lg sm:text-xl text-slate-800 dark:text-slate-200 leading-tight">{{ adjust_rate($coin->rate) }}</span>
                                        <span class="text-xxs xxs:text-xs text-slate-500">USDT</span>
                                    </div>
                                </div>
                                <div class="text-sm text-slate-600 dark:text-slate-400">
                                    {{ $coin->name }}
                                </div>
                            </div>
                        </div>

                        @if ($caption = $coin->caption[app()->getLocale()] ?? ($coin->caption['en'] ?? null))
                            <div class="text-xs lg:text-sm text-slate-600 dark:text-slate-400 mt-2 sm:mt-3">{{ $caption }}</div>
                        @endif
                    </div>

                    <a class="block w-fit ml-auto text-xs sm:text-sm text-indigo-500 hover:text-indigo-600 mt-2 sm:mt-3"
                        aria-label="{{ __('Learn more about') }} {{ $coin->name }}"
                        href="{{ route('coin.show', ['coin' => $coin->slug]) }}">{{ __('Details') }}</a>
                </x-block.card>

                @switch($loop->index)
                    @case(7)
                        <div class="col-span-full lg:hidden flex justify-center gap-2 sm:gap-4">
                            @include('banner.components.banner', ['group' => 2, 'number' => 1])
                            @include('banner.components.banner', ['group' => 2, 'number' => 2])
                        </div>
                    @break

                    @case(15)
                        <div class="col-span-full">
                            @include('banner.components.banner', ['group' => 1, 'number' => 2])
                        </div>
                    @break

                    @case(23)
                        <div class="col-span-full lg:hidden flex justify-center gap-2 sm:gap-4">
                            @include('banner.components.banner', ['group' => 3, 'number' => 1])
                            @include('banner.components.banner', ['group' => 3, 'number' => 2])
                        </div>
                    @break
                    
                    @case(31)
                        <div class="col-span-full">
                            @include('banner.components.banner', ['group' => 1, 'number' => 3])
                        </div>
                    @break
                    
                    @case(41)
                        <div class="col-span-full lg:hidden flex justify-center gap-2 sm:gap-4">
                            @include('banner.components.banner', ['group' => 2, 'number' => 3])
                            @include('banner.components.banner', ['group' => 2, 'number' => 4])
                        </div>
                    @break
                @endswitch
            @endforeach
        </div>
    </div>
</x-home-layout>
