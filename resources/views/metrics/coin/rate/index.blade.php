<x-metrics-layout :title="__('meta.metrics.coin.rate.title', ['name' => $coin->name])" :description="__('meta.metrics.coin.rate.description', ['pair' => $coin->abbreviation . 'USDT'])" :header="__('Coin rate') . ' ' . $coin->name" active="coin_rate" :coin="$coin">
    @vite(['resources/js/graph.js'])

    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :href="route('metrics')" :name="__('Metrics')" />
        <x-breadcrumbs.breadcrumb position="2" :href="route('metrics.coin')" :name="__('Coin')" />
        <x-breadcrumbs.breadcrumb position="3" :name="__('Coin rate') . ' ' . $coin->abbreviation" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <div class="flex flex-wrap gap-2 sm:gap-3">
        @if ($coin->networkDifficulties()->exists())
            <a href="{{ route('metrics.network.difficulty', ['coin' => $coin->slug]) }}"
                class="flex items-center cursor-pointer px-2 py-1 xs:px-2 md:px-3 md:py-2 font-semibold text-xs lg:text-sm border rounded-2xl border-slate-300 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-700 text-slate-600 dark:text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-slate-200">
                {{ __('Difficulty') }}
            </a>
        @endif
        @if ($coin->networkHashrates()->exists())
            <a href="{{ route('metrics.network.hashrate', ['coin' => $coin->slug]) }}"
                class="flex items-center cursor-pointer px-2 py-1 xs:px-2 md:px-3 md:py-2 font-semibold text-xs lg:text-sm border rounded-2xl border-slate-300 dark:border-slate-700 hover:border-indigo-500 dark:hover:border-indigo-700 text-slate-600 dark:text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-slate-200">
                {{ __('Hashrate') }}
            </a>
        @endif
        <a href="#"
            class="flex items-center cursor-pointer px-2 py-1 xs:px-2 md:px-3 md:py-2 font-semibold text-xs lg:text-sm border rounded-2xl bg-indigo-200 dark:bg-indigo-600 border-indigo-500 dark:border-indigo-700 text-indigo-500 dark:text-slate-200">
            {{ __('Rate') }}
        </a>
    </div>

    <div class="space-y-2 sm:space-y-4" x-data="{ period: '3m', items: [] }" x-init="axios.get('{{ route('metrics.coin.get_rate', ['coin' => $coin->slug]) }}').then(r => {
        window.buildGraph(r.data.rates, period, 'graph', 'value');
        items = r.data.rates.reverse().splice(0, 91);
    })">
        <x-block.big-card>
            <div class="flex justify-between lg:justify-end items-start mb-3 xs:mb-4 lg:mb-6">
                <div class="bg-slate-100 dark:bg-slate-900 w-7 h-7 sm:w-8 sm:h-8 rounded-2xl shadow shadow-logo-color cursor-pointer border dark:border-slate-700 flex justify-center items-center lg:hidden"
                    @click="show = !show">
                    <svg class="w-4 h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 15v4m6-6v6m6-4v4m6-6v6M3 11l6-5 6 5 5.5-5.5" />
                    </svg>
                </div>

                <div class="flex justify-end space-x-2 xs:space-x-3 sm:space-x-4">
                    <div class="flex bg-slate-100 dark:bg-slate-900 rounded-2xl overflow-hidden border dark:border-slate-700 h-7 sm:h-8">
                        <div @click="period = '3m';window.graph_chart.xAxes.values[0].setAll({min: window.dateDiffs['3m'], groupData: false});"
                            :class="{
                                'text-slate-800 dark:text-slate-200 bg-slate-200 dark:bg-slate-800': period ==
                                    '3m',
                                ' text-slate-800 dark:text-slate-200': period != '3m'
                            }"
                            class="p-2 xs:px-2.5 sm:px-3 text-xxs sm:text-xs cursor-pointer hover:bg-slate-300 dark:hover:bg-slate-700">
                            {{ '3' . __('m') }}
                        </div>
                        <div @click="period = '6m';window.graph_chart.xAxes.values[0].setAll({min: window.dateDiffs['6m'], groupData: false});"
                            :class="{
                                'text-slate-800 dark:text-slate-200 bg-slate-200 dark:bg-slate-800': period ==
                                    '6m',
                                ' text-slate-800 dark:text-slate-200': period != '6m'
                            }"
                            class="p-2 xs:px-2.5 sm:px-3 text-xxs sm:text-xs cursor-pointer hover:bg-slate-300 dark:hover:bg-slate-700">
                            {{ '6' . __('m') }}
                        </div>
                        <div @click="period = '1y';window.graph_chart.xAxes.values[0].setAll({min: window.dateDiffs['1y'], groupData: false});"
                            :class="{
                                'text-slate-800 dark:text-slate-200 bg-slate-200 dark:bg-slate-800': period ==
                                    '1y',
                                ' text-slate-800 dark:text-slate-200': period != '1y'
                            }"
                            class="p-2 xs:px-2.5 sm:px-3 text-xxs sm:text-xs cursor-pointer hover:bg-slate-300 dark:hover:bg-slate-700">
                            {{ '1' . __('y') }}
                        </div>
                        <div @click="period = '3y';window.graph_chart.xAxes.values[0].setAll({min: window.dateDiffs['3y'], groupData: true});"
                            :class="{
                                'text-slate-800 dark:text-slate-200 bg-slate-200 dark:bg-slate-800': period ==
                                    '3y',
                                ' text-slate-800 dark:text-slate-200': period != '3y'
                            }"
                            class="p-2 xs:px-2.5 sm:px-3 text-xxs sm:text-xs cursor-pointer hover:bg-slate-300 dark:hover:bg-slate-700">
                            {{ '3' . __('y') }}
                        </div>
                        <div @click="period = 'all';window.graph_chart.xAxes.values[0].setAll({min: window.dateDiffs['all'], groupData: true});"
                            :class="{
                                'text-slate-800 dark:text-slate-200 bg-slate-200 dark:bg-slate-800': period ==
                                    'all',
                                ' text-slate-800 dark:text-slate-200': period != 'all'
                            }"
                            class="p-2 xs:px-2.5 sm:px-3 text-xxs sm:text-xs cursor-pointer hover:bg-slate-300 dark:hover:bg-slate-700">
                            {{ __('All') }}
                        </div>
                    </div>

                    <x-inputs.select name="coin_id" :key="$coin->id" :items="\App\Models\Database\Coin::has('coinRates')
                        ->select(['id', 'name', 'slug', 'abbreviation'])
                        ->get()
                        ->map(
                            fn($coin) => [
                                'key' => $coin->id,
                                'value' => $coin->abbreviation,
                                'href' => route('metrics.coin.rate', ['coin' => $coin->slug]),
                            ],
                        )
                        ->keyBy('key')" :icon="['type' => 'value', 'path' => '/storage/coins/']" />
                </div>
            </div>

            <div class="text-center my-4 xs:my-5 sm::my-6 md:my-7 lg:my-9">
                <h3 class="text-lg sm:text-xl lg:text-2xl text-slate-800 dark:text-slate-200 font-bold mb-2 sm:mb-3 lg:mb-4">
                    {{ __('Current rate') }}</h3>
                <div class="text-xs sm:text-sm lg:text-lg text-slate-600 dark:text-slate-400 mb-3 sm:mb-4 lg:mb-6">
                    {{ number_format($rate, 8, '.', '') }} USDT</div>
            </div>

            <div id="graph" class="h-100 sm:h-140"></div>
        </x-block.big-card>

        @include('banner.components.banner', ['group' => 1, 'number' => 2])

        @include('instruments.currency-converter', [
            'coins' => $converterCoins,
            'firstFieldCoinIds' => [$coin->id],
            'secondFieldCoinIds' => $converterCoins->pluck('id'),
        ])

        <x-block.big-card name="History of changes" x-data="{ show: false }">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b border-indigo-600">
                        <th class="py-1.5 md:py-4 pr-4 text-left font-bold text-xs sm:text-sm text-slate-500">
                            {{ __('Date') }}
                        </th>
                        <th class="py-1.5 md:py-4 pr-4 text-left font-bold text-xs sm:text-sm text-slate-500">
                            {{ __('Rate') }}
                        </th>
                        <th class="py-1.5 md:py-4 font-bold text-xs sm:text-sm text-right text-slate-500">
                            {{ __('Change') }}
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-300 dark:divide-slate-700">
                    <template x-for="(item, i) in items.slice(0, 90)" :key="item.date">
                        <tr x-show="i < 5 || show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0">
                            <td class="py-1.5 xs:py-2 pr-4 text-xxs xxs:text-xs xs:text-sm sm:text-base text-slate-800 dark:text-slate-200 whitespace-nowrap"
                                x-text="new Date(item.date).toLocaleString(window.locale, {
                                    year: 'numeric',
                                    month: 'short',
                                    day: 'numeric',
                                })">
                            </td>

                            <td class="py-1.5 xs:py-2 pr-4 text-xxs xxs:text-xs xs:text-sm sm:text-base text-slate-800 dark:text-slate-200"
                                x-text="item.value.toLocaleString('fullwide', {useGrouping:false})"></td>

                            <td class="py-1.5 xs:py-2 text-xxs xxs:text-xs xs:text-sm sm:text-base text-right whitespace-nowrap"
                                :class="{
                                    'text-green-500': item.value > items[i + 1]?.value,
                                    'text-red-600 dark:text-red-400': item.value < items[i + 1]?.value,
                                    'text-slate-800 dark:text-slate-200': item.value == items[i + 1]?.value
                                }"
                                x-text="items[i + 1] ? (item.value > items[i + 1].value ? '+' + Math.round((item.value / items[i + 1].value - 1) * 10000) / 100 + '%' : Math.round((item.value / items[i + 1].value - 1) * 10000) / 100 + '%') : '—'">
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <template x-if="items.length > 5">
                <button @click="show = !show" class="mt-2 block w-fit ml-auto text-xs xs:text-sm text-indigo-500 hover:text-indigo-600 transition">
                    <span x-text="!show ? '{{ __('Show all') }}' : '{{ __('Hide') }}'"></span>
                </button>
            </template>
        </x-block.big-card>
    </div>

    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 2, 'number' => 1])
        @include('banner.components.banner', ['group' => 2, 'number' => 2])
    </div>

    <x-block.titled-section :title="__('Miners for') . ' ' . $coin->abbreviation">
        <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" :big="true" />
    </x-block.titled-section>

    @include('banner.components.banner', ['group' => 1, 'number' => 3])

    @include('metrics.coin.rate.components.faq')
</x-metrics-layout>
