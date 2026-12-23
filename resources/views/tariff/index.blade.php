<x-app-layout :title="__('meta.tariff.index.title')" :description="__('meta.tariff.index.description')">
    <x-block.base-container>
        <div class="max-w-5xl mx-auto px-2 py-4 sm:p-6 lg:p-8">
            <div class="mt-4 md:mt-6 lg:mt-8 py-4 sm:py-6 lg:py-8 mb-4 sm:mb-6 lg:mb-8 text-center">
                <div class="text-slate-800 dark:text-slate-200 font-black text-lg sm:text-xl md:text-3xl lg:text-4xl mb-2 sm:mb-4 lg:mb-6">
                    {{ __('Pricing plans for teams of all sizes') }}</div>
                <div class="max-w-3xl mx-auto text-slate-600 dark:text-slate-400 sm:text-lg lg:text-xl">
                    {{ __('Choose a tariff plan according to your company request. For all questions, please contact support') }}
                </div>
            </div>
        </div>

        @include('tariff.components.tariffs')
    </x-block.base-container>
</x-app-layout>
