<x-block.titled-section x-data="{ tab: 'new' }" :title="__($title)">
    <x-slot:head>
        <div class="flex text-xs s m:text-sm">
            <button @click="tab = 'new'"
                :class="tab === 'new' ?
                    'bg-white/40 dark:bg-slate-900/40 shadow shadow-logo-color text-slate-800 dark:text-slate-200' :
                    'text-slate-500'"
                class="px-3 py-1 rounded-full transition">
                {{ __('New') }}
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

    <div itemprop="itemListElement" itemscope itemtype="https://schema.org/ItemList" x-show="tab === 'new'"
        x-transition:enter.duration.400ms>
        <meta itemprop="name" content="{{ __($title) . ' ' . __('New') }}" />
        <meta itemprop="itemListOrder" content="https://schema.org/ItemListOrderDescending" />

        @include('insight.components.carousel', [
            'items' => $items[0],
            'blade' => "insight.{$model}.components.card",
            'endpoint' => route($route, array_merge($routeData, ['type' => $model, 'order' => 'new'])),
        ])
    </div>

    <div itemprop="itemListElement" itemscope itemtype="https://schema.org/ItemList" x-show="tab === 'popular'" x-cloak
        x-transition:enter.duration.400ms>
        <meta itemprop="name" content="{{ __($title) . ' ' . __('Popular') }}" />
        <meta itemprop="itemListOrder" content="https://schema.org/ItemListOrderDescending" />

        @include('insight.components.carousel', [
            'items' => $items[1],
            'blade' => "insight.{$model}.components.card",
            'endpoint' => route($route, array_merge($routeData, ['type' => $model, 'order' => 'popular'])),
        ])
    </div>
</x-block.titled-section>
