@php
    $effectiveUser = \App\Models\User::getEffectiveUser();
    $canBulkApprove = $effectiveUser->hasPermission('team.bulk_actions') && $effectiveUser->hasPermission('team.approve_users');
    $canToggleSalary = $effectiveUser->hasPermission('team.toggle_salary_mode');

    $avatarPalettes = [
        'from-indigo-500 to-violet-600',
        'from-emerald-500 to-teal-600',
        'from-amber-500 to-orange-600',
        'from-sky-500 to-blue-600',
        'from-rose-500 to-pink-600',
        'from-cyan-500 to-sky-600',
        'from-fuchsia-500 to-purple-600',
    ];
@endphp

@forelse($users as $u)
    @php
        $palette = $avatarPalettes[abs(crc32((string) ($u->employee_id ?: $u->id))) % count($avatarPalettes)];
        $nameParts = preg_split('/\s+/', trim((string) ($u->profile?->full_name ?? '')));
        $initials = '';
        foreach (array_slice($nameParts ?: [], 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }
        $initials = $initials !== '' ? $initials : 'U';

        $roleDot = $u->isDM() ? 'bg-violet-500'
            : ($u->isBM() ? 'bg-indigo-500'
                : ($u->isRM() ? 'bg-sky-500'
                    : ($u->isRO() ? 'bg-emerald-500' : 'bg-slate-400')));
    @endphp
    <tr class="group row-{{ $u->status }}">
        @if ($canBulkApprove)
            <td class="cell-select">
                <input type="checkbox" name="selected_users[]" value="{{ $u->id }}" form="bulk-actions-form"
                    data-status="{{ $u->status }}"
                    aria-label="Select {{ $u->profile?->full_name ?? $u->employee_id }}"
                    class="user-checkbox h-[18px] w-[18px] cursor-pointer rounded border-line bg-surface text-accent shadow-sm focus:ring-2 focus:ring-accent/30">
            </td>
        @endif

        <td class="cell-member">
            <a href="{{ route('users.show', $u->id) }}" class="group/member flex min-w-0 items-center gap-3">
                @if ($u->profile?->profile_picture)
                    <img src="{{ $u->profile->getProfilePictureUrl() }}" alt=""
                        class="h-11 w-11 shrink-0 rounded-full border border-line object-cover shadow-sm ring-2 ring-surface" loading="lazy">
                @else
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $palette }} text-sm font-extrabold tracking-wide text-white shadow-md ring-2 ring-surface">
                        {{ $initials }}
                    </span>
                @endif
                <span class="min-w-0">
                    <span
                        class="block truncate text-sm font-bold leading-tight text-ink transition-colors group-hover/member:text-accent">
                        {{ $u->profile?->full_name ?? 'Incomplete profile' }}
                    </span>
                    <span class="mt-1.5 flex flex-wrap items-center gap-1.5 text-[11px] text-muted">
                        <span class="hf-num inline-flex rounded-md bg-surface-2 px-1.5 py-0.5 text-[10px] font-extrabold tracking-wide text-muted">{{ $u->employee_id }}</span>
                        <span class="joined-mobile">· Joined {{ $u->created_at->format('M Y') }}</span>
                    </span>
                </span>
            </a>
        </td>

        <td class="cell-designation">
            <span
                class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface-2/70 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.06em] text-muted shadow-sm">
                <span class="h-1.5 w-1.5 rounded-full {{ $roleDot }}"></span>
                {{ $u->getDesignationLabel() }}
            </span>
        </td>

        <td class="cell-joined">
            <span class="text-xs font-medium text-muted">{{ $u->created_at->format('d M, Y') }}</span>
        </td>

        @if ($canToggleSalary)
            <td class="cell-salary">
                @if ($u->isRO() || $u->isRM() || $u->isBM() || $u->isDM())
                    <button type="button" onclick="toggleSalaryMode({{ $u->id }}, this)"
                        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1.5 text-[10px] font-extrabold uppercase tracking-wider shadow-sm transition hover:scale-[1.04] active:scale-95
                            {{ ($u->salary_mode ?? 'tab') === 'dab'
                                ? 'border-violet-500/30 bg-violet-500/10 text-violet-600 dark:text-violet-400'
                                : 'border-indigo-500/30 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400' }}"
                        data-mode="{{ $u->salary_mode ?? 'tab' }}">
                        <span
                            class="h-1.5 w-1.5 rounded-full {{ ($u->salary_mode ?? 'tab') === 'dab' ? 'bg-violet-500' : 'bg-indigo-500' }}"></span>
                        <span class="mode-label">{{ strtoupper($u->salary_mode ?? 'tab') }}</span>
                    </button>
                @else
                    <span class="text-[11px] text-muted/50">—</span>
                @endif
            </td>
        @endif

        <td class="cell-attendance">
            @php
                $isMarkableRole = $u->isRO() || $u->isRM() || $u->isBM() || $u->isDM();
                $isTabMode = ($u->salary_mode ?? 'tab') === 'tab';
                $todayAtt = $u->todayAttendance;
                $canMark = $effectiveUser->hasPermission('attendance.mark') &&
                    ($effectiveUser->isSuperAdmin() || $effectiveUser->id === $u->parent_id);
            @endphp

            <span class="att-label">Today</span>
            @if ($isMarkableRole && $isTabMode && $canMark)
                <select onchange="markAttendance({{ $u->id }}, this.value, this)"
                    class="h-9 w-[112px] cursor-pointer rounded-full border border-line bg-surface-2/70 px-3 text-center text-[10px] font-extrabold uppercase tracking-wider text-ink shadow-sm outline-none transition focus:border-accent/50 focus:ring-2 focus:ring-accent/20">
                    <option value="" {{ is_null($todayAtt) ? 'selected' : '' }}>Mark</option>
                    <option value="present" {{ $todayAtt && $todayAtt->status === 'present' ? 'selected' : '' }}>Present
                    </option>
                    <option value="absent" {{ $todayAtt && $todayAtt->status === 'absent' ? 'selected' : '' }}>Absent
                    </option>
                </select>
            @elseif ($isMarkableRole && $isTabMode && $todayAtt)
                <x-ui.badge :tone="$todayAtt->status === 'present' ? 'ok' : 'bad'" dot>
                    {{ $todayAtt->status }}
                </x-ui.badge>
            @elseif ($isMarkableRole && $isTabMode)
                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-muted">
                    <span class="h-1.5 w-1.5 rounded-full bg-muted/40"></span>
                    Not marked
                </span>
            @else
                <span class="text-[11px] text-muted/50">—</span>
            @endif
        </td>

        <td class="cell-status">
            <x-ui.badge :tone="$u->status === 'active' ? 'ok' : 'warn'" dot>
                {{ $u->status }}
            </x-ui.badge>
        </td>

        <td class="cell-actions">
            <div class="flex items-center justify-end gap-1">
                @if ($u->status === 'pending' && $effectiveUser->hasPermission('team.approve_users') && $effectiveUser->canApprove($u))
                    <form action="{{ route('users.approve', $u->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex h-8 items-center gap-1 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 px-3.5 text-[10px] font-extrabold uppercase tracking-wider text-white shadow-md shadow-emerald-500/25 transition hover:brightness-110 active:scale-95"
                            title="Approve member">
                            <x-icon name="check" size="xs" />
                            Approve
                        </button>
                    </form>
                @endif

                @if ($effectiveUser->hasPermission('team.view_profile'))
                    <a href="{{ route('users.show', $u->id) }}"
                        class="inline-flex h-8 items-center gap-1 rounded-full border border-line bg-surface px-3 text-[10px] font-extrabold uppercase tracking-wider text-muted shadow-sm transition hover:border-accent/40 hover:text-accent"
                        title="View profile">
                        View
                        <x-icon name="chevron-right" size="xs" />
                    </a>
                @endif

                <span class="hidden items-center gap-0.5 min-[1400px]:inline-flex">
                    @if ($effectiveUser->canAccess($u) && $effectiveUser->hasPermission('team.generate_offer_letter'))
                        <a href="{{ route('users.joining-letter', $u->id) }}" target="_blank"
                            class="flex h-8 w-8 items-center justify-center rounded-full text-muted transition hover:bg-surface-2 hover:text-ink hover:ring-1 hover:ring-line"
                            title="Offer letter">
                            <x-icon name="document-text" size="sm" />
                        </a>
                    @endif

                    @if ($effectiveUser->hasPermission('team.generate_id_card'))
                        <a href="{{ route('users.id-card', $u->id) }}" target="_blank"
                            class="flex h-8 w-8 items-center justify-center rounded-full text-muted transition hover:bg-surface-2 hover:text-ink hover:ring-1 hover:ring-line"
                            title="ID card">
                            <x-icon name="identification" size="sm" />
                        </a>
                    @endif

                    @if ($effectiveUser->hasPermission('team.delete_users') && $u->employee_id !== 'HFSA000001')
                        <form action="{{ route('users.destroy', $u->id) }}" method="POST"
                            onsubmit="return confirm('Move this member to BIN?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="flex h-8 w-8 items-center justify-center rounded-full text-bad/80 transition hover:bg-bad-soft hover:text-bad"
                                title="Move to BIN">
                                <x-icon name="trash" size="sm" />
                            </button>
                        </form>
                    @endif
                </span>
            </div>
        </td>
    </tr>
@empty
    @php
        $colCount = 6;
        if ($canBulkApprove) {
            $colCount++;
        }
        if ($canToggleSalary) {
            $colCount++;
        }
    @endphp
    <tr>
        <td colspan="{{ $colCount }}" class="cell-empty">
            <x-ui.empty-state icon="user-group" title="No team members found"
                description="Try clearing the filters, or add a new member to build your downline." />
        </td>
    </tr>
@endforelse
