<div itemprop="mainEntity" itemscope itemtype="https://schema.org/Organization">
    @if ($channel->banner)
        <img itemprop="image" src="{{ Storage::url($channel->banner) }}" alt="{{ $channel->name }} banner" class="w-full aspect-960/360 rounded-2xl mb-2 lg:mb-4">
    @endif

    <x-block.big-card :transparent="true">
        <div class="flex items-start justify-between mb-1 sm:mb-2">
            <div class="mb-2 sm:mb-4">
                @include('insight.components.channel', [
                    'name' => $channel->name,
                    'slug' => $channel->slug,
                    'logo' => $channel->logo,
                    'subscribers' => $channel->active_subscribers_count,
                    'sm' => true,
                ])
            </div>

            @if (!auth()->check())
                <x-buttons.primary-button @click="$dispatch('open-modal', 'login')">
                    {{ __('Subscribe') }}
                </x-buttons.primary-button>
            @elseif (auth()->user()->id != $channel->user_id)
                <div itemprop="potentialAction" itemscope itemtype="https://schema.org/FollowAction">
                    <x-buttons.primary-button itemprop="target"
                        @click="channelToggleSubscription($el, '{{ route('insight.channel.subscription', ['channel' => $channel->slug]) }}')">
                        {{ $channel->activeSubscribers()->wherePivot('user_id', auth()->user()->id)->exists()? __('Unsubscribe'): __('Subscribe') }}
                    </x-buttons.primary-button>
                </div>
            @else
                <a href="{{ route('insight.channel.edit', ['channel' => $channel->slug]) }}"
                    class="text-xxs sm:text-xs lg:text-sm text-slate-500 flex items-center">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-7 lg:h-7 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 cursor-pointer"
                        aria-hidden="true" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                    </svg>
                </a>
            @endif
        </div>

        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mb-2 lg:mb-4">
            {{ $channel->brief_description }}
        </p>

        <p itemprop="description" class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 whitespace-pre-line">
            {{ $channel->description }}</p>
    </x-block.big-card>
</div>
