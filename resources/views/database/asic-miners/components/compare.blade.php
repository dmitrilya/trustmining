<x-block.titled-section x-data="{ tab: 'simmilar' }" :title="__('Compare with')">
    <x-slot:head>
        <div class="flex text-xs s m:text-sm">
            <button @click="tab = 'simmilar'"
                :class="tab === 'simmilar' ?
                    'bg-white/40 dark:bg-slate-900/40 shadow shadow-logo-color text-slate-800 dark:text-slate-200' :
                    'text-slate-500'"
                class="px-3 py-1 rounded-full transition">
                {{ __('Similar') }}
            </button>
            <button @click="tab = 'popular'"
                :class="tab === 'popular' ?
                    'bg-white/40 dark:bg-slate-900/40 shadow shadow-logo-color text-slate-800 dark:text-slate-200' :
                    'text-slate-500'"
                class="px-3 py-1 rounded-full transition">
                {{ __('Popular') }}
            </button>
        </div>
    </x-slot:head>

    <div itemscope itemtype="https://schema.org/ItemList" x-show="tab === 'simmilar'" x-transition:enter.duration.400ms>
        <meta itemprop="name" content="{{ __('Comparing with') . ' ' . __('Similar') }}" />
        <meta itemprop="itemListOrder" content="https://schema.org/ItemListOrderDescending" />

        @include('database.asic-miners.components.compare-carousel', [
            'asicModels' => $comparing['same_algo'],
            'characteristics' => [
                [
                    'name' => __('Speed'),
                    'value' => fn($model) => $model->maxRate . ' ' . $model->algorithm->measurement . '/s',
                ],
            ],
        ])
    </div>

    <div itemscope itemtype="https://schema.org/ItemList" x-show="tab === 'popular'" x-cloak x-transition:enter.duration.400ms>
        <meta itemprop="name" content="{{ __('Comparing with') . ' ' . __('Popular') }}" />
        <meta itemprop="itemListOrder" content="https://schema.org/ItemListOrderDescending" />

        @include('database.asic-miners.components.compare-carousel', [
            'asicModels' => $comparing['diff_algo'],
            'characteristics' => [
                [
                    'name' => __('Release'),
                    'value' => fn($model) => $model->release->locale(app()->getLocale())->translatedFormat('F Y'),
                ],
            ],
        ])
    </div>
</x-block.titled-section>
