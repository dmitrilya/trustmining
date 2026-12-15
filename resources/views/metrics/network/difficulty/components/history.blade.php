<x-block.big-card>
    <h2 class="mb-4 lg:mb-6 text-lg sm:text-xl text-slate-800 dark:text-slate-200 font-extrabold">
        {{ __('History of changes') }}
    </h2>
    <div x-data="{ show: false }" class="w-full">
        <table class="w-full border-collapse">
            <thead>
                <tr class="border-b border-indigo-600">
                    <th class="py-1.5 md:py-4 pr-4 text-left font-bold text-xs sm:text-sm text-slate-500">
                        {{ __('Date') }}
                    </th>
                    <th class="py-1.5 md:py-4 pr-4 text-left font-bold text-xs sm:text-sm text-slate-500">
                        {{ __('Network difficulty') }}
                    </th>
                    <th class="py-1.5 md:py-4 font-bold text-xs sm:text-sm text-right text-slate-500">
                        {{ __('Change') }}
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-300 dark:divide-slate-700">
                <template x-for="(item, i) in items.slice(0, items.length - 1)" :key="item.date">
                    <tr x-show="i < 5 || show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0">
                        <td class="py-1.5 xs:py-2 pr-4 text-xxs xxs:text-xs xs:text-sm sm:text-base text-slate-800 dark:text-slate-200 whitespace-nowrap"
                            x-text="new Date(item.date).toLocaleString(window.locale, {
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric',
                                    })">
                        </td>

                        <td class="py-1.5 xs:py-2 pr-4 text-xxs xxs:text-xs xs:text-sm sm:text-base text-slate-800 dark:text-slate-200" x-text="item.value">
                        </td>

                        <td class="py-1.5 xs:py-2 text-xxs xxs:text-xs xs:text-sm sm:text-base text-right whitespace-nowrap"
                            :class="{
                                'text-green-500': item.value > items[i + 1]?.value,
                                'text-red-600 dark:text-red-400': item.value < items[i + 1]?.value,
                                'text-slate-800 dark:text-slate-200': item.value == items[i + 1]?.value
                            }"
                            x-text="items[i + 1] ? (item.value > items[i + 1].value ? '+' + Math.round((item.value / items[i + 1].value - 1) * 10000) / 100 + '%' : Math.round((item.value / items[i + 1].value - 1) * 10000) / 100 + '%') : '—'">
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>

        <template x-if="items.length > 5">
            <button @click="show = !show" class="mt-3 block w-fit ml-auto text-xs xs:text-sm text-indigo-500 hover:text-indigo-600 transition duration-300">
                <span x-text="!show ? '{{ __('Show all') }}' : '{{ __('Hide') }}'"></span>
            </button>
        </template>
    </div>
</x-block.big-card>
