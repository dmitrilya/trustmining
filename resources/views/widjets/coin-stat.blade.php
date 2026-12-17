<div class="max-w-xs lg:max-w-xl mx-auto mt-4 md:mt-8">
    <h1 class="text-center text-2xl sm:text-3xl lg:text-5xl text-slate-800 dark:text-slate-200 font-extrabold">
        {{ __('Coin information') }}
    </h1>
</div>

<div class="max-w-sm lg:max-w-2xl mx-auto">
    <h2 class="text-center text-xs sm:text-lg lg:text-xl text-slate-500">
        {{ __('Customize the coin stat widget and embed it on your website in just one minute') }}
    </h2>
</div>

@php
    $coins = App\Models\Database\Coin::query()
        ->whereHas('coinRates')
        ->select(['id', 'name', 'abbreviation'])
        ->withExists([
            'networkDifficulties' => fn($q) => $q->where('created_at', '>=', now()->subDays(31)),
            'networkHashrates',
        ])
        ->get();
@endphp

<div x-data="{
    screen: 430,
    theme: 'dark',
    coins: Object.freeze({{ $coins->keyBy('id') }}),
    selectedCoin: '{{ $coins->first()->name }}',
    blocks: ['hashrate', 'difficulty', 'difficulty-prediction'],
    toggleBlock(item) {
        if (this.blocks.includes(item)) {
            this.blocks = this.blocks.filter(b => b !== item);
        } else {
            this.blocks.push(item);
        }
    },
    get scale() {
        const scale = $el.clientWidth / this.screen
        return scale > 1 ? 1 : scale;
    }
}">
    <div class="grid grid-cols-1 lg:grid-cols-2 justify-center gap-2 lg:gap-4 max-w-4xl mx-auto">
        <div class="w-full lg:w-md max-w-md mx-auto">
            <div class="flex p-1 bg-slate-50 dark:bg-slate-900 rounded-2xl w-full">
                <button @click="screen = 430" :class="screen === 430 ? 'bg-white dark:bg-slate-800 shadow-lg' : 'opacity-50'"
                    class="flex-1 py-1.5 text-xs text-slate-600 dark:text-slate-400 font-bold rounded-2xl transition">{{ __('Mobile') }}</button>
                <button @click="screen = 768" :class="screen === 768 ? 'bg-white dark:bg-slate-800 shadow-lg' : 'opacity-50'"
                    class="flex-1 py-1.5 text-xs text-slate-600 dark:text-slate-400 font-bold rounded-2xl transition">{{ __('Tablet') }}</button>
                <button @click="screen = 1280" :class="screen === 1280 ? 'bg-white dark:bg-slate-800 shadow-lg' : 'opacity-50'"
                    class="flex-1 py-1.5 text-xs text-slate-600 dark:text-slate-400 font-bold rounded-2xl transition">{{ __('Desktop') }}</button>
            </div>
            <div class="my-2 flex p-1 bg-slate-50 dark:bg-slate-900 rounded-2xl w-full">
                <button @click="theme = 'light'" :class="theme === 'light' ? 'bg-white dark:bg-slate-800 shadow-lg' : 'opacity-50'"
                    class="flex-1 py-1.5 text-xs text-slate-600 dark:text-slate-400 font-bold rounded-2xl transition">{{ __('Light') }}</button>
                <button @click="theme = 'dark'" :class="theme === 'dark' ? 'bg-white dark:bg-slate-800 shadow-lg' : 'opacity-50'"
                    class="flex-1 py-1.5 text-xs text-slate-600 dark:text-slate-400 font-bold rounded-2xl transition">{{ __('Dark') }}</button>
            </div>

            <x-inputs.select name="coin_id" :key="$coins->first()->id" :items="$coins
                ->map(
                    fn($coin) => [
                        'key' => $coin->id,
                        'value' => $coin->abbreviation,
                    ],
                )
                ->keyBy('key')" :icon="['type' => 'value', 'path' => '/storage/coins/']"
                handleChange="(coinId => selectedCoin = coins[coinId]?.name)" />

            <div class="mt-2 grid grid-cols-2 gap-2 w-full">
                <template
                    x-for="(item, key) in {'hashrate': '{{ __('Network hashrate') }}', 'difficulty': '{{ __('Network difficulty') }}', 'difficulty-prediction': '{{ __('Difficulty prediction') }}' }">
                    <button @click="toggleBlock(key)"
                        class="flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-2xl border transition duration-300"
                        :class="blocks.includes(key) ?
                            'text-indigo-500 bg-indigo-500/10 border-indigo-500/30' :
                            'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-400 opacity-50'">

                        <span x-text="item"></span>

                        <svg x-show="blocks.includes(key)" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </template>
            </div>
        </div>
        <div class="w-full lg:w-md max-w-md mx-auto">
            <div class="h-full flex items-start group border p-2 sm:p-4 border-slate-300 dark:border-slate-700 rounded-2xl">
                <div class="break-all text-slate-800 dark:text-slate-200" x-text='`<script src="{{ url('/') }}/build/assets/coin-stat-widjet.js" data-coin="${selectedCoin.toLowerCase()}" data-theme="${theme}" data-blocks="${blocks.join("
                    ,")}"></script>`'></div>

                <svg @click="navigator.clipboard.writeText($el.previousElementSibling.innerText)
                            .then(() => pushToastAlert('{{ __('Code successfully copied') }}', 'success'))"
                    class="cursor-pointer min-w-5 w-5 h-5 ml-3 sm:ml-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M18 3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1V9a4 4 0 0 0-4-4h-3a1.99 1.99 0 0 0-1 .267V5a2 2 0 0 1 2-2h7Z"
                        clip-rule="evenodd" />
                    <path fill-rule="evenodd"
                        d="M8 7.054V11H4.2a2 2 0 0 1 .281-.432l2.46-2.87A2 2 0 0 1 8 7.054ZM10 7v4a2 2 0 0 1-2 2H4v6a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3Z"
                        clip-rule="evenodd" />
                </svg>
            </div>
        </div>
    </div>

    <div itemscope itemtype="https://schema.org/ViewAction" class="mt-4 sm:mt-6 lg:mt-8 flex">
        <iframe id="coin-stat-widjet_preview" class="mx-auto max-w-full rounded-2xl overflow-hidden"
            :src="`{{ url('/') }}/api/coin-stat-widjet/${selectedCoin}?blocks=${blocks.join(',')}&theme=${theme}`" frameborder="0"
            :style="`min-width: ${screen}px; width: ${screen}px; overflow: hidden; border: none; display: block; transform: scale(${scale});transform-origin: top left`"></iframe>

        <script>
            window.addEventListener('message', function(event) {
                if (event.data && event.data.type === 'resize-coin-stat') {
                    document.querySelector('#coin-stat-widjet_preview').style.height = event.data.height + 'px';
                }
            }, false);
        </script>
    </div>
</div>
