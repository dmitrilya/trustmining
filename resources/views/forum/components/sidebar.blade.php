<div class="w-full mt-4 sm:mt-6 lg:mt-0 space-y-4 sm:space-y-6 col-span-1">
    @if (isset($similarQuestions) && !empty($similarQuestions))
        <div
            class="w-full bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 overflow-hidden shadow shadow-logo-color rounded-2xl">
            <h2
                class="mb-1 sm:mb-3 p-2 xs:p-3 md:p-4 xs:text-lg sm:text-xl text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 font-bold">
                {{ __('Similar posts') }}
            </h2>

            <div class="divide-y divide-slate-300 dark:divide-slate-700">
                @foreach ($similarQuestions as $similarQuestion)
                    <a class="block"
                        href="{{ route('forum.question.show', [
                            'forumCategory' => $similarQuestion->forumSubcategory->forumCategory->slug,
                            'forumSubcategory' => $similarQuestion->forumSubcategory->slug,
                            'forumQuestion' => $similarQuestion->id . '-' . Str::slug($similarQuestion->theme),
                        ]) }}">
                        <div class="p-2 xs:p-3 md:p-4 group hover:bg-slate-200 dark:hover:bg-slate-950">
                            <div class="mb-1.5 sm:mb-2 text-xxs sm:text-xs lg:text-sm text-slate-500">
                                {{ __($similarQuestion->forumSubcategory->forumCategory->name) }}.
                                {{ __($similarQuestion->forumSubcategory->name) }}
                            </div>

                            <h3
                                class="whitespace-nowrap truncate text-xs sm:text-sm lg:text-base text-slate-600 dark:text-slate-400 group-hover:text-slate-800 dark:group-hover:text-slate-200 font-bold">
                                {{ $similarQuestion->theme }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if (isset($newQuestions) && !empty($newQuestions))
        <div
            class="w-full bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 overflow-hidden shadow shadow-logo-color rounded-2xl">
            <h2
                class="mb-1 sm:mb-3 p-2 xs:p-3 md:p-4 xs:text-lg sm:text-xl text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 font-bold">
                {{ __('New posts') }}
            </h2>

            <div class="divide-y divide-slate-300 dark:divide-slate-700">
                @foreach ($newQuestions as $newQuestion)
                    <a class="block"
                        href="{{ route('forum.question.show', [
                            'forumCategory' => $newQuestion->forumSubcategory->forumCategory->slug,
                            'forumSubcategory' => $newQuestion->forumSubcategory->slug,
                            'forumQuestion' => $newQuestion->id . '-' . Str::slug($newQuestion->theme),
                        ]) }}">
                        <div class="p-2 xs:p-3 md:p-4 group hover:bg-slate-200 dark:hover:bg-slate-950">
                            <div class="mb-1.5 sm:mb-2 text-xxs sm:text-xs lg:text-sm text-slate-500">
                                {{ __($newQuestion->forumSubcategory->forumCategory->name) }}.
                                {{ __($newQuestion->forumSubcategory->name) }}
                            </div>

                            <h3
                                class="whitespace-nowrap truncate text-xs sm:text-sm lg:text-base text-slate-600 dark:text-slate-400 group-hover:text-slate-800 dark:group-hover:text-slate-200 font-bold">
                                {{ $newQuestion->theme }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
