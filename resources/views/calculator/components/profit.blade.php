<div style="min-height: 228px" class="space-y-2 sm:space-y-4">
    <div class="flex p-1 bg-white/80 dark:bg-slate-900/80 rounded-2xl w-full max-w-xs mx-auto">
        <button @click="view = 'day'" :class="view === 'day' ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
            class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-2xl transition">{{ __('Day') }}</button>
        <button @click="view = 'month'" :class="view === 'month' ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
            class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-2xl transition">{{ __('Month') }}</button>
        <button @click="view = 'year'" :class="view === 'year' ? 'bg-white dark:bg-slate-800 shadow shadow-logo-color' : 'opacity-80'"
            class="flex-1 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-bold rounded-2xl transition">{{ __('Year') }}</button>
    </div>

    <template x-if="version">
        <div>
            <div class="text-center">
                <x-font.card-name>{{ __('Net Profit') }}</x-font.card-name>
                <div class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-800 dark:text-slate-200 mt-1"
                    x-text="dailyProfit + (currency == 'RUB' ? ' ₽' : ' USDT')">
                </div>
            </div>

            <div class="space-y-2">
                @if ($firmwares->count() && in_array('additional-params', $blocks))
                    <template x-if="availableFirmwares.length && (firmware != null || availableFirmwares[0].up > 0)">
                        <div class="w-fit mx-auto mt-2 px-2 py-1 rounded-2xl bg-indigo-500/10 text-indigo-500 border border-indigo-500/30 text-xs text-center">
                            <span
                                x-text="firmware == null ? `+${availableFirmwares[0]?.up}% {{ __('with firmware (enable in advanced settings)') }}` : '{{ __('The :hashrate firmware from :company was selected') }}'.replace(':hashrate', firmware.h + firmware.m + '/s').replace(':company', firmware.c)"></span>
                            <template x-if="firmware != null">
                                <a :href="'{{ url('/') }}/ads/firmwares/' + firmware.i" target="_blank" class="inline underline hover:text-indigo-600"
                                    x-text="'({{ __('Details') }})'">
                                </a>
                            </template>
                        </div>
                    </template>
                @endif

                <template x-if="dailyProfit < 0">
                    <div
                        class="w-fit mx-auto mt-2 px-2 py-1 rounded-2xl bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/30 text-xs text-center">
                        <span x-text="'{{ __('It will work in plus with the tariff') }} ' + maxProfitableTariff + ' ₽/{{ __('kW·h') }}'"></span>
                    </div>
                </template>
            </div>

            <div class="mt-6">
                <div class="flex justify-between text-xs font-extrabold uppercase tracking-wider">
                    <span class="text-emerald-500">
                        {{ __('Income') }}
                        <template x-if="firmware && firmware.f > 0">
                            <span class="text-red-600 dark:text-red-400" x-text="'(-' + firmware.f + '%)'"></span>
                        </template>
                    </span>
                    <span class="text-red-600 dark:text-red-400">{{ __('Expense') }} (<span x-text="Math.round(hashrate * efficiency)"></span>
                        {{ __('W') }})</span>
                    <template x-if="taxEnabled">
                        <span class="text-rose-600 dark:text-rose-400">{{ __('Tax') }}</span>
                    </template>
                </div>
                <div class="mt-2 h-1 sm:h-2 w-full bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden flex">
                    <div class="h-full bg-emerald-500 transition duration-500" :style="`width: ${incPercent}%`"></div>
                    <div class="h-full bg-red-500 transition duration-500" :style="`width: ${expPercent}%`"></div>
                    <template x-if="taxEnabled">
                        <div class="h-full bg-rose-500 transition duration-500" :style="`width: ${taxPercent}%`"></div>
                    </template>
                </div>
                <div class="mt-3 flex justify-between text-sm sm:text-base lg:text-lg font-black text-slate-800 dark:text-slate-200">
                    <span x-text="dailyIncome"></span>
                    <span x-text="dailyConsumption"></span>
                    <template x-if="taxEnabled">
                        <span x-text="dailyTax"></span>
                    </template>
                </div>
            </div>

            <template x-if="taxEnabled">
                <div
                    class="mt-6 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-2xl p-2 sm:p-4 shadow-md shadow-logo-color">
                    <x-font.card-name>{{ __('Tax calculation') }} {{ __('per day') }}</x-font.card-name>
                    <div class="font-mono text-slate-800 dark:text-slate-200 text-xs sm:text-sm tracking-tight" x-html="taxHelp">
                    </div>
                    <div class="mt-2 text-xxs text-slate-500">*{{ __('Tax calculation can be disabled in additional settings') }}</div>
                </div>
            </template>
        </div>
    </template>
</div>
