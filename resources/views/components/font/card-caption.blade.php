@props(['sm' => false])

<h2 {{ $attributes->merge(['class' => 'text-xxs text-slate-500 uppercase tracking-widest ' . (!$sm ? 'sm:text-xs mb-2 sm:mb-3' : 'mb-1 sm:mb-2')]) }}>
    {{ $slot }}
</h2>
