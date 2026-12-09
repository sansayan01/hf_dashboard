@props([
    'theme' => 'dark',
    'compact' => false,
])

@php
    $user = \App\Models\User::getEffectiveUser();

    $groups = [
        [
            'label' => 'Workspace',
            'items' => [
                [
                    'show' => $user->hasPermission('dashboard.view'),
                    'label' => 'Dashboard',
                    'icon' => 'home',
                    'href' => route('dashboard'),
                    'active' => request()->routeIs('dashboard'),
                ],
            ],
        ],
        [
            'label' => 'Field Operations',
            'items' => [
                [
                    'show' => $user->hasPermission('survey.view'),
                    'label' => 'Survey',
                    'icon' => 'clipboard-document-list',
                    'href' => route('surveys.index'),
                    'active' => request()->routeIs('surveys.*'),
                ],
                [
                    'show' => $user->hasPermission('patients.view'),
                    'label' => 'Patients',
                    'icon' => 'users',
                    'href' => route('patients.index'),
                    'active' => request()->routeIs('patients.*'),
                ],
                [
                    'show' => $user->hasPermission('appointments.view'),
                    'label' => 'Appointments',
                    'icon' => 'calendar-days',
                    'href' => route('appointments.all'),
                    'active' => request()->routeIs('appointments.*'),
                ],
                [
                    'show' => $user->hasPermission('attendance.view'),
                    'label' => 'Attendance',
                    'icon' => 'check-badge',
                    'href' => route('attendance.dashboard'),
                    'active' => request()->is('attendance*'),
                ],
            ],
        ],
        [
            'label' => 'Programs',
            'items' => [
                [
                    'show' => $user->hasPermission('membership.view'),
                    'label' => 'Membership',
                    'icon' => 'identification',
                    'href' => route('membership.index'),
                    'active' => request()->routeIs('membership.*'),
                ],
                [
                    'show' => $user->hasPermission('inventory.view'),
                    'label' => 'Inventory',
                    'icon' => 'cube',
                    'href' => route('inventory.index'),
                    'active' => request()->routeIs('inventory.*'),
                ],
            ],
        ],
        [
            'label' => 'Organization',
            'items' => [
                [
                    'show' => $user->hasPermission('team.view'),
                    'label' => 'My Team',
                    'icon' => 'user-group',
                    'href' => route('users.index'),
                    'active' => request()->routeIs('users.*')
                        && !request()->routeIs('users.bin')
                        && !request()->routeIs('users.staffIndex'),
                ],
                [
                    'show' => $user->hasPermission('staffs.view'),
                    'label' => 'Staffs',
                    'icon' => 'user',
                    'href' => route('users.staffIndex'),
                    'active' => request()->routeIs('users.staffIndex'),
                ],
                [
                    'show' => $user->hasPermission('bin.view'),
                    'label' => 'BIN Recovery',
                    'icon' => 'trash',
                    'href' => route('users.bin'),
                    'active' => request()->routeIs('users.bin'),
                ],
            ],
        ],
        [
            'label' => 'Finance',
            'items' => [
                [
                    'show' => $user->hasPermission('finances.view'),
                    'label' => 'Finances',
                    'icon' => 'banknotes',
                    'href' => route('finances.index'),
                    'active' => request()->routeIs('finances.*')
                        || request()->routeIs('camp_records.*')
                        || request()->routeIs('expenses.*')
                        || request()->routeIs('incomes.*'),
                ],
            ],
        ],
        [
            'label' => 'System',
            'items' => [
                [
                    'show' => $user->hasPermission('admin.view'),
                    'label' => 'Admin Controls',
                    'icon' => 'cog-6-tooth',
                    'href' => route('admin.control-panel'),
                    'active' => request()->routeIs('admin.*'),
                ],
            ],
        ],
    ];

    if ($theme === 'dark') {
        $groupClass = 'text-slate-500';
        $itemInactive = 'text-slate-400 hover:bg-white/5 hover:text-white';
        $itemActive = 'bg-gradient-to-br from-white/[0.13] to-white/[0.04] text-white ring-1 ring-white/10 shadow-sm';
        $iconBoxActive = 'bg-gold/15 text-gold';
        $iconBoxInactive = 'bg-white/5 text-slate-400 group-hover:bg-white/10 group-hover:text-slate-200';
        $dot = 'bg-gold';
    } else {
        $groupClass = 'text-muted';
        $itemInactive = 'text-ink/65 hover:bg-surface-2 hover:text-ink';
        $itemActive = 'bg-gradient-to-br from-indigo-500/15 to-violet-500/10 text-accent ring-1 ring-accent/15';
        $iconBoxActive = 'bg-accent/15 text-accent';
        $iconBoxInactive = 'bg-surface-2 text-muted group-hover:text-ink';
        $dot = 'bg-accent';
    }
@endphp

<nav {{ $attributes->merge(['class' => 'space-y-5']) }} aria-label="Main navigation">
    @foreach ($groups as $group)
        @php
            $visible = collect($group['items'])->filter(fn ($item) => $item['show'])->values();
        @endphp

        @if ($visible->isNotEmpty())
            <div>
                <p class="mb-1.5 px-3 text-[10px] font-bold uppercase tracking-[0.14em] {{ $groupClass }}">
                    {{ $group['label'] }}
                </p>
                <ul class="space-y-0.5">
                    @foreach ($visible as $item)
                        <li>
                            <a href="{{ $item['href'] }}"
                                @if ($item['active']) aria-current="page" @endif
                                class="group flex items-center gap-3 rounded-xl px-3 {{ $compact ? 'py-2.5' : 'py-2.5' }} text-[13px] font-semibold transition-colors duration-150 {{ $item['active'] ? $itemActive : $itemInactive }}">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-[10px] transition {{ $item['active'] ? $iconBoxActive : $iconBoxInactive }}">
                                    <x-icon :name="$item['icon']" size="sm" />
                                </span>
                                <span class="truncate">{{ $item['label'] }}</span>
                                @if ($item['active'])
                                    <span class="ml-auto h-1.5 w-1.5 shrink-0 rounded-full {{ $dot }}"></span>
                                @else
                                    <span class="ml-auto shrink-0 text-slate-600 opacity-0 transition group-hover:opacity-100 {{ $theme === 'dark' ? '' : 'text-muted' }}">
                                        <x-icon name="chevron-right" size="xs" />
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endforeach
</nav>
