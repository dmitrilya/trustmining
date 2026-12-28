@php
    $banner = $banners->get($group)?->get($number - 1);

    if ($banner) {
        $path = 'storage/banners/banner_' . $banner->id . '_';
        $time = $banner->created_at->timestamp;
    }
@endphp

@if ($banner)
    <a href="{{ $banner->url }}" target="_blank" rel="nofollow sponsored" class="block">
        <x-block.card
            class="p-0! aspect-(--banner-ratio) {{ $group == 1 ? '[--banner-ratio:10/1] max-[840px]:[--banner-ratio:8/1] max-[480px]:[--banner-ratio:5/1] ' : '' }}cursor-pointer relative hover:shadow-lg hover:shadow-logo-color overflow-hidden"
            style="{{ $group != 1 ? '--banner-ratio: ' . ($group == 3 ? '3/2' : '2/1') . '; max-width: ' . ($group == 3 ? '214' : '384') . 'px' : '' }}">
            @if ($group == 1)
                <picture>
                    <source media="(min-width: 841px)" srcset="{{ asset($path . 'large_desktop_' . $time . '.webp') }}">
                    <source media="(min-width: 481px)" srcset="{{ asset($path . 'large_tablet_' . $time . '.webp') }}">

                    <img src="{{ asset($path . 'large_mobile_' . $time . '.webp') }}" alt="{{ $banner->name }}" loading="lazy" class="block w-full h-auto">
                </picture>
            @elseif ($group == 2)
                <img src="{{ asset($path . 'medium_' . $time . '.webp') }}" alt="{{ $banner->name }}" loading="lazy" class="block w-full h-auto">
            @elseif ($group == 3)
                <img src="{{ asset($path . 'small_' . $time . '.webp') }}" alt="{{ $banner->name }}" loading="lazy" class="block w-full h-auto">
            @endif

            <div class="absolute bottom-2 right-2 text-xxs text-slate-500 font-bold opacity-50">{{ __('Advertising') }}</div>
        </x-block.card>
    </a>
@endif
