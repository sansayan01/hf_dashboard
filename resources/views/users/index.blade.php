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
@endphp

@extends('layouts.app-v2')

@section('title', 'My Team')
@section('header_title', 'My Team')

@section('content')
    <div class="space-y-4 lg:space-y-5">
        <!-- Page heading -->
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="hidden text-[10px] font-bold uppercase tracking-[0.14em] text-accent lg:block">
                    Organization
                </p>
                <h1 class="hidden font-display text-[28px] font-bold leading-tight tracking-tight text-ink lg:mt-1 lg:block">
                    My Team
                </h1>
                <p class="text-[12px] leading-relaxed text-muted lg:mt-1.5 lg:text-[13px]">
                    <span id="team-header-count" class="font-semibold text-ink lg:hidden">{{ number_format($users->total()) }}
                        {{ \Illuminate\Support\Str::plural('person', $users->total()) }}</span>
                    <span class="hidden lg:inline">Manage your downline, approvals, attendance and documents.</span>
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                @if ($effectiveUser->hasPermission('team.create_users'))
                    <x-ui.button variant="primary" size="sm" icon="user-plus"
                        :href="route('users.create', ['type' => 'team'])">
                        Add member
                    </x-ui.button>
                @endif
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
            <x-ui.stat-card label="Total team" :value="number_format($stats['total_downline'])" icon="user-group"
                tone="accent" value-id="stat-total-team" />
            <x-ui.stat-card label="Active" :value="number_format($stats['active_downline'])" icon="check-circle"
                tone="ok" value-id="stat-active-members" />
            <x-ui.stat-card label="Pending" :value="number_format($stats['pending_approvals'])" icon="clock"
                tone="warn" value-id="stat-pending-verification"
                :href="route('users.index', ['status' => 'pending'])" />
            <x-ui.stat-card label="Direct reports" :value="number_format($stats['direct_children'])" icon="users"
                tone="info" value-id="stat-direct-reports" />
        </div>

        <!-- Active filter chips -->
        @if (count($chips))
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ($chips as $chip)
                    <a href="{{ route('users.index', request()->except([$chip['key'], 'page'])) }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-2.5 py-1 text-[11px] font-semibold text-ink transition hover:bg-surface-2">
                        {{ $chip['label'] }}
                        <x-icon name="x-mark" size="xs" class="text-muted" />
                    </a>
                @endforeach
                <a href="{{ route('users.index') }}"
                    class="px-2 text-[11px] font-semibold text-accent hover:underline">Clear all</a>
            </div>
        @endif

        <!-- Team table card -->
        <div class="hf-card overflow-hidden">
            <!-- Toolbar -->
            <div class="flex flex-col gap-3 border-b border-line p-3 sm:flex-row sm:items-center sm:justify-between sm:p-4">
                <form id="filterForm" action="{{ route('users.index') }}" method="GET"
                    class="flex min-w-0 flex-1 items-center gap-2">
                    <div class="relative min-w-0 flex-1 sm:max-w-xs">
                        <x-icon name="magnifying-glass" size="sm"
                            class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted" />
                        <input type="text" name="search" id="team-search" value="{{ request('search') }}"
                            placeholder="Search name, HFID, phone"
                            class="hf-input pl-9 pr-3 text-[13px] sm:h-10" autocomplete="off">
                    </div>
                </form>

                <div class="flex items-center justify-between gap-2 sm:justify-end">
                    <span class="text-[11px] font-semibold text-muted lg:hidden">
                        <span id="team-total-badge">{{ $users->total() }}</span> members
                    </span>

                    <div class="flex items-center gap-1.5">
                        <span id="team-total-badge-desktop"
                            class="mr-1 hidden rounded-full border border-line bg-surface-2 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-muted xl:inline-flex">
                            <span id="team-total-badge-desktop-value">{{ $users->total() }}</span>&nbsp;members
                        </span>

                        @if (request('view_all'))
                            <x-ui.button id="view-action-btn" variant="secondary" size="icon-sm" icon="bars-3"
                                :href="route('users.index', request()->except('view_all'))" title="Paginate" />
                        @else
                            <x-ui.button id="view-action-btn" variant="secondary" size="icon-sm" icon="bars-3"
                                :href="route('users.index', array_merge(request()->all(), ['view_all' => 1]))"
                                title="View all" />
                        @endif

                        <x-ui.button id="export-action-btn" variant="secondary" size="icon-sm" icon="arrow-down-tray"
                            :href="route('users.export', request()->all())" title="Download CSV" />

                        <button type="button" id="filterToggle"
                            class="relative inline-flex h-9 items-center gap-2 rounded-[10px] border border-line bg-surface px-3 text-[11px] font-semibold text-ink transition hover:bg-surface-2 lg:hidden">
                            <x-icon name="funnel" size="sm" />
                            <span class="hidden xl:inline">Filters</span>
                            @if ($activeFilterCount)
                                <span
                                    class="flex h-4 min-w-4 items-center justify-center rounded-full bg-accent px-1 text-[9px] font-bold text-white">{{ $activeFilterCount }}</span>
                            @endif
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filter sheet / panel -->
            <div id="filter-backdrop"></div>
            <div id="filter-panel" class="border-b border-line bg-surface-2/40 p-4 sm:p-5">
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
                            class="hf-input text-[12px] sm:h-10">
                            <option value="">All roles</option>
                            @foreach ($allowedFilters as $val => $label)
                                <option value="{{ $val }}" @selected(request('designation') == $val)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="hf-label" for="statusFilter">Status</label>
                        <select name="status" id="statusFilter" form="filterForm" class="hf-input text-[12px] sm:h-10">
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
                        <select name="district" id="district-filter" form="filterForm" class="hf-input text-[12px] sm:h-10">
                            <option value="">All districts</option>
                        </select>
                    </div>

                    <div>
                        <label class="hf-label" for="block-filter">Block</label>
                        <select name="block" id="block-filter" form="filterForm" class="hf-input text-[12px] sm:h-10">
                            <option value="">All blocks</option>
                        </select>
                    </div>

                    <div>
                        <label class="hf-label" for="gp-filter">Gram panchayat</label>
                        <select name="gram_panchayat" id="gp-filter" form="filterForm" class="hf-input text-[12px] sm:h-10">
                            <option value="">All GPs</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-3 border-t border-line pt-4">
                    <button type="button" id="clearFilters"
                        class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-bad transition hover:opacity-80">
                        <x-icon name="x-mark" size="sm" />
                        Clear all
                    </button>

                    <x-ui.button type="submit" form="filterForm" variant="primary" size="sm" class="min-w-32">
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
        <div id="bulk-action-bar" class="fixed bottom-7 left-1/2 z-50 hidden -translate-x-1/2">
            <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-brand px-4 py-3 text-white shadow-2xl">
                <div class="border-r border-white/15 pr-4">
                    <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-white/45">Selected</p>
                    <p id="selected-count" class="hf-num text-lg font-bold leading-none">0</p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" form="bulk-actions-form"
                        class="bulk-approve-btn inline-flex h-9 items-center gap-1.5 rounded-xl bg-ok px-4 text-[10px] font-bold uppercase tracking-wider text-white shadow-sm transition hover:opacity-90">
                        <x-icon name="check" size="xs" />
                        Approve
                    </button>

                    <button type="submit" form="bulk-actions-form"
                        formaction="{{ route('users.bulk-print-selection') }}" formtarget="_blank"
                        class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-white/15 px-3 text-[10px] font-bold uppercase tracking-wider text-white/80 transition hover:bg-white/10">
                        <x-icon name="printer" size="xs" />
                        Print
                    </button>

                    <button type="button" onclick="cancelSelection()"
                        class="flex h-9 w-9 items-center justify-center rounded-xl text-white/50 transition hover:bg-white/10 hover:text-white"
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
                    history.pushState(null, '', url);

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
                    history.pushState(null, '', link.href);
                    syncBulkBar();
                    document.querySelector('.hf-card')?.scrollIntoView({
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

            const base = 'inline-flex items-center gap-1.5 rounded-lg border px-2 py-1 text-[10px] font-bold uppercase tracking-wider transition ';
            const styles = {
                dab: 'border-violet-500/25 bg-violet-500/10 text-violet-600 dark:text-violet-400',
                tab: 'border-blue-500/25 bg-blue-500/10 text-blue-600 dark:text-blue-400',
            };

            element.dataset.mode = newMode;
            element.className = base + styles[newMode];
            element.innerHTML =
                `<span class="h-1.5 w-1.5 rounded-full ${newMode === 'dab' ? 'bg-violet-500' : 'bg-blue-500'}"></span><span class="mode-label">${newMode.toUpperCase()}</span>`;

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
