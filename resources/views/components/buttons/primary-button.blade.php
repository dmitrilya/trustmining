<button {{ $attributes->merge(['type' => 'submit', 'class' => 'items-center px-4 py-2 bg-primary-gradient rounded-2xl font-extrabold text-xs sm:text-sm text-white uppercase tracking-widest hover:opacity-90 focus:outline-none focus:opacity-90']) }}>
    {{ $slot }}
</button>
