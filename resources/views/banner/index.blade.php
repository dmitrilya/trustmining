<x-app-layout :title="__('meta.about.title')" :description="__('meta.about.description')">
    <x-slot name="header">
        <h1 class="font-bold text-xl text-slate-800 dark:text-slate-200 leading-tight">{{ __('meta.banner.header') }}</h1>
    </x-slot>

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
        
            selectBannerGroup(event) {
                if (event.origin !== window.location.origin) return;
                if (event.source !== this.$refs.preview.contentWindow) return;
                if (event.data?.type !== 'banner-group-select') return;
        
                this.selectedBannerGroup = Number(event.data.groupId);
            },
        
            syncBannerGroup() {
                if (this.selectedBannerGroup === null) return;
        
                this.$refs.preview.contentWindow.postMessage({
                    type: 'select-banner-group',
                    groupId: this.selectedBannerGroup
                }, window.location.origin);
            },
        
            init() {
                this.$nextTick(() => {
                    this.availableWidth = this.$refs.container.clientWidth;
                });
            }
        }" @resize.window="availableWidth = $refs.container.clientWidth" @message.window="selectBannerGroup($event)">
            <div class="max-w-xl mx-auto">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <template x-for="(item, key) in templates" :key="key">
                        <button type="button" @click="template = key"
                            class="px-2 py-2 sm:py-3 text-xs sm:text-sm font-bold rounded-2xl border transition duration-300"
                            :class="template === key ?
                                'text-indigo-500 bg-indigo-500/10 border-indigo-500/30' :
                                'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-400 opacity-60'">
                            <span x-text="item.name"></span>
                        </button>
                    </template>
                </div>

                <div class="mt-2 px-3 py-2 text-xs sm:text-sm text-slate-500 text-center">
                    <span x-text="templates[template].description"></span>
                </div>

                <div class="mt-3 flex p-1 bg-slate-50 dark:bg-slate-900 rounded-2xl w-full">
                    <template x-for="(width, device) in @js($screens)" :key="device">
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

            <div class="mt-4 sm:mt-6">
                <div x-ref="container" class="w-full overflow-hidden flex justify-center">
                    <div class="relative"
                        :style="{
                            width: (screen * scale) + 'px',
                            height: previewHeight + 'px'
                        }">
                        <iframe :src="previewUrl" class="absolute top-0 left-0 border border-slate-300 dark:border-slate-700 rounded-2xl"
                            :style="{
                                width: screen + 'px',
                                height: '900px',
                                transform: 'scale(' + scale + ')',
                                transformOrigin: 'top left'
                            }"
                            @load="syncBannerGroup()" x-ref="preview" frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </x-block.base-container>
</x-app-layout>
