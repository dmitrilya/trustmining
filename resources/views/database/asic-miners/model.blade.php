<x-metrics-layout :title="__('meta.database.asic.model.title', ['b' => $brand->name, 'n' => $model->name, 'h' => $selectedVersion['h'], 'm' => $selectedVersion['m']])" :description="__('meta.database.asic.model.description', ['b' => $brand->name, 'n' => $model->name, 'h' => $selectedVersion['h'], 'm' => $selectedVersion['m']])" :canonical="route('database.asic-miners.version', [
    'asicBrand' => $brand->slug,
    'asicModel' => $model->slug,
    'asicVersion' => $selectedVersion['h'] . $selectedVersion['m'],
])" :model="$model" :version="$selectedVersion['h']">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :href="route('database.asic-miners')" :name="__('ASIC-miners')" />
        <x-breadcrumbs.breadcrumb position="2" :href="route('database.asic-miners.brand', ['asicBrand' => $brand->slug])" :name="$brand->name" />
        @if (request()->routeIs('database.asic-miners.model'))
            <x-breadcrumbs.breadcrumb position="3" :name="$model->name" />
        @else
            <x-breadcrumbs.breadcrumb position="3" :href="route('database.asic-miners.model', [
                'asicBrand' => $brand->slug,
                'asicModel' => $model->slug,
            ])" :name="$model->name" />
            <x-breadcrumbs.breadcrumb position="4" :name="$selectedVersion['h'] . $selectedVersion['m']" />
        @endif
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    @if (session('from_deleted_ad'))
        <div class="bg-amber-500/10 border-l-4 border-amber-500/30 p-4 rounded-r-2xl mb-2 sm:mb-4">
            <div class="flex">
                <div class="shrink-0">⚠️</div>
                <div class="ml-3">
                    <p class="text-sm sm:text-base text-amber-800 dark:text-amber-200 font-bold">{{ __('The ad has been removed') }}</p>
                    <p class="text-xs sm:text-sm text-amber-600 dark:text-amber-400 mt-1">
                        {{ __('We invite you to check out other offers for sale of') }} {{ $brand->name }} {{ $model->name }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    @include('database.asic-miners.components.model-info')

    @include('banner.components.banner', ['group' => 1, 'number' => 2])

    @include('database.asic-miners.components.compare')

    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 2, 'number' => 1])
        @include('banner.components.banner', ['group' => 2, 'number' => 2])
    </div>

    <x-block.titled-section :title="__('Offers') . ' ' . $brand->name . ' ' . $model->name">
        <div class="grid gap-2 grid-cols-2 sm:grid-cols-3 xl:grid-cols-4" id="infinite-loader" x-data="{}" x-init="new InfiniteLoader({ endpoint: '{{ route('database.asic-miners.model.get-ads', ['asicBrand' => $brand->slug, 'asicModel' => $model->slug]) }}', page: {{ $ads->currentPage() }}, lastPage: {{ $ads->lastPage() }} });">
            @include('ad.components.list', ['owner' => false])
        </div>
    </x-block.titled-section>

    @include('banner.components.banner', ['group' => 1, 'number' => 3])

    @include('database.asic-miners.components.faq')
</x-metrics-layout>
