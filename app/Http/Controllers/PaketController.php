<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Customer;
use App\Models\Kurir;
use App\Models\Cabang;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pakets = Paket::with(['customer', 'kurir', 'cabang'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('paket.index', compact('pakets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('nama_customer')->get();
        $kurirs = Kurir::orderBy('nama_kurir')->get();
        $cabangs = Cabang::orderBy('nama_cabang')->get();
        
        return view('paket.create', compact('customers', 'kurirs', 'cabangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_paket' => 'required|unique:pakets',
            'customer_id' => 'required|exists:customers,id',
            'kurir_id' => 'nullable|exists:kurirs,id',
            'cabang_id' => 'required|exists:cabangs,id',
            'berat' => 'required|numeric|min:0',
            'panjang' => 'nullable|numeric|min:0',
            'lebar' => 'nullable|numeric|min:0',
            'tinggi' => 'nullable|numeric|min:0',
            'isi_paket' => 'required|string|max:255',
            'nilai_paket' => 'nullable|numeric|min:0',
            'alamat_tujuan' => 'required|string',
            'kota_tujuan' => 'required|string|max:100',
            'provinsi_tujuan' => 'required|string|max:100',
            'status' => 'required|in:pending,dikirim,selesai',
            'tanggal_pengiriman' => 'nullable|date',
        ]);

        Paket::create($validated);

        return redirect()->route('paket.index')
            ->with('success', 'Paket berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Paket $paket)
    {
        $paket->load(['customer', 'kurir', 'cabang', 'trackings']);
        
        return view('paket.show', compact('paket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Paket $paket)
    {
        $customers = Customer::orderBy('nama_customer')->get();
        $kurirs = Kurir::orderBy('nama_kurir')->get();
        $cabangs = Cabang::orderBy('nama_cabang')->get();
        
        return view('paket.edit', compact('paket', 'customers', 'kurirs', 'cabangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Paket $paket)
    {
        $validated = $request->validate([
            'nomor_paket' => 'required|unique:pakets,nomor_paket,' . $paket->id,
            'customer_id' => 'required|exists:customers,id',
            'kurir_id' => 'nullable|exists:kurirs,id',
            'cabang_id' => 'required|exists:cabangs,id',
            'berat' => 'required|numeric|min:0',
            'panjang' => 'nullable|numeric|min:0',
            'lebar' => 'nullable|numeric|min:0',
            'tinggi' => 'nullable|numeric|min:0',
            'isi_paket' => 'required|string|max:255',
            'nilai_paket' => 'nullable|numeric|min:0',
            'alamat_tujuan' => 'required|string',
            'kota_tujuan' => 'required|string|max:100',
            'provinsi_tujuan' => 'required|string|max:100',
            'status' => 'required|in:pending,dikirim,selesai',
            'tanggal_pengiriman' => 'nullable|date',
        ]);

        $paket->update($validated);

        return redirect()->route('paket.index')
            ->with('success', 'Paket berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paket $paket)
    {
        $paket->delete();

        return redirect()->route('paket.index')
            ->with('success', 'Paket berhasil dihapus!');
    }
}
