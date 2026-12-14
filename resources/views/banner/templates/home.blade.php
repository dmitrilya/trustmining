<x-home-layout :data="$__data" preview="true">
    <div class="space-y-2 sm:space-y-4">
        @include('banner.components.preview-responsive')

        <div class="lg:hidden">
            @include('home.components.asic-brands')
        </div>

        <x-block.titled-section :title="__('Miners')">
            <x-carousel.carousel :items="$miners" blade="ad.components.card" model="ad" :sm="true" />
        </x-block.titled-section>

        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'md', 'aspect' => '2/1'])
            @include('banner.components.preview', ['size' => 'md', 'aspect' => '2/1'])
        </div>

        @include('banner.components.preview-responsive')

        <div class="lg:hidden">
            @include('home.components.last-forum-questions')
        </div>

        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'sm', 'aspect' => '3/2'])
            @include('banner.components.preview', ['size' => 'sm', 'aspect' => '3/2'])
        </div>

        <x-block.titled-section :title="__('Hostings')">
            <x-carousel.carousel :items="$hostings" blade="hosting.components.card" model="hosting" sm="true" />
        </x-block.titled-section>

        @include('banner.components.preview-responsive')

        <div class="lg:hidden">
            <x-widjets.voting :category="\App\Enums\VotingCategory::best_hosting" type="widjet" />
        </div>

        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'md', 'aspect' => '2/1'])
            @include('banner.components.preview', ['size' => 'md', 'aspect' => '2/1'])
        </div>

        <x-block.titled-section :title="__('Gas generators')">
            <x-carousel.carousel :items="$gpuModels" blade="database.components.gpu-card" model="gpu" />
        </x-block.titled-section>

        @if ($btc = App\Models\Database\Coin::where('abbreviation', 'btc')->first())
            <div class="lg:hidden">
                <x-widjets.voting :category="\App\Enums\VotingCategory::coin_rate_prediction" :candidate="$btc" type="widjet" />
            </div>
        @endif

        <x-block.titled-section :title="__('Articles')">
            <x-carousel.carousel :items="$articles" blade="insight.article.components.card" model="article" />
        </x-block.titled-section>

        <div class="lg:hidden">
            @include('home.components.top-channels')
        </div>
    </div>

    @include('banner.components.template-script')
</x-home-layout>
