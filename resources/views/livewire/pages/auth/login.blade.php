<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6 animate-fade-in-up">
    <!-- Header -->
    <div class="text-center mb-10">
        <h2 class="font-display text-3xl font-extrabold text-brand-text mb-3 tracking-tight">Bon retour ! 👋</h2>
        <p class="text-slate-500 font-body text-base">Connectez-vous pour voir vos amis.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="space-y-6">
        <!-- Email Address -->
        <div class="group">
            <x-input-label for="email" :value="__('Email')" class="font-body font-bold text-slate-700 mb-1 group-focus-within:text-brand-primary transition-colors" />
            <div class="relative">
                <x-text-input wire:model="form.email" id="email" 
                    class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border-slate-200 focus:bg-white focus:border-brand-primary focus:ring-4 focus:ring-brand-primary/10 rounded-2xl transition-all duration-300 ease-out" 
                    type="email" name="email" required autofocus autocomplete="username" placeholder="exemple@email.com" />
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400 group-focus-within:text-brand-primary transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                    </svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="group">
            <x-input-label for="password" :value="__('Mot de passe')" class="font-body font-bold text-slate-700 mb-1 group-focus-within:text-brand-primary transition-colors" />
            <div class="relative">
                <x-text-input wire:model="form.password" id="password" 
                    class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border-slate-200 focus:bg-white focus:border-brand-primary focus:ring-4 focus:ring-brand-primary/10 rounded-2xl transition-all duration-300 ease-out"
                    type="password"
                    name="password"
                    required autocomplete="current-password" placeholder="••••••••" />
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                     <svg class="h-5 w-5 text-slate-400 group-focus-within:text-brand-primary transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember" class="inline-flex items-center cursor-pointer group select-none">
                <div class="relative flex items-center">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="peer h-5 w-5 rounded-lg border-2 border-slate-300 text-brand-primary focus:ring-offset-0 focus:ring-2 focus:ring-brand-primary/20 transition-all checked:bg-brand-primary checked:border-transparent">
                </div>
                <span class="ms-2.5 text-sm text-slate-600 font-body group-hover:text-brand-text transition-colors">{{ __('Rester connecté') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-brand-primary font-bold hover:text-blue-700 transition-colors relative group" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Oublié ?') }}
                    <span class="absolute -bottom-0.5 left-0 w-0 h-0.5 bg-current transition-all group-hover:w-full"></span>
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-4">
            <button type="submit" class="w-full relative group overflow-hidden bg-gradient-to-br from-brand-primary to-blue-600 text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-brand-primary/30 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-brand-primary/50 active:scale-[0.98]">
                <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out"></div>
                <span class="relative flex items-center justify-center gap-2 text-lg">
                    {{ __('Se connecter') }}
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </span>
            </button>
        </div>

        <!-- Register Link -->
        <div class="text-center pt-6">
            <p class="text-sm text-slate-500 font-body">
                Nouveau sur WagonMate ? 
                <a href="{{ route('register') }}" wire:navigate class="text-brand-primary font-bold hover:text-blue-700 transition-all ml-1 inline-flex items-center group">
                    Créer un compte
                    <svg class="w-4 h-4 ml-0.5 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </p>
        </div>
    </form>
</div>
