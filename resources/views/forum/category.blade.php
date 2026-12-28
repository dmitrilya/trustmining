<x-forum-layout title="{{ __($category->name) }} | TRUSTMINING {{ __('Forum') }}" :description="__('meta.forum.category.description', ['category' => $category->name])">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :href="route('forum')" :name="__('Forum')" />
        <x-breadcrumbs.breadcrumb position="2" :name="__($category->name)" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <x-block.big-card title="New posts" titleTag="h2" headAlign="center">
        <x-slot:head>
            <a href="{{ route('forum.question.index') }}" class="whitespace-nowrap text-xs sm:text-sm text-indigo-500 hover:text-indigo-600">
                {{ __('View all') }}
            </a>
        </x-slot:head>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2">
            @include('forum.components.list', ['questions' => $questions])
        </div>
    </x-block.big-card>

    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
        @include('banner.components.banner', ['group' => 2, 'number' => 1])
        @include('banner.components.banner', ['group' => 2, 'number' => 2])
    </div>

    <x-block.big-card :title="$category->name" titleTag="h2" headAlign="center">
        <x-slot:head>
            <a href="{{ route('forum.category', ['forumCategory' => $category->slug]) }}"
                class="whitespace-nowrap text-xs sm:text-sm text-indigo-500 hover:text-indigo-600">
                {{ __('View all') }}
            </a>
        </x-slot:head>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2">
            @foreach ($category->forumSubcategories as $subcategory)
                @include('forum.components.subcategory', ['subcategory' => $subcategory])
            @endforeach
        </div>
    </x-block.big-card>

    @include('banner.components.banner', ['group' => 1, 'number' => 2])
</x-forum-layout>
