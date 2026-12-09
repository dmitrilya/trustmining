<div class="mt-2 sm:flex flex-wrap gap-1 lg:gap-2">
    @if ($user->first)
        <div
            class="cursor-default inline-flex items-center px-2 py-1 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-2xl text-xxs text-slate-800 dark:text-slate-200 uppercase shadow shadow-logo-color">
            {{ __('Priority partner') }}
        </div>
    @endif

    @if ($user->passport && !$user->passport->moderation)
        <div
            class="cursor-default inline-flex items-center px-2 py-1 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-2xl text-xxs text-slate-800 dark:text-slate-200 uppercase shadow shadow-logo-color">
            {{ __('Identity confirmed') }}
        </div>
    @endif

    @if ($user->company && !$user->company->moderation)
        <div
            class="cursor-default inline-flex items-center px-2 py-1 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-2xl text-xxs text-slate-800 dark:text-slate-200 uppercase shadow shadow-logo-color">
            {{ __('Company verified') }}
        </div>
    @endif

    @if ($user->company && $user->company->registry)
        <div
            class="cursor-default inline-flex items-center px-2 py-1 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-2xl text-xxs text-slate-800 dark:text-slate-200 uppercase shadow shadow-logo-color">
            {{ __('Mining operator') }}
        </div>
    @endif

    @if ($user->tariff_id == 3)
        <div
            class="cursor-default inline-flex items-center px-2 py-1 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-2xl text-xxs text-slate-800 dark:text-slate-200 uppercase shadow shadow-logo-color">
            {{ __('Market leader') }}
        </div>
    @endif
</div>
