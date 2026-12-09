<div class="flex items-center justify-between mb-4 sm:mb-6">
    <h2 class="text-xs xs:text-sm text-slate-800 dark:text-slate-200">
        {{ __('Profit calculation') }}</h2>
    <div class="flex cursor-pointer">
        <button
            :class="{
                'bg-primary-gradient text-white': currency ==
                    'RUB',
                'bg-slate-100 hover:bg-slate-200 text-slate-800 dark:bg-slate-950 dark:hover:bg-slate-900 dark:text-slate-200': currency ==
                    'USDT'
            }"
            class="p-1 xs:p-1.5 rounded-l-lg border border-r-0 border-slate-300 dark:border-slate-700 text-xxs font-semibold"
            @click="currency = 'RUB';localStorage.setItem('calc_currency', 'RUB')">RUB</button>
        <button
            :class="{
                'bg-primary-gradient text-white': currency ==
                    'USDT',
                'bg-slate-100 hover:bg-slate-200 text-slate-800 dark:bg-slate-950 dark:hover:bg-slate-900 dark:text-slate-200': currency ==
                    'RUB'
            }"
            class="p-1 xs:p-1.5 rounded-r-lg border border-l-0 border-slate-300 dark:border-slate-700 text-xxs font-semibold"
            @click="currency = 'USDT';localStorage.setItem('calc_currency', 'USDT')">USDT</button>
    </div>
</div>
