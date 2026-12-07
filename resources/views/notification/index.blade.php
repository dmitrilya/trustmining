<x-app-layout :title="__('meta.notification.title')" :description="__('meta.notification.description')">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                {{ __('Notifications') }}
            </h1>

            <x-filters.header-filters :withoutSort="true"></x-filters.header-filters>
        </div>
    </x-slot>

    <x-block.base-container>
        @include('notification.components.list')
    </x-block.base-container>
</x-app-layout>
