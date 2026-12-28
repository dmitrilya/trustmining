@php
    $isPreview = $attributes->get('preview');
@endphp

<x-app-layout :title="$attributes->get('title')" :description="$attributes->get('description')" :preview="$isPreview">
    <x-slot:header>
        <div class="flex justify-end">
            <a class="mr-1 xs:mr-2" href="{{ route('forum.question.mine') }}">
                <x-buttons.secondary-button class="bg-secondary-gradient dark:text-slate-800">{{ __('My questions') }}</x-buttons.secondary-button>
            </a>
            <a class="" href="{{ route('forum.question.create') }}">
                <x-buttons.primary-button>
                    {{ __('New question') }}
                </x-buttons.primary-button>
            </a>
        </div>
    </x-slot:header>

    <x-block.base-container :class="$isPreview ? 'banners-preview' : ''">
        <div class="lg:grid grid-cols-12 gap-4 items-start relative" x-data="{ showSidebar: window.matchMedia('(min-width: 1024px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1024px')">
            <template x-if="showSidebar">
                <div class="hidden lg:flex flex-col lg:col-span-3 xl:col-span-2 gap-4">
                    <x-widjets.voting :category="\App\Enums\VotingCategory::best_hosting" type="widjet" />

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'sm'])
                        @include('banner.components.preview', ['size' => 'sm'])
                    @else
                        @include('banner.components.banner', ['group' => 3, 'number' => 1])
                        @include('banner.components.banner', ['group' => 3, 'number' => 2])
                    @endif
                </div>
            </template>

            <div class="lg:col-span-6 xl:col-span-7 lg:col-start-4 xl:col-start-3 space-y-2 sm:space-y-4">
                {{ $slot }}
            </div>

            <template x-if="showSidebar">
                <div class="hidden lg:flex flex-col lg:col-span-3 gap-4">
                    {{ $sidebar ?? null }}

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'md'])
                        @include('banner.components.preview', ['size' => 'md'])
                    @else
                        @include('banner.components.banner', ['group' => 2, 'number' => 1])
                        @include('banner.components.banner', ['group' => 2, 'number' => 2])
                    @endif

                    @if ($newQuestions->count())
                        <x-block.card>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <x-font.card-name class="mb-0!">{{ __('New posts') }}</x-font.card-name>

                                <a href="{{ route('forum.question.index') }}"
                                    class="whitespace-nowrap text-xs sm:text-sm text-indigo-500 hover:text-indigo-600">
                                    {{ __('View all') }}
                                </a>
                            </div>

                            <div class="flex flex-col space-y-2">
                                @foreach ($newQuestions as $newQuestion)
                                    @include('forum.components.question', ['question' => $newQuestion, 'withoutInfo' => true])
                                @endforeach
                            </div>
                        </x-block.card>
                    @endif

                    @if ($isPreview)
                        @include('banner.components.preview', ['size' => 'md'])
                        @include('banner.components.preview', ['size' => 'md'])
                    @else
                        @include('banner.components.banner', ['group' => 2, 'number' => 3])
                        @include('banner.components.banner', ['group' => 2, 'number' => 4])
                    @endif

                    @if ($btc = App\Models\Database\Coin::where('abbreviation', 'btc')->first())
                        <x-widjets.voting :category="\App\Enums\VotingCategory::coin_rate_prediction" :candidate="$btc" type="widjet" />
                    @endif
                </div>
            </template>
        </div>
    </x-block.base-container>
</x-app-layout>
