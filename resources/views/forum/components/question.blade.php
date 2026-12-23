<a class="group forum-question"
    href="{{ route('forum.question.show', [
        'forumCategory' => $question->forumSubcategory->forumCategory->slug,
        'forumSubcategory' => $question->forumSubcategory->slug,
        'forumQuestion' => $question->id . '-' . Str::slug($question->theme),
    ]) }}">
    <x-block.card class="overflow-hidden" name="{{ __($question->forumSubcategory->forumCategory->name) }}. {{ __($question->forumSubcategory->name) }}"
        :smallName="true">
        <h3
            class="whitespace-nowrap truncate text-xs xs:text-sm lg:text-base text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-emerald-400 font-bold">
            {{ $question->theme }}
        </h3>

        @if (!isset($withoutInfo))
            <div class="flex justify-between items-center mt-2">
                <div class="flex items-center">
                    <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z"
                            clip-rule="evenodd" />
                    </svg>

                    <div class="text-xxs sm:text-xs text-slate-500 whitespace-nowrap ml-1 xs:ml-2">{{ $question->created_at->gt(now()->subWeek()) ? $question->created_at->diffForHumans() : $question->created_at->translatedFormat('j M Y') }}</div>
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

                        <p class="text-xxs sm:text-xs text-slate-500 ml-1 xs:ml-2">{{ $question->moderated_forum_answers_count }}</p>
                    </div>
                </div>
            </div>
        @endif
    </x-block.card>
</a>
