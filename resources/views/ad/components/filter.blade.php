<x-filters.filter>
    @include('ad.' . $adCategory->name . '.filter')

    <x-filters.filter-filter type="checkbox" :name="__('VAT')" :items="collect([
        ['name' => 'Price including VAT', 'slug' => 'with_vat'],
        ['name' => 'Price without VAT', 'slug' => 'without_vat'],
    ])" field="vat"></x-filters.filter-filter>

    <div class="relative mt-4" x-data="{ open: false, sugs: false }" @click.away="open = false">
        <div class="relative z-0 w-full group" @click="open = true">
            <input type="text" id="city" name="city" x-ref="search" placeholder=" "
                value="{{ request()->get('city') }}" autocomplete="off"
                @input.debounce.1000ms="sugs = dadataSuggs($el.value, $refs.suggestionList, open, 'city')"
                class="block py-2.5 px-0 w-full text-sm text-slate-800 bg-transparent border-0 border-b-2 border-slate-300 appearance-none dark:text-slate-200 dark:border-slate-700 dark:focus:border-indigo-500 focus:outline-none focus:ring-0 focus:border-indigo-500 peer" />
            <label for="city"
                class="absolute text-sm text-slate-600 dark:text-slate-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-left peer-focus:inset-s-0 peer-focus:text-indigo-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                {{ __('First from the city') }}
            </label>
        </div>

        <ul role="listbox" style="display: none" x-show="open && sugs" x-ref="suggestionList"
            class="absolute z-10 mt-1 w-full overflow-auto bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 backdrop-blur-xl rounded-2xl shadow-lg shadow-logo-color focus:outline-none">
        </ul>
    </div>

    @if (in_array(request()->route()->getName(), ['company']) &&
            ($user = Auth::user()) &&
            $user->id == request()->user->id)
        <x-filters.filter-filter type="radio" :name="__('Display')" :items="collect([
            ['name' => 'View all', 'slug' => ''],
            ['name' => 'Active', 'slug' => 'active'],
            ['name' => 'Is under moderation', 'slug' => 'moderation'],
            ['name' => 'Rejected', 'slug' => 'rejected'],
            ['name' => 'Hidden', 'slug' => 'hidden'],
        ])" field="display"></x-filters.filter-filter>
    @endif
</x-filters.filter>
