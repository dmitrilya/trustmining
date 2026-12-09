<x-app-layout :title="$title" :description="$description"
    canonical="{{ $rModel && !$rVersion
        ? route('calculator.modelver', [
            'asicModel' => $selModel['s'],
            'asicVersion' => $selVersion['h'],
        ])
        : url()->current() }}">
    <x-slot name="header">
        <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('Mining calculator') }} @if ($rModel)
                <span class="hidden xs:inline">{{ $selModel['n'] }}</span>
            @endif
        </h1>
    </x-slot>

    <x-block.base-container>
        <div class="xl:flex items-start gap-4">
            <div class="flex-1 min-w-0 xl:max-w-[calc(100%-400px)]">
                <x-block.big-card itemscope itemtype="https://schema.org/ViewAction">
                    @include('calculator.components.calculator')

                    @include('calculator.components.description')

                    <div class="mt-4 sm:mt-6 md:px-2 lg:px-4 md:pb-2 lg:pb-4">
                        @include('calculator.components.liked')
                    </div>
                </x-block.big-card>

                <section class="mt-4 sm:mt-6 lg:mt-8">
                    <div class="flex items-center justify-between px-4 py-1.5 lg:px-5 lg:py-2 gap-4 mb-2 sm:mb-3">
                        <h2 class="font-extrabold text-xl sm:text-2xl text-slate-800 dark:text-slate-200">
                            {{ __('Best value offers') }} {{ $selModel['n'] }}
                        </h2>
                    </div>

                    <div>
                        <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" :big="true" />
                    </div>
                </section>

                @include('calculator.components.why-tm')
            </div>

            <div x-data="{ isXL: window.matchMedia('(min-width: 1280px)').matches }" x-init="if (!isXL) window.initLazyComponent($data, '1280px')" class="hidden xl:flex flex-col gap-4 w-sm max-w-sm">
                <template x-if="isXL">
                    <div class="flex flex-col gap-4 w-full">
                        <x-block.card style="min-height: 435px">
                            <script src="https://trustmining.ru/build/assets/difficulty-widjet.js" data-theme="dark" data-blocks="prediction,history"></script>
                        </x-block.card>

                        <x-ai-kodex targetWidth="1280" />

                        @include('layouts.components.solutions-blurb1')

                        @if ($article = App\Models\Insight\Content\Article::find(10000004))
                            @include('insight.article.components.card', [
                                'channel' => $article->channel->slug,
                                'article' => $article,
                            ])
                        @endif
                    </div>
                </template>
            </div>
        </div>

        @include('calculator.components.faq')
    </x-block.base-container>
</x-app-layout>
