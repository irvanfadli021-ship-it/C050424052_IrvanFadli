@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Dashboard JNE Tracking</h1>
        <p class="text-gray-600">Kelola dan pantau semua pengiriman paket Anda</p>
    </div>

    <!-- Featured Benefits -->
    <div class="bg-gradient-to-r from-red-600 to-orange-600 rounded-lg shadow-2xl p-8 text-white">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold mb-3">Fitur Unggulan JNE Tracking System</h2>
            <p class="text-lg opacity-90">Solusi terpadu untuk kebutuhan pengiriman Anda</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Feature 1 -->
            <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 hover:bg-opacity-20 transition">
                <div class="flex flex-col items-center text-center">
                    <div class="bg-white bg-opacity-20 rounded-full p-4 mb-4">
                        <i class="fas fa-rocket text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Pengiriman Cepat</h3>
                    <p class="text-sm opacity-90">Sistem pengiriman ekspres dengan estimasi waktu yang akurat ke seluruh Indonesia</p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 hover:bg-opacity-20 transition">
                <div class="flex flex-col items-center text-center">
                    <div class="bg-white bg-opacity-20 rounded-full p-4 mb-4">
                        <i class="fas fa-mobile-alt text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Live Tracking</h3>
                    <p class="text-sm opacity-90">Monitor perjalanan paket Anda secara real-time dengan update status otomatis</p>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 hover:bg-opacity-20 transition">
                <div class="flex flex-col items-center text-center">
                    <div class="bg-white bg-opacity-20 rounded-full p-4 mb-4">
                        <i class="fas fa-credit-card text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Tarif Kompetitif</h3>
                    <p class="text-sm opacity-90">Harga terjangkau dengan kualitas layanan terbaik dan tanpa biaya tersembunyi</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
            <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-chart-line text-blue-600 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Efisien & Cepat</h3>
            <p class="text-gray-600 text-sm">Proses pengiriman yang optimal dengan sistem otomatis</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
            <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-lock text-green-600 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Aman Terpercaya</h3>
            <p class="text-gray-600 text-sm">Sistem keamanan berlapis untuk melindungi paket Anda</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
            <div class="bg-purple-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-users text-purple-600 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Customer Care 24/7</h3>
            <p class="text-gray-600 text-sm">Tim support siap membantu Anda kapan saja</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
            <div class="bg-orange-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-globe text-orange-600 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Jangkauan Luas</h3>
            <p class="text-gray-600 text-sm">Melayani pengiriman ke seluruh pelosok Indonesia</p>
        </div>
    </div>

    <!-- System Information -->
    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg shadow-lg p-8 border-l-4 border-indigo-600">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tentang Sistem JNE Tracking</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <div class="flex items-start mb-4">
                    <i class="fas fa-cube text-indigo-600 text-2xl mr-4 mt-1"></i>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Manajemen Paket</h3>
                        <p class="text-gray-600 text-sm">Kelola semua pengiriman paket Anda dengan sistem tracking real-time yang akurat dan terpercaya.</p>
                    </div>
                </div>
                <div class="flex items-start mb-4">
                    <i class="fas fa-map-marker-alt text-indigo-600 text-2xl mr-4 mt-1"></i>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Jangkauan Luas</h3>
                        <p class="text-gray-600 text-sm">Melayani pengiriman ke seluruh nusantara dengan jaringan cabang yang tersebar di berbagai provinsi.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-money-bill-wave text-indigo-600 text-2xl mr-4 mt-1"></i>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Tarif Transparan</h3>
                        <p class="text-gray-600 text-sm">Cek tarif pengiriman untuk berbagai rute dengan harga yang kompetitif dan transparan.</p>
                    </div>
                </div>
            </div>
            <div>
                <div class="flex items-start mb-4">
                    <i class="fas fa-truck text-indigo-600 text-2xl mr-4 mt-1"></i>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Tracking Real-time</h3>
                        <p class="text-gray-600 text-sm">Pantau posisi paket Anda secara real-time dari awal pengiriman hingga sampai ke tujuan.</p>
                    </div>
                </div>
                <div class="flex items-start mb-4">
                    <i class="fas fa-shield-alt text-indigo-600 text-2xl mr-4 mt-1"></i>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Keamanan Terjamin</h3>
                        <p class="text-gray-600 text-sm">Paket Anda dijamin aman dengan sistem penanganan dan asuransi pengiriman yang lengkap.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-headset text-indigo-600 text-2xl mr-4 mt-1"></i>
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Layanan Pelanggan</h3>
                        <p class="text-gray-600 text-sm">Tim profesional kami siap membantu menjawab semua pertanyaan dan keluhan Anda 24/7.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Service Section -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2 flex items-center">
                <i class="fas fa-headset text-red-600 mr-3"></i>
                Layanan Pelanggan JNE Tracking
            </h2>
            <p class="text-gray-600">Kami siap melayani Anda dengan sepenuh hati 24 jam setiap hari</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Contact Methods -->
            <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-lg p-6 border border-red-200">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-phone text-red-600 mr-2"></i>
                    Hubungi Kami
                </h3>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <i class="fas fa-phone text-red-600 mt-1 mr-4 w-6 text-center"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Telepon</p>
                            <p class="text-gray-600">1-500-JNE (1-500-563)</p>
                            <p class="text-sm text-gray-500">Senin - Minggu, 08:00 - 22:00 WIB</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-envelope text-red-600 mt-1 mr-4 w-6 text-center"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Email</p>
                            <p class="text-gray-600">support@jnetracking.id</p>
                            <p class="text-sm text-gray-500">Respons dalam 2 jam kerja</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-comments text-red-600 mt-1 mr-4 w-6 text-center"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Live Chat</p>
                            <p class="text-gray-600">Tersedia di halaman dashboard</p>
                            <p class="text-sm text-gray-500">Respons instant dari tim support</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-location-dot text-red-600 mt-1 mr-4 w-6 text-center"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Kantor Pusat</p>
                            <p class="text-gray-600">Jl. Gatot Subroto No. 52</p>
                            <p class="text-gray-600">Jakarta Pusat 12345</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Support Hours & Services -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-6 border border-blue-200">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-clock text-blue-600 mr-2"></i>
                    Jam Layanan & Layanan Unggulan
                </h3>
                <div class="space-y-4">
                    <div>
                        <p class="font-semibold text-gray-800 mb-2">⏰ Jam Operasional:</p>
                        <div class="text-gray-600 text-sm space-y-1">
                            <p>Senin - Jumat: 08:00 - 20:00 WIB</p>
                            <p>Sabtu: 08:00 - 17:00 WIB</p>
                            <p>Minggu: 09:00 - 17:00 WIB</p>
                        </div>
                    </div>
                    <hr class="border-blue-200">
                    <div>
                        <p class="font-semibold text-gray-800 mb-3">🎯 Layanan Unggulan:</p>
                        <div class="space-y-2">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check text-green-600 mr-2 w-4 text-center"></i>
                                Konsultasi pengiriman gratis
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check text-green-600 mr-2 w-4 text-center"></i>
                                Asuransi pengiriman komprehensif
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check text-green-600 mr-2 w-4 text-center"></i>
                                Pickup ke rumah/kantor Anda
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check text-green-600 mr-2 w-4 text-center"></i>
                                Program loyalitas pelanggan
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check text-green-600 mr-2 w-4 text-center"></i>
                                Tracking real-time & notifikasi
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ & Support Info -->
        <div class="mt-8 bg-gray-50 rounded-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-question-circle text-yellow-600 mr-2"></i>
                Pertanyaan Yang Sering Diajukan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded p-4 border border-gray-200">
                    <p class="font-semibold text-gray-800 mb-2">❓ Bagaimana cara lacak paket?</p>
                    <p class="text-gray-600 text-sm">Gunakan nomor paket Anda di menu "Lacak Paket" atau live chat kami</p>
                </div>
                <div class="bg-white rounded p-4 border border-gray-200">
                    <p class="font-semibold text-gray-800 mb-2">❓ Berapa lama pengiriman?</p>
                    <p class="text-gray-600 text-sm">Tergantung tujuan, rata-rata 1-7 hari kerja ke seluruh Indonesia</p>
                </div>
                <div class="bg-white rounded p-4 border border-gray-200">
                    <p class="font-semibold text-gray-800 mb-2">❓ Apakah paket asuransi?</p>
                    <p class="text-gray-600 text-sm">Ya, semua paket memiliki proteksi asuransi standar dan opsional</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
