<x-block.card class="p-2 sm:p-4 lg:p-6">
    <div x-data="{ rate: 1, period: 30 }">
        <div class="sm:flex justify-center items-end gap-4">
            <div class="w-full">
                <x-inputs.input-label for="hashrate" :value="__('Hashrate')" />
                <div
                    class="group flex items-baseline gap-2 py-1.5 px-3 mt-1 w-full rounded-lg shadow shadow-logo-color bg-white dark:bg-slate-950 ring-1 ring-inset ring-slate-300 dark:ring-slate-700">
                    <input id="hashrate" type="text" @input="rate = filterDouble($el, 1, 1000000, 3);$el.value = rate" :value="rate"
                        class="w-full text-slate-800 dark:text-slate-200 border-0 ring-0 group-focus:ring-indigo-500 dark:group-focus:ring-emerald-500/50 focus:outline-none">
                    <span class="text-slate-500 text-xs">{{ $coin->algorithm->measurement }}/s</span>
                </div>
            </div>

            <div class="flex p-1 bg-white/80 dark:bg-slate-900/80 rounded-xl w-full max-w-xs mx-auto">
                <button @click="period = 1" :class="period === 1 ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
                    class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-lg transition">{{ __('Day') }}</button>
                <button @click="period = 30" :class="period === 30 ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
                    class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-lg transition">{{ __('Month') }}</button>
                <button @click="period = 365" :class="period === 365 ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
                    class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-lg transition">{{ __('Year') }}</button>
            </div>
        </div>

        <div class="text-center mt-2 sm:mt-4 border-2 border-dashed border-slate-300 dark:border-slate-700 p-4 sm:py-6 lg:py-8 rounded-xl">
            <span class="text-slate-500 text-sm tracking-wide">{{ __('Income') }}</span>
            <div class="text-3xl sm:text-4xl font-black text-slate-800 dark:text-slate-200 mt-1"
                x-text="Math.round({{ $profit['p'] }} * rate * period / {{ $rub }} * 100) / 100 + ' ₽'">
            </div>
            <div class="sm:text-lg lg:text-xl text-slate-600 dark:text-slate-400" x-text="({{ $profit['p'] }} * rate * period).toFixed(8) + ' USDT'">
            </div>

            <div class="flex flex-wrap gap-y-2 items-center text-left space-x-2 mt-4">
                @foreach ($profit['c'] as $profitCoin)
                    <div>
                        <div class="flex items-center">
                            <img src="/storage/coins/{{ $profitCoin['a'] }}.webp" alt="{{ __('Calculator') }} {{ $profitCoin['n'] }}"
                                class="w-5 xs:w-6 mr-1 xs:mr-2">
                            <div>
                                <div class="text-xs xs:text-sm text-slate-600 dark:text-slate-400">{{ $profitCoin['a'] }}</div>
                                <div class="text-xxs xs:text-xs text-slate-500">{{ $profitCoin['n'] }}</div>
                            </div>
                        </div>
                        <div class="text-xxs xxs:text-xs text-slate-800 dark:text-slate-200 font-bold mt-0.5 xs:mt-1"
                            x-text="(rate * {{ $profitCoin['p'] }} * period).toFixed(8)">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="text-xxs sm:text-xs text-slate-500 mt-2 sm:mt-4">
            *{{ __('The calculation is based on the current network difficulty and cryptocurrency prices. The calculator only shows pool income and does not include electricity costs, pool/miner fees, or other operating expenses.') }}
        </div>

        <x-buttons.secondary-button class="ml-auto mt-2 sm:mt-3">{{ __('Mining calculator') }}</x-buttons.secondary-button>
    </div>
</x-block.card>
