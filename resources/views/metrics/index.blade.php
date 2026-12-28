<x-home-layout :title="__('meta.metrics.title')" :description="__('meta.metrics.description')" :header="__('Metrics')">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :name="__('Metrics')" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <x-block.titled-section :title="__('Cryptonetwork')">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 sm:gap-4">
            <x-block.big-card :title="'⚙️ ' . __('Network difficulty')">
                <div class="grid grid-cols-2 xs:grid-cols-3 lg:grid-cols-2 xl:grid-cols-3 gap-1">
                    @foreach ($difficultyCoins as $coin)
                        <a href="{{ route('metrics.network.difficulty', $coin->slug) }}"
                            class="flex items-center gap-2 p-2 rounded-2xl bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-500">
                            <img src="{{ Storage::url('public/coins/' . $coin->abbreviation . '.webp') }}" alt="{{ $coin->name }} icon" class="w-5 h-5">
                            <div class="text-xs text-slate-600 dark:text-slate-400 truncate">{{ $coin->name }}</div>
                        </a>
                    @endforeach
                </div>
            </x-block.big-card>

            <x-block.big-card :title="'⚡ ' . __('Network hashrate')">
                <div class="grid grid-cols-2 xs:grid-cols-3 lg:grid-cols-2 xl:grid-cols-3 gap-1">
                    @foreach ($hashrateCoins as $coin)
                        <a href="{{ route('metrics.network.hashrate', $coin->slug) }}"
                            class="flex items-center gap-2 p-2 rounded-2xl bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-500">
                            <img src="{{ Storage::url('public/coins/' . $coin->abbreviation . '.webp') }}" alt="{{ $coin->name }} icon" class="w-5 h-5">
                            <div class="text-xs text-slate-600 dark:text-slate-400 truncate">{{ $coin->name }}</div>
                        </a>
                    @endforeach
                </div>
            </x-block.big-card>
        </div>
    </x-block.titled-section>

    <x-block.titled-section :title="__('Coin')">
        <x-block.big-card :title="'📈 ' . __('Coin rate')">
            <div class="grid grid-cols-2 xs:grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-4 xl:grid-cols-5 gap-1">
                @foreach ($rateCoins as $coin)
                    <a href="{{ route('metrics.coin.rate', $coin->slug) }}"
                        class="flex items-center gap-2 p-2 rounded-2xl bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-500">
                        <img src="{{ Storage::url('public/coins/' . $coin->abbreviation . '.webp') }}" alt="{{ $coin->name }} icon" class="w-5 h-5">
                        <div class="text-xs text-slate-600 dark:text-slate-400 truncate">{{ $coin->name }}</div>
                    </a>
                @endforeach
            </div>
        </x-block.big-card>
    </x-block.titled-section>

    @include('banner.components.banner', ['group' => 1, 'number' => 2])
    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 2, 'number' => 1])
        @include('banner.components.banner', ['group' => 2, 'number' => 2])
    </div>
</x-home-layout>
