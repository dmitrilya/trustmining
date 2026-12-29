@php
    $isPreview = $attributes->get('preview');
@endphp

<x-app-layout title="{{ $attributes->get('title') }}" description="{{ $attributes->get('description') }}" :preview="$isPreview"
    canonical="{{ $attributes->get('canonical') }}">
    @if ($attributes->has('header'))
        <x-slot:header>
            <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                {{ $attributes->get('header') }}
            </h1>
        </x-slot:header>
    @endif

    @if (isset($og))
        <x-slot:og>
            {{ $og }}
        </x-slot:og>
    @endif

    <x-block.base-container :class="$isPreview ? 'banners-preview' : ''">
        <div class="lg:flex items-start gap-4">
            <div class="flex-1 min-w-0 lg:max-w-[calc(100%-336px)] space-y-2 sm:space-y-4">
                {{ $slot }}
            </div>

            <div x-data="{ showSidebar: window.matchMedia('(min-width: 1024px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1024px')" class="hidden lg:block w-xs max-w-xs">
                <template x-if="showSidebar">
                    <div class="flex flex-col gap-4 w-full">
                        @php
                            $model = $attributes->get('model');

                            if (!$model) {
                                $algoId = $attributes->get('coin')->algorithm_id ?? \App\Models\Database\Algorithm::where('name', 'SHA-256')->value('id');
                                $model = \App\Models\Database\AsicModel::where('algorithm_id', $algoId)
                                    ->withCount([
                                        'views' => function ($q) {
                                            $q->where('created_at', '>=', Carbon\Carbon::now()->subMonths(3));
                                        },
                                    ])
                                    ->orderByDesc('views_count')
                                    ->first();
                            }

                            $version = $attributes->get('version') ?? $model?->asicVersions()->value('hashrate');
                        @endphp

                        @if ($model)
                            <x-block.card>
                                <script src="{{ url('/') }}/build/assets/calculator-widjet.js" data-theme="dark"
                                    data-blocks="{{ $attributes->get('version') ? 'additional-params,currency,coins' : 'currency' }}" data-model="{{ $model->slug }}"
                                    data-version="{{ $version }}"></script>
                            </x-block.card>
                        @endif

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
                            <div class="flex justify-center gap-2 sm:gap-4">
                                @include('banner.components.preview', ['size' => 'sm'])
                                @include('banner.components.preview', ['size' => 'sm'])
                            </div>
                        @else
                            <div class="flex justify-center gap-2 sm:gap-4">
                                @include('banner.components.banner', ['group' => 3, 'number' => 1])
                                @include('banner.components.banner', ['group' => 3, 'number' => 2])
                            </div>
                        @endif

                        <x-ai-kodex targetWidth="1024" />

                        @if ($isPreview)
                            @include('banner.components.preview', ['size' => 'md'])
                            @include('banner.components.preview', ['size' => 'md'])
                        @else
                            @include('banner.components.banner', ['group' => 2, 'number' => 3])
                            @include('banner.components.banner', ['group' => 2, 'number' => 4])
                        @endif
                    </div>
                </template>
            </div>
        </div>
    </x-block.base-container>
</x-app-layout>
