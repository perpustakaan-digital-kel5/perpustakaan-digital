<?php

namespace App\Http\Controllers;

use App\Models\BookOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Query dasar data pesanan
        $query = BookOrder::with('book');

        // Filter berdasarkan tanggal jika diisi
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } elseif ($startDate) {
            $query->where('created_at', '>=', $startDate . ' 00:00:00');
        } elseif ($endDate) {
            $query->where('created_at', '<=', $endDate . ' 23:59:59');
        }

        $orders = $query->latest()->get();

        // Hitung Statistik Ringkas & Total Denda Masuk
        $totalOrders = $orders->count();
        $todayOrders = BookOrder::whereDate('created_at', now()->today())->count();
        $totalFines = $orders->where('status', 'dikembalikan')->sum('fine_amount');

        // Cari buku yang paling sering dipesan
        $mostOrderedBook = BookOrder::select('book_id', DB::raw('count(*) as total'))
            ->groupBy('book_id')
            ->orderByDesc('total')
            ->with('book')
            ->first();

        return view('admin.reports.index', compact(
            'orders',
            'totalOrders',
            'todayOrders',
            'totalFines',
            'mostOrderedBook',
            'startDate',
            'endDate'
        ));
    }
}