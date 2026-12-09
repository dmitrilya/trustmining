<div class="relative mb-4 sm:mb-6" x-data="{ open: false, sugs: false }" @click.away="open = false">
    <div class="relative z-0 w-full group" @click="open = true">
        <input type="text" id="city" name="city" x-ref="search" placeholder=" "
            value="{{ request()->get('city') }}" autocomplete="off"
            @input.debounce.1000ms="sugs = dadataSuggs($el.value, $refs.suggestionList, open, 'city')"
            class="block py-2.5 px-0 w-full text-sm text-slate-800 dark:text-slate-200 bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-700 appearance-none dark:border-slate-700 dark:focus:border-indigo-500 focus:outline-none focus:ring-0 focus:border-indigo-500 peer" />
        <label for="city"
            class="absolute text-sm text-slate-600 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-left peer-focus:inset-s-0 peer-focus:text-indigo-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
            {{ __('City') }}
        </label>
    </div>

    <ul role="listbox" style="display: none" x-show="open && sugs" x-ref="suggestionList"
        class="absolute z-10 mt-1 w-full overflow-auto bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 backdrop-blur-xl rounded-2xl shadow-lg shadow-logo-color focus:outline-none">
    </ul>
</div>

<x-inputs.checkbox name="is_company" value="true" textClasses="text-slate-600 py-3" :checked="request()->get('is_company')">
    {{ __('Only IE and LLCs') }}
</x-inputs.checkbox>
