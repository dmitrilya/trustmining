<x-insight-layout title="{{ $channel->name }} - {{ $channel->brief_description }} | TM Insight"
    description="{{ $channel->name }} - {{ $channel->description }} | TM Insight" :header="$channel->name" :channel="$channel" noindex="true">
    @include('insight.channel.components.info')
    @include('insight.channel.components.menu')

    @if ($articles->count())
        <x-block.titled-section :title="__('Delayed articles')">
            @include('insight.components.carousel', [
                'items' => $articles,
                'blade' => 'insight.article.components.card',
                'model' => 'article',
            ])
        </x-block.titled-section>
    @endif

    @if ($posts->count())
        <x-block.titled-section :title="__('Delayed posts')">
            @include('insight.components.carousel', [
                'items' => $posts,
                'blade' => 'insight.post.components.card',
                'model' => 'post',
            ])
        </x-block.titled-section>
    @endif

    @if ($videos->count())
        <x-block.titled-section :title="__('Delayed videos')">
            @include('insight.components.carousel', [
                'items' => $videos,
                'blade' => 'insight.video.components.card',
                'model' => 'video',
            ])
        </x-block.titled-section>
    @endif
</x-insight-layout>
