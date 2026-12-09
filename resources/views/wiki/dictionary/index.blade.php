<x-home-layout :data="$data" :title="__('meta.wiki.dictionary.title')" :description="__('meta.wiki.dictionary.description')" :header="__('Crypto dictionary')">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" href="{{ route('wiki') }}" :name="__('meta.wiki.header')" />
        <x-breadcrumbs.breadcrumb position="2" :name="__('Crypto dictionary')" />
    </x-breadcrumbs.breadcrumbs>

    @foreach ($categories as $category)
        <section class="mb-6 sm:mb-8 lg:mb-10">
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
                @endforeach
            </div>
        </section>
    @endforeach
</x-home-layout>
