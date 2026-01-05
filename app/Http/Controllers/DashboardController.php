<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Tracking;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPaket = Paket::count();
        $paketDikirim = Paket::where('status', 'dikirim')->count();
        $paketPending = Paket::where('status', 'pending')->count();
        $paketSelesai = Paket::where('status', 'selesai')->count();

        $recentPaket = Paket::with(['customer', 'tracking'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', [
            'totalPaket' => $totalPaket,
            'paketDikirim' => $paketDikirim,
            'paketPending' => $paketPending,
            'paketSelesai' => $paketSelesai,
            'recentPaket' => $recentPaket,
        ]);
    }
}
