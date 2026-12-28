<x-forum-layout title="{{ $question->theme }}" description="{{ str($question->text)->stripTags()->limit(150) }}">
    @php
        $authId = Auth::id();
        $ranks = config('forum.ranks');
        $answerPoints = config('forum.answer');
        $helpfulAnswerPoints = config('forum.like');
        $bestAnswerPoints = config('forum.best');
        $notificationAnswerId = request()->answer;
    @endphp

    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :href="route('forum')" :name="__('Forum')" />
        <x-breadcrumbs.breadcrumb position="2" :href="route('forum.category', ['forumCategory' => $category->slug])" :name="__($category->name)" />
        <x-breadcrumbs.breadcrumb position="3" :href="route('forum.category', ['forumCategory' => $category->slug, 'forumSubcategory' => $subcategory->slug])" :name="__($subcategory->name)" />
        <x-breadcrumbs.breadcrumb position="4" :name="str($question->theme)->limit(20)" />
    </x-breadcrumbs.breadcrumbs>

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

    @if ($similarQuestions->count())
        <x-slot:sidebar>
            <x-block.card name="Similar posts">
                <div class="flex flex-col space-y-2">
                    @foreach ($similarQuestions as $similarQuestion)
                        @include('forum.components.question', ['question' => $similarQuestion])
                    @endforeach
                </div>
            </x-block.card>
        </x-slot:sidebar>
    @endif

    <div itemscope itemtype="https://schema.org/Question" class="space-y-2 sm:space-y-4" x-data="{ deleteHref: null }" x-init="if ('{{ $notificationAnswerId !== null }}' == 1) {
        let answer = document.querySelector('#answer-{{ $notificationAnswerId }}');
        answer.scrollIntoView({ behavior: 'smooth' });
        answer.classList.add('animate-scrolling-highlight')
    }">
        <x-block.card x-data="{ open: false }">
            <meta itemprop="about" content="{{ __($category->name) }}. {{ __($subcategory->name) }}">

            <h1 itemprop="name" class="mb-2 sm:mb-4 lg:mb-6 text-sm xs:text-base sm:text-lg lg:text-xl text-slate-800 dark:text-slate-200 font-bold">
                {{ __($question->theme) }}
            </h1>

            @include('forum.components.author', [
                'id' => $question->user->id,
                'name' => $question->user->name,
                'forumScore' => $question->user->forum_score,
                'messages' => $question->user->moderated_forum_answers_count,
            ])

            @if (count($question->images))
                <div class="mb-2 sm:mb-3 lg:mb-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-2 xs:gap-3 xl:gap-4">
                    @foreach ($question->images as $image)
                        <div class="group relative rounded-2xl overflow-hidden flex items-center cursor-zoom-in">
                            <div @click.self="$refs.image_preview.src = $el.nextElementSibling.src; open = true"
                                class="absolute w-full h-full bg-slate-900/50 opacity-0 group-hover:opacity-100 transition duration-300 rounded-2xl flex items-center justify-center">
                            </div>
                            <img src="{{ Storage::url($image) }}" />
                        </div>
                    @endforeach
                </div>
            @endif

            @if (count($question->files))
                <div class="mb-2 sm:mb-3 lg:mb-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-2 xs:gap-3 xl:gap-4">
                    @foreach ($question->files as $file)
                        <x-document :path="Storage::url($file['path'])" :name="$file['name']"></x-document>
                    @endforeach
                </div>
            @endif

            <div itemprop="text" class="text-xs sm:text-sm lg:text-base text-slate-600 dark:text-slate-400 whitespace-pre-line">{!! $question->text !!}</div>

            <div class="mt-2 sm:mt-4 flex justify-between">
                <div class="flex items-center">
                    <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z"
                            clip-rule="evenodd" />
                    </svg>

                    <div class="text-xxs sm:text-xs text-slate-500 whitespace-nowrap ml-1 xs:ml-2">
                        {{ $question->created_at->gt(now()->subWeek()) ? $question->created_at->diffForHumans() : $question->created_at->translatedFormat('j M, H:i') }}
                    </div>
                    <meta itemprop="dateCreated" content="{{ $question->created_at }}">
                </div>
                <div class="flex items-center gap-2 sm:gap-4">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" width="24" height="24"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                clip-rule="evenodd" />
                        </svg>

                        <p class="text-xxs sm:text-xs text-slate-500 ml-1 xs:ml-2">{{ $question->views_count }}</p>
                    </div>

                    <div class="flex items-center">
                        <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-6.616l-2.88 2.592C8.537 20.461 7 19.776 7 18.477V17H5a2 2 0 0 1-2-2V6Zm4 2a1 1 0 0 0 0 2h5a1 1 0 1 0 0-2H7Zm8 0a1 1 0 1 0 0 2h2a1 1 0 1 0 0-2h-2Zm-8 3a1 1 0 1 0 0 2h2a1 1 0 1 0 0-2H7Zm5 0a1 1 0 1 0 0 2h5a1 1 0 1 0 0-2h-5Z"
                                clip-rule="evenodd" />
                        </svg>

                        <p class="text-xxs sm:text-xs text-slate-500 ml-1 xs:ml-2">{{ $question->moderatedForumAnswers->count() }}</p>
                    </div>
                </div>
            </div>

            <div style="display: none" x-show="open" tabindex="-1" aria-hidden="true"
                class="overflow-y-auto overflow-x-hidden flex justify-center items-center fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="bg-slate-900/50 dark:bg-slate-950/80 fixed inset-0 z-40"></div>
                <div class="relative p-2 sm:p-4 flex items-center justify-center w-full h-full max-w-max max-h-full z-50">
                    <div class="relative place-items-center bg-white rounded-2xl overflow-hidden shadow h-full max-h-max dark:bg-slate-800"
                        @click.away="open = false">
                        <button @click="open = false" type="button"
                            class="absolute top-1 right-1 text-slate-600 bg-transparent hover:text-slate-600 rounded-2xl text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-slate-700 dark:hover:text-slate-200">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                        <img x-ref="image_preview" src="" alt="Image preview" class="max-h-full">
                    </div>
                </div>
            </div>
        </x-block.card>

        <x-block.card class="p-0! overflow-hidden">
            @if (!Auth::user())
                <div class="flex flex-col items-center justify-center w-full h-full p-2 sm:p-4 lg:p-6">
                    <p class="mb-3 sm:mb-5 text-slate-600 dark:text-slate-400 text-xs sm:text-sm lg:text-base">
                        {{ __('Please log in to leave a reply') }}</p>
                    <x-buttons.primary-button @click="$dispatch('open-modal', 'login')">{{ __('Sign in') }}</x-buttons.primary-button>
                </div>
            @else
                @include('forum.answer.create')
            @endif
        </x-block.card>

        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.banner', ['group' => 2, 'number' => 1])
            @include('banner.components.banner', ['group' => 2, 'number' => 2])
        </div>

        @foreach ($question->moderatedForumAnswers as $i => $answer)
            @include('forum.answer.show')

            @switch($i)
                @case(1)
                    @include('banner.components.banner', ['group' => 1, 'number' => 2])
                @break

                @case(3)
                    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
                        @include('banner.components.banner', ['group' => 3, 'number' => 1])
                        @include('banner.components.banner', ['group' => 3, 'number' => 2])
                    </div>
                @break

                @case(5)
                    @include('banner.components.banner', ['group' => 1, 'number' => 3])
                @break

                @case(7)
                    <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
                        @include('banner.components.banner', ['group' => 2, 'number' => 3])
                        @include('banner.components.banner', ['group' => 2, 'number' => 4])
                    </div>
                @break
            @endswitch
        @endforeach

        <x-modal name="delete-modal" focusable>
            <form method="post" :action="deleteHref" class="p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg text-slate-800 dark:text-slate-200">
                    {{ __('Are you sure?') }}
                </h2>

                <div class="mt-6 flex justify-end">
                    <x-buttons.secondary-button x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-buttons.secondary-button>

                    <x-buttons.danger-button class="ml-3">
                        {{ __('Delete') }}
                    </x-buttons.danger-button>
                </div>
            </form>
        </x-modal>
    </div>
</x-forum-layout>
