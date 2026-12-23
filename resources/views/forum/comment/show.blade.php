<div itemprop="comment" itemscope itemtype="https://schema.org/Comment" x-data="{ open: false }">
    @if ($authId && $authId == $comment->user_id)
        <div class="flex justify-end items-center mb-2 sm:mb-3">
            <div class="mr-2 text-xxs sm:text-xs lg:text-sm text-slate-500 flex items-center" @click="forumEdit($refs.comment_content)">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-7 lg:h-7 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 cursor-pointer" aria-hidden="true"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                </svg>
            </div>

            <div class="mr-2 text-xxs sm:text-xs lg:text-sm text-slate-500 flex items-center"
                @click="deleteHref = '{{ route('forum.comment.destroy', ['forumComment' => $comment->id]) }}'; $dispatch('open-modal', 'delete-modal')">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-7 lg:h-7 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 cursor-pointer" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" height="24" fill="none" viewBox="0 0 26 26">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" height="18.67px" stroke-width="1.5"
                        d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                </svg>
            </div>
        </div>
    @endif

    <div class="flex justify-between">
        @include('forum.components.author', [
            'id' => $comment->user->id,
            'name' => $comment->user->name,
            'forumScore' => $comment->user->forum_score,
            'messages' => $comment->user->moderated_forum_answers_count,
            'sm' => true,
        ])

        <div class="flex items-center">
            <svg class="w-3 h-3 xs:w-4 xs:h-4 text-slate-800 dark:text-slate-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                height="24" fill="currentColor" viewBox="0 0 24 24">
                <path fill-rule="evenodd"
                    d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z"
                    clip-rule="evenodd" />
            </svg>

            <div class="text-xxs sm:text-xs text-slate-500 whitespace-nowrap ml-1 xs:ml-2">
                {{ $comment->created_at->gt(now()->subWeek()) ? $comment->created_at->diffForHumans() : $comment->created_at->translatedFormat('j M, H:i') }}
            </div>
            <meta itemprop="dateCreated" content="{{ $comment->created_at }}">
        </div>
    </div>

    <div x-ref="comment_content">
        @if (count($comment->images))
            <div class="mb-2 sm:mb-3 lg:mb-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-2 xs:gap-3 xl:gap-4">
                @foreach ($comment->images as $image)
                    <div class="group relative rounded-2xl overflow-hidden flex items-center cursor-zoom-in">
                        <div @click.self="$refs.image_preview.src = $el.nextElementSibling.src; open = true"
                            class="absolute w-full h-full bg-slate-900/50 opacity-0 group-hover:opacity-100 transition duration-300 rounded-2xl flex items-center justify-center">
                        </div>
                        <img src="{{ Storage::url($image) }}" />
                    </div>
                @endforeach
            </div>
        @endif

        @if (count($comment->files))
            <div class="mb-2 sm:mb-3 lg:mb-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-2 xs:gap-3 xl:gap-4">
                @foreach ($comment->files as $file)
                    <x-document :path="Storage::url($file['path'])" :name="$file['name']"></x-document>
                @endforeach
            </div>
        @endif

        <div itemprop="text" class="text-xs lg:text-sm text-slate-600 dark:text-slate-400 whitespace-pre-line">{!! $comment->text !!}</div>
    </div>

    @if ($authId && $authId == $comment->user_id)
        <div class="hidden">
            @include('forum.comment.edit')
        </div>
    @endif

    <div style="display: none" x-show="open" tabindex="-1" aria-hidden="true"
        class="overflow-y-auto overflow-x-hidden flex justify-center items-center fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="bg-slate-900/50 dark:bg-slate-950/80 fixed inset-0 z-40"></div>
        <div class="relative p-2 sm:p-4 flex items-center justify-center w-full h-full max-w-max max-h-full z-50">
            <div class="relative place-items-center bg-white rounded-2xl overflow-hidden shadow h-full max-h-max dark:bg-slate-800" @click.away="open = false">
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
</div>
