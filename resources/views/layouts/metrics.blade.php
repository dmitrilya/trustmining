<x-app-layout title="{{ $attributes->get('title') }}" description="{{ $attributes->get('description') }}">
    <x-slot name="header">
        <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ $attributes->get('header') }}
        </h1>
    </x-slot>

    <x-block.base-container>
        <div class="lg:flex items-start gap-4">
            <div class="flex-1 min-w-0 lg:max-w-[calc(100%-336px)]">
                {{ $slot }}
            </div>

            <div x-data="{ showSidebar: window.matchMedia('(min-width: 1024px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1024px')" class="hidden lg:flex flex-col gap-4 w-xs max-w-xs">
                <template x-if="showSidebar">
                    <div class="flex flex-col gap-4 w-full">
                        @php
                            $coin = $attributes->get('coin');
                            $algoId = $coin->algorithm_id ?? \App\Models\Database\Algorithm::where('name', 'SHA-256')->value('id');
                            $model = \App\Models\Database\AsicModel::where('algorithm_id', $algoId)
                                ->withCount([
                                    'views' => function ($q) {
                                        $q->where('created_at', '>=', Carbon\Carbon::now()->subMonths(3));
                                    },
                                ])
                                ->orderByDesc('views_count')
                                ->first();
                        @endphp

                        @if ($model)
                            <div
                                class="bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 overflow-hidden shadow shadow-logo-color rounded-2xl p-2 sm:p-3">
                                <script src="{{ url('/') }}/build/assets/calculator-widjet.js" data-theme="dark" data-blocks="currency" data-model="{{ $model->slug }}"
                                    data-version="{{ $model->asicVersions()->value('hashrate') }}"></script>
                            </div>
                        @endif

                        <x-ai-kodex targetWidth="1024" />
                    </div>
                </template>
            </div>
        </div>
    </x-block.base-container>
</x-app-layout>
