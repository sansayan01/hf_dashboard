@extends('layouts.app')

@section('header_title', 'Payments & Donations')

@section('css')
    <style>
        .pay-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 4px 12px rgba(0, 0, 0, 0.03);
        }
        .dark .pay-card { background: #1a1f2e; border-color: rgba(255, 255, 255, 0.06); }
        .pay-stat-label { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; }
        .pay-stat-value { font-variant-numeric: tabular-nums; font-weight: 800; font-size: 24px; color: #0f172a; letter-spacing: -0.02em; }
        .dark .pay-stat-value { color: #f1f5f9; }
        .pay-input {
            width: 100%; padding: 8px 12px; font-size: 13px; font-weight: 500; color: #1e293b;
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; outline: none;
        }
        .dark .pay-input { background: rgba(15, 23, 42, 0.5); border-color: rgba(255, 255, 255, 0.08); color: #e2e8f0; }
        .pay-input:focus { border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.08); }
        .pay-label {
            display: block; font-size: 10px; font-weight: 700; color: #94a3b8;
            text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;
        }
        .pay-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .pay-table th {
            padding: 13px 14px; font-size: 10px; font-weight: 700; color: #94a3b8;
            text-transform: uppercase; letter-spacing: 0.06em; text-align: left;
            background: #fafbfc; border-bottom: 1px solid #f1f5f9; white-space: nowrap;
        }
        .dark .pay-table th { background: rgba(15, 23, 42, 0.4); border-bottom-color: rgba(255, 255, 255, 0.04); }
        .pay-table td { padding: 12px 14px; font-size: 13px; border-bottom: 1px solid #f8fafc; vertical-align: middle; }
        .dark .pay-table td { border-bottom-color: rgba(255, 255, 255, 0.03); }
        .pay-table tbody tr:hover { background: #f8fafc; }
        .dark .pay-table tbody tr:hover { background: rgba(255, 255, 255, 0.02); }
        .pay-badge { display: inline-block; padding: 3px 9px; font-size: 10px; font-weight: 700; border-radius: 6px; border: 1px solid; white-space: nowrap; }
        .st-paid { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
        .st-partial { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
        .st-pending { background: #fffbeb; color: #b45309; border-color: #fde68a; }
        .st-failed { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .dark .st-paid { background: rgba(16, 185, 129, .12); color: #34d399; border-color: rgba(16, 185, 129, .25); }
        .dark .st-partial { background: rgba(59, 130, 246, .12); color: #60a5fa; border-color: rgba(59, 130, 246, .25); }
        .dark .st-pending { background: rgba(245, 158, 11, .12); color: #fbbf24; border-color: rgba(245, 158, 11, .25); }
        .dark .st-failed { background: rgba(239, 68, 68, .12); color: #f87171; border-color: rgba(239, 68, 68, .25); }
        .pay-tab {
            display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; font-size: 12px; font-weight: 700;
            border-radius: 999px; border: 1px solid #e2e8f0; color: #64748b; background: #fff; transition: all .15s ease;
        }
        .dark .pay-tab { background: rgba(30, 41, 59, .6); border-color: rgba(255, 255, 255, .08); color: #94a3b8; }
        .pay-tab.active { background: #7c3aed; border-color: #7c3aed; color: #fff; }
        .stream-badge { display: inline-block; padding: 2px 8px; font-size: 10px; font-weight: 700; border-radius: 5px; background: #f1f5f9; color: #475569; }
        .dark .stream-badge { background: rgba(255, 255, 255, .06); color: #cbd5e1; }
    </style>
@endsection

@section('content')
    @php
        $q = request()->query();
        $stream = $filters['stream'] ?? 'all';
        $streams = \App\Services\PaymentLedgerService::STREAMS;
        $statuses = \App\Services\PaymentLedgerService::STATUSES;
        $linkFor = function (array $extra = []) use ($q) {
            return route('payments.index', array_merge($q, $extra));
        };
    @endphp

    <div class="max-w-7xl mx-auto pb-12">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('finances.index') }}" class="text-slate-400 hover:text-violet-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Payments &amp; Donations</h2>
                    <p class="text-xs text-slate-400 font-medium">Every payment point of the portal in one ledger</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('donations.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold hover:bg-rose-100 transition">
                    Donation Records
                </a>
                <a href="{{ route('payments.export', request()->query()) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-xs font-bold hover:border-violet-300 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                </a>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="pay-card p-5">
                <div class="pay-stat-label mb-2">Total Collected</div>
                <div class="pay-stat-value text-emerald-600">₹{{ number_format($stats['collected'], 2) }}</div>
                <div class="text-[11px] text-slate-400 font-medium mt-1">{{ $stats['count'] }} records in this view</div>
            </div>
            <div class="pay-card p-5">
                <div class="pay-stat-label mb-2">Outstanding Due</div>
                <div class="pay-stat-value text-amber-600">₹{{ number_format($stats['due'], 2) }}</div>
                <div class="text-[11px] text-slate-400 font-medium mt-1">{{ $stats['pendingCount'] }} pending · {{ $stats['partialCount'] }} partial</div>
            </div>
            <div class="pay-card p-5">
                <div class="pay-stat-label mb-2">This Month Collected</div>
                <div class="pay-stat-value">₹{{ number_format($stats['thisMonth'], 2) }}</div>
                <div class="text-[11px] text-slate-400 font-medium mt-1">{{ now()->format('F Y') }}</div>
            </div>
            <div class="pay-card p-5">
                <div class="pay-stat-label mb-2">Needs Follow-up</div>
                <div class="pay-stat-value text-rose-600">{{ $stats['unpaidCount'] }}</div>
                <div class="text-[11px] text-slate-400 font-medium mt-1">{{ $stats['failedCount'] }} failed · {{ $stats['paidCount'] }} paid</div>
            </div>
        </div>

        {{-- Stream breakdown --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
            @foreach($stats['byStream'] as $key => $item)
                <a href="{{ $linkFor(['stream' => $key, 'page' => null]) }}"
                    class="pay-card p-3.5 hover:border-violet-300 transition {{ $stream === $key ? 'border-violet-400 ring-1 ring-violet-200' : '' }}">
                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ $item['label'] }}</div>
                    <div class="text-base font-extrabold text-slate-800 dark:text-white mt-1" style="font-variant-numeric:tabular-nums">₹{{ number_format($item['collected'], 0) }}</div>
                    <div class="text-[10px] text-slate-400 font-medium">{{ $item['count'] }} records @if($item['due'] > 0) · ₹{{ number_format($item['due'], 0) }} due @endif</div>
                </a>
            @endforeach
        </div>

        {{-- Stream tabs --}}
        <div class="flex flex-wrap items-center gap-2 mb-4">
            @foreach($streams as $key => $label)
                @php $count = $counts['streams'][$key] ?? 0; @endphp
                <a href="{{ $linkFor(['stream' => $key, 'page' => null]) }}"
                    class="pay-tab {{ $stream === $key ? 'active' : '' }}">
                    {{ $label }} <span class="opacity-70">({{ $count }})</span>
                </a>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="pay-card p-5 mb-5">
            <form method="GET" action="{{ route('payments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                <input type="hidden" name="stream" value="{{ $stream }}">
                <div class="lg:col-span-2">
                    <label class="pay-label">Search</label>
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Name, phone, receipt, payment ID..." class="pay-input">
                </div>
                <div>
                    <label class="pay-label">Status</label>
                    <select name="status" class="pay-input">
                        <option value="">All statuses</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ $filters['status'] === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="pay-label">From</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="pay-input">
                </div>
                <div>
                    <label class="pay-label">To</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="pay-input">
                </div>
                <div>
                    <label class="pay-label">Sort</label>
                    <select name="sort" class="pay-input">
                        <option value="date_desc" {{ $filters['sort'] === 'date_desc' ? 'selected' : '' }}>Newest first</option>
                        <option value="date_asc" {{ $filters['sort'] === 'date_asc' ? 'selected' : '' }}>Oldest first</option>
                        <option value="amount_desc" {{ $filters['sort'] === 'amount_desc' ? 'selected' : '' }}>Highest amount</option>
                        <option value="paid_desc" {{ $filters['sort'] === 'paid_desc' ? 'selected' : '' }}>Highest paid</option>
                        <option value="due_desc" {{ $filters['sort'] === 'due_desc' ? 'selected' : '' }}>Highest due</option>
                    </select>
                </div>
                <div class="lg:col-span-6 flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-bold">Apply</button>
                    <a href="{{ route('payments.index', ['stream' => $stream]) }}" class="px-4 py-2 rounded-lg border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-500">Clear Filters</a>
                </div>
            </form>
        </div>

        {{-- Ledger table --}}
        <div class="pay-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="pay-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Stream</th>
                            <th>Payer / Party</th>
                            <th>Description</th>
                            <th>Reference</th>
                            <th style="text-align:right">Total</th>
                            <th style="text-align:right">Paid</th>
                            <th style="text-align:right">Due</th>
                            <th>Status</th>
                            <th>Method</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            <tr>
                                <td class="text-xs text-slate-500 font-medium" style="white-space:nowrap">
                                    {{ $row['date']?->format('d M Y') ?? '—' }}
                                    <div class="text-[11px] text-slate-400">{{ $row['date']?->format('h:i A') }}</div>
                                </td>
                                <td><span class="stream-badge">{{ $row['stream_label'] }}</span></td>
                                <td>
                                    <div class="font-bold text-slate-800 dark:text-white">{{ $row['title'] }}</div>
                                    @if(!empty($row['subtitle']))
                                        <div class="text-[11px] text-slate-400 font-medium">{{ $row['subtitle'] }}</div>
                                    @endif
                                </td>
                                <td class="text-xs text-slate-600 dark:text-slate-300 max-w-[220px]">
                                    <div class="truncate" title="{{ $row['description'] }}">{{ $row['description'] }}</div>
                                    @if(!empty($row['payment_id']))
                                        <div class="text-[10px] text-slate-400 mt-0.5 truncate" title="{{ $row['payment_id'] }}">{{ $row['payment_id'] }}</div>
                                    @endif
                                </td>
                                <td class="text-xs font-semibold text-slate-600 dark:text-slate-300" style="white-space:nowrap">{{ $row['reference'] }}</td>
                                <td class="text-xs font-bold text-slate-800 dark:text-white" style="text-align:right;font-variant-numeric:tabular-nums">₹{{ number_format($row['total'], 2) }}</td>
                                <td class="text-xs font-bold text-emerald-600" style="text-align:right;font-variant-numeric:tabular-nums">₹{{ number_format($row['paid'], 2) }}</td>
                                <td class="text-xs font-bold {{ $row['due'] > 0 ? 'text-amber-600' : 'text-slate-400' }}" style="text-align:right;font-variant-numeric:tabular-nums">₹{{ number_format($row['due'], 2) }}</td>
                                <td><span class="pay-badge st-{{ $row['status'] }}">{{ $statuses[$row['status']] ?? ucfirst($row['status']) }}</span></td>
                                <td class="text-xs font-semibold text-slate-600 dark:text-slate-300">
                                    {{ $row['method'] }}
                                    <div class="text-[10px] text-slate-400 font-medium">{{ $row['gateway'] }}</div>
                                </td>
                                <td>
                                    @if($row['link'])
                                        <a href="{{ $row['link'] }}"
                                            class="inline-block px-2.5 py-1 rounded-md bg-violet-50 text-violet-700 border border-violet-200 text-[11px] font-bold hover:bg-violet-100">{{ $row['link_label'] ?? 'Open' }}</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-10 text-slate-400 text-sm font-medium">No payment records found for these filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($rows->count() > 0)
                        <tfoot>
                            <tr class="bg-slate-50 dark:bg-white/5">
                                <td colspan="5" class="text-xs font-bold text-slate-500 uppercase tracking-wider" style="text-align:right">Page Total</td>
                                <td class="text-xs font-extrabold text-slate-900 dark:text-white" style="text-align:right;font-variant-numeric:tabular-nums">₹{{ number_format($rows->sum('total'), 2) }}</td>
                                <td class="text-xs font-extrabold text-emerald-700" style="text-align:right;font-variant-numeric:tabular-nums">₹{{ number_format($rows->sum('paid'), 2) }}</td>
                                <td class="text-xs font-extrabold text-amber-700" style="text-align:right;font-variant-numeric:tabular-nums">₹{{ number_format($rows->sum('due'), 2) }}</td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
            @if($rows->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 dark:border-white/5">
                    {{ $rows->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
