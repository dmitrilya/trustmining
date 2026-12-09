@props(['images', 'max' => '96', 'min' => '56', 'model'])

<div id="ad-images" class="relative max-w-full rounded-2xl overflow-hidden" x-data="{ slide: 1, slides: '{{ count($images) }}', width: 0 }" x-init="width = $el.clientWidth">
    <div class="max-h-90 duration-500 ease-in-out flex items-center relative h-full"
        :style="{ left: -1 * (slide - 1) * width + 'px' }">
        @foreach ($images as $image)
            <div class="rounded-2xl overflow-hidden bg-white" x-init="$el.style.minWidth = width + 'px'">
                @if (isset($model))
                    @switch($model)
                        @case('office_card')
                            @php
                                $preview = explode('.', $image);
                                $baseName = preg_replace('/_[0-9]+$/', '', $preview[0]);
                                $previewxs = $baseName . '_212' . '.' . $preview[1];
                            @endphp

                            <picture class="w-full">
                                <source media="(max-width: 480px)" srcset="{{ Storage::url($previewxs) }}">

                                <img class="w-full object-cover" src="{{ Storage::url($image) }}" alt="Office preview">
                            </picture>
                        @break
                    @endswitch
                @else
                    <img src="{{ Storage::url($image) }}" class="w-full block" alt="...">
                @endif
            </div>
        @endforeach
    </div>

    @if (count($images) > 1)
        <div class="absolute z-30 flex -translate-x-1/2 bottom-3 sm:bottom-5 left-1/2 space-x-3">
            @foreach ($images as $image)
                <button type="button" class="w-3 h-3 sm:w-4 sm:h-4 border border-slate-300 dark:border-slate-700 rounded-full"
                    @click="slide = {{ $loop->iteration }}"
                    :class="{
                        'bg-slate-300 dark:bg-slate-600': slide == {{ $loop->iteration }},
                        'bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700': slide !=
                            {{ $loop->iteration }}
                    }"
                    aria-label="{{ 'Slide ' . $loop->iteration }}"></button>
            @endforeach
        </div>

        <button type="button" @click="if (slide > 1) slide--; else slide = {{ count($images) }}"
            class="absolute top-0 inset-s-0 z-30 flex items-center justify-center h-full px-2 sm:px-4 cursor-pointer group focus:outline-none">
            <span
                class="inline-flex items-center justify-center w-6 h-6 sm:w-10 sm:h-10 rounded-full bg-slate-100 dark:bg-slate-800 group-hover:bg-slate-200 dark:group-hover:bg-slate-700 group-focus:ring-2 group-focus:ring-slate-300 dark:group-focus:ring-slate-700 group-focus:outline-none">
                <svg class="w-2 h-2 sm:w-4 sm:h-4 text-slate-500" aria-hidden="true" fill="none"
                    viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 1 1 5l4 4" />
                </svg>
                <span class="sr-only">Previous</span>
            </span>
        </button>
        <button type="button" @click="if (slide < slides) slide++; else slide = 1"
            class="absolute top-0 inset-e-0 z-30 flex items-center justify-center h-full px-2 sm:px-4 cursor-pointer group focus:outline-none">
            <span
                class="inline-flex items-center justify-center w-6 h-6 sm:w-10 sm:h-10 rounded-full bg-slate-100 dark:bg-slate-800 group-hover:bg-slate-200 dark:group-hover:bg-slate-700 group-focus:ring-2 group-focus:ring-slate-300 dark:group-focus:ring-slate-700 group-focus:outline-none">
                <svg class="w-2 h-2 sm:w-4 sm:h-4 text-slate-500" aria-hidden="true" fill="none"
                    viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 9 4-4-4-4" />
                </svg>
                <span class="sr-only">Next</span>
            </span>
        </button>
    @endif
</div>
