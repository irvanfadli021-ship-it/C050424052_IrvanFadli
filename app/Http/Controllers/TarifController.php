<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TarifController extends Controller
{
    public function index(): View
    {
        $tarif = Tarif::all();
        $kotaList = Tarif::select('kota_asal')
            ->distinct()
            ->pluck('kota_asal');

        return view('tarif.index', [
            'tarif' => $tarif,
            'kotaList' => $kotaList,
        ]);
    }

    public function cek(Request $request): View
    {
        $request->validate([
            'kota_asal' => 'required|string',
            'kota_tujuan' => 'required|string',
            'alamat_pengirim' => 'required|string|max:255',
            'alamat_tujuan' => 'required|string|max:255',
        ]);

        $kotaAsal = $request->input('kota_asal');
        $kotaTujuan = $request->input('kota_tujuan');
        $alamatPengirim = $request->input('alamat_pengirim');
        $alamatTujuan = $request->input('alamat_tujuan');

        // Try to find exact tariff match
        $tarifData = Tarif::where('kota_asal', $kotaAsal)
            ->where('kota_tujuan', $kotaTujuan)
            ->first();

        // If no exact match found, provide default tariff based on distance logic
        if (!$tarifData) {
            $tarifData = $this->generateDefaultTariff($kotaAsal, $kotaTujuan);
        }

        $kotaList = Tarif::select('kota_asal')
            ->distinct()
            ->pluck('kota_asal');

        return view('tarif.index', [
            'tarif' => Tarif::all(),
            'kotaList' => $kotaList,
            'tarifData' => $tarifData,
            'kotaAsal' => $kotaAsal,
            'kotaTujuan' => $kotaTujuan,
            'alamatPengirim' => $alamatPengirim,
            'alamatTujuan' => $alamatTujuan,
            'error' => $tarifData ? null : 'Tarif tidak ditemukan untuk rute ini',
        ]);
    }

    /**
     * Generate default tariff based on province distance
     */
    private function generateDefaultTariff($kotaAsal, $kotaTujuan)
    {
        // Define distance categories (in terms of zones)
        $sameIsland = [
            'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Jambi', 
            'Sumatera Selatan', 'Bengkulu', 'Lampung', 'Bangka Belitung', 'Kepulauan Riau'
        ];
        $java = ['DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur', 'Banten'];
        $easternIndonesia = ['Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur'];
        $borneo = ['Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara'];
        $sulawesi = ['Sulawesi Utara', 'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Gorontalo', 'Sulawesi Barat'];
        $maluku = ['Maluku', 'Maluku Utara'];
        $papua = ['Papua Barat', 'Papua', 'Papua Tengah', 'Papua Pegunungan', 'Papua Selatan'];

        $tarif = [
            'kota_asal' => $kotaAsal,
            'kota_tujuan' => $kotaTujuan,
            'tarif_reguler' => 0,
            'tarif_express' => 0,
            'estimasi_reguler' => 0,
            'estimasi_express' => 0,
        ];

        // Determine tariff based on distance
        if ($kotaAsal === $kotaTujuan) {
            $tarif['tarif_reguler'] = 15000;
            $tarif['tarif_express'] = 25000;
            $tarif['estimasi_reguler'] = 1;
            $tarif['estimasi_express'] = 1;
        } elseif ($this->isInRegion($kotaAsal, $java) && $this->isInRegion($kotaTujuan, $java)) {
            // Same island (Java)
            $tarif['tarif_reguler'] = 30000;
            $tarif['tarif_express'] = 50000;
            $tarif['estimasi_reguler'] = 2;
            $tarif['estimasi_express'] = 1;
        } elseif ($this->isInRegion($kotaAsal, $sameIsland) && $this->isInRegion($kotaTujuan, $sameIsland)) {
            // Same island (Sumatra)
            $tarif['tarif_reguler'] = 40000;
            $tarif['tarif_express'] = 70000;
            $tarif['estimasi_reguler'] = 3;
            $tarif['estimasi_express'] = 2;
        } elseif ($this->isInRegion($kotaAsal, $borneo) && $this->isInRegion($kotaTujuan, $borneo)) {
            // Same island (Borneo)
            $tarif['tarif_reguler'] = 45000;
            $tarif['tarif_express'] = 75000;
            $tarif['estimasi_reguler'] = 3;
            $tarif['estimasi_express'] = 2;
        } elseif ($this->isInRegion($kotaAsal, $sulawesi) && $this->isInRegion($kotaTujuan, $sulawesi)) {
            // Same island (Sulawesi)
            $tarif['tarif_reguler'] = 50000;
            $tarif['tarif_express'] = 85000;
            $tarif['estimasi_reguler'] = 3;
            $tarif['estimasi_express'] = 2;
        } else {
            // Different islands - calculate based on distance
            $tarif['tarif_reguler'] = $this->calculateInterIslandTariff($kotaAsal, $kotaTujuan, false);
            $tarif['tarif_express'] = $this->calculateInterIslandTariff($kotaAsal, $kotaTujuan, true);
            $tarif['estimasi_reguler'] = 4;
            $tarif['estimasi_express'] = 2;
        }

        return (object) $tarif;
    }

    /**
     * Check if province is in a specific region
     */
    private function isInRegion($province, $region)
    {
        return in_array($province, $region);
    }

    /**
     * Calculate inter-island tariff
     */
    private function calculateInterIslandTariff($kotaAsal, $kotaTujuan, $isExpress = false)
    {
        // Base tariff
        $baseTariff = $isExpress ? 100000 : 60000;
        
        // Define remote provinces (requires more postage)
        $remoteLevels = [
            'level1' => ['Aceh', 'Papua', 'Papua Barat', 'Papua Tengah', 'Papua Pegunungan', 'Papua Selatan', 'Maluku', 'Maluku Utara'],
            'level2' => ['Nusa Tenggara Timur', 'Gorontalo', 'Sulawesi Barat'],
        ];

        $multiplier = 1;
        if (in_array($kotaAsal, $remoteLevels['level1']) || in_array($kotaTujuan, $remoteLevels['level1'])) {
            $multiplier = 2.5;
        } elseif (in_array($kotaAsal, $remoteLevels['level2']) || in_array($kotaTujuan, $remoteLevels['level2'])) {
            $multiplier = 1.8;
        }

        return round($baseTariff * $multiplier / 1000) * 1000;
    }
}
