<x-block.card name="Top channels by views">
    @inject('channelService', 'App\Services\Insight\ChannelService')

    <div class="space-y-2 sm:space-y-4">
        @foreach ($channelService->getTopChannels() as $channel)
            <div itemscope itemtype="https://schema.org/Organization">
                @include('insight.components.channel', [
                    'name' => $channel->name,
                    'slug' => $channel->slug,
                    'logo' => $channel->logo,
                    'subscribers' => $channel->active_subscribers_count,
                    'sm' => true,
                    'clickable' => true,
                ])
            </div>
        @endforeach
    </div>
</x-block.card>
