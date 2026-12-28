<form @submit.prevent="sendMessage({{ $chatId }}, $el)" x-data="{ text: '{{ isset($message) ? $message : '' }}', range: null }"
    @keypress="if ($event.ctrlKey && $event.code == 'Enter') sendMessage({{ $chatId }}, $el);">
    <div class="w-full border border-slate-300 rounded-b-2xl bg-slate-50 dark:bg-slate-900 dark:border-slate-700">
        <div class="px-4 py-2 bg-white rounded-t-2xl dark:bg-slate-950">
            <input type="hidden" name="message" :value="text">
            <pre required id="text" aria-placeholder="{{ __('Your message...') }}" x-ref="message" contenteditable="true"
                class="cursor-text whitespace-normal resize-none w-full px-0 text-slate-800 dark:text-slate-200 bg-white border-0 dark:bg-slate-950 focus:ring-0 focus-visible:ring-0 focus-visible:outline-none dark:placeholder-slate-400"
                style="min-height: 96px" @input="text = $el.innerHTML; range = saveRange()" @keyup="range = saveRange()" @mouseup="range = saveRange()"
                @touchend="range = saveRange()" @paste="e => formatPaste($el, e)" x-init="$el.innerHTML = `{{ $message }}`;
                $watch('text', text => { if ($el.innerHTML !== text) $el.innerHTML = text })"></pre>
        </div>
        <div class="flex items-center justify-between p-2 border-t dark:border-slate-700" x-data="{ files: 0, photos: 0 }">
            <div class="flex ps-0 space-x-1">
                <label for="input-file-chat"
                    class="inline-flex justify-center items-center p-1 xs:p-2 text-slate-600 rounded-2xl cursor-pointer hover:text-slate-800 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-700">
                    <input id="input-file-chat" name="files[]" class="hidden" type="file" accept=".pdf,.doc,.docx" multiple
                        @change="if ($el.files.length > 3) {$el.value=null;return pushToastAlert('{{ __('validation.max.array', ['max' => 3]) }}', 'error')};files = $el.files.length">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" viewBox="0 0 12 20">
                        <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                            d="M1 6v8a5 5 0 1 0 10 0V4.5a3.5 3.5 0 1 0-7 0V13a2 2 0 0 0 4 0V6" />
                    </svg>
                    <span class="sr-only">Attach file</span>
                </label>

                <label for="input-image-chat"
                    class="inline-flex justify-center items-center p-1 xs:p-2 text-slate-600 rounded-2xl cursor-pointer hover:text-slate-800 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-700">
                    <input id="input-image-chat" name="images[]" class="hidden" type="file" accept=".png,.jpg,.jpeg,.webp" multiple
                        @change="if ($el.files.length > 10) {$el.value=null;return pushToastAlert('{{ __('validation.max.array', ['max' => 10]) }}', 'error')};photos = $el.files.length">
                    <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 18">
                        <path
                            d="M18 0H2a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2Zm-5.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm4.376 10.481A1 1 0 0 1 16 15H4a1 1 0 0 1-.895-1.447l3.5-7A1 1 0 0 1 7.468 6a.965.965 0 0 1 .9.5l2.775 4.757 1.546-1.887a1 1 0 0 1 1.618.1l2.541 4a1 1 0 0 1 .028 1.011Z" />
                    </svg>
                    <span class="sr-only">Upload image</span>
                </label>

                <x-dropdown align="bottom" width="auto">
                    <x-slot:trigger>
                        <button type="button" data-dropdown-placement="top"
                            class="inline-flex justify-center items-center p-1 xs:p-2 text-slate-600 rounded-2xl cursor-pointer hover:text-slate-800 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-700">
                            <span>&#128516</span>
                            <span class="sr-only">Add emoji</span>
                        </button>
                    </x-slot:trigger>

                    <x-slot:content>
                        <div class="px-2 py-1 grid grid-cols-5 h-60 overflow-y-auto emoji-container"
                            @click="e => {if (e.target.classList.contains('chat-emoji')) insertEmoji(range, $refs.message, e.target.innerHTML);}">
                            @include('chat.components.emoji')
                        </div>
                    </x-slot:content>
                </x-dropdown>

                <div class="flex flex-col justify-center ml-2">
                    <div class="text-xxs sm:text-xs text-slate-500" style="display: none" x-show="files > 0">
                        {{ __('File') }}: <span class="text-slate-600 dark:text-slate-400" x-text="files"></span>
                    </div>
                    <div class="text-xxs sm:text-xs text-slate-500" style="display: none" x-show="photos > 0">
                        {{ __('Photo') }}: <span class="text-slate-600 dark:text-slate-400" x-text="photos"></span>
                    </div>
                </div>
            </div>

            <button type="submit" id="send_button"
                class="inline-flex items-center py-2.5 px-4 text-xs text-center text-white bg-indigo-600 rounded-2xl focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-700 hover:bg-indigo-700">
                {{ __('Send') }}
            </button>
        </div>
    </div>
</form>
