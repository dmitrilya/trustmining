<div data-banner-group="3"
    class="w-full bg-slate-900 dark:bg-slate-800 shadow shadow-logo-color rounded-2xl p-2 sm:p-3 relative z-0 aspect-(--banner-ratio) [--banner-ratio:11/1] max-[840px]:[--banner-ratio:8/1] max-[480px]:[--banner-ratio:5/1] cursor-pointer transition-all duration-300 ease-out will-change-transform hover:-translate-y-0.5 hover:scale-[1.01] hover:shadow-lg hover:shadow-logo-color ring-indigo-600">
    <div class="relative z-10">
        <div class="text-xl sm:text-3xl font-black text-slate-200">{{ __('Large banner') }}</div>
        <p class="text-slate-400 text-xs">{{ __('Your advertising content') }}</p>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-16 opacity-25">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 100 C 20 80, 40 90, 50 60 C 60 30, 80 40, 100 0 V 100 H 0 Z" fill="url(#grad)" />
            <defs>
                <linearGradient id="grad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:rgb(16, 185, 129);stop-opacity:1" />
                    <stop offset="100%" style="stop-color:rgb(16, 185, 129);stop-opacity:0" />
                </linearGradient>
            </defs>
        </svg>
    </div>
    <div class="absolute bottom-2 right-2 text-xxs text-slate-500 font-bold opacity-50">{{ __('Advertising') }}</div>
</div>
