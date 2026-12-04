<x-block.card class="p-2 sm:p-4 lg:p-6 mt-2 sm:mt-4">
    <x-font.card-caption>{{ __('Currency converter') }}</x-font.card-caption>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 sm:gap-4 items-center" x-data="currencyConverter(
        {{ collect($coins) }}, {{ json_encode($firstFieldCoinIds) }}, {{ json_encode($secondFieldCoinIds) }}
    )">
        <div
            class="bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-xl p-2 sm:p-4 flex flex-col justify-between focus-within:ring-1 ring-inset focus-within:ring-indigo-500 dark:focus-within:ring-indigo-500 transition-all">
            <div class="flex justify-between items-center mb-3 gap-2 h-8 sm:h-9">
                <template x-if="firstCoin">
                    <img :src="'/storage/coins/64/' + firstCoin.abbreviation + '.webp'" :alt="firstCoin.name" class="w-8 h-8 rounded-full object-cover">
                </template>
                <div class="flex-1 min-w-0">
                    <template x-if="firstFieldCoins.length > 1">
                        <x-inputs.select name="coin_from" :isJs="true" handleChange="(selectedId => changeCoin('first', selectedId))"
                            items="firstFieldCoins.map(c => ({ key: c.id, value: `${c.name} (${c.abbreviation})` }))" />
                    </template>
                    <template x-if="firstFieldCoins.length === 1">
                        <div>
                            <span class="text-sm font-bold text-slate-800 dark:text-slate-200"
                                x-text="`${firstCoin?.name} (${firstCoin?.abbreviation})`"></span>
                        </div>
                    </template>
                </div>
            </div>

            <input type="text" :value="firstValue" @keydown="filterKey($event)" @paste="filterPaste($event)" @input="updateFromFirst($event.target.value)"
                placeholder="0"
                class="w-full bg-transparent border-b-2 border-dashed border-slate-300 dark:border-slate-700 px-2 pb-1 text-slate-800 dark:text-slate-100 font-bold text-lg font-mono focus:ring-0 focus:outline-none placeholder-slate-300 dark:placeholder-slate-700">
        </div>

        <div
            class="bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-xl p-2 sm:p-4 flex flex-col justify-between focus-within:ring-1 ring-inset focus-within:ring-indigo-500 dark:focus-within:ring-indigo-500 transition-all">
            <div class="flex justify-between items-center mb-3 gap-2 h-8 sm:h-9">
                <template x-if="secondCoin">
                    <img :src="'/storage/coins/64/' + secondCoin.abbreviation + '.webp'" :alt="secondCoin.name" class="w-8 h-8 rounded-full object-cover">
                </template>
                <div class="flex-1 min-w-0">
                    <template x-if="filteredSecondFieldCoins.length > 1">
                        <x-inputs.select name="coin_to" :isJs="true" initKey="secondCoinId" handleChange="(selectedId => changeCoin('second', selectedId))"
                            items="filteredSecondFieldCoins.map(c => ({ key: c.id, value: `${c.name} (${c.abbreviation})` }))" />
                    </template>
                    <template x-if="filteredSecondFieldCoins.length === 1">
                        <div>
                            <span class="text-sm font-bold text-slate-800 dark:text-slate-200"
                                x-text="`${secondCoin?.name} (${secondCoin?.abbreviation})`"></span>
                        </div>
                    </template>
                </div>
            </div>

            <input type="text" :value="secondValue" @keydown="filterKey($event)" @paste="filterPaste($event)"
                @input="updateFromSecond($event.target.value)" placeholder="0"
                class="w-full bg-transparent border-b-2 border-dashed border-slate-300 dark:border-slate-700 px-2 pb-1 text-slate-800 dark:text-slate-100 font-bold text-lg font-mono focus:ring-0 focus:outline-none placeholder-slate-300 dark:placeholder-slate-700">
        </div>
    </div>
</x-block.card>
