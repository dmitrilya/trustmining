<div class="bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 shadow shadow-logo-color rounded-xl p-2 sm:p-4 lg:p-6"
    x-data="{
        show: false,
        fullHeight: '192px'
    }" x-init="addView('coin', {{ $coin->id }})">
    <div x-ref="content"
        class="text-sm text-slate-600 dark:text-slate-400 space-y-4 html-description overflow-hidden transition-[max-height] duration-500 ease-in-out will-change-[max-height] transform-gpu"
        style="max-height: 192px" :style="show ? 'max-height: ' + fullHeight : 'max-height: 192px'">
        {!! $coin->description[app()->getLocale()] ?? ($coin->description['en'] ?? '') !!}
    </div>

    <button @click="fullHeight = $refs.content.scrollHeight + 'px'; $nextTick(() => { show = !show })"
        class="mt-2 block w-fit ml-auto text-xs xs:text-sm text-indigo-500 hover:text-indigo-600 focus:outline-hidden">
        <span x-text="!show ? '{{ __('Show all') }}' : '{{ __('Hide') }}'"></span>
    </button>
</div>
