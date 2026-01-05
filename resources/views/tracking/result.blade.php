@extends('layouts.app')

@section('title', 'Hasil Pelacakan - ' . $paket->nomor_paket)

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Back Button -->
    <a href="{{ route('tracking.index') }}" class="text-red-600 hover:text-red-800 font-semibold flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Pencarian
    </a>

    <!-- Paket Info -->
    <div class="bg-white rounded-lg shadow-lg p-8 border-t-4 border-red-600">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Left Column -->
            <div class="space-y-6">
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Nomor Paket</label>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $paket->nomor_paket }}</p>
                </div>

                <div>
                    <label class="text-gray-600 text-sm font-semibold">Pengirim</label>
                    <p class="text-lg text-gray-800 mt-1">{{ $paket->customer->nama_customer ?? '-' }}</p>
                    <p class="text-gray-600 text-sm">{{ $paket->customer->telepon ?? '-' }}</p>
                </div>

                <div>
                    <label class="text-gray-600 text-sm font-semibold">Berat Paket</label>
                    <p class="text-lg text-gray-800 mt-1">{{ $paket->berat }} kg</p>
                </div>

                <div>
                    <label class="text-gray-600 text-sm font-semibold">Nilai Paket</label>
                    <p class="text-lg text-gray-800 mt-1">Rp {{ number_format($paket->nilai_paket, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Status Pengiriman</label>
                    <div class="mt-2">
                        @if($paket->status === 'pending')
                            <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg text-lg font-semibold">
                                <i class="fas fa-clock mr-2"></i> Belum Dikirim
                            </span>
                        @elseif($paket->status === 'dikirim')
                            <span class="px-4 py-2 bg-orange-100 text-orange-800 rounded-lg text-lg font-semibold">
                                <i class="fas fa-truck mr-2"></i> Dalam Perjalanan
                            </span>
                        @elseif($paket->status === 'selesai')
                            <span class="px-4 py-2 bg-green-100 text-green-800 rounded-lg text-lg font-semibold">
                                <i class="fas fa-check-circle mr-2"></i> Terselesaikan
                            </span>
                        @else
                            <span class="px-4 py-2 bg-gray-100 text-gray-800 rounded-lg text-lg font-semibold">{{ $paket->status }}</span>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="text-gray-600 text-sm font-semibold">Kurir</label>
                    <p class="text-lg text-gray-800 mt-1">{{ $paket->kurir->nama_kurir ?? '-' }}</p>
                </div>

                <div>
                    <label class="text-gray-600 text-sm font-semibold">Tujuan Pengiriman</label>
                    <p class="text-lg text-gray-800 mt-1">{{ $paket->kota_tujuan }}, {{ $paket->provinsi_tujuan }}</p>
                </div>

                <div>
                    <label class="text-gray-600 text-sm font-semibold">Tanggal Pengiriman</label>
                    <p class="text-lg text-gray-800 mt-1">
                        {{ $paket->tanggal_pengiriman ? $paket->tanggal_pengiriman->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alamat Tujuan -->
    <div class="bg-blue-50 rounded-lg p-6 border-l-4 border-blue-600">
        <h3 class="text-lg font-semibold text-gray-800 mb-3">Alamat Tujuan</h3>
        <p class="text-gray-700">{{ $paket->alamat_tujuan }}</p>
    </div>

    <!-- Tracking Timeline -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">Riwayat Pengiriman</h2>

        @if($tracking->count() > 0)
            <div class="space-y-6">
                @foreach($tracking as $index => $track)
                    <div class="flex gap-6">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            @if(!$loop->last)
                                <div class="w-1 h-16 bg-red-200 mt-2"></div>
                            @endif
                        </div>
                        <div class="pt-1 pb-6 flex-1">
                            <p class="font-semibold text-gray-800 text-lg">{{ $track->status }}</p>
                            <p class="text-gray-600 mt-1">{{ $track->lokasi }}</p>
                            @if($track->keterangan)
                                <p class="text-gray-600 text-sm mt-2">{{ $track->keterangan }}</p>
                            @endif
                            <p class="text-gray-500 text-sm mt-2">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $track->waktu_update->format('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-gray-50 rounded-lg">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">Belum ada update tracking untuk paket ini</p>
            </div>
        @endif
    </div>
</div>
@endsection
