<x-block.card itemprop="item" itemscope itemtype="https://schema.org/CreativeWorkSeries" class="card p-0!">
    <div class="w-full aspect-4/3 overflow-hidden rounded-2xl flex justify-center items-center" x-data="{ shown: false }"
        x-intersect.once.margin.300px="shown = true">
        @php
            $preview = explode('.', $series->contents->first()->preview);
            $baseName = preg_replace('/_[0-9]+$/', '', $preview[0]);
            $previewxs = $baseName . '_340' . '.' . $preview[1];
        @endphp

        <template x-if="shown">
            <img itemprop="image" class="w-full" src="{{ Storage::url($previewxs) }}" alt="{{ $series->name }} preview" />
        </template>
    </div>
    <div class="flex flex-col grow justify-between p-2 sm:p-3">
        <div>
            @include('insight.components.card-channel', [
                'name' => $series->channel->name,
                'logo' => $series->channel->logo,
                'slug' => $series->channel->slug,
                'subscribers' => $series->channel->active_subscribers_count,
            ])
            <h3 itemprop="name" class="mt-2 sm:mt-3 text-sm sm:text-base lg:text-sm xl:text-base font-bold text-slate-800 dark:text-slate-200 h-8">
                {{ $series->name }}</h3>
        </div>
        <div class="mt-1 xs:mt-2">
            <div class="flex items-center justify-between">
                <p class="text-xxs sm:text-xs text-slate-500">
                    {{ $series->contents->first()->published_at->gt(now()->subWeek()) ? $series->contents->first()->published_at->diffForHumans() : $series->contents->first()->published_at->translatedFormat('j M') }}
                </p>
                <meta itemprop="dateModified" content="{{ $series->contents->first()->published_at->toIso8601String() }}" />
            </div>

            <a itemprop="url" class="block ml-auto sm:w-full mt-2"
                href="{{ route('insight.channel.series.show', ['channel' => $series->channel->slug, 'series' => $series->id . '-' . Str::slug($series->name)]) }}">
                <x-buttons.secondary-button class="w-full justify-center">{{ __('Open') }}</x-buttons.secondary-button>
            </a>
        </div>
    </div>
</x-block.card>
