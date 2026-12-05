<x-block.card class="p-2 sm:p-3" x-data="{ show: false }">
    <x-font.card-caption>{{ __('Popular models') }}</x-font.card-caption>

    <div class="space-y-2 lg:space-y-3">
        @foreach ($asicModels->slice(0, 5) as $asicModel)
            <a href="{{ route('ads', ['adCategory' => 'miners', 'model' => $asicModel->slug]) }}" class="flex items-center group">
                <img src="{{ Storage::url('public/brands/' . $asicModel->asicBrand->name . '.webp') }}" alt="{{ $asicModel->asicBrand->name }}" class="w-5 mr-2">

                <p class="font-bold text-xs sm:text-sm text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-emerald-400">
                    {{ $asicModel->asicBrand->name }} {{ $asicModel->name }}
                </p>
            </a>
        @endforeach
    </div>

    <div x-show="show" x-collapse x-cloak class="space-y-2 lg:space-y-3 mt-2 lg:mt-3">
        @foreach ($asicModels->slice(5) as $asicModel)
            <a href="{{ route('ads', ['adCategory' => 'miners', 'model' => $asicModel->slug]) }}" class="flex items-center group">
                <img src="{{ Storage::url('public/brands/' . $asicModel->asicBrand->name . '.webp') }}" alt="{{ $asicModel->asicBrand->name }}"
                    class="w-5 mr-2">

                <p class="font-bold text-xs sm:text-sm text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-emerald-400">
                    {{ $asicModel->asicBrand->name }} {{ $asicModel->name }}
                </p>
            </a>
        @endforeach
    </div>

    <button @click="show = !show;" class="text-sm mt-3 text-indigo-500 hover:text-indigo-600"
        x-text="!show ? '{{ __('More') }}' : '{{ __('Hide') }}'"></button>
</x-block.card>