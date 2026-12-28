@php
    $isPreview = $attributes->get('preview');
@endphp

<x-app-layout :title="$attributes->get('title')" :description="$attributes->get('description')" :canonical="$attributes->get('canonical')" :preview="$isPreview">
    <x-slot:header>
        <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('Mining calculator') }} @if ($attributes->get('model'))
                <span class="hidden xs:inline">{{ $attributes->get('model') }}</span>
            @endif
        </h1>
    </x-slot:header>

    <x-block.base-container :class="$isPreview ? 'banners-preview' : ''">
        <div class="xl:flex items-start gap-4">
            <div class="flex-1 min-w-0 xl:max-w-[calc(100%-400px)] space-y-2 sm:space-y-4">
                {{ $slot }}
            </div>

            <div x-data="{ showSidebar: window.matchMedia('(min-width: 1280px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1280px')" class="hidden xl:flex flex-col gap-4 w-sm max-w-sm">
                <template x-if="showSidebar">
                    <div class="flex flex-col gap-4 w-full">
                        <x-block.card style="min-height: 435px">
                            <script src="{{ url('/') }}/build/assets/difficulty-widjet.js" data-theme="dark" data-blocks="prediction,history"></script>
                        </x-block.card>

                        @if ($isPreview)
                            @include('banner.components.preview', ['size' => 'md'])
                            @include('banner.components.preview', ['size' => 'md'])
                        @else
                            @include('banner.components.banner', ['group' => 2, 'number' => 1])
                            @include('banner.components.banner', ['group' => 2, 'number' => 2])
                        @endif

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

                        <x-ai-kodex targetWidth="1280" />

                        {{-- @if ($article = App\Models\Insight\Content\Article::find(10000004))
                            @include('insight.article.components.card', [
                                'channel' => $article->channel->slug,
                                'article' => $article,
                            ])
                        @endif --}}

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
