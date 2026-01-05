@extends('layouts.app')

@section('title', 'Detail Paket')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div class="flex items-center gap-4">
            <a href="{{ route('paket.index') }}" class="text-gray-600 hover:text-gray-800">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Detail Paket</h1>
                <p class="text-gray-600 mt-1">{{ $paket->nomor_paket }}</p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('paket.edit', $paket) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('paket.destroy', $paket) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Status Badge -->
    <div>
        @if($paket->status === 'pending')
            <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-full text-lg font-semibold">
                <i class="fas fa-clock mr-2"></i>Pending
            </span>
        @elseif($paket->status === 'dikirim')
            <span class="px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-lg font-semibold">
                <i class="fas fa-truck mr-2"></i>Dikirim
            </span>
        @elseif($paket->status === 'selesai')
            <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full text-lg font-semibold">
                <i class="fas fa-check-circle mr-2"></i>Selesai
            </span>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Informasi Pengirim -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-user text-blue-600 mr-2"></i>
                Informasi Pengirim
            </h2>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600 text-sm">Nama Customer</p>
                    <p class="font-semibold text-gray-800">{{ $paket->customer->nama_customer ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Email</p>
                    <p class="font-semibold text-gray-800">{{ $paket->customer->email ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Telepon</p>
                    <p class="font-semibold text-gray-800">{{ $paket->customer->telepon ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Cabang</p>
                    <p class="font-semibold text-gray-800">{{ $paket->cabang->nama_cabang ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Informasi Tujuan -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                Informasi Tujuan
            </h2>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600 text-sm">Alamat Lengkap</p>
                    <p class="font-semibold text-gray-800">{{ $paket->alamat_tujuan }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Kota</p>
                    <p class="font-semibold text-gray-800">{{ $paket->kota_tujuan }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Provinsi</p>
                    <p class="font-semibold text-gray-800">{{ $paket->provinsi_tujuan }}</p>
                </div>
            </div>
        </div>

        <!-- Detail Paket -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-box text-green-600 mr-2"></i>
                Detail Paket
            </h2>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600 text-sm">Isi Paket</p>
                    <p class="font-semibold text-gray-800">{{ $paket->isi_paket }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Berat</p>
                    <p class="font-semibold text-gray-800">{{ $paket->berat }} kg</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Dimensi (P x L x T)</p>
                    <p class="font-semibold text-gray-800">
                        {{ $paket->panjang ?? '-' }} x {{ $paket->lebar ?? '-' }} x {{ $paket->tinggi ?? '-' }} cm
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Nilai Paket</p>
                    <p class="font-semibold text-gray-800">
                        {{ $paket->nilai_paket ? 'Rp ' . number_format($paket->nilai_paket, 0, ',', '.') : '-' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Informasi Pengiriman -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-shipping-fast text-orange-600 mr-2"></i>
                Informasi Pengiriman
            </h2>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600 text-sm">Kurir</p>
                    <p class="font-semibold text-gray-800">{{ $paket->kurir->nama_kurir ?? 'Belum ditentukan' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Tanggal Pengiriman</p>
                    <p class="font-semibold text-gray-800">
                        {{ $paket->tanggal_pengiriman ? $paket->tanggal_pengiriman->format('d M Y') : 'Belum ditentukan' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Tanggal Dibuat</p>
                    <p class="font-semibold text-gray-800">{{ $paket->created_at->format('d M Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Terakhir Diupdate</p>
                    <p class="font-semibold text-gray-800">{{ $paket->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tracking History -->
    @if($paket->trackings->count() > 0)
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-history text-purple-600 mr-2"></i>
                Riwayat Tracking
            </h2>
            <div class="space-y-4">
                @foreach($paket->trackings->sortByDesc('created_at') as $tracking)
                    <div class="border-l-4 border-blue-500 pl-4 py-2">
                        <p class="font-semibold text-gray-800">{{ $tracking->status }}</p>
                        <p class="text-sm text-gray-600">{{ $tracking->keterangan }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $tracking->created_at->format('d M Y H:i') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
