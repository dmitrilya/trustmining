<x-app-layout>
    <x-block.base-container>
        @php
            $auth = Auth::user();
        @endphp

        @if (isset($moderation))
            @include('moderation.components.buttons')

            <div class="bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 overflow-hidden shadow shadow-logo-color rounded-2xl p-2 sm:p-4 md:p-6 mb-6">
                <div class="grid gap-6">
                    <img src="{{ Storage::disk('private')->temporaryUrl($moderation->data['images'][0], now()->addSeconds(2)) }}"
                        class="w-full">
                    <img src="{{ Storage::disk('private')->temporaryUrl($moderation->data['images'][1], now()->addSeconds(2)) }}"
                        class="w-full">
                    <img src="{{ Storage::disk('private')->temporaryUrl($moderation->data['images'][2], now()->addSeconds(2)) }}"
                        class="w-full">
                </div>
            </div>
        @endif
    </x-block.base-container>
</x-app-layout>
