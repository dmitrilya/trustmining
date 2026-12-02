<div class="bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 shadow shadow-logo-color rounded-xl p-2 sm:p-4 lg:p-6">
    <div class="md:grid grid-cols-5 gap-4 lg:gap-6" x-data="{ rate: 1, profits: {{ $algorithm->max_profit }}, profitNumber: 0, period: 30 }">
        <div class="col-span-2">
            <div class="w-full">
                <x-inputs.input-label for="hashrate" :value="__('Hashrate')" />
                <div
                    class="group flex items-baseline gap-2 py-1.5 px-3 mt-1 w-full rounded-lg shadow shadow-logo-color bg-white dark:bg-slate-950 ring-1 ring-inset ring-slate-300 dark:ring-slate-700">
                    <input id="hashrate" type="text" @input="rate = filterDouble($el, 1, 1000000, 3);$el.value = rate" :value="rate"
                        class="w-full text-slate-800 dark:text-slate-200 border-0 ring-0 group-focus:ring-indigo-500 dark:group-focus:ring-emerald-500/50 focus:outline-none">
                    <span class="text-slate-500 text-xs">{{ $algorithm->measurement }}/s</span>
                </div>
            </div>

            <h2 class="text-xs xs:text-sm text-slate-800 dark:text-slate-200 mt-4 sm:mt-6">
                {{ __('Select the coins to be mined') }}</h2>

            <div class="space-y-2 sm:space-y-4 mt-4 sm:mt-6">
                <template x-for="(profit, i) in profits" :key="'profit_' + i">
                    <div class="flex flex-wrap gap-y-2 items-center space-x-2 cursor-pointer" @click="profitNumber = i">
                        <x-inputs.radio name="profitNumber" ::value="i" ::checked="profitNumber == i" ::aria-label="`{{ __('Change calculation to') }} ${profit.c[0].n}`" />

                        <template x-for="coin in profit.c" :key="coin.a">
                            <div>
                                <div class="flex items-center">
                                    <img :src="`/storage/coins/${coin.a}.webp`" :alt="'{{ __('Calculator') }} ' + coin.n" class="w-5 xs:w-6 mr-1 xs:mr-2">
                                    <div>
                                        <div class="text-xs xs:text-sm text-slate-600 dark:text-slate-400" x-text="coin.a">
                                        </div>
                                        <div class="text-xxs xs:text-xs text-slate-500" x-text="coin.n">
                                        </div>
                                    </div>
                                </div>
                                <div class="text-xxs xxs:text-xs text-slate-800 dark:text-slate-200 font-bold mt-0.5 xs:mt-1"
                                    x-text="(rate * coin.p * period).toFixed(8)">
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-2 sm:gap-4 mt-4 md:mt-0 md:border-l border-slate-300 dark:border-slate-700 md:pl-4 lg:pl-6 col-span-3">
            <div>
                <div class="flex p-1 bg-white/80 dark:bg-slate-900/80 rounded-xl w-full max-w-xs mx-auto">
                    <button @click="period = 1" :class="period === 1 ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
                        class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-lg transition">{{ __('Day') }}</button>
                    <button @click="period = 30" :class="period === 30 ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
                        class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-lg transition">{{ __('Month') }}</button>
                    <button @click="period = 365" :class="period === 365 ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
                        class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-lg transition">{{ __('Year') }}</button>
                </div>

                <div class="text-center mt-2 sm:mt-4 border-2 border-dashed border-slate-300 dark:border-slate-700 p-4 sm:py-6 lg:py-8 rounded-xl">
                    <span class="text-slate-500 text-sm tracking-wide">{{ __('Income') }}</span>
                    <div class="text-3xl sm:text-4xl font-black text-slate-800 dark:text-slate-200 mt-1"
                        x-text="Math.round(profits[profitNumber].p * rate * period / {{ $rub }} * 100) / 100 + ' ₽'">
                    </div>
                    <div class="sm:text-lg lg:text-xl text-slate-600 dark:text-slate-400"
                        x-text="(profits[profitNumber].p * rate * period).toFixed(8) + ' USDT'">
                    </div>
                </div>
            </div>

            <div>
                <div class="text-xxs sm:text-xs text-slate-500">
                    *{{ __('The calculation is based on the current network difficulty and cryptocurrency prices. The calculator only shows pool income and does not include electricity costs, pool/miner fees, or other operating expenses.') }}
                </div>

                <x-buttons.secondary-button class="ml-auto mt-2 sm:mt-3">{{ __('Mining calculator') }}</x-buttons.secondary-button>
            </div>
        </div>
    </div>
</div>
