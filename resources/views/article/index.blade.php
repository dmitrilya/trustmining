<x-app-layout :title="__('meta.blog.title')" :description="__('meta.blog.description')">
    <x-slot name="header">
        <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('Blog') }}
        </h1>
    </x-slot>

    <x-block.base-container>
        @include('article.components.list')
    </x-block.base-container>
</x-app-layout>
