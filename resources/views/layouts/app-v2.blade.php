<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, maximum-scale=5.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0E1626">
    <title>{{ config('app.name', 'HF Management') }} - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])

    <script>
        // Apply the saved theme before paint to avoid a flash.
        if (localStorage.getItem('color-theme') === 'dark' ||
            (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        html {
            -webkit-tap-highlight-color: transparent;
        }

        .hf-shell-bg {
            background:
                radial-gradient(1100px 480px at 85% -10%, rgb(201 162 39 / 0.07), transparent 60%),
                radial-gradient(900px 460px at -10% 8%, rgb(79 70 229 / 0.06), transparent 55%),
                rgb(var(--hf-canvas));
        }

        .dark .hf-shell-bg {
            background:
                radial-gradient(1100px 480px at 85% -10%, rgb(201 162 39 / 0.08), transparent 60%),
                radial-gradient(900px 460px at -10% 8%, rgb(79 70 229 / 0.12), transparent 55%),
                rgb(var(--hf-canvas));
        }

        .hf-sidebar {
            background:
                radial-gradient(720px 300px at 50% -10%, rgb(201 162 39 / 0.14), transparent 65%),
                radial-gradient(500px 260px at 110% 100%, rgb(79 70 229 / 0.22), transparent 60%),
                linear-gradient(180deg, #0D1830 0%, #081120 55%, #060C16 100%);
            border-right: 1px solid rgb(255 255 255 / 0.07);
            box-shadow: 12px 0 32px -16px rgb(6 12 22 / 0.45);
        }

        .hf-nav-scroll {
            scrollbar-width: none;
        }

        .hf-nav-scroll::-webkit-scrollbar {
            display: none;
        }

        .hf-topbar {
            background: rgb(var(--hf-surface) / 0.82);
            backdrop-filter: blur(16px);
        }

        @supports not (backdrop-filter: blur(1px)) {
            .hf-topbar {
                background: rgb(var(--hf-surface));
            }
        }

        .hf-sheet-enter {
            animation: hfSheetUp 240ms cubic-bezier(0.22, 1, 0.36, 1);
        }
    </style>
    @yield('css')
</head>

<body class="hf-app h-full">
    @include('layouts.partials.icon-sprite')

    <div class="hf-shell-bg min-h-dvh">
        <!-- ================= Desktop sidebar ================= -->
        <aside
            class="hf-sidebar fixed inset-y-0 left-0 z-50 hidden w-[272px] flex-col border-r border-white/5 lg:flex">
            <div class="flex h-[72px] shrink-0 items-center gap-3 px-5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/[0.06] ring-1 ring-gold/40 shadow-[0_8px_20px_-8px_rgb(201_162_39/0.5)]">
                    <img src="{{ asset('img/hf_gold_logo.png') }}" alt="Humanity Foundation"
                        class="h-8 w-8 object-contain" style="mix-blend-mode: screen;">
                </span>
                <span class="min-w-0">
                    <span class="block font-display text-[16px] font-bold leading-none tracking-tight text-white">
                        Humanity
                    </span>
                    <span class="mt-1.5 block text-[9px] font-bold uppercase tracking-[0.26em] text-gold/80">
                        Foundation
                    </span>
                </span>
                <span class="ml-auto rounded-full border border-white/10 bg-white/5 px-2 py-1 text-[8px] font-bold uppercase tracking-[0.16em] text-white/45">
                    MIS
                </span>
            </div>

            <div class="hf-nav-scroll flex-1 overflow-y-auto px-3 pb-4 pt-5">
                <x-ui.nav-list theme="dark" />
            </div>

            <div class="shrink-0 border-t border-white/[0.06] p-3">
                <a href="{{ route('users.show', $effectiveUser) }}"
                    class="flex items-center gap-3 rounded-2xl border border-white/[0.07] bg-white/[0.04] px-3 py-2.5 transition hover:bg-white/[0.08]">
                    <span class="rounded-full ring-2 ring-gold/50">
                        <x-ui.avatar :name="$effectiveUser->profile->full_name ?? $effectiveUser->employee_id" size="sm"
                            :src="$effectiveUser->profile && $effectiveUser->profile->profile_picture
                                ? $effectiveUser->profile->getProfilePictureUrl()
                                : null" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-[13px] font-semibold text-white">
                            {{ $effectiveUser->profile->full_name ?? 'User' }}
                        </span>
                        <span class="block truncate text-[10px] font-medium uppercase tracking-wider text-white/40">
                            {{ $effectiveUser->getDesignationLabel() }}
                        </span>
                    </span>
                    <span
                        class="rounded-full bg-gold/15 px-2 py-1 text-[9px] font-extrabold uppercase tracking-wider text-gold ring-1 ring-gold/25">
                        {{ strtoupper($effectiveUser->salary_mode ?? 'tab') }}
                    </span>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="mt-1.5">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] font-semibold text-white/45 transition hover:bg-rose-500/10 hover:text-rose-300">
                        <x-icon name="arrow-right-on-rectangle" size="sm" />
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= Main column ================= -->
        <div class="flex min-h-dvh flex-col lg:pl-[272px]">
            <!-- Mobile app bar -->
            <header class="hf-topbar sticky top-0 z-40 border-b border-line/80 shadow-[0_8px_24px_-16px_rgb(11_18_32/0.25)] lg:hidden">
                <div class="flex h-[62px] items-center justify-between px-4">
                    <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[13px] bg-gradient-to-br from-[#16233C] to-[#0B1526] ring-1 ring-gold/50 shadow-md">
                            <img src="{{ asset('img/hf_gold_logo.png') }}" alt="" class="h-6 w-6 object-contain"
                                style="mix-blend-mode: screen;">
                        </span>
                        <span class="min-w-0 leading-tight">
                            <span class="block text-[8.5px] font-extrabold uppercase tracking-[0.2em] text-amber-600 dark:text-gold">
                                Humanity Foundation
                            </span>
                            <span class="block truncate font-display text-[15px] font-bold tracking-tight text-ink">
                                @yield('header_title', 'Dashboard')
                            </span>
                        </span>
                    </a>

                    <div class="flex shrink-0 items-center gap-1.5">
                        <button type="button" data-hf-theme-toggle
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface text-muted shadow-sm transition active:bg-surface-2"
                            aria-label="Toggle theme">
                            <x-icon name="sun" size="md" class="hf-theme-sun" />
                            <x-icon name="moon" size="md" class="hf-theme-moon hidden" />
                        </button>
                        <a href="{{ route('users.show', $effectiveUser) }}" class="ml-0.5 rounded-full ring-2 ring-gold/50">
                            <x-ui.avatar :name="$effectiveUser->profile->full_name ?? $effectiveUser->employee_id" size="sm"
                                :src="$effectiveUser->profile && $effectiveUser->profile->profile_picture
                                    ? $effectiveUser->profile->getProfilePictureUrl()
                                    : null" />
                        </a>
                    </div>
                </div>
            </header>

            <!-- Desktop top bar -->
            <header class="hf-topbar sticky top-0 z-30 hidden border-b border-line/80 lg:block">
                <div class="mx-auto flex h-[68px] max-w-[1440px] items-center justify-between gap-6 px-8">
                    <div class="min-w-0">
                        <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-muted">
                            <span class="text-muted/70">Humanity Foundation</span>
                            <x-icon name="chevron-right" size="xs" class="text-muted/50" />
                            <span class="text-accent">@yield('header_title', 'Dashboard')</span>
                            <span class="mx-1 text-line">|</span>
                            <span class="normal-case tracking-normal">{{ now()->format('l, d M Y') }}</span>
                        </p>
                        <h1 class="mt-0.5 truncate font-display text-[18px] font-bold tracking-tight text-ink">
                            @yield('header_title', 'Dashboard')
                        </h1>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button" data-hf-theme-toggle
                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-line bg-surface text-muted shadow-sm transition hover:bg-surface-2 hover:text-ink"
                            aria-label="Toggle theme">
                            <x-icon name="sun" size="md" class="hf-theme-sun" />
                            <x-icon name="moon" size="md" class="hf-theme-moon hidden" />
                        </button>

                        <a href="{{ route('users.show', $effectiveUser) }}"
                            class="flex items-center gap-3 rounded-2xl border border-line bg-surface py-1.5 pl-1.5 pr-3 shadow-sm transition hover:bg-surface-2">
                            <span class="rounded-full ring-2 ring-gold/50">
                                <x-ui.avatar :name="$effectiveUser->profile->full_name ?? $effectiveUser->employee_id" size="sm"
                                    :src="$effectiveUser->profile && $effectiveUser->profile->profile_picture
                                        ? $effectiveUser->profile->getProfilePictureUrl()
                                        : null" />
                            </span>
                            <span class="text-left">
                                <span class="block max-w-[160px] truncate text-xs font-semibold text-ink">
                                    {{ $effectiveUser->profile->full_name ?? 'User' }}
                                </span>
                                <span class="block text-[10px] font-medium text-muted">
                                    {{ $effectiveUser->getDesignationLabel() }}
                                </span>
                            </span>
                        </a>
                    </div>
                </div>
            </header>

            @if ($isViewAsMode)
                <div class="border-b border-accent/20 bg-accent/10 px-4 py-2 lg:px-8">
                    <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-3">
                        <p class="truncate text-[11px] font-semibold text-accent">
                            Viewing as {{ $effectiveUser->profile->full_name ?? $effectiveUser->employee_id }}
                        </p>
                        <a href="{{ route('dashboard.clear') }}"
                            class="shrink-0 rounded-lg border border-accent/25 bg-surface px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-accent">
                            Exit
                        </a>
                    </div>
                </div>
            @endif

            <!-- Page content -->
            <main class="flex-1 pb-32 lg:pb-10">
                <div class="mx-auto max-w-[1440px] px-4 py-5 sm:px-6 lg:px-8 lg:py-7">
                    @yield('content')
                </div>
            </main>

            <footer class="hidden border-t border-line px-8 py-5 lg:block">
                <p class="mx-auto max-w-[1440px] text-[10px] font-semibold uppercase tracking-[0.12em] text-muted">
                    © {{ date('Y') }} Humanity Foundation · Internal dashboard
                </p>
            </footer>
        </div>

        <!-- ================= Mobile bottom nav ================= -->
        @php
            $nav = [];
            if ($effectiveUser->hasPermission('dashboard.view')) {
                $nav[] = ['label' => 'Home', 'icon' => 'home', 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')];
            }
            if ($effectiveUser->hasPermission('survey.view')) {
                $nav[] = ['label' => 'Survey', 'icon' => 'clipboard-document-list', 'href' => route('surveys.index'), 'active' => request()->routeIs('surveys.*')];
            }
            if ($effectiveUser->hasPermission('patients.view')) {
                $nav[] = ['label' => 'Patients', 'icon' => 'users', 'href' => route('patients.index'), 'active' => request()->routeIs('patients.*')];
            }
            if ($effectiveUser->hasPermission('team.view')) {
                $nav[] = ['label' => 'Team', 'icon' => 'user-group', 'href' => route('users.index'), 'active' => request()->routeIs('users.*')];
            }
            if ($effectiveUser->hasPermission('attendance.view') && count($nav) < 4) {
                $nav[] = ['label' => 'Attendance', 'icon' => 'check-badge', 'href' => route('attendance.dashboard'), 'active' => request()->is('attendance*')];
            }
            $nav = array_slice($nav, 0, 4);
        @endphp

        <nav class="hf-bottom-nav fixed inset-x-0 bottom-0 z-50 lg:hidden" aria-label="Primary navigation"
            style="bottom: calc(env(safe-area-inset-bottom, 0px) + 10px);">
            <div
                class="mx-3 grid max-w-[420px] grid-cols-5 gap-1 rounded-[24px] border border-line bg-surface/90 p-1.5 shadow-[0_20px_44px_-14px_rgb(11_18_32/0.38)] backdrop-blur-xl sm:mx-auto">
                @foreach ($nav as $item)
                    <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                        class="flex flex-col items-center justify-center gap-[3px] rounded-[18px] px-1 py-2 transition {{ $item['active'] ? 'bg-gradient-to-br from-indigo-500/15 to-violet-500/10 shadow-[inset_0_0_0_1px_rgb(79_70_229/0.18)]' : 'active:bg-surface-2' }}">
                        <x-icon :name="$item['icon']" size="md"
                            class="{{ $item['active'] ? 'text-accent' : 'text-muted' }}" />
                        <span
                            class="text-[10px] font-bold {{ $item['active'] ? 'text-accent' : 'text-muted' }}">{{ $item['label'] }}</span>
                    </a>
                @endforeach

                @for ($i = count($nav); $i < 4; $i++)
                    <span aria-hidden="true"></span>
                @endfor

                <button type="button" id="hf-more-open" aria-expanded="false"
                    aria-haspopup="dialog" aria-controls="hf-more-sheet"
                    class="flex flex-col items-center justify-center gap-[3px] rounded-[18px] px-1 py-2 text-muted transition active:bg-surface-2">
                    <x-icon name="squares-2x2" size="md" />
                    <span class="text-[10px] font-bold">More</span>
                </button>
            </div>
        </nav>

        <!-- ================= More sheet (mobile) ================= -->
        <div id="hf-more-sheet" style="display: none;"
            class="fixed inset-0 z-[70] bg-[#060C16]/60 backdrop-blur-[2px] lg:hidden" role="dialog"
            aria-modal="true" aria-label="All navigation">
            <div
                class="hf-sheet-enter absolute inset-x-0 bottom-0 max-h-[88dvh] overflow-y-auto rounded-t-[28px] border-t border-line bg-surface p-5 pb-[calc(20px+env(safe-area-inset-bottom))] shadow-2xl">
                <div class="mx-auto mb-5 h-1.5 w-11 rounded-full bg-line"></div>

                <div class="mb-5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <x-ui.avatar :name="$effectiveUser->profile->full_name ?? $effectiveUser->employee_id" size="md"
                            :src="$effectiveUser->profile && $effectiveUser->profile->profile_picture
                                ? $effectiveUser->profile->getProfilePictureUrl()
                                : null" />
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-ink">
                                {{ $effectiveUser->profile->full_name ?? 'User' }}
                            </p>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-muted">
                                {{ $effectiveUser->getDesignationLabel() }} ·
                                {{ $effectiveUser->employee_id }}
                            </p>
                        </div>
                    </div>
                    <button type="button" id="hf-more-close"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-surface-2 text-muted"
                        aria-label="Close">
                        <x-icon name="x-mark" size="md" />
                    </button>
                </div>

                <div class="rounded-[20px] border border-line bg-surface-2/50 p-2">
                    <x-ui.nav-list theme="light" />
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('users.show', $effectiveUser) }}"
                        class="flex h-12 flex-1 items-center justify-center gap-2 rounded-2xl border border-line bg-surface text-xs font-bold text-ink shadow-sm">
                        <x-icon name="user-circle" size="sm" />
                        My profile
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit"
                            class="flex h-12 w-full items-center justify-center gap-2 rounded-2xl bg-bad-soft text-xs font-bold text-bad">
                            <x-icon name="arrow-right-on-rectangle" size="sm" />
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.ai_assistant')

    <script>
        // Theme toggle (shared by mobile + desktop buttons)
        function hfApplyThemeIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            document.querySelectorAll('.hf-theme-sun').forEach(el => el.classList.toggle('hidden', isDark));
            document.querySelectorAll('.hf-theme-moon').forEach(el => el.classList.toggle('hidden', !isDark));
            const meta = document.querySelector('meta[name="theme-color"]');
            if (meta) meta.setAttribute('content', isDark ? '#0B1220' : '#0E1626');
        }

        document.querySelectorAll('[data-hf-theme-toggle]').forEach(btn => {
            btn.addEventListener('click', () => {
                const nowDark = !document.documentElement.classList.contains('dark');
                document.documentElement.classList.toggle('dark', nowDark);
                localStorage.setItem('color-theme', nowDark ? 'dark' : 'light');
                hfApplyThemeIcons();
            });
        });
        hfApplyThemeIcons();

        // SweetAlert helpers
        function getSwalConfig() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                background: isDark ? '#0D1830' : '#FFFFFF',
                color: isDark ? '#E6EAF2' : '#0B1220',
                confirmButtonColor: '#4F46E5'
            };
        }

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2800,
            timerProgressBar: true,
            didOpen: (toast) => {
                const config = getSwalConfig();
                toast.style.background = config.background;
                toast.style.color = config.color;
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: @json(session('success')),
                ...getSwalConfig()
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: @json(session('error')),
                ...getSwalConfig(),
                confirmButtonColor: '#B42318'
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Check the form',
                html: @json('<ul style="text-align:left;list-style:disc;padding-left:18px">' . collect($errors->all())->map(fn ($e) => '<li>' . e($e) . '</li>')->implode('') . '</ul>'),
                ...getSwalConfig(),
                confirmButtonColor: '#B54708'
            });
        @endif
    </script>

    <script>
        // Mobile "More" navigation sheet (vanilla JS so it never depends on a
        // framework boot or transition frame).
        (function() {
            const sheet = document.getElementById('hf-more-sheet');
            const openBtn = document.getElementById('hf-more-open');
            const closeBtn = document.getElementById('hf-more-close');
            const shell = document.querySelector('.hf-shell-bg');

            if (!sheet || !openBtn) return;

            function openSheet() {
                sheet.style.display = 'block';
                shell?.classList.add('hf-sheet-open');
                openBtn.setAttribute('aria-expanded', 'true');
                document.documentElement.classList.add('overflow-hidden');
                closeBtn?.focus({ preventScroll: true });
            }

            function closeSheet() {
                if (sheet.style.display === 'none') return;
                sheet.style.display = 'none';
                shell?.classList.remove('hf-sheet-open');
                openBtn.setAttribute('aria-expanded', 'false');
                document.documentElement.classList.remove('overflow-hidden');
                openBtn.focus({ preventScroll: true });
            }

            openBtn.addEventListener('click', openSheet);
            closeBtn?.addEventListener('click', closeSheet);
            sheet.addEventListener('click', (event) => {
                if (event.target === sheet) closeSheet();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && sheet.style.display === 'block') closeSheet();
            });
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024 && sheet.style.display === 'block') closeSheet();
            });
        })();
    </script>

    @yield('js')
</body>

</html>
