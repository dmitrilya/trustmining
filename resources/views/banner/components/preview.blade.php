<div class="w-full bg-slate-900 dark:bg-slate-800 shadow shadow-logo-color rounded-2xl p-2 sm:p-3 relative z-0 aspect-(--banner-ratio) cursor-pointer transition-all duration-300 ease-out will-change-transform hover:-translate-y-0.5 hover:scale-[1.01] hover:shadow-lg hover:shadow-logo-color ring-indigo-600"
    style="--banner-ratio: {{ $size == 'sm' ? '3/2' : '2/1' }}; max-width: {{ $size == 'sm' ? '214' : '384' }}px"
    data-banner-group="{{ $size == 'sm' ? '1' : '2' }}">
    <div class="relative z-10 h-full">
        <div class="flex flex-col justify-center">
            <div class="text-lg sm:text-xl lg:text-2xl font-black text-slate-200">{{ $size == 'sm' ? __('Small banner') : __('Medium banner') }}</div>
            <p class="text-slate-400 text-xs">{{ __('Your advertising content') }}</p>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-16 opacity-25">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 100 C 20 80, 40 90, 50 60 C 60 30, 80 40, 100 0 V 100 H 0 Z" fill="url(#grad)" />
            <defs>
                <linearGradient id="grad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:#4f39f6;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#4f39f6;stop-opacity:0" />
                </linearGradient>
            </defs>
        </svg>
    </div>
    <div class="absolute bottom-2 right-2 text-xxs text-slate-500 font-bold opacity-50">{{ __('Advertising') }}</div>
</div>
