<a class="block group" href="{{ route('forum.subcategory', ['forumCategory' => $category->slug, 'forumSubcategory' => $subcategory->slug]) }}">
    <x-block.card class="overflow-hidden">
        <div class="flex items-center justify-start gap-2 sm:gap-4">
            <div
                class="bg-white/40 dark:bg-slate-900/40 min-w-8 w-8 h-8 sm:min-w-12 sm:w-12 sm:h-12 rounded-full shadow shadow-logo-color flex items-center justify-center">
                @include('forum.components.svg.' . $subcategory->slug, [
                    'class' => 'text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-emerald-400 w-[60%] h-[60%]',
                ])
            </div>
            <div class="w-full overflow-hidden">
                <h3
                    class="whitespace-nowrap truncate text-xs xs:text-sm lg:text-base text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-emerald-400 font-bold">
                    {{ __($subcategory->name) }}
                </h3>

                <div class="flex items-center justify-end mt-1 sm:mt-2 gap-2 sm:gap-4">
                    @if ($subcategory->latestForumQuestion)
                        <div class="flex items-center">
                            <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z"
                                    clip-rule="evenodd" />
                            </svg>

                            <div class="date-transform text-xxs sm:text-xs text-slate-500 whitespace-nowrap ml-1 xs:ml-2"
                                data-date={{ $subcategory->latestForumQuestion->created_at }}></div>
                        </div>
                    @endif

                    <div class="flex items-center">
                        <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-6.616l-2.88 2.592C8.537 20.461 7 19.776 7 18.477V17H5a2 2 0 0 1-2-2V6Zm4 2a1 1 0 0 0 0 2h5a1 1 0 1 0 0-2H7Zm8 0a1 1 0 1 0 0 2h2a1 1 0 1 0 0-2h-2Zm-8 3a1 1 0 1 0 0 2h2a1 1 0 1 0 0-2H7Zm5 0a1 1 0 1 0 0 2h5a1 1 0 1 0 0-2h-5Z"
                                clip-rule="evenodd" />
                        </svg>

                        <p class="text-xxs sm:text-xs text-slate-500 ml-1 xs:ml-2">
                            {{ $subcategory->published_forum_questions_count }}</p>
                    </div>
                </div>
            </div>
        </div>
    </x-block.card>
</a>
