<x-block.big-card :title="__('Mining difficulty') . ' ' . $coin->abbreviation" titleTag="h2"
    caption="Find out how the profit of popular ASIC miners will change after recalculating the difficulty at a rate of 5 rubles/kW.">
    <table class="w-full border-collapse">
        <thead>
            <tr class="border-b border-indigo-600">
                <th class="py-1.5 md:py-4 text-left font-bold text-xs sm:text-sm text-slate-500">
                    {{ __('Model') }}
                </th>
                <th class="py-1.5 md:py-4 pl-2 sm:pl-4 text-right font-bold text-xs sm:text-sm text-slate-500">
                    {{ __('Current income') }}
                </th>
                <th class="py-1.5 md:py-4 pl-2 sm:pl-4 text-right font-bold text-xs sm:text-sm text-slate-500">
                    {{ __('Income after recalculation') }}
                </th>
                <th class="py-1.5 md:py-4 pl-2 sm:pl-4 text-right font-bold text-xs sm:text-sm text-slate-500 hidden xs:table-cell items-end">
                    {{ __('Percentage change') }}
                </th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-300 dark:divide-slate-700">
            @foreach ($topModels as $model)
                <tr>
                    <td class="py-1.5 xs:py-2 text-xxs sm:text-sm lg:text-base whitespace-nowrap">
                        <a href="{{ route('database.asic-miners.version', ['asicBrand' => $model['bs'], 'asicModel' => $model['s'], 'asicVersion' => $model['v']]) }}"
                            class="text-indigo-500 hover:text-indigo-600 underline">{{ $model['n'] }}</a>
                    </td>

                    <td
                        class="py-1.5 xs:py-2 pl-2 sm:pl-4 text-xxs xs:text-xs sm:text-sm lg:text-base text-right text-slate-800 dark:text-slate-200 whitespace-nowrap">
                        {{ $model['p'] }}
                    </td>

                    <td class="py-1.5 xs:py-2 pl-2 sm:pl-4 text-xxs xs:text-xs sm:text-sm lg:text-base text-right whitespace-nowrap"
                        :class="{
                            'text-green-500': {{ $prediction ?? 0 }} < 0,
                            'text-red-600 dark:text-red-400': {{ $prediction ?? 0 }} > 0,
                            'text-slate-800 dark:text-slate-200': {{ $prediction ?? 0 }} == 0
                        }">
                        {{ $model['pp'] }}
                    </td>

                    <td class="py-1.5 xs:py-2 pl-2 sm:pl-4 text-xxs xs:text-xs sm:text-sm lg:text-base text-right whitespace-nowrap hidden xs:table-cell items-end"
                        :class="{
                            'text-green-500': {{ $prediction ?? 0 }} < 0,
                            'text-red-600 dark:text-red-400': {{ $prediction ?? 0 }} > 0,
                            'text-slate-800 dark:text-slate-200': {{ $prediction ?? 0 }} == 0
                        }">
                        {{ $model['c'] }}
                    </td>

                    <td class="py-1.5 xs:py-2 pl-2 sm:pl-4 hidden lg:table-cell justify-items-end">
                        <a href="{{ route('calculator.modelver', ['asicModel' => $model['s'], 'asicVersion' => $model['v']]) }}">
                            <x-buttons.primary-button>{{ __('Calculator') }}</x-buttons.primary-button>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-block.big-card>
