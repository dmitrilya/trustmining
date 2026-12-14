<x-block.titled-section x-data="{ tab: 'simmilar' }" :title="__('Compare with')">
    <x-slot:head>
        <div class="flex text-xs s m:text-sm">
            <button @click="tab = 'simmilar'"
                :class="tab === 'simmilar' ?
                    'bg-slate-100 dark:bg-slate-800 shadow text-slate-600 dark:text-slate-400' :
                    'text-slate-500'"
                class="px-3 py-1 rounded-full transition">
                {{ __('Similar') }}
            </button>
            <button @click="tab = 'popular'"
                :class="tab === 'popular' ?
                    'bg-slate-100 dark:bg-slate-800 shadow text-slate-600 dark:text-slate-400' :
                    'text-slate-500'"
                class="px-3 py-1 rounded-full transition">
                {{ __('Popular') }}
            </button>
        </div>
    </x-slot:head>

    <div itemscope itemtype="https://schema.org/ItemList" x-show="tab === 'simmilar'" x-transition:enter.duration.400ms>
        <meta itemprop="name" content="{{ __('Comparing with') . ' ' . __('Similar') }}" />
        <meta itemprop="itemListOrder" content="https://schema.org/ItemListOrderDescending" />

        @include('database.asic-miners.compare-carousel', [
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

        @include('database.asic-miners.compare-carousel', [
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
