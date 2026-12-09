@props(['disabled' => false, 'class' => '', 'max' => 40, 'value' => null, 'name'])

<div x-data="{ max: {{ $max }}, length: {{ mb_strlen($value) }} }"
    class="{{ $class }} flex py-1.5 px-3 block mt-1 w-full rounded-2xl shadow shadow-logo-color text-slate-800 bg-white dark:bg-slate-950 dark:text-slate-200 border-0 ring-1 ring-inset ring-slate-300 dark:ring-slate-700 focus-within:ring-indigo-500 dark:focus-within:ring-indigo-500">
    <textarea name="{{ $name }}" {{ $disabled ? 'disabled' : '' }} value="{{ $value }}" {{ $attributes }}
        class="w-full min-h-6 resize-none overflow-hidden bg-transparent border-0 p-0 focus:outline-none focus:ring-0"
        x-data="{
            resize() {
                $el.style.height = '0px';
                $el.style.height = $el.scrollHeight + 'px';
            }
        }" x-init="resize()"
        @input="resize();
            length = $el.value.length;
            if (length > max) validation['{{ $name }}'] = ['{{ __('Maximum character limit exceeded') }}'];
            else if (validation['{{ $name }}']) delete validation['{{ $name }}'];
        ">{{ $value }}</textarea>
    <div class="min-w-fit mt-1 ml-2 sm:ml-3 text-xxs sm:text-xs text-slate-600 dark:text-slate-400">
        <span :class="length > max ? 'text-red-600 dark:text-red-400' : ''" x-text="length" x-text="length"></span>/<span
            x-text="max"></span>
    </div>
</div>
