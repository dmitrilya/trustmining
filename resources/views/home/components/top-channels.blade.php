<x-block.card class="p-2 sm:p-3">
    <x-font.card-caption>{{ __('Top channels') }}</x-font.card-caption>
        
    </h2>

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-1 gap-4">
        @foreach ($topChannels as $channel)
            @include('insight.components.channel-col')
        @endforeach
    </div>
</x-block.card>
