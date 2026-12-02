<div class="border border-slate-300 dark:border-slate-700 rounded-xl shadow-lg shadow-logo-color p-2 sm:p-4 lg:p-6 mb-2 sm:mb-4">
    <div class="flex justify-between mb-2 sm:mb-4">
        <div class="flex items-center">
            <img src="{{ Storage::url('coins/64/' . $coin->abbreviation . '.webp') }}" alt="{{ $coin->name }} icon"
                class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover shadow-sm mr-2 xs:mr-3" />
            <div>
                <h2 class="sm:text-lg font-bold text-slate-800 dark:text-slate-200">
                    {{ $coin->abbreviation }}
                </h2>
                <div class="text-xs sm:text-sm text-slate-500">{{ $algorithm }}</div>
            </div>
        </div>

        @if ($hashrate)
            <div class="text-right">
                <h2 class="text-xxs sm:text-xs text-slate-500 uppercase tracking-widest mb-1">
                    {{ __('Current hashrate') }}
                </h2>
                <div class="text-base xs:text-lg sm:text-xl lg:text-2xl font-black text-slate-800 dark:text-slate-200">
                    {{ number_format($hashrate) }} <span class="text-xs font-medium text-slate-500">{{ $measurement }}/s</span>
                </div>
            </div>
        @endif
    </div>

    <div class="flex items-baseline gap-2">
        <span class="text-lg sm:text-xl lg:text-2xl xl:text-3xl text-slate-800 dark:text-slate-200">
            <span class="font-black">{{ adjust_rate($coin->rate) }}</span> <span class="text-xs sm:text-sm text-slate-500">USDT</span>
        </span>
        @if (isset($rate_change))
            <span class="text-xs lg:text-base font-bold {{ $rate_change >= 0 ? 'text-green-500' : 'text-red-600 dark:text-red-400' }}">
                {{ $rate_change >= 0 ? '+' : '' }}{{ $rate_change }}%
            </span>
        @endif
    </div>
</div>
