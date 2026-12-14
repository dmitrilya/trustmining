@php
    $user = Auth::user();
    [$title, $description, $alt, $canonicalHref, $name] = (new App\Services\AdService())->getMetaData($ad);
@endphp

<x-app-layout :description="$description" :title="$title" :noindex="isset($moderation) ? 'true' : null" :canonical="$canonicalHref">
    <x-slot name="og">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ Storage::disk('public')->url($ad->preview) }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="product">
    </x-slot>

    <script src="https://api-maps.yandex.ru/v3/?apikey=edbdf37c-6677-43bf-8434-455e393b7362&lang=ru_RU"></script>

    @if ($ad->description || isset($moderation->data['description']))
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    @endif

    <x-block.base-container>
        @include('ad.components.breadcrumbs')

        <div class="xl:flex items-start gap-4">
            <div class="flex-1 min-w-0 xl:max-w-[calc(100%-336px)] space-y-2 sm:space-y-4">
                @if (isset($moderation))
                    @include('moderation.components.buttons', ['withUniqueCheck' => true])

                    @include('ad.components.ad', [
                        'isModeration' => true,
                        'preview' => ['changed' => isset($moderation->data['preview']), 'data' => $moderation->data['preview'] ?? $ad->preview],
                        'images' => ['changed' => isset($moderation->data['images']), 'data' => $moderation->data['images'] ?? $ad->images],
                        'price' => ['changed' => isset($moderation->data['price']), 'data' => $moderation->data['price'] ?? $ad->price],
                        'coin' => [
                            'changed' => isset($moderation->data['coin_Id']),
                            'data' => isset($moderation->data['coin_Id'])
                                ? DB::table('coins')->where('id', $moderation->data['coin_id'])->first('abbreviation')->abbreviation
                                : $ad->coin->abbreviation,
                        ],
                        'with_vat' => ['changed' => isset($moderation->data['with_vat']), 'data' => $moderation->data['with_vat'] ?? $ad->with_vat],
                        'props' => ['changed' => isset($moderation->data['props']), 'data' => $moderation->data['props'] ?? $ad->props],
                        'adDescription' => [
                            'changed' => isset($moderation->data['description']),
                            'data' => $moderation->data['description'] ?? $ad->description,
                        ],
                    ])
                @endif

                @include('ad.components.ad', [
                    'isModeration' => false,
                    'preview' => ['changed' => false, 'data' => $ad->preview],
                    'images' => ['changed' => false, 'data' => $ad->images],
                    'price' => ['changed' => false, 'data' => $ad->price],
                    'coin' => ['changed' => false, 'data' => $ad->coin->abbreviation],
                    'with_vat' => ['changed' => false, 'data' => $ad->with_vat],
                    'props' => ['changed' => false, 'data' => $ad->props],
                    'adDescription' => ['changed' => false, 'data' => $ad->description],
                ])

                @if (!isset($moderation))
                    @if ($ad->user->is_anchor)
                        <x-widjets.your-company name="Is this an ad for your company?" class="sm:p-4 lg:p-6 xl:hidden" />
                    @endif

                    <x-block.big-card>
                        @include('company.components.tf')
                    </x-block.big-card>

                    @if ($ad->adCategory->name == 'miners')
                        @if (isset($ads))
                            <x-block.titled-section :title="__('Other offers') . ' ' . $ad->asicVersion->asicModel->name">
                                <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" :big="true" />
                            </x-block.titled-section>
                        @endif

                        @include('ad.components.faq')
                    @endif
                @endif
            </div>

            <div x-data="{ showSidebar: window.matchMedia('(min-width: 1280px)').matches }" x-init="if (!showSidebar) window.initLazyComponent($data, '1280px')" class="hidden xl:flex flex-col gap-4 w-xs max-w-xs">
                <template x-if="showSidebar">
                    <div class="flex flex-col gap-4 w-full">
                        @if ($ad->adCategory->name == 'miners')
                            <x-block.card>
                                <script src="{{ env('APP_URL') }}/build/assets/calculator-widjet.js" data-theme="dark" data-blocks="additional-params,currency,coins"
                                    data-model="{{ $ad->asicVersion->asicModel->slug }}" data-version="{{ $ad->asicVersion->hashrate }}"></script>
                            </x-block.card>
                        @endif

                        @if ($ad->user->is_anchor)
                            <x-widjets.your-company name="Is this an ad for your company?" />
                        @endif

                        <x-ai-kodex targetWidth="1280" />
                    </div>
                </template>
            </div>
        </div>
    </x-block.base-container>
</x-app-layout>
