@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700'])

@php
    switch ($align) {
        case 'left':
            $alignmentClasses = 'origin-top-left left-0';
            break;
        case 'top':
            $alignmentClasses = 'origin-top';
            break;
        case 'bottom':
            $alignmentClasses = 'origin-top bottom-0 left-0 mb-8';
            break;
        case 'right':
        default:
            $alignmentClasses = 'origin-top-right right-0';
            break;
    }

    switch ($width) {
        case '48':
            $width = 'w-48';
            break;
        case 'auto':
            $width = 'w-max';
            break;
    }
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute z-50 mt-2 {{ $width }} rounded-2xl shadow-lg shadow-logo-color backdrop-blur-xl {{ $alignmentClasses }}"
        style="display: none;" @click="open = false">
        <div class="rounded-2xl ring-1 ring-slate-300 dark:ring-slate-700 overflow-hidden {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
