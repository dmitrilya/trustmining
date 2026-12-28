<x-forum-layout :title="__('meta.forum.title')" :description="__('meta.forum.description')">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :name="__('Forum')" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <x-block.big-card class="lg:hidden" title="New posts" titleTag="h2" headAlign="center">
        <x-slot:head>
            <a href="{{ route('forum.question.index') }}" class="whitespace-nowrap text-xs sm:text-sm text-indigo-500 hover:text-indigo-600">
                {{ __('View all') }}
            </a>
        </x-slot:head>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2">
            @include('forum.components.list', ['questions' => $questions])
        </div>
    </x-block.big-card>

    @foreach ($categories as $category)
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

        @switch($loop->index)
            @case(0)
                <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
                    @include('banner.components.banner', ['group' => 2, 'number' => 1])
                    @include('banner.components.banner', ['group' => 2, 'number' => 2])
                </div>
            @break

            @case(2)
                @include('banner.components.banner', ['group' => 1, 'number' => 2]) 
            @break
            
            @case(4)
                <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
                    @include('banner.components.banner', ['group' => 3, 'number' => 1])
                    @include('banner.components.banner', ['group' => 3, 'number' => 2])
                </div>
            @break

            @case(6)
                @include('banner.components.banner', ['group' => 1, 'number' => 3]) 
            @break
        @endswitch
    @endforeach
</x-forum-layout>
