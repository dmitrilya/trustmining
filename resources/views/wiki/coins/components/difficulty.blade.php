<div x-data="{
    period: '1y',
    items: [],
    diff30d: null,
    diff90d: null,
    diff180d: null,
    diff1y: null,

    calculateDiff(current, past) {
        if (!past || !current) return null;
        let change = ((current - past) / past) * 100;
        return change.toFixed(2);
    }
}" x-init="$watch('items', value => {
    if (value && value.length > 0) {
        let current = value[0].value;
        let d30 = value.find(i => new Date(i.date) <= new Date(Date.now() - 30 * 24 * 60 * 60 * 1000));
        let d90 = value.find(i => new Date(i.date) <= new Date(Date.now() - 90 * 24 * 60 * 60 * 1000));
        let d180 = value.find(i => new Date(i.date) <= new Date(Date.now() - 180 * 24 * 60 * 60 * 1000));
        let d365 = value.at(-1);

        diff30d = d30 ? calculateDiff(current, d30.value) : null;
        diff90d = d90 ? calculateDiff(current, d90.value) : null;
        diff180d = d180 ? calculateDiff(current, d180.value) : null;
        diff1y = d365 ? calculateDiff(current, d365.value) : null;
    }
});
axios.get('{{ route('metrics.network.get_difficulty', ['coin' => strtolower($coin->name)]) }}').then(r => {
    window.buildGraph(r.data.difficulties, period, 'graph', 'value');
    difficulties = [];
    const targetDate = new Date(Date.now() - 372 * 24 * 60 * 60 * 1000);
    for (const difficulty of r.data.difficulties.reverse()) {
        if (new Date(difficulty.date) > targetDate) difficulties.push(difficulty);
        else break;
    }
    items = difficulties.slice(0, difficulties.length - 1).filter((difficulty, i) => difficulty.value != difficulties[i + 1].value);
})">
    <div class="grid grid-cols-1 md:grid-cols-5 lg:grid-cols-1 xxl:grid-cols-5 gap-2 sm:gap-4 items-stretch mb-2 sm:mb-4">
        <div
            class="md:col-span-2 lg:col-span-1 xxl:col-span-2 flex flex-col justify-between bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-xl shadow shadow-logo-color p-2 sm:p-4 lg:p-6">
            <div>
                <h2 class="text-xxs sm:text-xs text-slate-500 uppercase tracking-widest mb-1">
                    {{ __('Current difficulty') }}
                </h2>
                <span class="text-xl xs:text-2xl lg:text-3xl xxl:text-2xl font-black text-slate-800 dark:text-slate-200 break-all">
                    {{ number_format($difficultyData['lastDifficulty']->difficulty) }}
                </span>
                <div class="mt-2 flex items-center text-xxs lg:text-xs text-slate-500">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-indigo-500 mr-1.5 animate-pulse"></span>
                    {{ __('Current value for today') }}
                </div>
            </div>
            <a href="{{ route('metrics.network.difficulty', strtolower($coin->name)) }}"
                class="mt-2 sm:mt-3 block w-fit ml-auto text-xs xs:text-sm text-indigo-500 hover:text-indigo-600">
                {{ __('Graph and history of changes') }}
            </a>
        </div>

        @if ($difficultyData['prediction'] !== null)
            <div
                class="md:col-span-3 lg:col-span-1 xxl:col-span-3 flex flex-col justify-between gap-2 sm:gap-4 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 shadow shadow-logo-color rounded-xl p-2 sm:p-4 lg:p-6">
                <div class="flex justify-between gap-2 pb-2">
                    <div style="max-width: 60%">
                        <h2 class="text-xxs sm:text-xs text-slate-500 uppercase tracking-widest mb-1">
                            {{ __('Difficulty prediction') }}
                        </h2>
                        <span
                            class="text-2xl xs:text-4xl lg:text-5xl font-black {{ $difficultyData['prediction'] > 0 ? 'text-green-500' : 'text-red-600 dark:text-red-400' }}">
                            {{ $difficultyData['prediction'] > 0 ? '+' : '' }}{{ $difficultyData['prediction'] }}%
                        </span>
                    </div>

                    <div class="text-right flex-1 flex flex-col justify-between">
                        <div>
                            <h2 class="text-xxs sm:text-xs text-slate-500 uppercase tracking-widest mb-1">
                                {{ __('Blocks before recalculation') }}
                            </h2>
                            <div class="flex items-baseline justify-end gap-1">
                                <span class="xs:text-lg sm:text-xl font-bold text-slate-800 dark:text-slate-200">
                                    {{ $difficultyData['lastDifficulty']->need_blocks }}
                                </span>
                                <span class="text-xs text-slate-500">/ 2016</span>
                            </div>
                        </div>
                        <div>
                            <h3 class="sr-only">{{ __('Time left until the calculation') }}</h3>
                            <span
                                class="text-xxs xxs:text-sm text-amber-600 dark:text-amber-400 font-medium block leading-tight">{{ $difficultyData['needBlocksTime'] }}</span>
                        </div>
                    </div>
                </div>

                @php
                    $blocksPassed = max(0, 2016 - $difficultyData['lastDifficulty']->need_blocks);
                    $progressPercent = ($blocksPassed / 2016) * 100;
                @endphp
                <div class="w-full">
                    <div class="w-full bg-slate-200 dark:bg-slate-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-linear-to-r from-indigo-500 to-indigo-700 h-1.5 rounded-full transition duration-500"
                            style="width: {{ $progressPercent }}%">
                        </div>
                    </div>
                    <div class="flex justify-between items-center mt-1.5 text-xxs lg:text-xs text-slate-500">
                        <span>{{ __('Progress of the era') }}</span>
                        <span>{{ round($progressPercent) }}%</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
