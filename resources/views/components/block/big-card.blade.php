<x-block.card {{ $attributes->merge(['class' => 'sm:p-4 lg:p-6 shadow-md']) }}>
    @if (isset($head))
        <x-slot:head>{{ $head }}</x-slot:head>
    @endif

    {{ $slot }}
</x-block.card>
