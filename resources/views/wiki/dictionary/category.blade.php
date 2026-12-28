<x-home-layout :title="__('dictionary.' . $category->name . '.title')" :description="__('dictionary.' . $category->name . '.description')" :header="__('dictionary.' . $category->name . '.name')">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" href="{{ route('wiki') }}" :name="__('meta.wiki.header')" />
        <x-breadcrumbs.breadcrumb position="2" href="{{ route('dictionary') }}" :name="__('Crypto dictionary')" />
        <x-breadcrumbs.breadcrumb position="3" :name="__('dictionary.' . $category->name . '.name')" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <div class="text-sm sm:text-base text-slate-600 dark:text-slate-400 mb-4 sm:mb-6 lg:mb-8 max-w-2xl">
        {{ __("dictionary.$category->name.caption") }}
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-2">
        @foreach ($category->dictionaryTerms as $term)
            <x-block.card class="flex flex-col justify-between" :title='"dictionary.$category->name.terms.$term->name.name"' :caption='"dictionary.$category->name.terms.$term->name.caption"'>
                <a class="block w-fit ml-auto text-xs sm:text-sm text-indigo-500 hover:text-indigo-600"
                    href="{{ route('dictionary.term', ['dictionaryCategory' => $category->name, 'dictionaryTerm' => $term->name]) }}">{{ __('Details') }}</a>
            </x-block.card>

            @switch($loop->index)
                @case(5)
                    <div class="col-span-full lg:hidden flex justify-center gap-2 sm:gap-4">
                        @include('banner.components.banner', ['group' => 2, 'number' => 1])
                        @include('banner.components.banner', ['group' => 2, 'number' => 2])
                    </div>
                @break

                @case(11)
                    <div class="col-span-full">
                        @include('banner.components.banner', ['group' => 1, 'number' => 2])
                    </div>
                @break
            @endswitch
        @endforeach
    </div>
</x-home-layout>
