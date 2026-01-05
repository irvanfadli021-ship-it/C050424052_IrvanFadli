<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Tracking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(): View
    {
        return view('tracking.search');
    }

    public function search(Request $request): View
    {
        $request->validate([
            'nomor_paket' => 'required|string',
        ]);

        $nomor = trim($request->input('nomor_paket'));
        
        // Search with flexible matching - case insensitive and space tolerant
        $paket = Paket::with(['customer', 'kurir', 'trackings'])
            ->where(function($query) use ($nomor) {
                // Try exact match (case-insensitive)
                $query->whereRaw('UPPER(nomor_paket) = ?', [strtoupper($nomor)])
                    // Try match without spaces
                    ->orWhereRaw('UPPER(REPLACE(nomor_paket, " ", "")) = ?', [strtoupper(str_replace(' ', '', $nomor))])
                    // Try LIKE match
                    ->orWhere('nomor_paket', 'LIKE', "%{$nomor}%");
            })
            ->first();

        if (!$paket) {
            return view('tracking.search', [
                'error' => 'Paket dengan nomor ' . $nomor . ' tidak ditemukan. Silakan cek kembali nomor paket Anda.',
                'nomor_paket' => $nomor,
            ]);
        }

        $tracking = $paket->trackings()->latest()->get();

        return view('tracking.result', [
            'paket' => $paket,
            'tracking' => $tracking,
        ]);
    }
}
