<div x-show="filter" class="fixed z-40" style="display: none" role="dialog" aria-modal="true">
    <div x-show="filter" class="fixed inset-0 transform transition" x-on:click="filter = false" x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-300"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-slate-500 dark:bg-slate-950 opacity-80"></div>
    </div>

    <div x-show="filter"
        class="fixed right-0 p-4 h-max w-full sm:max-w-sm flex-col overflow-y-auto bg-white/40 dark:bg-slate-900/40 rounded-b-2xl sm:rounded-br-none border border-slate-300 dark:border-slate-700 backdrop-blur-xl shadow-lg shadow-logo-color flex ml-auto"
        x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        @click.away="filter = false" :style="{ top: document.getElementById('head')?.offsetHeight + 'px' }">
        <div class="flex items-center justify-between">
            <h3 class="text-lg text-slate-800 dark:text-slate-200">{{ __('Filters') }}</h3>

            <button type="button" class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white dark:bg-slate-950 p-2 text-slate-500"
                @click="filter = false">
                <span class="sr-only">Close menu</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form class="mt-5" action="{{ route(request()->route()->getName(), request()->route()->originalParameters()) }}"
            @submit.prevent="$el.querySelectorAll('input').forEach(item => {if (item.value == null || item.value == '') item.remove()});$el.submit()">
            @if ($sort = request()->sort)
                <input type="hidden" name="sort" value="{{ $sort }}">
            @endif

            {{ $slot }}

            <x-buttons.primary-button type="submit" class="w-full justify-center mt-6">{{ __('Apply') }}</x-buttons.primary-button>

            <a class="w-full" href="{{ route(request()->route()->getName(), request()->route()->originalParameters()) }}">
                <x-buttons.secondary-button type="button" class="w-full justify-center mt-2">{{ __('Reset') }}</x-buttons.secondary-button>
            </a>
        </form>
    </div>
</div>
