<x-home-layout :title="__('meta.wiki.algorithms.algorithm.title', ['name' => $algorithm->name])" :description="__('meta.wiki.algorithms.algorithm.description', ['name' => $algorithm->name])" :header="__('Algorithm') . ' ' . $algorithm->name">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" href="{{ route('wiki') }}" :name="__('meta.wiki.header')" />
        <x-breadcrumbs.breadcrumb position="2" href="{{ route('algorithms') }}" :name="__('Algorithms')" />
        <x-breadcrumbs.breadcrumb position="3" :name="$algorithm->name" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <x-block.big-card x-data="{
        show: false,
        fullHeight: '192px'
    }" x-init="addView('algorithm', {{ $algorithm->id }})">

        <div x-ref="content"
            class="text-sm text-slate-600 dark:text-slate-400 space-y-4 html-description overflow-hidden transition-[max-height] duration-300 ease-in-out will-change-[max-height] transform-gpu"
            style="max-height: 192px" :style="show ? 'max-height: ' + fullHeight : 'max-height: 192px'">
            {!! $algorithm->description[app()->getLocale()] ?? ($algorithm->description['en'] ?? '') !!}
        </div>

        <button @click="fullHeight = $refs.content.scrollHeight + 'px'; $nextTick(() => { show = !show })"
            class="mt-2 block w-fit ml-auto text-xs xs:text-sm text-indigo-500 hover:text-indigo-600 focus:outline-hidden">
            <span x-text="!show ? '{{ __('Show all') }}' : '{{ __('Hide') }}'"></span>
        </button>
    </x-block.big-card>

    <x-block.titled-section title="{{ __('Which coins can be mined using') }} {{ $algorithm->name }}?">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2">
            @foreach ($algorithm->coins as $coin)
                <x-block.big-card class="flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 sm:gap-3">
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
                </x-block.big-card>

                @if ($loop->index == 3)
                    <div class="col-span-full">
                        @include('banner.components.banner', ['group' => 1, 'number' => 2])
                    </div>
                @endif
            @endforeach
        </div>
    </x-block.titled-section>

    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 2, 'number' => 1])
        @include('banner.components.banner', ['group' => 2, 'number' => 2])
    </div>

    <x-block.titled-section :title="__('Hashrate calculator')">
        @include('instruments.algo-profit')
    </x-block.titled-section>

    @include('banner.components.banner', ['group' => 1, 'number' => 3])

    <x-block.titled-section :title="$algorithm->name . ' ' . __('Miners')">
        <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" />
    </x-block.titled-section>
</x-home-layout>
