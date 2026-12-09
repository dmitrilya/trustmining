<x-block.big-card data-comment_id="{{ $comment->id }}">
    @include('insight.components.comments.author-date')

    <div class="text-sm text-slate-600 dark:text-slate-400 mb-3">
        {!! nl2br(e($comment->text)) !!}
    </div>

    <div x-data="{
        showReply: false,
    }" class="text-xs text-slate-500">
        @include('insight.components.comments.reactions-send_reply')

        @if ($comment->replies->count())
            @include('insight.components.comments.replies')
        @endif
    </div>
</x-block.big-card>
