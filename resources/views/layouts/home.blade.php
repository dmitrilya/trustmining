<x-app-layout :title="$attributes->get('title')" :description="$attributes->get('description')">
    @if ($attributes->has('header'))
        <x-slot name="header">
            <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                {{ $attributes->get('header') }}
            </h1>
        </x-slot>
    @endif

    <x-block.base-container>
        <div class="lg:grid grid-cols-12 gap-4 items-start relative" x-data="{ showSidebar: window.matchMedia('(min-width: 1024px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1024px')">
            <template x-if="showSidebar">
                <div class="hidden lg:flex flex-col lg:col-span-3 xl:col-span-2 gap-4">
                    {{-- @include('home.components.categories') --}}
                    <x-widjets.voting :category="\App\Enums\VotingCategory::best_hosting" type="widjet" />
                    @include('insight.components.popular-article')

                    @if ($attributes->has('preview'))
                        @include('banner.components.preview', ['size' => 'sm', 'aspect' => '3/2'])
                        @include('banner.components.preview', ['size' => 'sm', 'aspect' => '3/2'])
                    @endif

                    @include('home.components.top-channels')
                </div>
            </template>

            <div class="lg:col-span-6 xl:col-span-7">
                {{ $slot }}
            </div>

            <template x-if="showSidebar">
                <div class="hidden lg:flex flex-col lg:col-span-3 gap-4">
                    @include('home.components.asic-models')

                    @if ($btc = App\Models\Database\Coin::where('abbreviation', 'btc')->first())
                        <x-widjets.voting :category="\App\Enums\VotingCategory::coin_rate_prediction" :candidate="$btc" type="widjet" />
                    @endif

                    @if ($attributes->has('preview'))
                        @include('banner.components.preview', ['size' => 'md', 'aspect' => '2/1'])
                        @include('banner.components.preview', ['size' => 'md', 'aspect' => '2/1'])
                    @endif

                    <x-block.card>
                        <script src="{{ url('/') }}/build/assets/coin-stat-widjet.js" data-coin="litecoin" data-theme="dark"
                            data-blocks="difficulty-prediction,difficulty,hashrate"></script>
                    </x-block.card>

                    <x-ai-kodex targetWidth="1024" />

                    @if ($attributes->has('preview'))
                        @include('banner.components.preview', ['size' => 'md', 'aspect' => '2/1'])
                        @include('banner.components.preview', ['size' => 'md', 'aspect' => '2/1'])
                    @endif

                    @include('home.components.asic-brands')
                    @include('home.components.last-forum-questions')

                    {{ $sidebar ?? null }}
                </div>
            </template>
        </div>
    </x-block.base-container>
</x-app-layout>
