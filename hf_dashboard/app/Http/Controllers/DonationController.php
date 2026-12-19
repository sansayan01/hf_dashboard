<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Dashboard Donations module.
 *
 * Tracks all donations: online payments from hforg.in (created by
 * PublicDonationController) and offline donations entered by the team.
 * Shows who paid, who started but did not complete (pending / failed),
 * totals, filters and CSV export.
 */
class DonationController extends Controller
{
    private function authorizeFinanceAccess($action = 'view')
    {
        $currentUser = auth()->user();
        if (!$currentUser || !$currentUser->hasFinancePermission($action)) {
            abort(403, 'Unauthorized access: You do not have permission to access donation records.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeFinanceAccess('view');

        $query = Donation::with('recordedBy');
        $this->applyFilters($query, $request);

        // Base (unfiltered by status) counts for the status tabs
        $baseQuery = Donation::query();
        $this->applyFilters($baseQuery, $request, true);

        $statusCounts = [
            'all' => (clone $baseQuery)->count(),
            'paid' => (clone $baseQuery)->where('status', 'paid')->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'failed' => (clone $baseQuery)->where('status', 'failed')->count(),
        ];

        // Stats follow the active filters
        $stats = [
            'paidTotal' => (float) (clone $query)->where('status', 'paid')->sum('amount'),
            'paidCount' => (clone $query)->where('status', 'paid')->count(),
            'pendingCount' => (clone $query)->where('status', 'pending')->count(),
            'pendingTotal' => (float) (clone $query)->where('status', 'pending')->sum('amount'),
            'failedCount' => (clone $query)->where('status', 'failed')->count(),
            'thisMonthTotal' => (float) (clone $query)->where('status', 'paid')
                ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('amount'),
        ];

        $donations = $query->paginate(25)->withQueryString();

        return view('donations.index', compact('donations', 'stats', 'statusCounts'));
    }

    public function create()
    {
        $this->authorizeFinanceAccess('edit');

        return view('donations.form', ['donation' => new Donation([
            'status' => 'paid',
            'source' => 'offline',
            'paid_at' => now(),
        ])]);
    }

    public function store(Request $request)
    {
        $this->authorizeFinanceAccess('edit');

        $validated = $this->validated($request);
        $validated['source'] = $validated['source'] ?? 'offline';
        if ($validated['source'] === 'offline') {
            $validated['recorded_by'] = Auth::id();
        }
        $validated = $this->preparePaymentState($validated);

        Donation::create($validated);

        return redirect()->route('donations.index')->with('success', 'Donation recorded successfully.');
    }

    public function edit(Donation $donation)
    {
        $this->authorizeFinanceAccess('edit');

        return view('donations.form', compact('donation'));
    }

    public function update(Request $request, Donation $donation)
    {
        $this->authorizeFinanceAccess('edit');

        $validated = $this->validated($request);
        if (!array_key_exists('source', $validated) || !$validated['source']) {
            unset($validated['source']);
        }
        $validated = $this->preparePaymentState($validated, $donation);

        $donation->update($validated);

        return redirect()->route('donations.index')->with('success', 'Donation updated successfully.');
    }

    public function markPaid(Donation $donation)
    {
        $this->authorizeFinanceAccess('edit');

        if ($donation->status !== 'paid') {
            $donation->update([
                'status' => 'paid',
                'paid_at' => $donation->paid_at ?: now(),
                'receipt_number' => $donation->receipt_number ?: Donation::generateReceiptNumber(),
            ]);
        }

        return back()->with('success', 'Donation marked as paid.');
    }

    public function destroy(Donation $donation)
    {
        $this->authorizeFinanceAccess('edit');

        $donation->delete();

        return redirect()->route('donations.index')->with('success', 'Donation record deleted.');
    }

    public function receipt(Donation $donation)
    {
        $this->authorizeFinanceAccess('view');

        return view('donations.receipt', compact('donation'));
    }

    public function export(Request $request)
    {
        $this->authorizeFinanceAccess('view');

        $query = Donation::with('recordedBy')->latest('created_at');
        $this->applyFilters($query, $request);
        $donations = $query->get();

        $filename = 'donations_export_' . now()->format('Y-m-d_His') . '.csv';

        $callback = function () use ($donations) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'ID', 'Receipt No', 'Donor Name', 'Email', 'Phone', 'Amount (INR)',
                'Status', 'Source', 'Payment Method', 'PAN', 'Address', 'Message',
                'Notes', 'Razorpay Order ID', 'Razorpay Payment ID', 'Paid At',
                'Recorded By', 'Created At',
            ]);

            foreach ($donations as $donation) {
                fputcsv($file, [
                    $donation->id,
                    $donation->receipt_number ?? '-',
                    $donation->name ?? '-',
                    $donation->email ?? '-',
                    $donation->phone ?? '-',
                    number_format((float) $donation->amount, 2, '.', ''),
                    $donation->status,
                    $donation->source,
                    $donation->payment_method ?? '-',
                    $donation->pan_number ?? '-',
                    $donation->address ?? '-',
                    $donation->message ?? '-',
                    $donation->notes ?? '-',
                    $donation->razorpay_order_id ?? '-',
                    $donation->razorpay_payment_id ?? '-',
                    $donation->paid_at ? $donation->paid_at->format('d/m/Y H:i') : '-',
                    $donation->recordedBy?->profile?->full_name ?? 'Website / System',
                    $donation->created_at?->format('d/m/Y H:i'),
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, ['', '', '', '', '', 'TOTAL PAID', number_format((float) $donations->where('status', 'paid')->sum('amount'), 2, '.', '')]);

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function validated(Request $request): array
    {
        $methods = implode(',', array_keys(Donation::PAYMENT_METHODS));

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
            'pan_number' => 'nullable|string|max:10',
            'amount' => 'required|numeric|min:1|max:10000000',
            'message' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:2000',
            'status' => 'required|in:' . implode(',', array_keys(Donation::STATUSES)),
            'source' => 'nullable|in:' . implode(',', array_keys(Donation::SOURCES)),
            'payment_method' => 'nullable|in:' . $methods,
            'paid_at' => 'nullable|date',
        ]);

        if (!empty($validated['pan_number'])) {
            $validated['pan_number'] = strtoupper(preg_replace('/\s+/', '', $validated['pan_number']));
        }

        return $validated;
    }

    private function preparePaymentState(array $validated, ?Donation $existing = null): array
    {
        if ($validated['status'] === 'paid') {
            if (empty($validated['paid_at'])) {
                $validated['paid_at'] = $existing?->paid_at ?: now();
            }
            if (empty($existing?->receipt_number)) {
                $validated['receipt_number'] = Donation::generateReceiptNumber();
            }
        } else {
            $validated['paid_at'] = null;
        }

        return $validated;
    }

    private function applyFilters($query, Request $request, bool $ignoreStatus = false): void
    {
        if (!$ignoreStatus && $request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('receipt_number', 'like', "%{$search}%")
                    ->orWhere('razorpay_order_id', 'like', "%{$search}%")
                    ->orWhere('razorpay_payment_id', 'like', "%{$search}%")
                    ->orWhere('pan_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort_by')) {
            $sortBy = $request->sort_by;
            $allowed = ['created_at', 'paid_at', 'amount', 'name', 'status'];
            if (in_array($sortBy, $allowed, true)) {
                $query->orderBy($sortBy, $request->sort_dir === 'asc' ? 'asc' : 'desc');
            }
        } else {
            $query->orderByDesc('created_at');
        }
    }
}
