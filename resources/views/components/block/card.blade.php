@props(['title' => null, 'titleTag' => 'h3', 'subtitle' => null, 'headAlign' => 'start', 'caption' => null, 'name' => null, 'smallName' => false, 'transparent' => false])

<div
    {{ $attributes->merge(['class' => (!$transparent ? 'bg-white/40 dark:bg-slate-900/40 ' : '') . 'in-[.banners-preview]:opacity-25 flex flex-col w-full h-full border border-slate-300 dark:border-slate-700 shadow shadow-logo-color rounded-2xl p-2 sm:p-3']) }}>
    @if ($title)
        <div @if ($slot && $slot != '') class="mb-3 sm:mb-4" @endif>
            <div class="flex items-{{ $headAlign }} justify-between">
                <div class="flex items-center gap-2">
                    @if (isset($icon))
                        <x-block.icon :color="$icon->attributes->get('color', 'indigo')">
                            {{ $icon }}
                        </x-block.icon>
                    @endif

                    @php
                        $titleFonts = [
                            'h1' => 'font-extrabold text-2xl sm:text-3xl',
                            'h2' => 'font-extrabold text-lg sm:text-xl',
                            'h3' => 'font-bold sm:text-lg',
                            'h4' => 'font-bold text-sm sm:text-base',
                        ];
                    @endphp

                    <div>
                        <{{ $titleTag }} class="{{ $titleFonts[$titleTag] }} text-slate-800 dark:text-slate-200 leading-tight">
                            {{ __($title) }}
                        </{{ $titleTag }}>

                        @if ($subtitle)
                            <p class="text-xxs xs:text-xs text-slate-600 dark:text-slate-400">{{ __($subtitle) }}</p>
                        @endif
                    </div>
                </div>

                {{ $head ?? null }}
            </div>

            @if ($caption)
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1.5 sm:mt-2">{{ __($caption) }}</p>
            @endif
        </div>
    @elseif ($name)
        <x-font.card-name :sm="$smallName">{{ __($name) }}</x-font.card-name>
    @endif

    {{ $slot }}
</div>
