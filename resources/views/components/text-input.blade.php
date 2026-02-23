@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-200 focus:border-brand-primary focus:ring-brand-primary/50 rounded-[20px] shadow-sm py-3 px-4 font-body text-brand-text placeholder-gray-400 bg-gray-50 focus:bg-white transition-all duration-300']) }}>
