<x-insight-layout :title="$title ?? __('meta.insight.title')" :description="__('meta.insight.description')" :header="$header ?? 'TM Insight'" itemtype="https://schema.org/WebPage" :itemname="'TM Insight ' . __('Home')">
    <div itemprop="mainEntity" itemscope itemtype="https://schema.org/ItemList">
        <meta itemprop="itemListOrder" content="https://schema.org/ItemListOrderDescending" />

        <div class="space-y-2 sm:space-y-4">
            @include('insight.components.content', [
                'title' => 'Articles',
                'model' => 'article',
                'items' => [$newArticles, $popularArticles],
                'route' => 'insight.content.get',
                'routeData' => [],
            ])

            @include('insight.components.content', [
                'title' => 'Posts',
                'model' => 'post',
                'items' => [$newPosts, $popularPosts],
                'route' => 'insight.content.get',
                'routeData' => [],
            ])

            @include('insight.components.content', [
                'title' => 'Videos',
                'model' => 'video',
                'items' => [$newVideos, $popularVideos],
                'route' => 'insight.content.get',
                'routeData' => [],
            ])
        </div>
    </div>
</x-insight-layout>
