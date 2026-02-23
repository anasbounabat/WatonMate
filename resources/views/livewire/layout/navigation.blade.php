<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-white shadow-soft sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20"> <!-- Increased height for better proportions -->
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('snapmap') }}" wire:navigate class="transform hover:scale-105 transition duration-300">
                        <!-- Custom Text Logo for Bubble Minimalist -->
                        <span class="font-display text-3xl text-brand-primary drop-shadow-sm">Wagon<span class="text-brand-text">Mate</span></span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-12 sm:flex items-center">
                    <!-- Dashboard -->


                    <!-- SnapMap -->
                    <x-nav-link :href="route('snapmap')" :active="request()->routeIs('snapmap')" wire:navigate class="rounded-xl px-4 py-2 hover:bg-brand-bg transition-colors duration-300 font-body {{ request()->routeIs('snapmap') ? 'bg-brand-bg text-brand-primary font-bold' : 'text-gray-500 hover:text-brand-primary' }}">
                        {{ __('SnapMap') }}
                    </x-nav-link>

                    <!-- Traffic -->
                    <x-nav-link :href="route('live-traffic')" :active="request()->routeIs('live-traffic')" wire:navigate class="rounded-xl px-4 py-2 hover:bg-brand-bg transition-colors duration-300 font-body {{ request()->routeIs('live-traffic') ? 'bg-brand-bg text-brand-primary font-bold' : 'text-gray-500 hover:text-brand-primary' }}">
                        {{ __('Trafic') }}
                    </x-nav-link>

                    <!-- Social -->
                    <x-nav-link :href="route('social')" :active="request()->routeIs('social')" wire:navigate class="rounded-xl px-4 py-2 hover:bg-brand-bg transition-colors duration-300 font-body {{ request()->routeIs('social') ? 'bg-brand-bg text-brand-primary font-bold' : 'text-gray-500 hover:text-brand-primary' }}">
                        {{ __('Social') }}
                    </x-nav-link>
                    
                    <!-- Messages -->
                    <x-nav-link :href="route('messages')" :active="request()->routeIs('messages')" wire:navigate class="rounded-xl px-4 py-2 hover:bg-brand-bg transition-colors duration-300 font-body {{ request()->routeIs('messages') ? 'bg-brand-bg text-brand-primary font-bold' : 'text-gray-500 hover:text-brand-primary' }}">
                        {{ __('Messages') }}
                    </x-nav-link>

                    <!-- Profile -->
                    <x-nav-link :href="route('profile')" :active="request()->routeIs('profile')" wire:navigate class="rounded-xl px-4 py-2 hover:bg-brand-bg transition-colors duration-300 font-body {{ request()->routeIs('profile') ? 'bg-brand-bg text-brand-primary font-bold' : 'text-gray-500 hover:text-brand-primary' }}">
                        {{ __('Profil') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border-2 border-transparent text-sm leading-4 font-bold rounded-[20px] text-gray-700 bg-brand-bg hover:bg-white hover:border-brand-bg focus:outline-none transition ease-in-out duration-300 font-body shadow-sm">
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 text-brand-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Wrapper for dropdown to have rounded corners and shadow -->
                        <div class="rounded-2xl p-1">
                            <!-- Authentication -->
                            <button wire:click="logout" class="w-full text-start">
                                <x-dropdown-link class="rounded-xl hover:bg-red-50 text-red-600 font-medium font-body hover:text-red-700">
                                    {{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </button>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-full text-gray-500 hover:text-brand-primary hover:bg-brand-bg focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur-xl border-t border-gray-100 rounded-b-[30px] shadow-lg">
        <div class="pt-4 pb-4 space-y-2 px-4">

            <x-responsive-nav-link :href="route('snapmap')" :active="request()->routeIs('snapmap')" wire:navigate class="rounded-xl font-body">
                {{ __('SnapMap') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('live-traffic')" :active="request()->routeIs('live-traffic')" wire:navigate class="rounded-xl font-body">
                {{ __('Trafic') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('social')" :active="request()->routeIs('social')" wire:navigate class="rounded-xl font-body">
                {{ __('Social') }}
            </x-responsive-nav-link>
             <x-responsive-nav-link :href="route('messages')" :active="request()->routeIs('messages')" wire:navigate class="rounded-xl font-body">
                {{ __('Messages') }}
            </x-responsive-nav-link>
             <x-responsive-nav-link :href="route('profile')" :active="request()->routeIs('profile')" wire:navigate class="rounded-xl font-body">
                {{ __('Profil') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-6 border-t border-gray-100">
            <div class="px-6 flex items-center space-x-3">
                 <div class="bg-brand-primary/10 p-2 rounded-full">
                    <svg class="h-6 w-6 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                 </div>
                 <div>
                    <div class="font-bold text-base text-brand-text font-display" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                    <div class="font-medium text-sm text-gray-500 font-body">{{ auth()->user()->email }}</div>
                 </div>
            </div>

            <div class="mt-4 space-y-1 px-4">
                <button wire:click="logout" class="w-full text-start">
                    <x-responsive-nav-link class="text-red-600 rounded-xl hover:bg-red-50 font-medium font-body">
                        {{ __('Déconnexion') }}
                    </x-responsive-nav-link>
                </button>
            </div>
        </div>
    </div>
</nav>
