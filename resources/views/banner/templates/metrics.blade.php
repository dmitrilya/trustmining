<x-metrics-layout :title="__('meta.metrics.network.difficulty.title', ['name' => $coin->name])" :description="__('meta.metrics.network.difficulty.description', ['name' => $coin->name, 'abbreviation' => $coin->abbreviation])" :header="__('Network difficulty') . ' ' . __($coin->abbreviation)" active="network_difficulty" :coin="$coin" :preview="true">
    @vite(['resources/js/graph.js'])
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :href="route('metrics')" :name="__('Metrics')" />
        <x-breadcrumbs.breadcrumb position="2" :href="route('metrics.network')" :name="__('Cryptonetwork')" />
        <x-breadcrumbs.breadcrumb position="3" :name="__('Network difficulty') . ' ' . $coin->abbreviation" />
    </x-breadcrumbs.breadcrumbs>

    <div class="space-y-2 sm:space-y-4" x-data="{ period: '1y', items: [] }">
        @include('banner.components.preview-responsive')

        <div class="flex flex-wrap gap-2 sm:gap-3">
            <a href="#"
                class="flex items-center cursor-pointer px-2 py-1 xs:px-2 md:px-3 md:py-2 font-semibold text-xs lg:text-sm border rounded-2xl bg-indigo-200 dark:bg-indigo-600 border-indigo-500 dark:border-indigo-700 text-indigo-500 dark:text-slate-200">
                {{ __('Difficulty') }}
            </a>
            @if ($coin->networkHashrates()->exists())
                <a href="{{ route('metrics.network.hashrate', ['coin' => $coin->slug]) }}"
                    class="flex items-center cursor-pointer px-2 py-1 xs:px-2 md:px-3 md:py-2 font-semibold text-xs lg:text-sm border rounded-2xl border-slate-300 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-700 text-slate-600 dark:text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-slate-200">
                    {{ __('Hashrate') }}
                </a>
            @endif
            @if ($coin->coinRates()->exists())
                <a href="{{ route('metrics.coin.rate', ['coin' => $coin->slug]) }}"
                    class="flex items-center cursor-pointer px-2 py-1 xs:px-2 md:px-3 md:py-2 font-semibold text-xs lg:text-sm border rounded-2xl border-slate-300 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-700 text-slate-600 dark:text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-slate-200">
                    {{ __('Rate') }}
                </a>
            @endif
        </div>

        <x-block.big-card>
            @include('metrics.network.difficulty.components.difficulty')
        </x-block.big-card>

        @include('banner.components.preview-responsive')

        @include('metrics.network.difficulty.components.history')

        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'md'])
            @include('banner.components.preview', ['size' => 'md'])
        </div>

        <x-block.big-card title="Free alerts" titleTag="h2"
            caption="Subscribe to notifications about current network difficulty and a forecast of the next change via Telegram, email, or browser. You can choose how often you want to receive notifications.">
            <x-buttons.secondary-button class="block ml-auto mt-4"
                @click="$dispatch('open-modal', '{{ auth()->check() ? 'difficulty-subscription' : 'login' }}')">{{ __('Subscribe') }}</x-secondary-button>
        </x-block.big-card>

        @include('banner.components.preview-responsive')

        @include('metrics.network.difficulty.components.mining-difficulty')

        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'sm'])
            @include('banner.components.preview', ['size' => 'sm'])
        </div>

        <x-block.titled-section :title="__('Miners for') . ' ' . $coin->abbreviation">
            <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" :big="true" />
        </x-block.titled-section>

        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'md'])
            @include('banner.components.preview', ['size' => 'md'])
        </div>

        @include('metrics.network.difficulty.components.faq')

        @include('metrics.network.difficulty.components.subscription')
    </div>

    @include('banner.components.template-script')
</x-metrics-layout>
