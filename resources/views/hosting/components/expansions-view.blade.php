<x-block.card class="space-y-2 sm:space-y-4" title="Expansion prospects" subtitle="Planned capacity upgrades">
    <x-slot:icon color="indigo">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
    </x-slot:icon>

    @php
        $expansions = collect($hosting->hostingExpansions()->where('planned_at', '>', now())->get() ?? [])->sortBy('planned_at');
        $months = __('time.month_names');
    @endphp

    @if ($expansions->isEmpty())
        <div class="text-center py-4 text-xs text-slate-500 italic">
            {{ __('No expansion plans specified') }}
        </div>
    @else
        <div class="space-y-2">
            @foreach ($expansions as $expansion)
                @php
                    $date = \Carbon\Carbon::parse($expansion['planned_at']);
                    $monthKey = strtolower($date->format('F'));
                    $monthName = $months[$monthKey] ?? $date->format('M');
                    $year = $date->format('Y');
                @endphp

                <x-block.card :title="$monthName" titleTag="h4" :subtitle="$year . ' ' . __('y.')">

                    <x-slot:head>
                        <span class="text-xs xs:text-sm font-bold text-indigo-600 dark:text-indigo-400">
                            +{{ number_format($expansion['capacity'], 0, '.', ' ') }} <span class="text-xxs font-normal text-slate-500">кВт</span>
                        </span>
                    </x-slot:head>
                </x-block.card>
            @endforeach
        </div>
    @endif
</x-block.card>
