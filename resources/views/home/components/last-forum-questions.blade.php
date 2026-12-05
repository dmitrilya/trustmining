<x-block.card class="overflow-hidden">
    <x-font.card-caption class="p-2 sm:p-3">{{ __('Latest forum questions') }}</x-font.card-caption>

    <div class="divide-y divide-slate-300 dark:divide-slate-700">
        @foreach ($forumQuestions as $forumQuestion)
            <a class="block"
                href="{{ route('forum.question.show', [
                    'forumCategory' => $forumQuestion->forumSubcategory->forumCategory->slug,
                    'forumSubcategory' => $forumQuestion->forumSubcategory->slug,
                    'forumQuestion' => $forumQuestion->id . '-' . Str::slug($forumQuestion->theme),
                ]) }}">
                <div
                    class="px-2 sm:px-3 py-2 xs:py-3 group bg-slate-100 dark:bg-slate-950 hover:bg-slate-200 dark:hover:bg-slate-800">
                    <div class="mb-1.5 sm:mb-2 flex justify-between">
                        <div class="text-xxs sm:text-xs text-slate-600 dark:text-slate-400">
                            {{ __($forumQuestion->forumSubcategory->forumCategory->name) }}.
                            {{ __($forumQuestion->forumSubcategory->name) }}
                        </div>

                        <div class="text-right ml-3 sm:ml-5">
                            {{-- <div class="text-xxs sm:text-xs text-slate-500 whitespace-nowrap">
                                {{ __('Views') }}: <span>{{ $forumQuestion->views_count }}</span>
                            </div> --}}
                            <div class="text-xxs sm:text-xs text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                {{ __('Answers') }}:
                                <span>{{ $forumQuestion->moderated_forum_answers_count }}</span>
                            </div>
                        </div>
                    </div>

                    <h3
                        class="whitespace-nowrap truncate text-xs sm:text-sm lg:text-base text-slate-600 dark:text-slate-400 group-hover:text-slate-800 dark:group-hover:text-slate-200">
                        {{ $forumQuestion->theme }}
                    </h3>
                </div>
            </a>
        @endforeach
    </div>
</x-block.card>