<x-home-layout :title="__('meta.wiki.dictionary.title')" :description="__('meta.wiki.dictionary.description')" :header="__('Crypto dictionary')">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" href="{{ route('wiki') }}" :name="__('meta.wiki.header')" />
        <x-breadcrumbs.breadcrumb position="2" :name="__('Crypto dictionary')" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    @foreach ($categories as $category)
        <section>
            <a href="{{ route('dictionary.category', ['dictionaryCategory' => $category->name]) }}">
                <h2 class="font-extrabold text-2xl sm:text-3xl text-slate-800 dark:text-slate-200 mb-2">
                    {{ __("dictionary.$category->name.name") }}
                </h2>
            </a>

            <div class="text-sm sm:text-base text-slate-600 dark:text-slate-400 mb-4 sm:mb-6 max-w-2xl">
                {{ __("dictionary.$category->name.caption") }}
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-2">
                @foreach ($category->dictionaryTerms as $term)
                    <x-block.card class="flex flex-col justify-between" :title='"dictionary.$category->name.terms.$term->name.name"' :caption='"dictionary.$category->name.terms.$term->name.caption"'>
                        <a class="block w-fit ml-auto text-xs sm:text-sm text-indigo-500 hover:text-indigo-600"
                            aria-label="{{ __('Learn more about') }} {{ $term->name }}"
                            href="{{ route('dictionary.term', ['dictionaryCategory' => $category->name, 'dictionaryTerm' => $term->name]) }}">{{ __('Details') }}</a>
                    </x-block.card>

                    @if ($loop->index == 5)
                        @if ($loop->parent->index == 0)
                            <div class="col-span-full lg:hidden flex justify-center gap-2 sm:gap-4">
                                @include('banner.components.banner', ['group' => 2, 'number' => 1])
                                @include('banner.components.banner', ['group' => 2, 'number' => 2])
                            </div>
                        @elseif ($loop->parent->index == 1)
                            <div class="col-span-full lg:hidden flex justify-center gap-2 sm:gap-4">
                                @include('banner.components.banner', ['group' => 3, 'number' => 1])
                                @include('banner.components.banner', ['group' => 3, 'number' => 2])
                            </div>
                        @elseif ($loop->parent->index == 2)
                            <div class="col-span-full lg:hidden flex justify-center gap-2 sm:gap-4">
                                @include('banner.components.banner', ['group' => 2, 'number' => 3])
                                @include('banner.components.banner', ['group' => 2, 'number' => 4])
                            </div>
                        @endif
                    @endif
                @endforeach
            </div>
        </section>

        @switch($loop->index)
            @case(0)
                @include('banner.components.banner', ['group' => 1, 'number' => 2])
            @break

            @case(1)
                @include('banner.components.banner', ['group' => 1, 'number' => 3])
            @break
        @endswitch
    @endforeach
</x-home-layout>
