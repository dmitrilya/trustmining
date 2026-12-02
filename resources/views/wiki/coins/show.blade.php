<x-home-layout :data="$data" :title="__('meta.wiki.coins.coin.title', ['name' => $coin->name])" :description="__('meta.wiki.coins.coin.description', ['name' => $coin->name])" :header="$coin->name">
    @vite(['resources/js/graph.js'])

    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" href="{{ route('wiki') }}" :name="__('meta.wiki.header')" />
        <x-breadcrumbs.breadcrumb position="2" href="{{ route('coins') }}" :name="__('Coins')" />
        <x-breadcrumbs.breadcrumb position="3" :name="$coin->name" />
    </x-breadcrumbs.breadcrumbs>

    <div class="mb-2 sm:mb-4">
        @include('wiki.coins.components.info')

        @if ($difficultyData)
            @include('wiki.coins.components.difficulty')
        @endif
    </div>

    @include('wiki.coins.components.description')

    @if ($profit)
        <section class="mt-4 sm:mt-6 lg:mt-8">
            <div class="flex items-center justify-between px-4 py-1.5 lg:px-5 lg:py-2 gap-4 mb-2 sm:mb-3">
                <h2 class="font-extrabold text-xl sm:text-2xl text-slate-800 dark:text-slate-200">
                    {{ __('Hashrate calculator') }}
                </h2>
            </div>

            @include('instruments.coin-profit')
        </section>
    @endif

    @if (count($ads))
        <section class="mt-4 sm:mt-6 lg:mt-8">
            <div class="flex items-center justify-between px-4 py-1.5 lg:px-5 lg:py-2 gap-4 mb-2 sm:mb-3">
                <h2 class="font-extrabold text-xl sm:text-2xl text-slate-800 dark:text-slate-200">
                    {{ __('Miners for') }} {{ $coin->abbreviation }}
                </h2>
            </div>

            <div>
                <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" />
            </div>
        </section>
    @endif
</x-home-layout>
