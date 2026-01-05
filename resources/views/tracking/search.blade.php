@extends('layouts.app')

@section('title', 'Lacak Paket')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Lacak Paket Anda</h1>
        <p class="text-gray-600">Masukkan nomor paket untuk melihat status pengiriman</p>
    </div>

    <!-- Search Card -->
    <div class="bg-white rounded-lg shadow-xl p-8 border-t-4 border-red-600">
        <form action="{{ route('tracking.search') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label for="nomor_paket" class="block text-gray-700 font-semibold mb-2">Nomor Paket</label>
                <div class="relative">
                    <input 
                        type="text" 
                        id="nomor_paket" 
                        name="nomor_paket"
                        placeholder="Cth: JNE2024001"
                        value="{{ old('nomor_paket', $nomor_paket ?? '') }}"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-600"
                        required
                    >
                    <button 
                        type="submit"
                        class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition font-semibold"
                    >
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>

            @if($errors->has('nomor_paket'))
                <div class="text-red-600 text-sm">{{ $errors->first('nomor_paket') }}</div>
            @endif

            @if(isset($error))
                <div class="bg-red-50 border-l-4 border-red-600 p-4 rounded">
                    <p class="text-red-700">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ $error }}
                    </p>
                </div>
            @endif
        </form>
    </div>

    <!-- Info Section -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border-l-4 border-blue-600">
            <i class="fas fa-info-circle text-blue-600 text-2xl mb-3"></i>
            <h3 class="font-semibold text-gray-800 mb-2">Tracking Real-time</h3>
            <p class="text-gray-700 text-sm">Pantau posisi paket Anda secara real-time dengan update status terbaru</p>
        </div>

        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 border-l-4 border-green-600">
            <i class="fas fa-map-marker-alt text-green-600 text-2xl mb-3"></i>
            <h3 class="font-semibold text-gray-800 mb-2">Lokasi Terkini</h3>
            <p class="text-gray-700 text-sm">Ketahui lokasi terakhir paket Anda dan estimasi waktu tiba</p>
        </div>

        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border-l-4 border-purple-600">
            <i class="fas fa-history text-purple-600 text-2xl mb-3"></i>
            <h3 class="font-semibold text-gray-800 mb-2">Riwayat Perjalanan</h3>
            <p class="text-gray-700 text-sm">Lihat seluruh riwayat perjalanan paket dari pengirim hingga penerima</p>
        </div>
    </div>
</div>
@endsection
