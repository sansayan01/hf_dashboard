<?php

namespace App\Http\Controllers;

use App\Services\PaymentLedgerService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Unified Payments & Donations ledger.
 * Shows every payment point: donations, membership, joining donation,
 * medicines, pathology and raw Razorpay orders, with filters, totals,
 * pending follow-up and CSV export.
 */
class PaymentLedgerController extends Controller
{
    public function __construct(protected PaymentLedgerService $ledger)
    {
    }

    private function authorize(): void
    {
        $user = auth()->user();
        if (!$user || !$user->hasFinancePermission('view')) {
            abort(403, 'Unauthorized access: You do not have permission to access payments.');
        }
    }

    public function index(Request $request)
    {
        $this->authorize();

        $filters = $this->filters($request);
        $allRows = $this->ledger->rows($filters);

        $stats = $this->ledger->stats($allRows);
        $counts = $this->ledger->counts($filters);

        $perPage = 25;
        $page = max(1, (int) $request->input('page', 1));
        $rows = new LengthAwarePaginator(
            $allRows->forPage($page, $perPage)->values(),
            $allRows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('payments.index', compact('rows', 'stats', 'counts', 'filters'));
    }

    public function export(Request $request)
    {
        $this->authorize();

        $filters = $this->filters($request);
        $rows = $this->ledger->rows($filters);

        $filename = 'payments_export_' . now()->format('Y-m-d_His') . '.csv';

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Date', 'Stream', 'Payer / Party', 'Contact', 'Description', 'Reference',
                'Total (INR)', 'Paid (INR)', 'Due (INR)', 'Status', 'Method', 'Gateway', 'Payment ID',
            ]);

            foreach ($rows as $row) {
                fputcsv($file, [
                    $row['date'] ? $row['date']->format('d/m/Y') : '-',
                    $row['stream_label'],
                    $row['title'],
                    $row['subtitle'] ?? '',
                    $row['description'] ?? '',
                    $row['reference'] ?? '',
                    number_format((float) $row['total'], 2, '.', ''),
                    number_format((float) $row['paid'], 2, '.', ''),
                    number_format((float) $row['due'], 2, '.', ''),
                    $row['status'],
                    $row['method'] ?? '',
                    $row['gateway'] ?? '',
                    $row['payment_id'] ?? '',
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, [
                '', '', '', '', '', 'TOTAL',
                number_format((float) $rows->sum('total'), 2, '.', ''),
                number_format((float) $rows->sum('paid'), 2, '.', ''),
                number_format((float) $rows->sum('due'), 2, '.', ''),
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * @return array<string,string>
     */
    private function filters(Request $request): array
    {
        $stream = (string) $request->input('stream', 'all');
        if (!array_key_exists($stream, PaymentLedgerService::STREAMS)) {
            $stream = 'all';
        }

        $status = (string) $request->input('status', '');
        if ($status !== '' && !array_key_exists($status, PaymentLedgerService::STATUSES)) {
            $status = '';
        }

        $sort = (string) $request->input('sort', 'date_desc');
        if (!in_array($sort, ['date_desc', 'date_asc', 'amount_desc', 'paid_desc', 'due_desc'], true)) {
            $sort = 'date_desc';
        }

        return [
            'stream' => $stream,
            'status' => $status,
            'search' => trim((string) $request->input('search', '')),
            'date_from' => $request->filled('date_from') ? (string) $request->input('date_from') : '',
            'date_to' => $request->filled('date_to') ? (string) $request->input('date_to') : '',
            'sort' => $sort,
        ];
    }
}
