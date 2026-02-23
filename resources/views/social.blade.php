<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-bold text-3xl text-brand-text leading-tight drop-shadow-sm">
            {{ __('Social & Amis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-[45px] shadow-soft border-4 border-gray-50 overflow-hidden p-8">
                <livewire:social-page />
            </div>
        </div>
    </div>
</x-app-layout>
