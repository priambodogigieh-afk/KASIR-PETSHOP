<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'totalProducts' => Product::count(),
            'totalTransactions' => Transaction::count(),
            'totalRevenue' => Transaction::sum('total_amount'),
            'lowStockProducts' => Product::where('stock', '<=', 5)->orderBy('stock')->get(),
            'recentTransactions' => Transaction::latest()->take(5)->get(),
        ]);
    }
}
