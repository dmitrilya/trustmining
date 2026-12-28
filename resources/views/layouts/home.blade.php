@php
    $isPreview = $attributes->get('preview');
@endphp

<x-app-layout :title="$attributes->get('title')" :description="$attributes->get('description')" :preview="$isPreview">
    @if ($attributes->has('header'))
        <x-slot:header>
            <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                {{ $attributes->get('header') }}
            </h1>
        </x-slot:header>
    @endif

    <x-block.base-container :class="$isPreview ? 'banners-preview' : ''">
        <div class="lg:grid grid-cols-12 gap-4 items-start relative" x-data="{ showSidebar: window.matchMedia('(min-width: 1024px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1024px')">
            <template x-if="showSidebar">
                <div class="hidden lg:flex flex-col lg:col-span-3 xl:col-span-2 gap-4">
                    {{-- @include('home.components.categories') --}}
                    <x-widjets.voting :category="\App\Enums\VotingCategory::best_hosting" type="widjet" />
                    @include('insight.components.popular-article')

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'sm'])
                        @include('banner.components.preview', ['size' => 'sm'])
                    @else
                        @include('banner.components.banner', ['group' => 3, 'number' => 1])
                        @include('banner.components.banner', ['group' => 3, 'number' => 2])
                    @endif

                    @include('home.components.top-channels')
                </div>
            </template>

            <div class="lg:col-span-6 xl:col-span-7 lg:col-start-4 xl:col-start-3 space-y-2 sm:space-y-4">
                {{ $slot }}
            </div>

            <template x-if="showSidebar">
                <div class="hidden lg:flex flex-col lg:col-span-3 gap-4">
                    @include('home.components.asic-models')

                    @if ($btc = App\Models\Database\Coin::where('abbreviation', 'btc')->first())
                        <x-widjets.voting :category="\App\Enums\VotingCategory::coin_rate_prediction" :candidate="$btc" type="widjet" />
                    @endif

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'md'])
                        @include('banner.components.preview', ['size' => 'md'])
                    @else
                        @include('banner.components.banner', ['group' => 2, 'number' => 1])
                        @include('banner.components.banner', ['group' => 2, 'number' => 2])
                    @endif

                    <x-block.card>
                        <script src="{{ url('/') }}/build/assets/coin-stat-widjet.js" data-coin="litecoin" data-theme="dark"
                            data-blocks="difficulty-prediction,difficulty,hashrate"></script>
                    </x-block.card>

                    <x-ai-kodex targetWidth="1024" />

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'md'])
                        @include('banner.components.preview', ['size' => 'md'])
                    @else
                        @include('banner.components.banner', ['group' => 2, 'number' => 3])
                        @include('banner.components.banner', ['group' => 2, 'number' => 4])
                    @endif

                    @include('home.components.asic-brands')
                    @include('home.components.last-forum-questions')

                    {{ $sidebar ?? null }}
                </div>
            </template>
        </div>
    </x-block.base-container>
</x-app-layout>
