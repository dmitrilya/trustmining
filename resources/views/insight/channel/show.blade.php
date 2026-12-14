<x-insight-layout title="{{ $channel->name }} - {{ $channel->brief_description }} | TM Insight"
    description="{{ $channel->name }} - {{ $channel->description }} | TM Insight" :header="$channel->name" :channel="$channel" itemtype="https://schema.org/ProfilePage"
    :itemname="__('Channel') . ' ' . $channel->name">
    @include('insight.channel.components.info')

    @if (auth()->check() && auth()->user()->id == $channel->user_id)
        @include('insight.channel.components.menu')
    @endif

    @if ($newArticles->count())
        @include('insight.components.content', [
            'title' => 'Articles',
            'model' => 'article',
            'items' => [$newArticles, $popularArticles],
            'route' => 'insight.channel.content.get',
            'routeData' => ['channel' => $channel->slug],
        ])
    @endif

    @if ($newPosts->count())
        @include('insight.components.content', [
            'title' => 'Posts',
            'model' => 'post',
            'items' => [$newPosts, $popularPosts],
            'route' => 'insight.channel.content.get',
            'routeData' => ['channel' => $channel->slug],
        ])
    @endif

    @if ($newVideos->count())
        @include('insight.components.content', [
            'title' => 'Videos',
            'model' => 'video',
            'items' => [$newVideos, $popularVideos],
            'route' => 'insight.channel.content.get',
            'routeData' => ['channel' => $channel->slug],
        ])
    @endif

    @if ($series->where('contents_count', '>', 0)->count())
        <x-block.titled-section :title="trans_choice('insight.series', 2)">
            <div itemscope itemtype="https://schema.org/ItemList">
                <meta itemprop="itemListOrder" content="https://schema.org/ItemListOrderDescending" />

                @include('insight.components.carousel', [
                    'items' => $series->where('contents_count', '>', 0),
                    'blade' => 'insight.series.components.card',
                    'model' => 'series',
                ])
            </div>
        </x-block.titled-section>
    @endif
</x-insight-layout>
