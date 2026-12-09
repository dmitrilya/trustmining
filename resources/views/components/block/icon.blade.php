@props(['color'])

<div {{ $attributes->merge(['class' => "p-1.5 sm:p-2 bg-$color-500/10 border border-$color-500/30 text-$color-600 dark:text-$color-400 rounded-xl"]) }}>
    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        {{ $slot }}
    </svg>
</div>
