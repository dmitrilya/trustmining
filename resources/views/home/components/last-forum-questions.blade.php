<x-block.card class="overflow-hidden" name="Latest forum questions">
    <div class="flex flex-col gap-2">
        @include('forum.components.list', ['questions' => $forumQuestions])
    </div>
</x-block.card>
