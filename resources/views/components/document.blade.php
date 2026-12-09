@props(['path', 'name'])

<x-block.card {{ $attributes }}>
    <div class="flex items-center gap-2">
        <x-block.icon color="emerald">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 16 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M1 17V2a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a2 2 0 0 0-2 2Zm0 0a2 2 0 0 0 2 2h12M5 15V1m8 18v-4">
                </path>
            </svg>
        </x-block.icon>

        <div class="grow min-w-0">
            <div class="text-sm sm:text-base font-bold text-slate-800 dark:text-slate-200 truncate">{{ $name }}</div>

            <div class="flex">
                {{-- <a class="hover:underline text-slate-600 mr-4" target="_blank"
                    href="{{ route('document', ['path' => $path]) }}">
                    {{ __('Open') }}
                </a> --}}

                <a class="text-xs text-indigo-500 hover:text-indigo-600" download href="{{ $path }}">
                    {{ __('Download') }}
                </a>
            </div>
        </div>
    </div>
</x-block.card>
