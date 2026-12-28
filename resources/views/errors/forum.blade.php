<x-forum-layout noindex="true" :title='__("errors.forum.$code.question.title")'>
    @php
        $authId = null;
        $user = null;
        $ranks = config('forum.ranks');
        $answerPoints = config('forum.answer');
        $helpfulAnswerPoints = config('forum.like');
        $bestAnswerPoints = config('forum.best');
    @endphp

    <x-breadcrumbs.breadcrumbs>
        <x-breadcrumbs.breadcrumb position="1" :name="__('Forum')" />
    </x-breadcrumbs.breadcrumbs>

    <x-block.card x-data="{ open: false }">
        <h1 class="mb-2 sm:mb-4 lg:mb-6 text-sm xs:text-base sm:text-lg lg:text-xl text-slate-800 dark:text-slate-200 font-bold">
            {{ __("errors.forum.$code.question.title") }}
        </h1>

        @include('forum.components.author', [
            'id' => 1,
            'name' => __("errors.forum.$code.question.author"),
            'forumScore' => $code,
            'messages' => $code,
        ])

        <div class="mb-2 sm:mb-3 lg:mb-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-2 xs:gap-3 xl:gap-4">
            <div class="group relative rounded-2xl overflow-hidden flex items-center cursor-zoom-in">
                <div @click.self="$refs.image_preview.src = $el.nextElementSibling.src; open = true"
                    class="absolute w-full h-full bg-slate-900/50 opacity-0 group-hover:opacity-100 transition duration-300 rounded-2xl flex items-center justify-center">
                </div>
                <img src="/img/errors/{{ $code }}.webp" alt="error {{ $code }}" />
            </div>
        </div>

        <div class="text-xs sm:text-sm lg:text-base text-slate-600 dark:text-slate-400 whitespace-pre-line">
            {{ __("errors.forum.$code.question.text") }}</div>

        <div class="mt-2 sm:mt-4 flex justify-between">
            <div class="flex items-center">
                <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd"
                        d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z"
                        clip-rule="evenodd" />
                </svg>

                <div class="text-xxs sm:text-xs text-slate-500 whitespace-nowrap ml-1 xs:ml-2">
                    {{ now()->diffForHumans() }}
                </div>
                <meta itemprop="dateCreated" content="{{ $question->created_at }}">
            </div>
            <div class="flex items-center gap-2 sm:gap-4">
                <div class="flex items-center">
                    <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" width="24" height="24" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                            clip-rule="evenodd" />
                    </svg>

                    <p class="text-xxs sm:text-xs text-slate-500 ml-1 xs:ml-2">{{ $code }}</p>
                </div>

                <div class="flex items-center">
                    <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-6.616l-2.88 2.592C8.537 20.461 7 19.776 7 18.477V17H5a2 2 0 0 1-2-2V6Zm4 2a1 1 0 0 0 0 2h5a1 1 0 1 0 0-2H7Zm8 0a1 1 0 1 0 0 2h2a1 1 0 1 0 0-2h-2Zm-8 3a1 1 0 1 0 0 2h2a1 1 0 1 0 0-2H7Zm5 0a1 1 0 1 0 0 2h5a1 1 0 1 0 0-2h-5Z"
                            clip-rule="evenodd" />
                    </svg>

                    <p class="text-xxs sm:text-xs text-slate-500 ml-1 xs:ml-2">{{ $code }}</p>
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
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                    <img x-ref="image_preview" src="" alt="Image preview" class="max-h-full">
                </div>
            </div>
        </div>
    </x-block.card>

    @php
        $fakeAnswer = new \App\Models\Forum\ForumAnswer([
            'text' => __("errors.forum.$code.answer_1.text"),
            'images' => [],
            'files' => [],
        ]);
        $fakeAnswer->id = 0;
        $fakeAnswer->likes_count = $code;
        $fakeAnswer->created_at = now();

        $fakeUser = new \App\Models\User\User([
            'name' => 'Trust Mining Developers',
        ]);
        $fakeUser->id = 0;
        $fakeUser->forum_score = $code;
        $fakeUser->moderated_forum_answers_count = $code;

        $fakeAnswer->setRelation('user', $fakeUser);

        $fakeUser = new \App\Models\User\User([
            'name' => __("errors.forum.$code.comment.author"),
        ]);
        $fakeUser->id = 1;
        $fakeUser->forum_score = $code;
        $fakeUser->moderated_forum_answers_count = $code;

        $fakeComment = new \App\Models\Forum\ForumComment([
            'text' => __("errors.forum.$code.comment.text"),
            'images' => [],
            'files' => [],
        ]);
        $fakeComment->id = 0;
        $fakeComment->likes_count = $code;
        $fakeComment->created_at = now();

        $fakeComment->setRelation('user', $fakeUser);

        $fakeAnswer->setRelation('moderatedForumComments', collect([$fakeComment]));
    @endphp

    @include('forum.answer.show', ['answer' => $fakeAnswer, 'i' => 0])

    @php
        $fakeAnswer = new \App\Models\Forum\ForumAnswer([
            'text' => __("errors.forum.$code.answer_2.text"),
            'images' => [],
            'files' => [],
        ]);
        $fakeAnswer->id = 0;
        $fakeAnswer->likes_count = $code;
        $fakeAnswer->created_at = now();

        $fakeUser = new \App\Models\User\User([
            'name' => __("errors.forum.$code.answer_2.author"),
        ]);
        $fakeUser->id = 1;
        $fakeUser->forum_score = $code;
        $fakeUser->moderated_forum_answers_count = $code;

        $fakeAnswer->setRelation('user', $fakeUser);

        $fakeAnswer->setRelation('moderatedForumComments', collect());
    @endphp

    @include('forum.answer.show', ['answer' => $fakeAnswer, 'i' => 1])
</x-forum-layout>
