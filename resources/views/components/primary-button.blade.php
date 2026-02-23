<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-3 bg-brand-primary border border-transparent rounded-[24px] font-bold font-body text-xs text-white uppercase tracking-widest hover:bg-blue-600 hover:scale-105 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-brand-primary focus:ring-offset-2 transition ease-in-out duration-300 shadow-lg shadow-brand-primary/30']) }}>
    {{ $slot }}
</button>
