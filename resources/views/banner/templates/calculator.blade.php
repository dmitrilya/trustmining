<x-calculator-layout :title="$title" :description="$description"
    canonical="{{ $rModel && !$rVersion
        ? route('calculator.modelver', [
            'asicModel' => $selModel['s'],
            'asicVersion' => $selVersion['h'],
        ])
        : url()->current() }}"
    :model="$rModel ? $selModel['n'] : null" :preview="true">
    <div class="space-y-2 sm:space-y-4">
        @include('banner.components.preview-responsive')

        <x-block.big-card itemscope itemtype="https://schema.org/ViewAction">
            @include('calculator.components.calculator')

            @include('calculator.components.description')

            <div class="mt-4 sm:mt-6">
                @include('calculator.components.liked')
            </div>
        </x-block.big-card>

        @include('banner.components.preview-responsive')

        <x-block.titled-section :title="__('Best value offers') . ' ' . $selModel['n']">
            <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" :big="true" />
        </x-block.titled-section>

        <div class="xl:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'md'])
            @include('banner.components.preview', ['size' => 'md'])
        </div>

        @include('calculator.components.why-tm')

        @include('banner.components.preview-responsive')
        <div class="xl:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'sm'])
            @include('banner.components.preview', ['size' => 'sm'])
        </div>

        @include('calculator.components.faq')

        @include('banner.components.preview-responsive')
        <div class="xl:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'md'])
            @include('banner.components.preview', ['size' => 'md'])
        </div>
    </div>

    @include('banner.components.template-script')
</x-calculator-layout>
