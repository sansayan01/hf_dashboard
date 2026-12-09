@php
    $effectiveUser = \App\Models\User::getEffectiveUser();
    $canBulkApprove = $effectiveUser->hasPermission('team.bulk_actions') && $effectiveUser->hasPermission('team.approve_users');

    $stats = $stats ?? [
        'total_downline' => 0,
        'active_downline' => 0,
        'pending_approvals' => 0,
        'direct_children' => 0,
    ];

    $filterKeys = ['search', 'upline_id', 'designation', 'status', 'district', 'block', 'gram_panchayat'];
    $activeFilterCount = collect($filterKeys)->filter(fn ($key) => filled(request($key)))->count();

    $chips = [];
    if (filled(request('search'))) {
        $chips[] = ['key' => 'search', 'label' => 'Search: ' . request('search')];
    }
    if (filled(request('upline_id'))) {
        $chips[] = ['key' => 'upline_id', 'label' => 'Upline: ' . request('upline_id')];
    }
    if (filled(request('designation'))) {
        $chips[] = ['key' => 'designation', 'label' => $allowedFilters[request('designation')] ?? request('designation')];
    }
    if (filled(request('status'))) {
        $chips[] = ['key' => 'status', 'label' => ucfirst(request('status'))];
    }
    if (filled(request('district'))) {
        $chips[] = ['key' => 'district', 'label' => request('district')];
    }
    if (filled(request('block'))) {
        $chips[] = ['key' => 'block', 'label' => request('block')];
    }
    if (filled(request('gram_panchayat'))) {
        $chips[] = ['key' => 'gram_panchayat', 'label' => request('gram_panchayat')];
    }

    $totalTeam = (int) ($stats['total_downline'] ?? 0);
    $activeTeam = (int) ($stats['active_downline'] ?? 0);
    $pendingTeam = (int) ($stats['pending_approvals'] ?? 0);
    $activePct = $totalTeam > 0 ? (int) round($activeTeam / $totalTeam * 100) : 0;
    $pendingPct = $totalTeam > 0 ? (int) round($pendingTeam / $totalTeam * 100) : 0;

    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = trim((string) ($effectiveUser->profile->full_name ?? ''));
    $firstName = $firstName !== '' ? explode(' ', $firstName)[0] : 'there';
@endphp

@extends('layouts.app-v2')

@section('title', 'My Team')
@section('header_title', 'My Team')

