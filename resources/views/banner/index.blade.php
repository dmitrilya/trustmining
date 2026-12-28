<x-app-layout :title="__('meta.banner.title')" :description="__('meta.banner.description')">
    <x-slot:header>
        <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">{{ __('meta.banner.header') }}</h1>
    </x-slot:header>

    <x-block.base-container>
        <div x-data="{
            screen: 430,
            template: 'home',
            availableWidth: 0,
            selectedBannerGroup: null,
        
            templates: @js($templates),
        
            previewBase: @js(route('banner.preview', ['template' => '__template__'])),
        
            get scale() {
                return Math.min(this.availableWidth / this.screen, 1);
            },
        
            get previewUrl() {
                return this.previewBase.replace('__template__', this.template);
            },
        
            get previewHeight() {
                return 900 * this.scale;
            },
        
            get activePreview() {
                return [...this.$refs.container.querySelectorAll('iframe')]
                    .find(iframe => iframe.dataset.template === this.template);
            },
        
            syncBannerGroup() {
                if (!this.selectedBannerGroup || !this.activePreview) return;
        
                this.activePreview.contentWindow.postMessage({
                    type: 'select-banner-group',
                    groupId: this.selectedBannerGroup
                }, window.location.origin);
            },
        
            selectBannerGroup(event) {
                if (event.origin !== window.location.origin) return;
        
                const iframe = [...this.$refs.container.querySelectorAll('iframe')]
                    .find(iframe => iframe.contentWindow === event.source);
        
                if (!iframe) return;
        
                if (event.data?.type === 'banner-group-ready') {
                    if (this.selectedBannerGroup !== null) {
                        iframe.contentWindow.postMessage({
                            type: 'select-banner-group',
                            groupId: this.selectedBannerGroup
                        }, window.location.origin);
                    }
        
                    return;
                }
        
                if (event.data?.type !== 'banner-group-select') return;
        
                this.selectedBannerGroup = Number(event.data.groupId);
            },
        
            init() {
                this.$nextTick(() => {
                    this.availableWidth = this.$refs.container.clientWidth;
                });
            }
        }" @resize.window="availableWidth = $refs.container.clientWidth" @message.window="selectBannerGroup($event)">
            <div class="max-w-2xl mx-auto">
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-2">
                    <template x-for="(item, key) in templates" :key="key">
                        <button type="button" @click="template = key; $nextTick(() => syncBannerGroup())"
                            class="px-2 py-2 sm:py-3 text-xs sm:text-sm rounded-2xl border transition duration-300"
                            :class="template === key ?
                                'text-indigo-500 bg-indigo-500/10 border-indigo-500/30' :
                                'bg-white/40 dark:bg-slate-900/40 border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200'">
                            <span x-text="item.name"></span>
                        </button>
                    </template>
                </div>

                <div class="mt-2 px-3 py-2 text-xs sm:text-sm text-slate-500 text-center">
                    <span x-text="templates[template].description"></span>
                </div>

                <div class="mt-3 flex p-1 bg-slate-50 dark:bg-slate-900 rounded-2xl w-full">
                    <template x-for="(width, device) in @js(['mobile' => 430, 'tablet' => 768, 'desktop' => 1440])" :key="device">
                        <button type="button" @click="screen = width" :class="screen === width ? 'bg-white dark:bg-slate-800 shadow-lg' : 'opacity-50'"
                            class="flex-1 py-1.5 text-xs text-slate-600 dark:text-slate-400 font-bold rounded-2xl transition">
                            <span
                                x-text="{
                        mobile: '{{ __('Mobile') }}',
                        tablet: '{{ __('Tablet') }}',
                        desktop: '{{ __('Desktop') }}'
                    }[device]"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="mt-4 sm:mt-6 grid grid-cols-1 lg:grid-cols-4 gap-2 sm:gap-4">
                <div x-ref="container" class="w-full overflow-hidden flex justify-center lg:col-span-3">
                    <div class="relative"
                        :style="{
                            width: (screen * scale) + 'px',
                            height: previewHeight + 'px'
                        }">
                        <template x-for="(item, key) in templates" :key="key">
                            <iframe :src="previewBase.replace('__template__', key)"
                                class="absolute top-0 left-0 border border-slate-300 dark:border-slate-700 rounded-2xl"
                                :class="template === key ? 'visible' : 'invisible'"
                                :style="{
                                    width: screen + 'px',
                                    height: '900px',
                                    transform: 'scale(' + scale + ')',
                                    transformOrigin: 'top left'
                                }"
                                :data-template="key" frameborder="0">
                            </iframe>
                        </template>
                    </div>
                </div>

                @include('banner.components.payment-processing')
            </div>
        </div>

        <x-block.titled-section :title="__('Media Kit')">
            <div class="space-y-2 sm:space-y-4">
                <x-block.big-card class="overflow-hidden p-0!">
                    <img src="/img/mediakit/ya-metrika.webp" alt="TrustMining mediakit Yandex metrika">
                </x-block.big-card>

                <x-block.big-card class="overflow-hidden p-0!">
                    <img src="/img/mediakit/ya-webmaster-impressions.webp" alt="TrustMining mediakit Yandex Webmaster impressions">
                </x-block.big-card>

                <x-block.big-card class="overflow-hidden p-0!">
                    <img src="/img/mediakit/ya-webmaster-clicks.webp" alt="TrustMining mediakit Yandex Webmaster clicks">
                </x-block.big-card>

                <x-block.big-card class="overflow-hidden p-0!">
                    <img src="/img/mediakit/ya-webmaster-average-position.webp" alt="TrustMining mediakit Yandex Webmaster average position">
                </x-block.big-card>
            </div>
        </x-block.titled-section>
    </x-block.base-container>
</x-app-layout>
