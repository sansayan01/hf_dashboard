@extends('layouts.app')

@section('header_title', 'Donations')

@section('css')
    <style>
        .don-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 4px 12px rgba(0, 0, 0, 0.03);
        }
        .dark .don-card {
            background: #1a1f2e;
            border-color: rgba(255, 255, 255, 0.06);
        }
        .don-stat-label {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .don-stat-value {
            font-variant-numeric: tabular-nums;
            font-weight: 800;
            font-size: 24px;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .dark .don-stat-value { color: #f1f5f9; }
        .don-input {
            width: 100%;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 500;
            color: #1e293b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
        }
        .dark .don-input {
            background: rgba(15, 23, 42, 0.5);
            border-color: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
        }
        .don-input:focus {
            border-color: #e11d48;
            box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.08);
        }
        .don-label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }
        .don-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .don-table th {
            padding: 13px 16px;
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            text-align: left;
            background: #fafbfc;
            border-bottom: 1px solid #f1f5f9;
            white-space: nowrap;
        }
        .dark .don-table th {
            background: rgba(15, 23, 42, 0.4);
            border-bottom-color: rgba(255, 255, 255, 0.04);
        }
        .don-table td {
            padding: 13px 16px;
            font-size: 13px;
            border-bottom: 1px solid #f8fafc;
            vertical-align: middle;
        }
        .dark .don-table td { border-bottom-color: rgba(255, 255, 255, 0.03); }
        .don-table tbody tr:hover { background: #f8fafc; }
        .dark .don-table tbody tr:hover { background: rgba(255, 255, 255, 0.02); }
        .badge-paid { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-pending { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-failed { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .dark .badge-paid { background: rgba(16, 185, 129, .12); color: #34d399; border-color: rgba(16, 185, 129, .25); }
        .dark .badge-pending { background: rgba(245, 158, 11, .12); color: #fbbf24; border-color: rgba(245, 158, 11, .25); }
        .dark .badge-failed { background: rgba(239, 68, 68, .12); color: #f87171; border-color: rgba(239, 68, 68, .25); }
        .don-tab {
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            color: #64748b;
            background: #fff;
            transition: all .15s ease;
        }
        .dark .don-tab { background: rgba(30, 41, 59, .6); border-color: rgba(255, 255, 255, .08); color: #94a3b8; }
        .don-tab.active { background: #e11d48; border-color: #e11d48; color: #fff; }
    </style>
@endsection

@section('content')
    @php
        $canEdit = auth()->user()->hasFinancePermission('edit');
        $queryBase = request()->except('status', 'page');
    @endphp

    <div class="max-w-7xl mx-auto pb-12">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
            <div class="flex items-center gap-3">
                <a href="{{ route('finances.index') }}" class="text-slate-400 hover:text-rose-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Donations</h2>
                    <p class="text-xs text-slate-400 font-medium">Donor records, payments received and follow-ups</p>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('payments.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-violet-50 text-violet-700 border border-violet-200 text-xs font-bold hover:bg-violet-100 transition">
                    All Payments
                </a>
                <a href="{{ route('donations.export', request()->query()) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 text-xs font-bold hover:border-rose-300 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                </a>
                @if($canEdit)
                    <a href="{{ route('donations.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Record Donation
                    </a>
                @endif
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="don-card p-5">
                <div class="don-stat-label mb-2">Total Received</div>
                <div class="don-stat-value">₹{{ number_format($stats['paidTotal'], 2) }}</div>
                <div class="text-[11px] text-slate-400 font-medium mt-1">Paid donations in this view</div>
            </div>
            <div class="don-card p-5">
                <div class="don-stat-label mb-2">Paid Donations</div>
                <div class="don-stat-value">{{ $stats['paidCount'] }}</div>
                <div class="text-[11px] text-slate-400 font-medium mt-1">Donors who completed payment</div>
            </div>
            <div class="don-card p-5">
                <div class="don-stat-label mb-2">Pending (Not Completed)</div>
                <div class="don-stat-value text-amber-600">{{ $stats['pendingCount'] }}</div>
                <div class="text-[11px] text-slate-400 font-medium mt-1">₹{{ number_format($stats['pendingTotal'], 2) }} not paid
                    @if($stats['failedCount'] > 0) · {{ $stats['failedCount'] }} failed @endif
                </div>
            </div>
            <div class="don-card p-5">
                <div class="don-stat-label mb-2">This Month</div>
                <div class="don-stat-value text-emerald-600">₹{{ number_format($stats['thisMonthTotal'], 2) }}</div>
                <div class="text-[11px] text-slate-400 font-medium mt-1">{{ now()->format('F Y') }}</div>
            </div>
        </div>

        {{-- Status tabs --}}
        <div class="flex flex-wrap items-center gap-2 mb-5">
            @php
                $tabs = [
                    'all' => ['label' => 'All', 'count' => $statusCounts['all']],
                    'paid' => ['label' => 'Paid', 'count' => $statusCounts['paid']],
                    'pending' => ['label' => 'Pending (did not complete)', 'count' => $statusCounts['pending']],
                    'failed' => ['label' => 'Failed', 'count' => $statusCounts['failed']],
                ];
                $activeStatus = request('status', 'all');
            @endphp
            @foreach($tabs as $key => $tab)
                <a href="{{ route('donations.index', $key === 'all' ? $queryBase : array_merge($queryBase, ['status' => $key])) }}"
                    class="don-tab {{ $activeStatus === $key ? 'active' : '' }}">
                    {{ $tab['label'] }} <span class="opacity-70">({{ $tab['count'] }})</span>
                </a>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="don-card p-5 mb-5">
            <form method="GET" action="{{ route('donations.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                <div class="lg:col-span-2">
                    <label class="don-label">Search donor</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Name, email, phone, receipt no..." class="don-input">
                </div>
                <div>
                    <label class="don-label">Status</label>
                    <select name="status" class="don-input">
                        <option value="">All status</option>
                        @foreach(\App\Models\Donation::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="don-label">Source</label>
                    <select name="source" class="don-input">
                        <option value="">All sources</option>
                        @foreach(\App\Models\Donation::SOURCES as $key => $label)
                            <option value="{{ $key }}" {{ request('source') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="don-label">From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="don-input">
                </div>
                <div>
                    <label class="don-label">To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="don-input">
                </div>
                <div class="lg:col-span-6 flex items-center gap-2">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-bold">Apply</button>
                    <a href="{{ route('donations.index') }}"
                        class="px-4 py-2 rounded-lg border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-500">Clear</a>
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="don-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="don-table">
                    <thead>
                        <tr>
                            <th>Donor</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Source</th>
                            <th>Receipt</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                            <tr>
                                <td>
                                    <div class="font-bold text-slate-800 dark:text-white">{{ $donation->donorName() }}</div>
                                    <div class="text-[11px] text-slate-400 font-medium">
                                        @if($donation->email) {{ $donation->email }} @endif
                                        @if($donation->email && $donation->phone) · @endif
                                        @if($donation->phone) {{ $donation->phone }} @endif
                                    </div>
                                    @if($donation->message)
                                        <div class="text-[11px] text-slate-400 italic mt-1 max-w-xs truncate" title="{{ $donation->message }}">
                                            "{{ $donation->message }}"
                                        </div>
                                    @endif
                                </td>
                                <td class="font-bold text-slate-800 dark:text-white" style="font-variant-numeric:tabular-nums">
                                    ₹{{ number_format((float) $donation->amount, 2) }}
                                </td>
                                <td>
                                    <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-bold badge-{{ $donation->status }}">
                                        {{ $donation->statusLabel() }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ $donation->sourceLabel() }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $donation->paymentMethodLabel() }}</div>
                                </td>
                                <td class="text-xs font-semibold text-slate-600 dark:text-slate-300">
                                    {{ $donation->receipt_number ?? '—' }}
                                </td>
                                <td class="text-xs text-slate-500 font-medium" style="white-space:nowrap">
                                    {{ ($donation->paid_at ?? $donation->created_at)?->format('d M Y') }}
                                    <div class="text-[11px] text-slate-400">{{ ($donation->paid_at ?? $donation->created_at)?->format('h:i A') }}</div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        @if($donation->isPaid())
                                            <a href="{{ route('donations.receipt', $donation) }}" target="_blank"
                                                class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-white/5 text-[11px] font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-200">Receipt</a>
                                        @endif
                                        @if($canEdit)
                                            @if(!$donation->isPaid())
                                                <form method="POST" action="{{ route('donations.mark-paid', $donation) }}" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold hover:bg-emerald-100">Mark paid</button>
                                                </form>
                                            @endif
                                            <a href="{{ route('donations.edit', $donation) }}"
                                                class="px-2.5 py-1 rounded-md bg-rose-50 text-rose-600 border border-rose-200 text-[11px] font-bold hover:bg-rose-100">Edit</a>
                                            <form method="POST" action="{{ route('donations.destroy', $donation) }}" class="inline"
                                                onsubmit="return confirm('Delete this donation record permanently?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-2.5 py-1 rounded-md bg-red-50 text-red-600 border border-red-200 text-[11px] font-bold hover:bg-red-100">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-10 text-slate-400 text-sm font-medium">
                                    No donation records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($donations->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 dark:border-white/5">
                    {{ $donations->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
