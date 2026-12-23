<x-home-layout :title="__('meta.wiki.coins.coin.title', ['name' => $coin->name])" :description="__('meta.wiki.coins.coin.description', ['name' => $coin->name])" :header="$coin->name">
    @vite(['resources/js/graph.js'])

    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" href="{{ route('wiki') }}" :name="__('meta.wiki.header')" />
        <x-breadcrumbs.breadcrumb position="2" href="{{ route('coins') }}" :name="__('Coins')" />
        <x-breadcrumbs.breadcrumb position="3" :name="$coin->name" />
    </x-breadcrumbs.breadcrumbs>

    <div class="space-y-2 sm:space-y-4">
        @include('wiki.coins.components.info')

        @if ($difficultyData)
            @include('wiki.coins.components.difficulty')
        @endif

        @include('wiki.coins.components.description')

        @if ($profit)
            <x-block.titled-section :title="__('Hashrate calculator')">
                @include('instruments.coin-profit')
            </x-block.titled-section>
        @endif

        @if (count($ads))
            <x-block.titled-section :title="__('Miners for') . ' ' . $coin->abbreviation">
                <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" />
            </x-block.titled-section>
        @endif
    </div>
</x-home-layout>
