<x-home-layout :title="__('meta.rating.companies.title')" :description="__('meta.rating.companies.description')" :header="__('meta.rating.companies.header')">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :href="route('ratings')" :name="__('meta.rating.breadcrumb')" />
        <x-breadcrumbs.breadcrumb position="2" :name="__('meta.rating.companies.breadcrumb')" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <p class="text-xxs lg:text-xs text-slate-500">
        *{{ __('Getting into the Top trusted sellers of TrustMining is not an advertisement, but the result of a comprehensive assessment. We analyze reputation of the seller, transparency of activities, ad history and customer feedback') }}
    </p>

    @foreach ($users as $user)
        <x-block.big-card class="relative">
            @if ($loop->index == 0)
                <div class="absolute left-1 sm:left-1.5 lg:left-2 top-1.5 sm:top-2 lg:top-3 w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8">
                    <img src="/img/gold.webp" alt="gold medal">
                </div>
            @elseif ($loop->index == 1)
                <div class="absolute left-1 sm:left-1.5 lg:left-2 top-1.5 sm:top-2 lg:top-3 w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8">
                    <img src="/img/silver.webp" alt="silver medal">
                </div>
            @elseif ($loop->index == 2)
                <div class="absolute left-1 sm:left-1.5 lg:left-2 top-1.5 sm:top-2 lg:top-3 w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8">
                    <img src="/img/bronze.webp" alt="bronze medal">
                </div>
            @endif

            @include('components.about-seller')

            <a href="{{ route('company', ['user' => $user->slug]) }}" class="block w-fit ml-auto mt-2 sm:mt-4">
                <x-buttons.primary-button>{{ __('Visit the store') }}</x-buttons.primary-button>
            </a>
        </x-block.big-card>

        @switch($loop->index)
            @case(2)
                @include('banner.components.banner', ['group' => 1, 'number' => 2])
            @break

            @case(4)
                <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
                    @include('banner.components.banner', ['group' => 2, 'number' => 1])
                    @include('banner.components.banner', ['group' => 2, 'number' => 2])
                </div>
            @break

            @case(6)
                @include('banner.components.banner', ['group' => 1, 'number' => 3])
            @break
        @endswitch
    @endforeach
</x-home-layout>