@section('content')
    <div class="flex flex-col gap-4 lg:gap-5">
        <!-- ===== Premium hero (v3) ===== -->
        <section class="hf-hero hf-rise relative overflow-hidden rounded-[26px] px-5 pb-12 pt-6 sm:px-7 lg:px-8 lg:pb-14 lg:pt-8">
            <span class="pointer-events-none absolute -right-20 -top-28 h-64 w-64 rounded-full bg-gold/25 blur-3xl" aria-hidden="true"></span>
            <span class="pointer-events-none absolute -bottom-32 left-1/3 h-56 w-56 rounded-full bg-indigo-500/30 blur-3xl" aria-hidden="true"></span>
            <span class="pointer-events-none absolute right-[30%] top-10 hidden h-20 w-20 rounded-full border border-white/10 lg:block" aria-hidden="true"></span>
            <span class="pointer-events-none absolute right-[26%] top-16 hidden h-20 w-20 rounded-full border border-gold/20 lg:block" aria-hidden="true"></span>

            <div class="relative flex items-start justify-between gap-4">
                <div class="min-w-0 max-w-xl flex-1">
                    <p class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.22em] text-gold">
                        <span class="h-1.5 w-1.5 rounded-full bg-gold shadow-[0_0_10px_rgb(201_162_39/0.9)]"></span>
                        Organization · My Team
                    </p>
                    <h1 class="mt-2.5 font-display text-[28px] font-extrabold leading-[1.05] tracking-tight text-white lg:text-[40px]">
                        {{ $greeting }}, {{ $firstName }}
                    </h1>
                    <p class="mt-2 max-w-md text-[13px] leading-relaxed text-white/60 lg:text-sm">
                        Your downline at a glance — approvals, attendance and documents in one premium workspace.
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <span class="hf-hero-chip inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold text-white/85">
                            <x-icon name="users" size="xs" class="text-gold" />
                            <span id="team-header-count" class="hf-num">{{ number_format($users->total()) }}
                                {{ \Illuminate\Support\Str::plural('person', $users->total()) }}</span>
                        </span>
                        <span class="hf-hero-chip hidden items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold text-white/70 sm:inline-flex">
                            <x-icon name="calendar-days" size="xs" class="text-gold" />
                            {{ now()->format('D, d M Y') }}
                        </span>
                        @if ($pendingTeam > 0)
                            <a href="{{ route('users.index', ['status' => 'pending']) }}"
                                class="inline-flex items-center gap-1.5 rounded-full bg-amber-400/15 px-3 py-1.5 text-[11px] font-bold text-amber-300 ring-1 ring-amber-300/30 transition hover:bg-amber-400/25">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                                <span id="hero-pending-count">{{ $pendingTeam }}</span>&nbsp;awaiting approval
                            </a>
                        @endif
                    </div>

                    @if ($effectiveUser->hasPermission('team.create_users'))
                        <div class="mt-5">
                            <x-ui.button variant="gold" size="lg" icon="user-plus"
                                :href="route('users.create', ['type' => 'team'])"
                                class="hf-btn-gold w-full font-bold sm:w-auto">
                                Add member
                            </x-ui.button>
                        </div>
                    @endif
                </div>

                {{-- Team-health ring --}}
                <div id="hero-active-ring" role="img" aria-label="{{ $activePct }}% of team active"
                    class="hf-ring h-[92px] w-[92px] shrink-0 p-[7px] lg:h-[128px] lg:w-[128px] lg:p-2"
                    style="--p: {{ $activePct }}">
                    <div class="flex h-full w-full flex-col items-center justify-center rounded-full bg-[#0A1424]/90 ring-1 ring-white/10 backdrop-blur">
                        <span id="hero-active-pct" class="hf-num font-display text-[19px] font-extrabold leading-none text-white lg:text-[26px]">{{ $activePct }}%</span>
                        <span class="mt-1.5 flex items-center gap-1 text-[8px] font-extrabold uppercase tracking-[0.18em] text-emerald-300 lg:text-[9px]">
                            <span class="h-1 w-1 rounded-full bg-emerald-300"></span>Active
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats (overlap hero) -->
        <div class="relative z-10 -mt-[52px] grid grid-cols-2 gap-3 px-1.5 sm:px-2.5 lg:-mt-14 lg:grid-cols-4 lg:gap-4">
            <x-ui.stat-card label="Total team" :value="number_format($stats['total_downline'])" icon="user-group"
                tone="accent" value-id="stat-total-team" hint="Across your downline" class="hf-rise" style="animation-delay:.08s" />
            <x-ui.stat-card label="Active" :value="number_format($stats['active_downline'])" icon="check-circle"
                tone="ok" value-id="stat-active-members" hint-id="stat-active-hint"
                :hint="$activePct . '% of team active'" :bar="$activePct" bar-id="stat-bar-active" class="hf-rise" style="animation-delay:.14s" />
            <x-ui.stat-card label="Pending" :value="number_format($stats['pending_approvals'])" icon="clock"
                tone="warn" value-id="stat-pending-verification" hint-id="stat-pending-hint"
                :hint="$pendingTeam > 0 ? 'Action needed' : 'All clear'" :bar="$pendingPct" bar-id="stat-bar-pending"
                :href="route('users.index', ['status' => 'pending'])" class="hf-rise" style="animation-delay:.2s" />
            <x-ui.stat-card label="Direct reports" :value="number_format($stats['direct_children'])" icon="users"
                tone="info" value-id="stat-direct-reports" hint="Report directly to you" class="hf-rise" style="animation-delay:.26s" />
        </div>

        <!-- Active filter chips -->
        @if (count($chips))
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ($chips as $chip)
                    <a href="{{ route('users.index', request()->except([$chip['key'], 'page'])) }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-accent/20 bg-accent/[0.07] px-3 py-1.5 text-[11px] font-bold text-accent shadow-sm transition hover:bg-accent/15">
                        {{ $chip['label'] }}
                        <x-icon name="x-mark" size="xs" />
                    </a>
                @endforeach
                <a href="{{ route('users.index') }}"
                    class="px-2 text-[11px] font-bold text-bad hover:underline">Clear all</a>
            </div>
        @endif

        <!-- Sticky glass toolbar (stays reachable while scrolling) -->
        <div id="team-toolbar"
            class="hf-sticky-bar hf-rise rounded-[22px] border border-line/80 bg-surface/90 shadow-hf-md backdrop-blur-xl"
            style="animation-delay:.18s">
            <!-- Toolbar -->
            <div class="flex items-center gap-3 p-3.5 sm:p-4 lg:justify-between">
                <form id="filterForm" action="{{ route('users.index') }}" method="GET"
                    class="flex min-w-0 flex-1 items-center gap-2">
                    <div class="relative min-w-0 flex-1 lg:max-w-sm">
                        <x-icon name="magnifying-glass" size="sm"
                            class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted" />
                        <input type="text" name="search" id="team-search" value="{{ request('search') }}"
                            placeholder="Search name or HFID…"
                            class="hf-input !h-11 !rounded-2xl !border-line/70 bg-surface-2/60 pl-10 pr-3 text-[13px] shadow-inner" autocomplete="off">
                    </div>
                </form>

                <div class="flex shrink-0 items-center gap-2">
                    <span class="hidden text-[11px] font-semibold text-muted">
                        <span id="team-total-badge" class="hf-num font-extrabold text-ink">{{ $users->total() }}</span> members
                    </span>

                    <div class="flex items-center gap-1.5">
                        <span id="team-total-badge-desktop"
                            class="mr-1 hidden items-center gap-1.5 rounded-full border border-line bg-surface-2/70 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-muted lg:inline-flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-ok"></span>
                            <span id="team-total-badge-desktop-value" class="hf-num text-ink">{{ $users->total() }}</span>&nbsp;members
                        </span>

                        @if (request('view_all'))
                            <x-ui.button id="view-action-btn" variant="secondary" size="icon-sm" icon="bars-3"
                                :href="route('users.index', request()->except('view_all'))" title="Paginate"
                                class="rounded-full shadow-sm" />
                        @else
                            <x-ui.button id="view-action-btn" variant="secondary" size="icon-sm" icon="bars-3"
                                :href="route('users.index', array_merge(request()->all(), ['view_all' => 1]))"
                                title="View all" class="rounded-full shadow-sm" />
                        @endif

                        <x-ui.button id="export-action-btn" variant="secondary" size="sm" icon="arrow-down-tray"
                            :href="route('users.export', request()->all())" title="Download CSV"
                            class="rounded-full shadow-sm">
                            <span class="hidden sm:inline">Export</span>
                        </x-ui.button>

                        <button type="button" id="filterToggle"
                            class="relative inline-flex h-9 items-center gap-2 rounded-full border border-accent/25 bg-accent/[0.07] px-3.5 text-[11px] font-extrabold text-accent shadow-sm transition hover:bg-accent/15 lg:hidden">
                            <x-icon name="funnel" size="sm" />
                            Filters
                            @if ($activeFilterCount)
                                <span
                                    class="flex h-4 min-w-4 items-center justify-center rounded-full bg-gold px-1 text-[9px] font-extrabold text-[#241A02]">{{ $activeFilterCount }}</span>
                            @endif
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick status segmented control (mobile) -->
            <div class="px-3.5 pb-3.5 pt-1 sm:px-4 lg:hidden">
                <div class="flex rounded-full bg-surface-2/80 p-1 shadow-inner">
                    <a href="{{ route('users.index', request()->except(['status', 'page'])) }}"
                        class="flex-1 rounded-full py-2 text-center text-[11px] font-extrabold transition {{ !request('status') ? 'bg-brand text-white shadow-md' : 'text-muted' }}">All</a>
                    <a href="{{ route('users.index', array_merge(request()->except(['status', 'page']), ['status' => 'active'])) }}"
                        class="flex-1 rounded-full py-2 text-center text-[11px] font-extrabold transition {{ request('status') === 'active' ? 'bg-brand text-white shadow-md' : 'text-muted' }}">Active</a>
                    <a href="{{ route('users.index', array_merge(request()->except(['status', 'page']), ['status' => 'pending'])) }}"
                        class="flex-1 rounded-full py-2 text-center text-[11px] font-extrabold transition {{ request('status') === 'pending' ? 'bg-brand text-white shadow-md' : 'text-muted' }}">Pending</a>
                </div>
            </div>
        </div>

        <!-- Team table card -->
        <div id="team-card" class="hf-card hf-rise scroll-mt-[176px] overflow-hidden lg:scroll-mt-44" style="animation-delay:.24s">
            <!-- Filter sheet / panel -->
            <div id="filter-backdrop"></div>
            <div id="filter-panel" class="border-b border-line/80 bg-surface-2/50 p-4 sm:p-5">
                <div class="mx-auto mb-4 h-1.5 w-11 rounded-full bg-line lg:hidden" aria-hidden="true"></div>
                <div class="mb-4 flex items-center justify-between lg:hidden">
                    <div>
                        <p class="font-display text-[15px] font-bold text-ink">Filter team</p>
                        <p class="text-[11px] text-muted">Narrow the list by role, status or location.</p>
                    </div>
                    <button type="button" id="filterClose"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-surface-2 text-muted"
                        aria-label="Close filters">
                        <x-icon name="x-mark" size="md" />
                    </button>
                </div>

                <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
                    <div>
                        <label class="hf-label" for="designationFilter">Role</label>
                        <select name="designation" id="designationFilter" form="filterForm"
                            class="hf-input !rounded-xl text-[12px] font-semibold shadow-sm sm:!h-10">
                            <option value="">All roles</option>
                            @foreach ($allowedFilters as $val => $label)
                                <option value="{{ $val }}" @selected(request('designation') == $val)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="hf-label" for="statusFilter">Status</label>
                        <select name="status" id="statusFilter" form="filterForm" class="hf-input !rounded-xl text-[12px] font-semibold shadow-sm sm:!h-10">
                            <option value="">All status</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        </select>
                    </div>

                    <div>
                        <label class="hf-label" for="upline_id">Upline HFID</label>
                        <input type="text" name="upline_id" id="upline_id" form="filterForm"
                            value="{{ request('upline_id') }}" placeholder="e.g. HFDM000001"
                            class="hf-input uppercase text-[13px] sm:h-10">
                    </div>

                    <div>
                        <label class="hf-label" for="district-filter">District</label>
                        <select name="district" id="district-filter" form="filterForm" class="hf-input !rounded-xl text-[12px] font-semibold shadow-sm sm:!h-10">
                            <option value="">All districts</option>
                        </select>
                    </div>

                    <div>
                        <label class="hf-label" for="block-filter">Block</label>
                        <select name="block" id="block-filter" form="filterForm" class="hf-input !rounded-xl text-[12px] font-semibold shadow-sm sm:!h-10">
                            <option value="">All blocks</option>
                        </select>
                    </div>

                    <div>
                        <label class="hf-label" for="gp-filter">Gram panchayat</label>
                        <select name="gram_panchayat" id="gp-filter" form="filterForm" class="hf-input !rounded-xl text-[12px] font-semibold shadow-sm sm:!h-10">
                            <option value="">All GPs</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-3 border-t border-line/80 pt-4">
                    <button type="button" id="clearFilters"
                        class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-bad transition hover:opacity-80">
                        <x-icon name="x-mark" size="sm" />
                        Clear all
                    </button>

                    <x-ui.button type="submit" form="filterForm" variant="primary" size="sm" class="min-w-32 flex-1 shadow-hf-glow sm:flex-none">
                        Apply filters
                    </x-ui.button>
                </div>
            </div>

            <form id="bulk-actions-form" action="{{ route('users.bulk-approve') }}" method="POST">
                @csrf
            </form>

            <div class="overflow-x-auto">
                <table class="hf-table">
                    <thead>
                        <tr>
                            @if ($canBulkApprove)
                                <th class="w-10 px-4 text-center">
                                    <input type="checkbox" id="user-select-all" form="bulk-actions-form"
                                        class="h-4 w-4 rounded border-line bg-surface text-accent focus:ring-2 focus:ring-accent/30"
                                        aria-label="Select all members">
                                </th>
                            @endif
                            <th>Member</th>
                            <th>Role</th>
                            <th class="cell-joined">Joined</th>
                            @if ($effectiveUser->hasPermission('team.toggle_salary_mode'))
                                <th>Salary</th>
                            @endif
                            <th>Today</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="teamTableBody">
                        @include('users.partials.table', ['users' => $users])
                    </tbody>
                </table>
            </div>

            <div id="paginationContainer">
                <x-ui.pagination :paginator="$users" />
            </div>
        </div>
    </div>

    <!-- Bulk action bar -->
    @if ($canBulkApprove)
        <div id="bulk-action-bar" class="fixed bottom-24 left-1/2 z-[80] hidden -translate-x-1/2 lg:bottom-6">
            <div
                class="flex items-center gap-4 rounded-[22px] bg-gradient-to-br from-[#16233C] to-[#0B1526] px-4 py-3 text-white shadow-hf-xl ring-1 ring-white/10">
                <div class="border-r border-white/15 pr-4">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-gold/80">Selected</p>
                    <p id="selected-count" class="hf-num mt-0.5 font-display text-xl font-bold leading-none">0</p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" form="bulk-actions-form"
                        class="bulk-approve-btn inline-flex h-9 items-center gap-1.5 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 px-4 text-[10px] font-extrabold uppercase tracking-wider text-white shadow-md shadow-emerald-500/30 transition hover:brightness-110">
                        <x-icon name="check" size="xs" />
                        Approve
                    </button>

                    <button type="submit" form="bulk-actions-form"
                        formaction="{{ route('users.bulk-print-selection') }}" formtarget="_blank"
                        class="inline-flex h-9 items-center gap-1.5 rounded-full border border-white/20 bg-white/5 px-3.5 text-[10px] font-extrabold uppercase tracking-wider text-white/85 transition hover:bg-white/15">
                        <x-icon name="printer" size="xs" />
                        Print
                    </button>

                    <button type="button" onclick="cancelSelection()"
                        class="flex h-9 w-9 items-center justify-center rounded-full text-white/50 transition hover:bg-white/10 hover:text-white"
                        aria-label="Clear selection">
                        <x-icon name="x-mark" size="sm" />
                    </button>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('js')
    <script src="{{ asset('js/locations.js') }}"></script>
    <script>
        (function() {
            const filterForm = document.getElementById('filterForm');
            const tableBody = document.getElementById('teamTableBody');
            const paginationContainer = document.getElementById('paginationContainer');
            const filterPanel = document.getElementById('filter-panel');
            const filterBackdrop = document.getElementById('filter-backdrop');
            const filterToggle = document.getElementById('filterToggle');
            const bulkBar = document.getElementById('bulk-action-bar');
            const selectedCount = document.getElementById('selected-count');
            const selectAll = document.getElementById('user-select-all');
            let debounceTimer;

            // ---------- Filter sheet ----------
            function openFilters() {
                filterPanel.classList.add('is-open');
                filterBackdrop.classList.add('is-open');
                document.documentElement.classList.add('overflow-hidden', 'lg:overflow-auto');
                document.querySelector('.hf-shell-bg')?.classList.add('hf-filters-open');
            }

            function closeFilters() {
                filterPanel.classList.remove('is-open');
                filterBackdrop.classList.remove('is-open');
                document.documentElement.classList.remove('overflow-hidden', 'lg:overflow-auto');
                document.querySelector('.hf-shell-bg')?.classList.remove('hf-filters-open');
            }

            filterToggle?.addEventListener('click', () => {
                filterPanel.classList.contains('is-open') ? closeFilters() : openFilters();
            });
            document.getElementById('filterClose')?.addEventListener('click', closeFilters);
            filterBackdrop?.addEventListener('click', closeFilters);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeFilters();
            });

            // ---------- Location cascade ----------
            const districtSelect = document.getElementById('district-filter');
            const blockSelect = document.getElementById('block-filter');
            const gpSelect = document.getElementById('gp-filter');
            const state = 'West Bengal';
            const districts = (window.locationData && window.locationData[state]) || {};

            Object.keys(districts).forEach((district) => {
                const option = new Option(district, district, false, district === @json(request('district')));
                districtSelect.add(option);
            });

            function updateBlocks() {
                const district = districtSelect.value;
                blockSelect.innerHTML = '<option value="">All blocks</option>';
                gpSelect.innerHTML = '<option value="">All GPs</option>';
                if (!district || !districts[district]) return;

                Object.keys(districts[district]).forEach((block) => {
                    blockSelect.add(new Option(block, block, false, block === @json(request('block'))));
                });

                if (blockSelect.value) updateGPs();
            }

            function updateGPs() {
                const district = districtSelect.value;
                const block = blockSelect.value;
                gpSelect.innerHTML = '<option value="">All GPs</option>';
                if (!district || !block || !districts[district]?.[block]) return;

                districts[district][block].forEach((gp) => {
                    gpSelect.add(new Option(gp, gp, false, gp === @json(request('gram_panchayat'))));
                });
            }

            districtSelect.addEventListener('change', updateBlocks);
            blockSelect.addEventListener('change', updateGPs);
            if (districtSelect.value) updateBlocks();

            // Desktop filters are always visible, so apply select changes instantly.
            const desktopQuery = window.matchMedia('(min-width: 1024px)');
            document.querySelectorAll('select[form="filterForm"]').forEach((select) => {
                select.addEventListener('change', () => {
                    if (desktopQuery.matches) applyFilters();
                });
            });

            // ---------- AJAX filtering ----------
            function updateStats(stats) {
                if (!stats) return;
                const map = {
                    'stat-total-team': stats.total_downline,
                    'stat-active-members': stats.active_downline,
                    'stat-pending-verification': stats.pending_approvals,
                    'stat-direct-reports': stats.direct_children,
                };
                Object.entries(map).forEach(([id, value]) => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = Number(value).toLocaleString('en-IN');
                });

                const total = Number(stats.total_downline) || 0;
                const active = Number(stats.active_downline) || 0;
                const pending = Number(stats.pending_approvals) || 0;
                const activePct = total > 0 ? Math.round(active / total * 100) : 0;
                const pendingPct = total > 0 ? Math.round(pending / total * 100) : 0;

                const setBar = (id, pct) => {
                    const el = document.getElementById(id);
                    if (el) el.style.width = Math.max(0, Math.min(100, pct)) + '%';
                };
                setBar('stat-bar-active', activePct);
                setBar('stat-bar-pending', pendingPct);

                const activeHint = document.getElementById('stat-active-hint');
                if (activeHint) activeHint.textContent = `${activePct}% of team active`;

                const pendingHint = document.getElementById('stat-pending-hint');
                if (pendingHint) pendingHint.textContent = pending > 0 ? 'Action needed' : 'All clear';

                const heroPending = document.getElementById('hero-pending-count');
                if (heroPending) heroPending.textContent = pending.toLocaleString('en-IN');

                const ring = document.getElementById('hero-active-ring');
                if (ring) {
                    ring.style.setProperty('--p', activePct);
                    ring.setAttribute('aria-label', activePct + '% of team active');
                }
                const ringPct = document.getElementById('hero-active-pct');
                if (ringPct) ringPct.textContent = activePct + '%';
            }

            function updateBadges(total) {
                document.querySelectorAll('#team-total-badge, #team-total-badge-desktop-value')
                    .forEach((el) => (el.textContent = Number(total).toLocaleString('en-IN')));

                const header = document.getElementById('team-header-count');
                if (header) {
                    const count = Number(total);
                    header.textContent = `${count.toLocaleString('en-IN')} ${count === 1 ? 'person' : 'people'}`;
                }
            }

            async function applyFilters() {
                const params = new URLSearchParams(new FormData(filterForm));
                for (const [key, value] of [...params.entries()]) {
                    if (!value) params.delete(key);
                }
                const url = `${filterForm.action}?${params.toString()}`;

                tableBody.style.opacity = '0.4';
                tableBody.style.pointerEvents = 'none';

                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const data = await response.json();
                    tableBody.innerHTML = data.table_html;
                    paginationContainer.innerHTML = data.pagination_html || '';
                    updateBadges(data.total);
                    updateStats(data.stats);
                    try {
                        history.pushState(null, '', url);
                    } catch (e) { /* URL sync is best-effort */ }

                    const viewBtn = document.getElementById('view-action-btn');
                    if (viewBtn) {
                        const viewUrl = new URL(viewBtn.href, window.location.origin);
                        const isViewAll = viewUrl.searchParams.has('view_all');
                        viewUrl.search = params.toString();
                        if (isViewAll) viewUrl.searchParams.set('view_all', '1');
                        viewBtn.href = viewUrl.toString();
                    }

                    const exportBtn = document.getElementById('export-action-btn');
                    if (exportBtn) {
                        const exportUrl = new URL(exportBtn.href, window.location.origin);
                        exportUrl.search = params.toString();
                        exportBtn.href = exportUrl.toString();
                    }

                    syncBulkBar();
                    closeFilters();
                } catch (error) {
                    console.error('Filter error:', error);
                } finally {
                    tableBody.style.opacity = '1';
                    tableBody.style.pointerEvents = '';
                }
            }

            filterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                applyFilters();
            });

            document.getElementById('team-search')?.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(applyFilters, 420);
            });

            document.getElementById('clearFilters').addEventListener('click', () => {
                filterForm.reset();
                districtSelect.value = '';
                blockSelect.innerHTML = '<option value="">All blocks</option>';
                gpSelect.innerHTML = '<option value="">All GPs</option>';
                applyFilters();
            });

            // ---------- AJAX pagination ----------
            paginationContainer.addEventListener('click', async (e) => {
                const link = e.target.closest('a');
                if (!link) return;
                e.preventDefault();

                tableBody.style.opacity = '0.4';
                tableBody.style.pointerEvents = 'none';

                try {
                    const response = await fetch(link.href, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const data = await response.json();
                    tableBody.innerHTML = data.table_html;
                    paginationContainer.innerHTML = data.pagination_html || '';
                    updateBadges(data.total);
                    updateStats(data.stats);
                    try {
                        history.pushState(null, '', link.href);
                    } catch (e) { /* URL sync is best-effort */ }
                    syncBulkBar();
                    document.getElementById('team-card')?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                } catch (error) {
                    console.error('Pagination error:', error);
                } finally {
                    tableBody.style.opacity = '1';
                    tableBody.style.pointerEvents = '';
                }
            });

            window.addEventListener('popstate', () => window.location.reload());

            // ---------- Bulk selection ----------
            function checkedBoxes() {
                return [...document.querySelectorAll('.user-checkbox:checked')];
            }

            function syncBulkBar() {
                if (!bulkBar) return;
                const checked = checkedBoxes();
                selectedCount.textContent = checked.length;
                bulkBar.classList.toggle('hidden', checked.length === 0);

                let hasActive = false;
                checked.forEach((cb) => {
                    if (cb.dataset.status === 'active') hasActive = true;
                });
                document.querySelectorAll('.bulk-approve-btn')
                    .forEach((btn) => btn.classList.toggle('hidden', hasActive));

                if (selectAll) {
                    const all = [...document.querySelectorAll('.user-checkbox')];
                    selectAll.checked = all.length > 0 && checked.length === all.length;
                    selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
                }
            }

            window.cancelSelection = function() {
                document.querySelectorAll('.user-checkbox').forEach((cb) => (cb.checked = false));
                if (selectAll) selectAll.checked = false;
                syncBulkBar();
            };

            selectAll?.addEventListener('change', () => {
                document.querySelectorAll('.user-checkbox')
                    .forEach((cb) => (cb.checked = selectAll.checked));
                syncBulkBar();
            });

            tableBody.addEventListener('change', (e) => {
                if (e.target.classList.contains('user-checkbox')) syncBulkBar();
            });

            syncBulkBar();

            // Re-sync after DOM changes
            new MutationObserver(syncBulkBar).observe(tableBody, {
                childList: true
            });
        })();

        // ---------- Salary mode ----------
        function toggleSalaryMode(userId, element) {
            const oldMode = element.dataset.mode || 'tab';
            const newMode = oldMode === 'dab' ? 'tab' : 'dab';
            const originalHTML = element.innerHTML;
            const originalClass = element.className;

            const base = 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1.5 text-[10px] font-extrabold uppercase tracking-wider shadow-sm transition ';
            const styles = {
                dab: 'border-violet-500/30 bg-violet-500/10 text-violet-600 dark:text-violet-400',
                tab: 'border-indigo-500/30 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400',
            };

            element.dataset.mode = newMode;
            element.className = base + styles[newMode];
            element.innerHTML =
                `<span class="h-1.5 w-1.5 rounded-full ${newMode === 'dab' ? 'bg-violet-500' : 'bg-indigo-500'}"></span><span class="mode-label">${newMode.toUpperCase()}</span>`;

            const url = "{{ route('users.toggle-salary-mode', ':id') }}".replace(':id', userId);

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then((response) => response.json())
                .then((data) => {
                    if (!data.success) throw new Error(data.message || 'Server error');
                    if (window.Toast) Toast.fire({
                        icon: 'success',
                        title: data.message,
                        timer: 1600
                    });
                })
                .catch((error) => {
                    element.dataset.mode = oldMode;
                    element.innerHTML = originalHTML;
                    element.className = originalClass;
                    if (window.Toast) Toast.fire({
                        icon: 'error',
                        title: 'Action failed: ' + error.message
                    });
                });
        }

        // ---------- Attendance ----------
        function markAttendance(userId, status, element) {
            if (!status) return;

            fetch('{{ route('attendance.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        user_id: userId,
                        status: status,
                        date: '{{ date('Y-m-d') }}'
                    })
                })
                .then((response) => response.json())
                .then((data) => {
                    if (!data.attendance) throw new Error(data.message || 'Something went wrong');
                    if (window.Toast) Toast.fire({
                        icon: 'success',
                        title: data.message,
                        timer: 1600
                    });
                })
                .catch((error) => {
                    console.error(error);
                    if (window.Toast) Toast.fire({
                        icon: 'error',
                        title: 'System error'
                    });
                });
        }
    </script>
@endsection
