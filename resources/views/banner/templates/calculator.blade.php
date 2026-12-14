<x-calculator-layout :title="$title" :description="$description"
    canonical="{{ $rModel && !$rVersion
        ? route('calculator.modelver', [
            'asicModel' => $selModel['s'],
            'asicVersion' => $selVersion['h'],
        ])
        : url()->current() }}"
    :model="$rModel ? $selModel['n'] : null">
    <div class="space-y-2 sm:space-y-4">
        @include('banner.components.preview-responsive')

        <x-block.big-card itemscope itemtype="https://schema.org/ViewAction">
            @include('calculator.components.calculator')

            @include('calculator.components.description')

            <div class="mt-4 sm:mt-6 md:px-2 lg:px-4 md:pb-2 lg:pb-4">
                @include('calculator.components.liked')
            </div>
        </x-block.big-card>

        @include('banner.components.preview-responsive')

        <x-block.titled-section :title="__('Best value offers') . ' ' . $selModel['n']">
            <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" :big="true" />
        </x-block.titled-section>

        <div class="flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'sm', 'aspect' => '3/2'])
            @include('banner.components.preview', ['size' => 'sm', 'aspect' => '3/2'])
        </div>

        @include('calculator.components.why-tm')
        @include('banner.components.preview-responsive')
        @include('calculator.components.faq')
    </div>

    @include('banner.components.template-script')
</x-calculator-layout>
