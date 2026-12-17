@props(['name' => 'Frequently Asked Questions'])

<x-block.titled-section :title="__($name)">
    <div itemscope itemtype="https://schema.org/FAQPage" class="in-[.banners-preview]:opacity-25 max-w-3xl mx-auto space-y-2" x-data="{ active: null }">
        {{ $slot }}
    </div>
</x-block.titled-section>
