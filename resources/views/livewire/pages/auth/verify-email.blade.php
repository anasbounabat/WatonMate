<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="space-y-6 animate-fade-in-up">
    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="font-display text-2xl font-extrabold text-brand-text mb-3 tracking-tight">Vérifiez votre email 📧</h2>
        <p class="text-slate-500 font-body text-sm leading-relaxed">
            Merci de vous être inscrit ! Avant de commencer, pourriez-vous vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer ?
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="p-4 rounded-2xl bg-green-50 border border-green-100 text-green-700 text-sm font-medium animate-pulse-slow">
            {{ __('Un nouveau lien de vérification a été envoyé à l\'adresse email fournie lors de l\'inscription.') }}
        </div>
    @endif

    <div class="pt-2 space-y-4">
        <!-- Resend Button -->
        <button wire:click="sendVerification" class="w-full relative group overflow-hidden bg-gradient-to-br from-brand-primary to-blue-600 text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-brand-primary/30 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-brand-primary/50 active:scale-[0.98]">
             <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out"></div>
            <span class="relative flex items-center justify-center gap-2 text-lg">
                {{ __('Renvoyer l\'email') }}
                <svg class="w-5 h-5 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </span>
        </button>

        <!-- Logout Button -->
        <button wire:click="logout" class="w-full py-3.5 px-6 rounded-2xl border-2 border-slate-100 text-slate-500 font-bold hover:bg-slate-50 hover:text-brand-text hover:border-slate-200 transition-all duration-300">
            {{ __('Se déconnecter') }}
        </button>
    </div>
</div>
