<x-calculator-layout :title="$title" :description="$description"
    canonical="{{ $rModel && !$rVersion
        ? route('calculator.modelver', [
            'asicModel' => $selModel['s'],
            'asicVersion' => $selVersion['h'],
        ])
        : url()->current() }}"
    :model="$rModel ? $selModel['n'] : null">
    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <x-block.big-card itemscope itemtype="https://schema.org/ViewAction">
        @include('calculator.components.calculator')

        @include('calculator.components.description')

        <div class="mt-4 sm:mt-6">
            @include('calculator.components.liked')
        </div>
    </x-block.big-card>

    @include('banner.components.banner', ['group' => 1, 'number' => 2])

    <x-block.titled-section :title="__('Best value offers') . ' ' . $selModel['n']">
        <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" :big="true" />
    </x-block.titled-section>

    <div class="xl:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 2, 'number' => 1])
        @include('banner.components.banner', ['group' => 2, 'number' => 2])
    </div>

    @include('calculator.components.why-tm')

    @include('banner.components.banner', ['group' => 1, 'number' => 3])

    @include('calculator.components.faq')
</x-calculator-layout>
