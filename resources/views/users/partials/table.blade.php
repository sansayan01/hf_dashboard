@php
    $effectiveUser = \App\Models\User::getEffectiveUser();
    $canBulkApprove = $effectiveUser->hasPermission('team.bulk_actions') && $effectiveUser->hasPermission('team.approve_users');
    $canToggleSalary = $effectiveUser->hasPermission('team.toggle_salary_mode');
@endphp

@forelse($users as $u)
    <tr>
        @if ($canBulkApprove)
            <td class="cell-select">
                <input type="checkbox" name="selected_users[]" value="{{ $u->id }}" form="bulk-actions-form"
                    data-status="{{ $u->status }}"
                    aria-label="Select {{ $u->profile?->full_name ?? $u->employee_id }}"
                    class="user-checkbox h-4 w-4 rounded border-line bg-surface text-accent focus:ring-2 focus:ring-accent/30">
            </td>
        @endif

        <td class="cell-member">
            <a href="{{ route('users.show', $u->id) }}" class="group flex min-w-0 items-center gap-3">
                @if ($u->profile?->profile_picture)
                    <img src="{{ $u->profile->getProfilePictureUrl() }}" alt=""
                        class="h-10 w-10 shrink-0 rounded-full border border-line object-cover" loading="lazy">
                @else
                    <span
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent/10 text-sm font-bold text-accent">
                        {{ mb_substr($u->profile?->full_name ?? $u->employee_id ?? 'U', 0, 1) }}
                    </span>
                @endif
                <span class="min-w-0">
                    <span
                        class="block truncate text-[13px] font-semibold leading-tight text-ink transition-colors group-hover:text-accent">
                        {{ $u->profile?->full_name ?? 'Incomplete profile' }}
                    </span>
                    <span class="mt-1 flex items-center gap-1.5 text-[11px] text-muted">
                        <span class="font-semibold tracking-wide">{{ $u->employee_id }}</span>
                        <span class="joined-mobile">· Joined {{ $u->created_at->format('M Y') }}</span>
                    </span>
                </span>
            </a>
        </td>

        <td class="cell-designation">
            <span
                class="inline-flex items-center rounded-md border border-line bg-surface-2 px-2 py-1 text-[10px] font-bold uppercase tracking-[0.06em] text-muted">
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
                        class="inline-flex items-center gap-1.5 rounded-lg border px-2 py-1 text-[10px] font-bold uppercase tracking-wider transition
                            {{ ($u->salary_mode ?? 'tab') === 'dab'
                                ? 'border-violet-500/25 bg-violet-500/10 text-violet-600 dark:text-violet-400'
                                : 'border-blue-500/25 bg-blue-500/10 text-blue-600 dark:text-blue-400' }}"
                        data-mode="{{ $u->salary_mode ?? 'tab' }}">
                        <span
                            class="h-1.5 w-1.5 rounded-full {{ ($u->salary_mode ?? 'tab') === 'dab' ? 'bg-violet-500' : 'bg-blue-500' }}"></span>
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

            @if ($isMarkableRole && $isTabMode && $canMark)
                <select onchange="markAttendance({{ $u->id }}, this.value, this)"
                    class="h-8 rounded-lg border border-line bg-surface px-2 text-[10px] font-bold uppercase tracking-wider text-ink outline-none focus:ring-2 focus:ring-accent/20">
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
                            class="inline-flex h-8 items-center gap-1 rounded-lg bg-ok-soft px-2.5 text-[10px] font-bold uppercase tracking-wider text-ok transition hover:bg-ok/15"
                            title="Approve member">
                            <x-icon name="check" size="xs" />
                            Approve
                        </button>
                    </form>
                @endif

                @if ($effectiveUser->hasPermission('team.view_profile'))
                    <a href="{{ route('users.show', $u->id) }}"
                        class="inline-flex h-8 items-center gap-1 rounded-lg border border-line bg-surface px-2.5 text-[10px] font-bold uppercase tracking-wider text-muted transition hover:bg-surface-2 hover:text-ink"
                        title="View profile">
                        View
                        <x-icon name="chevron-right" size="xs" />
                    </a>
                @endif

                <span class="hidden items-center gap-0.5 md:inline-flex">
                    @if ($effectiveUser->canAccess($u) && $effectiveUser->hasPermission('team.generate_offer_letter'))
                        <a href="{{ route('users.joining-letter', $u->id) }}" target="_blank"
                            class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:bg-surface-2 hover:text-ink"
                            title="Offer letter">
                            <x-icon name="document-text" size="sm" />
                        </a>
                    @endif

                    @if ($effectiveUser->hasPermission('team.generate_id_card'))
                        <a href="{{ route('users.id-card', $u->id) }}" target="_blank"
                            class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:bg-surface-2 hover:text-ink"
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
                                class="flex h-8 w-8 items-center justify-center rounded-lg text-bad/80 transition hover:bg-bad-soft hover:text-bad"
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
