<x-block.card class="space-y-2 sm:space-y-4" title="Power Status">
    <x-slot:icon color="amber">
        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
    </x-slot:icon>

    @if ($hosting->hostingCapacity)
        <x-slot:head>
            <span class="text-xxs bg-indigo-500/10 border border-indigo-600 text-indigo-500 px-2 py-1 rounded-2xl whitespace-nowrap"
                title="{{ __('Last updated time') }}">
                {{ $hosting->hostingCapacity?->created_at?->diffForHumans() }}
            </span>
        </x-slot:head>
    @endif

    @if ($hosting->hostingCapacity)
        @php
            $total = $hosting->hostingCapacity->total ?? 0;
            $occupied = $hosting->hostingCapacity->occupied ?? 0;
            $free = max(0, $total - $occupied);

            $percentage = $total > 0 ? min(100, round(($occupied / $total) * 100)) : 0;
        @endphp

        <div class="grid grid-cols-3 gap-2 text-center">
            <x-block.card name="Total" :smallName="true">
                <div class="xs:text-lg sm:text-xl lg:text-2xl font-mono leading-none text-slate-800 dark:text-slate-200">
                    {{ number_format($total / 1000, 1, '.', ' ') }} <span class="text-xs font-semibold text-slate-500">{{ __('MW') }}</span>
                </div>
            </x-block.card>

            <x-block.card name="Occupied" :smallName="true">
                <div class="xs:text-lg sm:text-xl lg:text-2xl font-mono leading-none text-rose-600 dark:text-rose-400">
                    {{ number_format($occupied / 1000, 1, '.', ' ') }} <span class="text-xs font-semibold text-slate-500">{{ __('MW') }}</span>
                </div>
            </x-block.card>

            <x-block.card name="Free" :smallName="true">
                <div class="xs:text-lg sm:text-xl lg:text-2xl font-mono leading-none text-emerald-600 dark:text-emerald-400">
                    {{ number_format($free / 1000, 1, '.', ' ') }} <span class="text-xs font-semibold text-slate-500">{{ __('MW') }}</span>
                </div>
            </x-block.card>
        </div>

        <div>
            <div class="flex justify-between items-end text-xs">
                <span class="text-slate-500 font-medium">{{ __('Capacity load') }}</span>
                <span
                    class="font-bold {{ $percentage >= 80 ? 'text-rose-600 dark:text-rose-400' : ($percentage >= 60 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400') }} text-sm">
                    {{ $percentage }}%
                </span>
            </div>

            <div class="mt-1 relative w-full h-1.5 bg-linear-to-r from-indigo-500 to-indigo-700 rounded-full overflow-hidden">
                <div class="absolute top-0 bottom-0 right-0 bg-white/80 dark:bg-slate-900/80 transition-all duration-500"
                    style="width: {{ 100 - $percentage }}%">
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-4 text-xs text-slate-500 italic">
            {{ __('Information on available power is not provided') }}
        </div>
    @endif
</x-block.card>
