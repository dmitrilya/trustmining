<x-insight-layout :title="$title ?? __('meta.insight.title')" :description="__('meta.insight.description')" :header="$header ?? 'TM Insight'" :preview="true">
    <div class="space-y-2 sm:space-y-4">
        @include('banner.components.preview-responsive')

        @include('insight.components.content', [
            'title' => 'Articles',
            'model' => 'article',
            'items' => [$newArticles, $popularArticles],
            'route' => 'insight.content.get',
            'routeData' => [],
        ])

        @include('banner.components.preview-responsive')

        @include('insight.components.content', [
            'title' => 'Posts',
            'model' => 'post',
            'items' => [$newPosts, $popularPosts],
            'route' => 'insight.content.get',
            'routeData' => [],
        ])

        @include('banner.components.preview-responsive')
        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'md'])
            @include('banner.components.preview', ['size' => 'md'])
        </div>

        @include('insight.components.content', [
            'title' => 'Videos',
            'model' => 'video',
            'items' => [$newVideos, $popularVideos],
            'route' => 'insight.content.get',
            'routeData' => [],
        ])

        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'sm'])
            @include('banner.components.preview', ['size' => 'sm'])
        </div>
        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.preview', ['size' => 'md'])
            @include('banner.components.preview', ['size' => 'md'])
        </div>
    </div>

    @include('banner.components.template-script')
</x-insight-layout>
