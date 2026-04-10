<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PaymentReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'items');

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by order status
        if ($request->filled('order_status')) {
            $query->where('status', $request->order_status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by order number or customer name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('shipping_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15)->appends($request->query());

        // Summary statistics
        $summaryQuery = Order::query();
        if ($request->filled('date_from')) {
            $summaryQuery->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $summaryQuery->whereDate('created_at', '<=', $request->date_to);
        }

        $summary = [
            'total_orders' => (clone $summaryQuery)->count(),
            'total_paid' => (clone $summaryQuery)->where('payment_status', 'paid')->sum('total_amount'),
            'total_pending' => (clone $summaryQuery)->where('payment_status', 'pending')->sum('total_amount'),
            'total_pending_confirmation' => (clone $summaryQuery)->where('payment_status', 'pending_confirmation')->sum('total_amount'),
            'count_paid' => (clone $summaryQuery)->where('payment_status', 'paid')->count(),
            'count_pending' => (clone $summaryQuery)->where('payment_status', 'pending')->count(),
            'count_pending_confirmation' => (clone $summaryQuery)->where('payment_status', 'pending_confirmation')->count(),
        ];

        return view('petugas.reports.index', compact('orders', 'summary'));
    }

    public function downloadPdf(Request $request)
    {
        $query = Order::with('user', 'items');

        // Apply same filters as index
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        if ($request->filled('order_status')) {
            $query->where('status', $request->order_status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('shipping_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        // Summary
        $totalPaid = $orders->where('payment_status', 'paid')->sum('total_amount');
        $totalPending = $orders->where('payment_status', 'pending')->sum('total_amount');
        $totalPendingConfirmation = $orders->where('payment_status', 'pending_confirmation')->sum('total_amount');

        $filters = [
            'payment_status' => $request->payment_status,
            'order_status' => $request->order_status,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
            'search' => $request->search,
        ];

        $generatedBy = auth()->guard('petugas')->user()->username ?? 'Petugas';
        $generatedAt = Carbon::now()->format('d M Y H:i:s');

        $pdf = Pdf::loadView('petugas.reports.pdf', compact(
            'orders', 'totalPaid', 'totalPending', 'totalPendingConfirmation',
            'filters', 'generatedBy', 'generatedAt'
        ));

        $pdf->setPaper('A4', 'landscape');

        $filename = 'laporan-pembayaran-' . Carbon::now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
    }

    public function downloadSinglePdf(Order $order)
    {
        $order->load(['user', 'items']);

        $generatedBy = auth()->guard('petugas')->user()->username ?? 'Petugas';
        $generatedAt = Carbon::now()->format('d M Y H:i:s');

        $pdf = Pdf::loadView('petugas.reports.single-pdf', compact('order', 'generatedBy', 'generatedAt'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'invoice-' . $order->order_number . '.pdf';

        return $pdf->download($filename);
    }
}
