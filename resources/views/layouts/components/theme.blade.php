<div class="flex cursor-pointer"
    x-data="{
        setTheme(newTheme) {
            if (this.theme === newTheme) return;
            this.theme = newTheme;
            
            axios.get(newTheme === 'light' 
                ? '{{ route('change-theme', ['theme' => 'light']) }}' 
                : '{{ route('change-theme', ['theme' => 'dark']) }}'
            );

            // 1. Меняем классы и на <html> (documentElement), и на <body>
            const isDark = newTheme === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.classList.toggle('light', !isDark);
            document.body.classList.toggle('dark', isDark);
            document.body.classList.toggle('light', !isDark);

            // 2. Пересоздаем meta theme-color для мгновенного обновления верха в Safari
            let meta = document.getElementById('theme-color-meta');
            if (meta) meta.remove();
            
            meta = document.createElement('meta');
            meta.id = 'theme-color-meta';
            meta.name = 'theme-color';
            meta.content = isDark ? '#0f172a' : '#ffffff';
            document.head.appendChild(meta);
        }
    }">

    <button aria-label="{{ __('Change theme to light') }}"
        :class="{
            'bg-primary-gradient text-white': theme == 'light',
            'bg-slate-100 hover:bg-slate-200 text-slate-800 dark:bg-slate-950 dark:hover:bg-slate-900 dark:text-slate-200': theme != 'light'
        }"
        class="p-1.5 rounded-l-xl border border-r-0 border-slate-300 dark:border-slate-700 text-xxs font-semibold"
        @click="setTheme('light')">
        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M12 5V3m0 18v-2M7.05 7.05 5.636 5.636m12.728 12.728L16.95 16.95M5 12H3m18 0h-2M7.05 16.95l-1.414 1.414M18.364 5.636 16.95 7.05M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
        </svg>
    </button>

    <button aria-label="{{ __('Change theme to dark') }}"
        :class="{
            'bg-primary-gradient text-white': theme == 'dark',
            'bg-slate-100 hover:bg-slate-200 text-slate-800 dark:bg-slate-950 dark:hover:bg-slate-900 dark:text-slate-200': theme != 'dark'
        }"
        class="p-1.5 rounded-r-xl border border-l-0 border-slate-300 dark:border-slate-700 text-xxs font-semibold"
        @click="setTheme('dark')">
        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M12 21a9 9 0 0 1-.5-17.986V3c-.354.966-.5 1.911-.5 3a9 9 0 0 0 9 9c.239 0 .254.018.488 0A9.004 9.004 0 0 1 12 21Z" />
        </svg>
    </button>
</div>
