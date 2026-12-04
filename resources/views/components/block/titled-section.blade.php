@props(['title'])

<section {{ $attributes->merge(['class' => 'mt-4 sm:mt-6 lg:mt-8']) }}>
    <div class="flex items-center justify-between px-4 py-1.5 lg:px-5 lg:py-2 gap-4 mb-2 sm:mb-3">
        <h2 class="font-extrabold text-xl sm:text-2xl text-slate-800 dark:text-slate-200">
            {{ $title }}
        </h2>

        {{ $head ?? null }}
    </div>

    <div>
        {{ $slot }}
    </div>
</section>
