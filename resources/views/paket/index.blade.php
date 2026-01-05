@extends('layouts.app')

@section('title', 'Manajemen Paket')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Manajemen Paket</h1>
            <p class="text-gray-600 mt-1">Kelola semua data paket pengiriman</p>
        </div>
        <a href="{{ route('paket.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Paket
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Paket List -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b-2 border-gray-300">
                    <tr>
                        <th class="px-6 py-3 text-left text-gray-700 font-semibold">No. Paket</th>
                        <th class="px-6 py-3 text-left text-gray-700 font-semibold">Customer</th>
                        <th class="px-6 py-3 text-left text-gray-700 font-semibold">Tujuan</th>
                        <th class="px-6 py-3 text-left text-gray-700 font-semibold">Berat</th>
                        <th class="px-6 py-3 text-left text-gray-700 font-semibold">Status</th>
                        <th class="px-6 py-3 text-left text-gray-700 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pakets as $paket)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-4 font-semibold text-gray-800">{{ $paket->nomor_paket }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $paket->customer->nama_customer ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $paket->kota_tujuan }}, {{ $paket->provinsi_tujuan }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $paket->berat }} kg</td>
                            <td class="px-6 py-4">
                                @if($paket->status === 'pending')
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">Pending</span>
                                @elseif($paket->status === 'dikirim')
                                    <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-sm font-semibold">Dikirim</span>
                                @elseif($paket->status === 'selesai')
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">Selesai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('paket.show', $paket) }}" class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('paket.edit', $paket) }}" class="text-green-600 hover:text-green-800" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('paket.destroy', $paket) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-4"></i>
                                <p>Belum ada data paket</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pakets->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $pakets->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
