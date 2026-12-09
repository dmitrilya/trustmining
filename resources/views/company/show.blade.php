<x-app-layout :title="__('meta.company.show.title', ['name' => $company->name])" :description="__('meta.company.show.description', ['name' => $company->name])">
    <script src="https://api-maps.yandex.ru/v3/?apikey=edbdf37c-6677-43bf-8434-455e393b7362&lang=ru_RU"></script>
    @php
        $auth = Auth::user();
        $user = $company->user;
        $card = $company->card;
    @endphp

    <x-block.base-container class="space-y-2 sm:space-y-4">
        @include('shop.components.about')

        @if (isset($moderation))
            @include('moderation.components.buttons')

            @include('company.components.company', [
                'isModeration' => true,
                'images' => ['changed' => isset($moderation->data['images']), 'data' => $moderation->data['images'] ?? $company->images],
                'documents' => ['changed' => isset($moderation->data['documents']), 'data' => $moderation->data['documents'] ?? $company->documents],
                'video' => ['changed' => isset($moderation->data['video']), 'data' => $moderation->data['video'] ?? $company->video],
                'logo' => ['changed' => isset($moderation->data['logo']), 'data' => $moderation->data['logo'] ?? $company->logo],
                'bg_logo' => ['changed' => isset($moderation->data['bg_logo']), 'data' => $moderation->data['bg_logo'] ?? $company->bg_logo],
                'site' => ['changed' => isset($moderation->data['site']), 'data' => $moderation->data['site'] ?? $company->site],
            ])
        @endif

        @if (!isset($moderation))
            <x-block.big-card>
                @include('company.components.tf')
            </x-block.big-card>
        @endif

        @include('company.components.company', [
            'isModeration' => false,
            'images' => ['changed' => false, 'data' => $company->images],
            'documents' => ['changed' => false, 'data' => $company->documents],
            'video' => ['changed' => false, 'data' => $company->video],
        ])
    </x-block.base-container>
</x-app-layout>
