<nav class="fixed top-0 w-full h-[48px] bg-white/80 dark:bg-[#1E1E1E]/80 backdrop-blur-xl border-b border-black/5 dark:border-white/5 z-50 flex justify-center items-center text-xs">
    <div class="w-full max-w-[980px] px-5 flex justify-between items-center h-full">
        <!-- Logo -->
        <a href="{{ route('dashboard') }}" class="font-semibold text-[17px] tracking-tight hover:opacity-80 transition text-brand-text dark:text-white">
            WagonMate
        </a>

        <!-- Links -->
        <div class="hidden md:flex gap-6">
            <a href="{{ route('snapmap') }}" class="text-brand-secondary hover:text-brand-text dark:text-gray-400 dark:hover:text-white transition {{ request()->routeIs('snapmap') ? 'text-brand-text dark:text-white' : '' }}">SnapMap</a>
            <a href="{{ route('live-traffic') }}" class="text-brand-secondary hover:text-brand-text dark:text-gray-400 dark:hover:text-white transition {{ request()->routeIs('live-traffic') ? 'text-brand-text dark:text-white' : '' }}">Trafic</a>
            <a href="{{ route('social') }}" class="text-brand-secondary hover:text-brand-text dark:text-gray-400 dark:hover:text-white transition {{ request()->routeIs('social') ? 'text-brand-text dark:text-white' : '' }}">Social</a>
            <a href="{{ route('messages') }}" class="text-brand-secondary hover:text-brand-text dark:text-gray-400 dark:hover:text-white transition {{ request()->routeIs('messages') ? 'text-brand-text dark:text-white' : '' }}">Messages</a>
            <a href="{{ route('profile') }}" class="text-brand-secondary hover:text-brand-text dark:text-gray-400 dark:hover:text-white transition {{ request()->routeIs('profile') ? 'text-brand-text dark:text-white' : '' }}">Profil</a>
        </div>

        <!-- Mobile Menu Triger (Simple Mock) -->
        <div class="md:hidden">
            <button class="text-brand-text">☰</button>
        </div>
    </div>
</nav>
