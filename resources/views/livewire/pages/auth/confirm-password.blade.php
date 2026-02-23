<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $password = '';

    /**
     * Confirm the current user's password.
     */
    public function confirmPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->validate([
            'email' => Auth::user()->email,
            'password' => $this->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        session(['auth.password_confirmed_at' => time()]);

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6 animate-fade-in-up">
    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="font-display text-2xl font-extrabold text-brand-text mb-3 tracking-tight">Accès Sécurisé 🔒</h2>
        <p class="text-slate-500 font-body text-sm leading-relaxed">
            C'est une zone sécurisée de l'application. Veuillez confirmer votre mot de passe pour continuer.
        </p>
    </div>

    <form wire:submit="confirmPassword" class="space-y-6">
        <!-- Password -->
        <div class="group">
            <x-input-label for="password" :value="__('Mot de passe')" class="font-body font-bold text-slate-700 mb-1 group-focus-within:text-brand-primary transition-colors" />
            <div class="relative">
                <x-text-input wire:model="password" id="password" 
                    class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border-slate-200 focus:bg-white focus:border-brand-primary focus:ring-4 focus:ring-brand-primary/10 rounded-2xl transition-all duration-300 ease-out" 
                    type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400 group-focus-within:text-brand-primary transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <div class="pt-4">
            <button type="submit" class="w-full relative group overflow-hidden bg-gradient-to-br from-brand-primary to-blue-600 text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-brand-primary/30 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-brand-primary/50 active:scale-[0.98]">
                <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out"></div>
                <span class="relative flex items-center justify-center gap-2 text-lg">
                    {{ __('Confirmer') }}
                     <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </button>
        </div>
    </form>
</div>
