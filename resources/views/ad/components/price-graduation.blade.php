<div class="flex items-center">
    <div><span itemprop="price">{{ $ad->price }}</span> {{ $ad->coin->abbreviation }}</div>

    <span @mouseover="open = true" @mouseover.away = "open = false" @click="open = !open" @click.away="open = false"
        class="ml-3 text-center text-xs font-semibold px-2 py-1 rounded-full border {{ !isset($priceData['upper_bound']) || $ad->price * $ad->coin->rate > $priceData['upper_bound'] || $ad->price * $ad->coin->rate < $priceData['lower_bound'] ? 'bg-rose-500/10 border-rose-500/30 text-rose-600 dark:text-rose-400' : 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400' }}">
        <span>{{ isset($priceData['upper_bound']) ? ($ad->price * $ad->coin->rate > $priceData['upper_bound'] ? __('Above market') : ($ad->price * $ad->coin->rate < $priceData['lower_bound'] ? __('Suspiciously cheap') : __('In the market'))) : __('Not enough data') }}</span>
    </span>
</div>

<div x-data="{
    price: {{ $ad->price * $ad->coin->rate }},
    min: {{ $priceData['min'] }},
    max: {{ $priceData['max'] }},
    lower_bound: {{ $priceData['lower_bound'] ?? $priceData['min'] }},
    upper_bound: {{ $priceData['upper_bound'] ?? $priceData['max'] }},
    avg: {{ $priceData['average'] }},
    getPercent(val) {
        let p = this.max - this.min == 0 ? 50 : ((val - this.min) / (this.max - this.min)) * 100;
        return Math.max(0, Math.min(100, p));
    }
}" class="w-full">
    <div class="relative h-2 mt-8">
        <div class="absolute inset-0 bg-logo-gradient rounded-full"></div>
        <div class="absolute inset-0 bg-logo-gradient rounded-full opacity-25">
        </div>

        <div class="absolute bottom-0 text-slate-600 dark:text-slate-400" :style="`left: ${getPercent(avg)}%; transform: translateX(-50%);`">
            <div class="group relative flex flex-col items-center cursor-pointer">
                <span class="text-xxs mb-2 w-max font-bold text-slate-600 dark:text-slate-400 uppercase">{{ __('Average price') }}</span>
                <div class="w-0.5 h-2 bg-slate-300"></div>
                <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 hidden group-hover:block z-10">
                    <div class="bg-slate-800 text-white text-xs rounded-2xl py-1 px-2 whitespace-nowrap">
                        <span x-text="avg.toLocaleString()"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute top-0 flex flex-col items-center text-slate-600 dark:text-slate-400" :style="`left: ${getPercent(lower_bound)}%; transform: translateX(-50%);`">
            <div class="group relative cursor-pointer">
                <div class="w-0.5 h-2 bg-red-500"></div>
                <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 hidden group-hover:block z-10">
                    <div class="bg-slate-800 text-white text-xs rounded-2xl py-1 px-2 whitespace-nowrap">
                        <span x-text="lower_bound.toLocaleString()"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute top-0 flex flex-col items-center text-slate-600 dark:text-slate-400" :style="`left: ${getPercent(upper_bound)}%; transform: translateX(-50%);`">
            <div class="group relative cursor-pointer">
                <div class="w-0.5 h-2 bg-red-500"></div>
                <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 hidden group-hover:block z-10">
                    <div class="bg-slate-800 text-white text-xs rounded-2xl py-1 px-2 whitespace-nowrap">
                        <span x-text="upper_bound.toLocaleString()"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute top-1/2 -translate-y-1/2 shadow-lg" :style="`left: ${getPercent(price)}%; transform: translateX(-50%);`">
            <div class="group relative cursor-pointer">
                <div class="w-3 h-3 rounded-full border-2 border-white shadow-lg"
                    :class="price > upper_bound || price < lower_bound ? 'bg-red-500' : 'bg-transparent'">
                </div>
                <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 hidden group-hover:block z-10">
                    <div class="bg-slate-800 text-white text-xs rounded-2xl py-1 px-2 whitespace-nowrap">
                        <span x-text="price.toLocaleString()"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-between mt-2 sm:mt-3 lg:mt-4 text-xs text-slate-600 dark:text-slate-400 uppercase">
        <span>{{ __('Min') }}: {{ number_format($priceData['min'], 0, '.', ' ') }}</span>
        <span>{{ __('Max') }}: {{ number_format($priceData['max'], 0, '.', ' ') }}</span>
    </div>
</div>
