<x-home-layout :title="__('meta.home.title')" :description="__('meta.home.description')">
    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <div class="lg:hidden">
        @include('home.components.asic-brands')
    </div>

    <x-block.titled-section :title="__('Miners')">
        <x-carousel.carousel :items="$miners" blade="ad.components.card" model="ad" :sm="true" />
    </x-block.titled-section>

    @include('banner.components.banner', ['group' => 1, 'number' => 2])

    @if ($btc = App\Models\Database\Coin::where('abbreviation', 'btc')->first())
        <div class="lg:hidden">
            <x-widjets.voting :category="\App\Enums\VotingCategory::coin_rate_prediction" :candidate="$btc" type="widjet" />
        </div>
    @endif

    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 2, 'number' => 1])
        @include('banner.components.banner', ['group' => 2, 'number' => 2])
    </div>

    <x-block.titled-section :title="__('Hostings')">
        <x-carousel.carousel :items="$hostings" blade="hosting.components.card" model="hosting" sm="true" />
    </x-block.titled-section>

    <div class="lg:hidden">
        <x-widjets.voting :category="\App\Enums\VotingCategory::best_hosting" type="widjet" />
    </div>

    @include('banner.components.banner', ['group' => 1, 'number' => 3])

    <x-block.titled-section :title="__('Gas generators')">
        <x-carousel.carousel :items="$gpuModels" blade="database.gas-gensets.components.card" model="gpu" />
    </x-block.titled-section>

    <div class="lg:hidden">
        @include('home.components.last-forum-questions')
    </div>

    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 3, 'number' => 1])
        @include('banner.components.banner', ['group' => 3, 'number' => 2])
    </div>

    <x-block.titled-section :title="__('Articles')">
        <x-carousel.carousel :items="$articles" blade="insight.article.components.card" model="article" />
    </x-block.titled-section>

    <div class="lg:hidden">
        @include('home.components.top-channels')
    </div>

    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 2, 'number' => 3])
        @include('banner.components.banner', ['group' => 2, 'number' => 4])
    </div>
</x-home-layout>
