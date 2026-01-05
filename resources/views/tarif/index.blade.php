@extends('layouts.app')

@section('title', 'Cek Tarif')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Cek Tarif Pengiriman</h1>
        <p class="text-gray-600">Ketahui biaya pengiriman untuk berbagai rute</p>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-lg shadow-xl p-8 border-t-4 border-blue-600">
        <form action="{{ route('tarif.cek') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Provinsi Asal -->
                <div>
                    <label for="kota_asal" class="block text-gray-700 font-semibold mb-2">Provinsi Asal</label>
                    <select 
                        id="kota_asal" 
                        name="kota_asal"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        required
                    >
                        <option value="">Pilih Provinsi Asal</option>
                        <option value="Aceh" {{ old('kota_asal', $kotaAsal ?? '') === 'Aceh' ? 'selected' : '' }}>Aceh</option>
                        <option value="Sumatera Utara" {{ old('kota_asal', $kotaAsal ?? '') === 'Sumatera Utara' ? 'selected' : '' }}>Sumatera Utara</option>
                        <option value="Sumatera Barat" {{ old('kota_asal', $kotaAsal ?? '') === 'Sumatera Barat' ? 'selected' : '' }}>Sumatera Barat</option>
                        <option value="Riau" {{ old('kota_asal', $kotaAsal ?? '') === 'Riau' ? 'selected' : '' }}>Riau</option>
                        <option value="Jambi" {{ old('kota_asal', $kotaAsal ?? '') === 'Jambi' ? 'selected' : '' }}>Jambi</option>
                        <option value="Sumatera Selatan" {{ old('kota_asal', $kotaAsal ?? '') === 'Sumatera Selatan' ? 'selected' : '' }}>Sumatera Selatan</option>
                        <option value="Bengkulu" {{ old('kota_asal', $kotaAsal ?? '') === 'Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                        <option value="Lampung" {{ old('kota_asal', $kotaAsal ?? '') === 'Lampung' ? 'selected' : '' }}>Lampung</option>
                        <option value="Bangka Belitung" {{ old('kota_asal', $kotaAsal ?? '') === 'Bangka Belitung' ? 'selected' : '' }}>Bangka Belitung</option>
                        <option value="Kepulauan Riau" {{ old('kota_asal', $kotaAsal ?? '') === 'Kepulauan Riau' ? 'selected' : '' }}>Kepulauan Riau</option>
                        <option value="DKI Jakarta" {{ old('kota_asal', $kotaAsal ?? '') === 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                        <option value="Jawa Barat" {{ old('kota_asal', $kotaAsal ?? '') === 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                        <option value="Jawa Tengah" {{ old('kota_asal', $kotaAsal ?? '') === 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                        <option value="DI Yogyakarta" {{ old('kota_asal', $kotaAsal ?? '') === 'DI Yogyakarta' ? 'selected' : '' }}>DI Yogyakarta</option>
                        <option value="Jawa Timur" {{ old('kota_asal', $kotaAsal ?? '') === 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                        <option value="Banten" {{ old('kota_asal', $kotaAsal ?? '') === 'Banten' ? 'selected' : '' }}>Banten</option>
                        <option value="Bali" {{ old('kota_asal', $kotaAsal ?? '') === 'Bali' ? 'selected' : '' }}>Bali</option>
                        <option value="Nusa Tenggara Barat" {{ old('kota_asal', $kotaAsal ?? '') === 'Nusa Tenggara Barat' ? 'selected' : '' }}>Nusa Tenggara Barat</option>
                        <option value="Nusa Tenggara Timur" {{ old('kota_asal', $kotaAsal ?? '') === 'Nusa Tenggara Timur' ? 'selected' : '' }}>Nusa Tenggara Timur</option>
                        <option value="Kalimantan Barat" {{ old('kota_asal', $kotaAsal ?? '') === 'Kalimantan Barat' ? 'selected' : '' }}>Kalimantan Barat</option>
                        <option value="Kalimantan Tengah" {{ old('kota_asal', $kotaAsal ?? '') === 'Kalimantan Tengah' ? 'selected' : '' }}>Kalimantan Tengah</option>
                        <option value="Kalimantan Selatan" {{ old('kota_asal', $kotaAsal ?? '') === 'Kalimantan Selatan' ? 'selected' : '' }}>Kalimantan Selatan</option>
                        <option value="Kalimantan Timur" {{ old('kota_asal', $kotaAsal ?? '') === 'Kalimantan Timur' ? 'selected' : '' }}>Kalimantan Timur</option>
                        <option value="Kalimantan Utara" {{ old('kota_asal', $kotaAsal ?? '') === 'Kalimantan Utara' ? 'selected' : '' }}>Kalimantan Utara</option>
                        <option value="Sulawesi Utara" {{ old('kota_asal', $kotaAsal ?? '') === 'Sulawesi Utara' ? 'selected' : '' }}>Sulawesi Utara</option>
                        <option value="Sulawesi Tengah" {{ old('kota_asal', $kotaAsal ?? '') === 'Sulawesi Tengah' ? 'selected' : '' }}>Sulawesi Tengah</option>
                        <option value="Sulawesi Selatan" {{ old('kota_asal', $kotaAsal ?? '') === 'Sulawesi Selatan' ? 'selected' : '' }}>Sulawesi Selatan</option>
                        <option value="Sulawesi Tenggara" {{ old('kota_asal', $kotaAsal ?? '') === 'Sulawesi Tenggara' ? 'selected' : '' }}>Sulawesi Tenggara</option>
                        <option value="Gorontalo" {{ old('kota_asal', $kotaAsal ?? '') === 'Gorontalo' ? 'selected' : '' }}>Gorontalo</option>
                        <option value="Sulawesi Barat" {{ old('kota_asal', $kotaAsal ?? '') === 'Sulawesi Barat' ? 'selected' : '' }}>Sulawesi Barat</option>
                        <option value="Maluku" {{ old('kota_asal', $kotaAsal ?? '') === 'Maluku' ? 'selected' : '' }}>Maluku</option>
                        <option value="Maluku Utara" {{ old('kota_asal', $kotaAsal ?? '') === 'Maluku Utara' ? 'selected' : '' }}>Maluku Utara</option>
                        <option value="Papua Barat" {{ old('kota_asal', $kotaAsal ?? '') === 'Papua Barat' ? 'selected' : '' }}>Papua Barat</option>
                        <option value="Papua" {{ old('kota_asal', $kotaAsal ?? '') === 'Papua' ? 'selected' : '' }}>Papua</option>
                        <option value="Papua Tengah" {{ old('kota_asal', $kotaAsal ?? '') === 'Papua Tengah' ? 'selected' : '' }}>Papua Tengah</option>
                        <option value="Papua Pegunungan" {{ old('kota_asal', $kotaAsal ?? '') === 'Papua Pegunungan' ? 'selected' : '' }}>Papua Pegunungan</option>
                        <option value="Papua Selatan" {{ old('kota_asal', $kotaAsal ?? '') === 'Papua Selatan' ? 'selected' : '' }}>Papua Selatan</option>
                    </select>
                    @if($errors->has('kota_asal'))
                        <p class="text-red-600 text-sm mt-2">{{ $errors->first('kota_asal') }}</p>
                    @endif
                </div>

                <!-- Provinsi Tujuan -->
                <div>
                    <label for="kota_tujuan" class="block text-gray-700 font-semibold mb-2">Provinsi Tujuan</label>
                    <select 
                        id="kota_tujuan" 
                        name="kota_tujuan"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                        required
                    >
                        <option value="">Pilih Provinsi Tujuan</option>
                        <option value="Aceh" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Aceh' ? 'selected' : '' }}>Aceh</option>
                        <option value="Sumatera Utara" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Sumatera Utara' ? 'selected' : '' }}>Sumatera Utara</option>
                        <option value="Sumatera Barat" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Sumatera Barat' ? 'selected' : '' }}>Sumatera Barat</option>
                        <option value="Riau" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Riau' ? 'selected' : '' }}>Riau</option>
                        <option value="Jambi" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Jambi' ? 'selected' : '' }}>Jambi</option>
                        <option value="Sumatera Selatan" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Sumatera Selatan' ? 'selected' : '' }}>Sumatera Selatan</option>
                        <option value="Bengkulu" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                        <option value="Lampung" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Lampung' ? 'selected' : '' }}>Lampung</option>
                        <option value="Bangka Belitung" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Bangka Belitung' ? 'selected' : '' }}>Bangka Belitung</option>
                        <option value="Kepulauan Riau" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Kepulauan Riau' ? 'selected' : '' }}>Kepulauan Riau</option>
                        <option value="DKI Jakarta" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                        <option value="Jawa Barat" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                        <option value="Jawa Tengah" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                        <option value="DI Yogyakarta" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'DI Yogyakarta' ? 'selected' : '' }}>DI Yogyakarta</option>
                        <option value="Jawa Timur" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                        <option value="Banten" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Banten' ? 'selected' : '' }}>Banten</option>
                        <option value="Bali" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Bali' ? 'selected' : '' }}>Bali</option>
                        <option value="Nusa Tenggara Barat" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Nusa Tenggara Barat' ? 'selected' : '' }}>Nusa Tenggara Barat</option>
                        <option value="Nusa Tenggara Timur" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Nusa Tenggara Timur' ? 'selected' : '' }}>Nusa Tenggara Timur</option>
                        <option value="Kalimantan Barat" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Kalimantan Barat' ? 'selected' : '' }}>Kalimantan Barat</option>
                        <option value="Kalimantan Tengah" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Kalimantan Tengah' ? 'selected' : '' }}>Kalimantan Tengah</option>
                        <option value="Kalimantan Selatan" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Kalimantan Selatan' ? 'selected' : '' }}>Kalimantan Selatan</option>
                        <option value="Kalimantan Timur" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Kalimantan Timur' ? 'selected' : '' }}>Kalimantan Timur</option>
                        <option value="Kalimantan Utara" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Kalimantan Utara' ? 'selected' : '' }}>Kalimantan Utara</option>
                        <option value="Sulawesi Utara" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Sulawesi Utara' ? 'selected' : '' }}>Sulawesi Utara</option>
                        <option value="Sulawesi Tengah" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Sulawesi Tengah' ? 'selected' : '' }}>Sulawesi Tengah</option>
                        <option value="Sulawesi Selatan" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Sulawesi Selatan' ? 'selected' : '' }}>Sulawesi Selatan</option>
                        <option value="Sulawesi Tenggara" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Sulawesi Tenggara' ? 'selected' : '' }}>Sulawesi Tenggara</option>
                        <option value="Gorontalo" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Gorontalo' ? 'selected' : '' }}>Gorontalo</option>
                        <option value="Sulawesi Barat" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Sulawesi Barat' ? 'selected' : '' }}>Sulawesi Barat</option>
                        <option value="Maluku" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Maluku' ? 'selected' : '' }}>Maluku</option>
                        <option value="Maluku Utara" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Maluku Utara' ? 'selected' : '' }}>Maluku Utara</option>
                        <option value="Papua Barat" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Papua Barat' ? 'selected' : '' }}>Papua Barat</option>
                        <option value="Papua" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Papua' ? 'selected' : '' }}>Papua</option>
                        <option value="Papua Tengah" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Papua Tengah' ? 'selected' : '' }}>Papua Tengah</option>
                        <option value="Papua Pegunungan" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Papua Pegunungan' ? 'selected' : '' }}>Papua Pegunungan</option>
                        <option value="Papua Selatan" {{ old('kota_tujuan', $kotaTujuan ?? '') === 'Papua Selatan' ? 'selected' : '' }}>Papua Selatan</option>
                    </select>
                    @if($errors->has('kota_tujuan'))
                        <p class="text-red-600 text-sm mt-2">{{ $errors->first('kota_tujuan') }}</p>
                    @endif
                </div>
            </div>

            <!-- Alamat Pengirim -->
            <div>
                <label for="alamat_pengirim" class="block text-gray-700 font-semibold mb-2">Alamat Pengirim</label>
                <textarea 
                    id="alamat_pengirim" 
                    name="alamat_pengirim"
                    placeholder="Cth: Jl. Merdeka No. 10, Jakarta Pusat"
                    rows="3"
                    value="{{ old('alamat_pengirim', $alamatPengirim ?? '') }}"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    required
                >{{ old('alamat_pengirim', $alamatPengirim ?? '') }}</textarea>
                @if($errors->has('alamat_pengirim'))
                    <p class="text-red-600 text-sm mt-2">{{ $errors->first('alamat_pengirim') }}</p>
                @endif
            </div>

            <!-- Alamat Tujuan -->
            <div>
                <label for="alamat_tujuan" class="block text-gray-700 font-semibold mb-2">Alamat Tujuan</label>
                <textarea 
                    id="alamat_tujuan" 
                    name="alamat_tujuan"
                    placeholder="Cth: Jl. Ahmad Yani No. 25, Surabaya"
                    rows="3"
                    value="{{ old('alamat_tujuan', $alamatTujuan ?? '') }}"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
                    required
                >{{ old('alamat_tujuan', $alamatTujuan ?? '') }}</textarea>
                @if($errors->has('alamat_tujuan'))
                    <p class="text-red-600 text-sm mt-2">{{ $errors->first('alamat_tujuan') }}</p>
                @endif
                </div>
            </div>

            <button 
                type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold text-lg"
            >
                <i class="fas fa-search mr-2"></i> Cek Tarif
            </button>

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

    <!-- Hasil Tarif -->
    @if(isset($tarifData) && $tarifData)
        <div class="bg-white rounded-lg shadow-lg p-8 border-t-4 border-green-600">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Hasil Pencarian Tarif</h2>
            
            <!-- Informasi Rute -->
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-6 mb-8 border-l-4 border-blue-600">
                <p class="text-sm text-gray-600 font-semibold mb-2">RUTE PENGIRIMAN</p>
                <p class="text-lg font-bold text-gray-800 mb-4">{{ $kotaAsal }} → {{ $kotaTujuan }}</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-2">📍 Alamat Pengirim</p>
                        <p class="text-gray-800">{{ $alamatPengirim }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-2">📍 Alamat Tujuan</p>
                        <p class="text-gray-800">{{ $alamatTujuan }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Layanan Reguler -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border-l-4 border-blue-600">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Reguler</h3>
                            <p class="text-gray-600 text-sm">Pengiriman standar</p>
                        </div>
                        <i class="fas fa-box text-blue-600 text-3xl opacity-30"></i>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Tarif</p>
                            <p class="text-3xl font-bold text-blue-600 mt-1">Rp {{ number_format($tarifData->tarif_reguler, 0, ',', '.') }}</p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Estimasi Waktu</p>
                            <p class="text-gray-800 font-semibold mt-1">{{ $tarifData->estimasi_reguler }} hari kerja</p>
                        </div>

                        <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                            Pilih Reguler
                        </button>
                    </div>
                </div>

                <!-- Layanan Express -->
                <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-6 border-l-4 border-red-600">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Express</h3>
                            <p class="text-gray-600 text-sm">Pengiriman cepat</p>
                        </div>
                        <i class="fas fa-rocket text-red-600 text-3xl opacity-30"></i>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Tarif</p>
                            <p class="text-3xl font-bold text-red-600 mt-1">Rp {{ number_format($tarifData->tarif_express, 0, ',', '.') }}</p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Estimasi Waktu</p>
                            <p class="text-gray-800 font-semibold mt-1">{{ $tarifData->estimasi_express }} hari kerja</p>
                        </div>

                        <button class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                            Pilih Express
                        </button>
                    </div>
                </div>
            </div>

            <!-- Penghematan -->
            @if($tarifData->tarif_reguler < $tarifData->tarif_express)
                <div class="mt-6 bg-green-50 border-l-4 border-green-600 p-4 rounded">
                    <p class="text-green-700 font-semibold">
                        <i class="fas fa-piggy-bank mr-2"></i>
                        Hemat Rp {{ number_format($tarifData->tarif_express - $tarifData->tarif_reguler, 0, ',', '.') }} dengan memilih Reguler
                    </p>
                </div>
            @endif
        </div>
    @endif

    <!-- Daftar Tarif (Tabel) -->
    @if($tarif->count() > 0)
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Tarif Lengkap</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b-2 border-gray-300">
                        <tr>
                            <th class="px-6 py-3 text-left text-gray-700 font-semibold">Asal</th>
                            <th class="px-6 py-3 text-left text-gray-700 font-semibold">Tujuan</th>
                            <th class="px-6 py-3 text-right text-gray-700 font-semibold">Reguler</th>
                            <th class="px-6 py-3 text-center text-gray-700 font-semibold">Est. Reguler</th>
                            <th class="px-6 py-3 text-right text-gray-700 font-semibold">Express</th>
                            <th class="px-6 py-3 text-center text-gray-700 font-semibold">Est. Express</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tarif->take(10) as $t)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-800 font-semibold">{{ $t->kota_asal }}</td>
                                <td class="px-6 py-4 text-gray-800 font-semibold">{{ $t->kota_tujuan }}</td>
                                <td class="px-6 py-4 text-right text-gray-700">Rp {{ number_format($t->tarif_reguler, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center text-gray-700">{{ $t->estimasi_reguler }} hari</td>
                                <td class="px-6 py-4 text-right text-gray-700">Rp {{ number_format($t->tarif_express, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center text-gray-700">{{ $t->estimasi_express }} hari</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
