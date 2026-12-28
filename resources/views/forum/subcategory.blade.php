<x-forum-layout title="{{ __($category->name) }} - {{ __($subcategory->name) }}" :description="__('meta.forum.subcategory.description', ['category' => $category->name, 'subcategory' => $subcategory->name])">
    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :href="route('forum')" :name="__('Forum')" />
        <x-breadcrumbs.breadcrumb position="2" :href="route('forum.category', ['forumCategory' => $category->slug])" :name="__($category->name)" />
        <x-breadcrumbs.breadcrumb position="3" :name="__($subcategory->name)" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    <x-block.titled-section x-data="{ tab: 'new' }" :title="__($subcategory->name)">
        <x-slot:head>
            <div class="flex text-xs s m:text-sm">
                <button @click="tab = 'new'"
                    :class="tab === 'new' ?
                        'bg-white/40 dark:bg-slate-900/40 shadow shadow-logo-color text-slate-800 dark:text-slate-200' :
                        'text-slate-500'"
                    class="px-3 py-1 rounded-full transition">
                    {{ __('New') }}
                </button>
                <button @click="tab = 'popular'"
                    :class="tab === 'popular' ?
                        'bg-white/40 dark:bg-slate-900/40 shadow shadow-logo-color text-slate-800 dark:text-slate-200' :
                        'text-slate-500'"
                    class="px-3 py-1 rounded-full transition">
                    {{ __('Popular') }}
                </button>
            </div>
        </x-slot:head>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2" x-show="tab === 'new'" x-transition:enter.duration.400ms
            x-init="new InfiniteLoader({ container: $el, endpoint: '{{ route('forum.subcategory.questions', ['forumCategory' => $category->slug, 'forumSubcategory' => $subcategory->slug, 'order' => 'new']) }}', page: {{ $newQuestions->currentPage() }}, lastPage: {{ $newQuestions->lastPage() }}, itemSelector: '.forum-question', count: 20 });">
            @include('forum.components.list', ['questions' => $newQuestions])
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2" x-show="tab === 'popular'" x-cloak x-transition:enter.duration.400ms
            x-init="new InfiniteLoader({ container: $el, endpoint: '{{ route('forum.subcategory.questions', ['forumCategory' => $category->slug, 'forumSubcategory' => $subcategory->slug, 'order' => 'popular']) }}', page: {{ $popularQuestions->currentPage() }}, lastPage: {{ $popularQuestions->lastPage() }}, itemSelector: '.forum-question', count: 20 });">
            @include('forum.components.list', ['questions' => $popularQuestions])
        </div>
    </x-block.titled-section>
</x-forum-layout>
