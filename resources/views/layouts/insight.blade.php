@php
    $isPreview = $attributes->get('preview');
@endphp

<x-app-layout :title="$attributes->get('title')" :description="$attributes->get('description')" without_footer="true" :itemtype="$attributes->get('itemtype')" :itemname="$attributes->get('itemname')" :noindex="$attributes->has('noindex') && $attributes->get('noindex') ? 'true' : null" :preview="$isPreview">
    <x-slot:header>
        <div class="flex items-center justify-between">
            <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                {{ $attributes->get('header') }}
            </h1>

            <div class="flex items-center">
                {{ $sort ?? null }}

                <div x-data="{ open: false }" @click.outside="open = false" class="relative inline-block ml-1 xs:ml-2 sm:ml-3 lg:ml-4">
                    <div @if (auth()->check() && auth()->user()->channel) @click="open = !open" @elseif (auth()->check()) @click="window.open('{{ route('insight.channel.create') }}', '_blank')" @else @click="$dispatch('open-modal', 'login')" @endif
                        class="group flex items-center cursor-pointer rounded-full bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 shadow hover:shadow-lg shadow-logo-color hover:shadow-logo-color px-3 py-1.5 sm:px-4 sm:py-2 transition active:scale-95">

                        <svg class="hidden xs:block text-slate-600 dark:text-slate-400 stroke-slate-400 dark:stroke-slate-600 group-hover:text-slate-800 dark:group-hover:text-slate-200 w-4 h-4 sm:w-5 sm:h-5"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                        </svg>

                        <div class="ml-1 text-xs sm:text-sm text-slate-600 dark:text-slate-400 group-hover:text-slate-800 dark:group-hover:text-slate-200">
                            {{ __('Publish') }}
                        </div>
                    </div>

                    @if (auth()->check() && auth()->user()->channel)
                        <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                            class="absolute right-0 mt-2 w-48 origin-top-left rounded-2xl border border-slate-300 dark:border-slate-700 bg-white/90 dark:bg-slate-900/90 backdrop-blur-xl shadow-lg z-50 overflow-hidden"
                            style="display: none;">

                            @include('insight.components.publish-menu')
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot:header>

    @if (isset($og))
        <x-slot:og>
            {{ $og }}
        </x-slot:og>
    @endif

    <x-block.base-container :class="$isPreview ? 'banners-preview' : ''">
        <div class="lg:grid grid-cols-12 gap-4 items-start relative" x-data="{ showSidebar: window.matchMedia('(min-width: 1024px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1024px')">
            <template x-if="showSidebar">
                <div class="hidden lg:flex flex-col lg:col-span-3 xl:col-span-2 gap-4">
                    @include('insight.components.menu', ['channel' => $attributes->get('channel')])

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'sm'])
                        @include('banner.components.preview', ['size' => 'sm'])
                    @else
                        @include('banner.components.banner', ['group' => 3, 'number' => 1])
                        @include('banner.components.banner', ['group' => 3, 'number' => 2])
                    @endif

                    {{ $leftSidebar ?? null }}

                    @include('insight.components.popular-article')
                </div>
            </template>

            <div class="lg:col-span-6 xl:col-span-7 lg:col-start-4 xl:col-start-3 space-y-2 sm:space-y-4">
                {{ $slot }}
            </div>

            <template x-if="showSidebar">
                <div class="hidden lg:flex flex-col lg:col-span-3 gap-4">
                    @include('insight.components.top-channels')

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'md'])
                        @include('banner.components.preview', ['size' => 'md'])
                    @else
                        @include('banner.components.banner', ['group' => 2, 'number' => 1])
                        @include('banner.components.banner', ['group' => 2, 'number' => 2])
                    @endif

                    {{ $rightSidebar ?? null }}

                    @if ($btc = App\Models\Database\Coin::where('abbreviation', 'btc')->first())
                        <x-widjets.voting :category="\App\Enums\VotingCategory::coin_rate_prediction" :candidate="$btc" type="widjet" />
                    @endif

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'md'])
                        @include('banner.components.preview', ['size' => 'md'])
                    @else
                        @include('banner.components.banner', ['group' => 2, 'number' => 3])
                        @include('banner.components.banner', ['group' => 2, 'number' => 4])
                    @endif

                    <x-ai-kodex targetWidth="0" />
                </div>
            </template>
        </div>
    </x-block.base-container>

    @include('insight.components.mobile-menu', ['channel' => $attributes->get('channel')])
</x-app-layout>
