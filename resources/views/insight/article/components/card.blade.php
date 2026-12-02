<div itemprop="item" itemscope itemtype="https://schema.org/Article"
    class="card relative sm:max-w-md h-full bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 overflow-hidden rounded-xl flex flex-col">
    <div class="w-full aspect-4/3 overflow-hidden rounded-xl flex justify-center items-center" x-data="{ shown: false }"
        x-intersect.once.margin.300px="shown = true">
        @php
            $preview = explode('.', $article->preview);
            $baseName = preg_replace('/_[0-9]+$/', '', $preview[0]);

            $previewxs = Storage::url($baseName . '_192.' . $preview[1]);
            $previewsm = Storage::url($baseName . '_284.' . $preview[1]);
            $previewmd = Storage::url($baseName . '_340.' . $preview[1]);
        @endphp

        <link itemprop="image" href="{{ $previewmd }}" />

        <template x-if="shown">
            <picture class="w-full">
                <source media="(min-width: 768px)" srcset="{{ $previewsm }}">
                <source media="(min-width: 430px)" srcset="{{ $previewmd }}">
                <source media="(min-width: 380px)" srcset="{{ $previewxs }}">

                <img fetchpriority="high" class="w-full" src="{{ $previewmd }}" alt="{{ $article->title }}" />
            </picture>
        </template>
    </div>
    <div class="flex flex-col grow justify-between p-2 sm:p-3">
        <div>
            @include('insight.components.card-channel', [
                'name' => $article->channel->name,
                'logo' => $article->channel->logo,
                'slug' => $article->channel->slug,
                'subscribers' => $article->channel->active_subscribers_count,
            ])
            <h3 itemprop="headline"
                class="mt-1.5 mb-2 sm:mt-2 sm:mb-3 text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 h-8 sm:h-10 line-clamp-2">
                {{ $article->title }}</h3>
            <p itemprop="description" class="text-xs text-slate-600 dark:text-slate-400 line-clamp-3">
                {{ $article->subtitle }}</p>
        </div>
        <div class="mt-1 xs:mt-2">
            <div class="flex items-center justify-between">
                <p class="text-xxs sm:text-xs text-slate-500">
                    {{ $article->published_at->gt(now()->subWeek()) ? $article->published_at->diffForHumans() : $article->published_at->translatedFormat('j M') }}
                </p>
                <meta itemprop="datePublished" content="{{ $article->published_at->toIso8601String() }}" />
                @if ($article->updated_at)
                    <meta itemprop="dateModified" content="{{ $article->updated_at->toIso8601String() }}" />
                @endif

                <div class="flex items-center gap-2 xs:gap-3 sm:gap-4">
                    <div itemprop="interactionStatistic" itemscope itemtype="https://schema.org/InteractionCounter"
                        class="flex items-center">
                        {{-- <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true"
                            height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M15.03 9.684h3.965c.322 0 .64.08.925.232.286.153.532.374.717.645a2.109 2.109 0 0 1 .242 1.883l-2.36 7.201c-.288.814-.48 1.355-1.884 1.355-2.072 0-4.276-.677-6.157-1.256-.472-.145-.924-.284-1.348-.404h-.115V9.478a25.485 25.485 0 0 0 4.238-5.514 1.8 1.8 0 0 1 .901-.83 1.74 1.74 0 0 1 1.21-.048c.396.13.736.397.96.757.225.36.32.788.269 1.211l-1.562 4.63ZM4.177 10H7v8a2 2 0 1 1-4 0v-6.823C3 10.527 3.527 10 4.176 10Z"
                                clip-rule="evenodd" />
                        </svg> --}}

                        <meta itemprop="interactionType" content="https://schema.org/LikeAction" />
                        <meta itemprop="userInteractionCount" content="{{ $article->likes_count }}" />
                        {{-- <p itemprop="userInteractionCount" class="text-xxs sm:text-xs text-slate-500 ml-1 xs:ml-2">
                            {{ $article->likes_count }}
                        </p> --}}
                    </div>

                    <div itemprop="interactionStatistic" itemscope itemtype="https://schema.org/InteractionCounter"
                        class="flex items-center">
                        {{-- <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                clip-rule="evenodd" />
                        </svg> --}}

                        <meta itemprop="interactionType" content="https://schema.org/ViewAction" />
                        <meta itemprop="userInteractionCount" content="{{ $article->views_count }}">
                        {{-- <p itemprop="userInteractionCount" class="text-xxs sm:text-xs text-slate-500 ml-1 xs:ml-2">
                            {{ $article->views_count }}</p> --}}
                    </div>
                </div>
            </div>

            @if ($article->series->first())
                <div itemprop="isPartOf" itemscope itemtype="https://schema.org/CreativeWorkSeries">
                    <meta itemprop="name" content="{{ $article->series->first()->name }}">
                    <link itemprop="url"
                        href="{{ route('insight.channel.series.show', ['channel' => $article->channel->slug, 'series' => $article->series->first()->id]) }}">
                </div>
            @endif

            <a itemprop="url" class="block ml-auto sm:w-full mt-2" draggable="false"
                href="{{ route('insight.article.show', ['channel' => $article->channel->slug, 'article' => $article->id . '-' . Str::slug($article->title)]) }}">
                <x-buttons.secondary-button class="w-full justify-center">{{ __('Read') }}</x-buttons.secondary-button>
            </a>
        </div>
    </div>
</div>
