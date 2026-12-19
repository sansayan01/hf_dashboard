<?php
$effectiveUser = \App\Models\User::getEffectiveUser();
?>
{{-- Mobile bottom navigation (app-style) — visible below lg only --}}
<nav class="fixed bottom-0 inset-x-0 z-40 lg:hidden" style="padding-bottom: env(safe-area-inset-bottom);" aria-label="Mobile navigation">
    <div class="mx-3 mb-3 rounded-[26px] bg-white/95 dark:bg-[#131B3D]/95 backdrop-blur-xl border border-slate-200/80 dark:border-white/10 shadow-lift px-2 py-2 grid grid-cols-5 gap-1">

        @if($effectiveUser->hasPermission('dashboard.view'))
            <a href="{{ route('dashboard') }}"
                class="flex flex-col items-center justify-center gap-1 py-2 rounded-2xl transition-all active:scale-95 {{ request()->routeIs('dashboard') ? 'bg-[#0A0F24] dark:bg-white/10 text-white shadow-soft' : 'text-slate-400 dark:text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span class="text-[10px] font-bold leading-none">Home</span>
                <span class="w-1 h-1 rounded-full {{ request()->routeIs('dashboard') ? 'bg-[#E0A52E]' : 'bg-transparent' }}"></span>
            </a>
        @endif

        @if($effectiveUser->hasPermission('team.view'))
            <a href="{{ route('users.index') }}"
                class="flex flex-col items-center justify-center gap-1 py-2 rounded-2xl transition-all active:scale-95 {{ request()->routeIs('users.*') && !request()->routeIs('users.bin') && !request()->routeIs('users.staffIndex') ? 'bg-[#0A0F24] dark:bg-white/10 text-white shadow-soft' : 'text-slate-400 dark:text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
                <span class="text-[10px] font-bold leading-none">Team</span>
                <span class="w-1 h-1 rounded-full {{ request()->routeIs('users.*') && !request()->routeIs('users.bin') && !request()->routeIs('users.staffIndex') ? 'bg-[#E0A52E]' : 'bg-transparent' }}"></span>
            </a>
        @endif

        @if($effectiveUser->hasPermission('membership.view'))
            <a href="{{ route('membership.index') }}"
                class="flex flex-col items-center justify-center gap-1 py-2 rounded-2xl transition-all active:scale-95 {{ request()->routeIs('membership.*') ? 'bg-[#0A0F24] dark:bg-white/10 text-white shadow-soft' : 'text-slate-400 dark:text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                    </path>
                </svg>
                <span class="text-[10px] font-bold leading-none">Member</span>
                <span class="w-1 h-1 rounded-full {{ request()->routeIs('membership.*') ? 'bg-[#E0A52E]' : 'bg-transparent' }}"></span>
            </a>
        @endif

        @if($effectiveUser->hasPermission('finances.view'))
            <a href="{{ route('finances.index') }}"
                class="flex flex-col items-center justify-center gap-1 py-2 rounded-2xl transition-all active:scale-95 {{ (request()->routeIs('finances.*') || request()->routeIs('incomes.*') || request()->routeIs('expenses.*') || request()->routeIs('camp_records.*')) ? 'bg-[#0A0F24] dark:bg-white/10 text-white shadow-soft' : 'text-slate-400 dark:text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                <span class="text-[10px] font-bold leading-none">Finance</span>
                <span class="w-1 h-1 rounded-full {{ (request()->routeIs('finances.*') || request()->routeIs('incomes.*') || request()->routeIs('expenses.*') || request()->routeIs('camp_records.*')) ? 'bg-[#E0A52E]' : 'bg-transparent' }}"></span>
            </a>
        @endif

        <button type="button" onclick="toggleSidebar()" aria-label="Open navigation menu"
            class="flex flex-col items-center justify-center gap-1 py-2 rounded-2xl transition-all active:scale-95 text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
            <span class="text-[10px] font-bold leading-none">Menu</span>
            <span class="w-1 h-1 rounded-full bg-transparent"></span>
        </button>

    </div>
</nav>
