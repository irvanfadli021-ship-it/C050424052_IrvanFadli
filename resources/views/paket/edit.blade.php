@extends('layouts.app')

@section('title', 'Edit Paket')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('paket.index') }}" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Edit Paket</h1>
            <p class="text-gray-600 mt-1">Update informasi paket {{ $paket->nomor_paket }}</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <form action="{{ route('paket.update', $paket) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nomor Paket -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nomor Paket *</label>
                    <input type="text" name="nomor_paket" value="{{ old('nomor_paket', $paket->nomor_paket) }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('nomor_paket') border-red-500 @enderror">
                    @error('nomor_paket')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Customer -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Customer *</label>
                    <select name="customer_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('customer_id') border-red-500 @enderror">
                        <option value="">Pilih Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $paket->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->nama_customer }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cabang -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Cabang *</label>
                    <select name="cabang_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('cabang_id') border-red-500 @enderror">
                        <option value="">Pilih Cabang</option>
                        @foreach($cabangs as $cabang)
                            <option value="{{ $cabang->id }}" {{ old('cabang_id', $paket->cabang_id) == $cabang->id ? 'selected' : '' }}>
                                {{ $cabang->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                    @error('cabang_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kurir -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Kurir</label>
                    <select name="kurir_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                        <option value="">Pilih Kurir</option>
                        @foreach($kurirs as $kurir)
                            <option value="{{ $kurir->id }}" {{ old('kurir_id', $paket->kurir_id) == $kurir->id ? 'selected' : '' }}>
                                {{ $kurir->nama_kurir }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Berat -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Berat (kg) *</label>
                    <input type="number" step="0.01" name="berat" value="{{ old('berat', $paket->berat) }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('berat') border-red-500 @enderror">
                    @error('berat')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dimensi -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Dimensi (P x L x T cm)</label>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="number" step="0.01" name="panjang" placeholder="P" value="{{ old('panjang', $paket->panjang) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                        <input type="number" step="0.01" name="lebar" placeholder="L" value="{{ old('lebar', $paket->lebar) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                        <input type="number" step="0.01" name="tinggi" placeholder="T" value="{{ old('tinggi', $paket->tinggi) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                    </div>
                </div>

                <!-- Isi Paket -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Isi Paket *</label>
                    <input type="text" name="isi_paket" value="{{ old('isi_paket', $paket->isi_paket) }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('isi_paket') border-red-500 @enderror">
                    @error('isi_paket')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nilai Paket -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nilai Paket (Rp)</label>
                    <input type="number" step="0.01" name="nilai_paket" value="{{ old('nilai_paket', $paket->nilai_paket) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                </div>

                <!-- Kota Tujuan -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Kota Tujuan *</label>
                    <input type="text" name="kota_tujuan" value="{{ old('kota_tujuan', $paket->kota_tujuan) }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('kota_tujuan') border-red-500 @enderror">
                    @error('kota_tujuan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Provinsi Tujuan -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Provinsi Tujuan *</label>
                    <input type="text" name="provinsi_tujuan" value="{{ old('provinsi_tujuan', $paket->provinsi_tujuan) }}" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('provinsi_tujuan') border-red-500 @enderror">
                    @error('provinsi_tujuan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Status *</label>
                    <select name="status" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('status') border-red-500 @enderror">
                        <option value="pending" {{ old('status', $paket->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="dikirim" {{ old('status', $paket->status) == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                        <option value="selesai" {{ old('status', $paket->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Pengiriman -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Tanggal Pengiriman</label>
                    <input type="date" name="tanggal_pengiriman" value="{{ old('tanggal_pengiriman', $paket->tanggal_pengiriman ? $paket->tanggal_pengiriman->format('Y-m-d') : '') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                </div>
            </div>

            <!-- Alamat Tujuan -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Alamat Tujuan Lengkap *</label>
                <textarea name="alamat_tujuan" rows="3" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 @error('alamat_tujuan') border-red-500 @enderror">{{ old('alamat_tujuan', $paket->alamat_tujuan) }}</textarea>
                @error('alamat_tujuan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 justify-end">
                <a href="{{ route('paket.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-semibold transition">
                    Batal
                </a>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                    Update Paket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
