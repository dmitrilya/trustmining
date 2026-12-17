<x-app-layout title="{{ $attributes->get('title') }}" description="{{ $attributes->get('description') }}">
    <x-slot name="header">
        <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ $attributes->get('header') }}
        </h1>
    </x-slot>

    <x-block.base-container :class="$attributes->has('preview') ? 'banners-preview' : ''">
        <div class="lg:flex items-start gap-4">
            <div class="flex-1 min-w-0 lg:max-w-[calc(100%-336px)]">
                {{ $slot }}
            </div>

            <div x-data="{ showSidebar: window.matchMedia('(min-width: 1024px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1024px')" class="hidden lg:flex flex-col gap-4 w-xs max-w-xs">
                <template x-if="showSidebar">
                    <div class="flex flex-col gap-4 w-full">
                        @php
                            $coin = $attributes->get('coin');
                            $algoId = $coin->algorithm_id ?? \App\Models\Database\Algorithm::where('name', 'SHA-256')->value('id');
                            $model = \App\Models\Database\AsicModel::where('algorithm_id', $algoId)
                                ->withCount([
                                    'views' => function ($q) {
                                        $q->where('created_at', '>=', Carbon\Carbon::now()->subMonths(3));
                                    },
                                ])
                                ->orderByDesc('views_count')
                                ->first();
                        @endphp

                        @if ($model)
                            <x-block.card>
                                <script src="{{ url('/') }}/build/assets/calculator-widjet.js" data-theme="dark" data-blocks="currency" data-model="{{ $model->slug }}"
                                    data-version="{{ $model->asicVersions()->value('hashrate') }}"></script>
                            </x-block.card>
                        @endif

                        @if ($attributes->has('preview'))
                            @include('banner.components.preview', ['size' => 'md'])
                            @include('banner.components.preview', ['size' => 'md'])
                        @endif

                        @if ($btc = App\Models\Database\Coin::where('abbreviation', 'btc')->first())
                            <x-widjets.voting :category="\App\Enums\VotingCategory::coin_rate_prediction" :candidate="$btc" type="widjet" />
                        @endif

                        @if ($attributes->has('preview'))
                            <div class="flex justify-center gap-2 sm:gap-4">
                                @include('banner.components.preview', ['size' => 'sm'])
                                @include('banner.components.preview', ['size' => 'sm'])
                            </div>
                        @endif

                        <x-ai-kodex targetWidth="1024" />

                        @if ($attributes->has('preview'))
                            @include('banner.components.preview', ['size' => 'md'])
                            @include('banner.components.preview', ['size' => 'md'])
                        @endif
                    </div>
                </template>
            </div>
        </div>
    </x-block.base-container>
</x-app-layout>
