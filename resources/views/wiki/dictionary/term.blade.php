<x-home-layout :title="__('dictionary.' . $category->name . '.terms.' . $term->name . '.title')" :description="__('dictionary.' . $category->name . '.terms.' . $term->name . '.description')" :header="__('dictionary.' . $category->name . '.terms.' . $term->name . '.name')">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" href="{{ route('wiki') }}" :name="__('meta.wiki.header')" />
        <x-breadcrumbs.breadcrumb position="2" href="{{ route('dictionary') }}" :name="__('Crypto dictionary')" />
        <x-breadcrumbs.breadcrumb position="3" href="{{ route('dictionary.category', ['dictionaryCategory' => $category->name]) }}" :name="__('dictionary.' . $category->name . '.name')" />
        <x-breadcrumbs.breadcrumb position="4" :name="__('dictionary.' . $category->name . '.terms.' . $term->name . '.name')" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <x-block.big-card x-data={} x-init="addView('term', {{ $term->id }})">
        <div class="text-sm text-slate-600 dark:text-slate-400 space-y-4 html-description">
            {!! __('dictionary.' . $category->name . '.terms.' . $term->name . '.definition') !!}
        </div>
    </x-block.big-card>
</x-home-layout>
