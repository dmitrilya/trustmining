@php
    $user = Auth::user();
    [$title, $description, $alt, $canonicalHref, $name] = (new App\Services\AdService())->getMetaData($ad);
@endphp

<x-metrics-layout :description="$description" :title="$title" :noindex="isset($moderation) ? 'true' : null" :canonical="$canonicalHref" :model="$ad->asicVersion->asicModel ?? null" :version="$ad->asicVersion->hashrate ?? null">
    <x-slot:og>
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ Storage::disk('public')->url($ad->preview) }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="product">
    </x-slot:og>

    <script src="https://api-maps.yandex.ru/v3/?apikey=edbdf37c-6677-43bf-8434-455e393b7362&lang=ru_RU"></script>

    @if ($ad->description || isset($moderation->data['description']))
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    @endif

    @include('ad.components.breadcrumbs')

    @include('banner.components.banner', ['group' => 1, 'number' => 1])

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
        @include('banner.components.banner', ['group' => 1, 'number' => 2])
        <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
            @include('banner.components.banner', ['group' => 2, 'number' => 1])
            @include('banner.components.banner', ['group' => 2, 'number' => 2])
        </div>

        @if ($ad->user->is_anchor)
            <x-widjets.your-company name="Is this an ad for your company?" class="sm:p-4 lg:p-6 lg:hidden" />

            <x-slot:rightSidebar>
                <x-widjets.your-company name="Is this an ad for your company?" />
            </x-slot:rightSidebar>
        @endif

        <x-block.big-card>
            @include('company.components.tf')
        </x-block.big-card>

        @if ($ad->adCategory->name == 'miners')
            @include('banner.components.banner', ['group' => 1, 'number' => 3])

            @if (isset($ads))
                <x-block.titled-section :title="__('Other offers') . ' ' . $ad->asicVersion->asicModel->name">
                    <x-carousel.carousel :items="$ads" blade="ad.components.card" model="ad" :big="true" />
                </x-block.titled-section>
            @endif

            <div class="lg:hidden flex justify-center gap-2 sm:gap-4">
                @include('banner.components.banner', ['group' => 2, 'number' => 3])
                @include('banner.components.banner', ['group' => 2, 'number' => 4])
            </div>

            @include('ad.components.faq')
        @endif
    @endif
</x-metrics-layout>
