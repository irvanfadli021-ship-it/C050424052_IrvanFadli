<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - JNE Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-cube text-red-600 text-2xl"></i>
                    <span class="text-2xl font-bold text-gray-800">JNE Tracking</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('dashboard') ? 'text-red-600 border-b-2 border-red-600' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('tracking.index') }}" class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('tracking.*') ? 'text-red-600 border-b-2 border-red-600' : '' }}">
                        Lacak Paket
                    </a>
                    <a href="{{ route('tarif.index') }}" class="text-gray-700 hover:text-red-600 font-medium {{ request()->routeIs('tarif.*') ? 'text-red-600 border-b-2 border-red-600' : '' }}">
                        Cek Tarif
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content with Sidebar -->
    <div class="flex gap-6 max-w-7xl mx-auto px-4 py-8">
        <!-- Content Area -->
        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Live Chat Sidebar -->
        <aside class="w-full md:w-96 sticky top-24 h-fit">
            <!-- Live Chat -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                <!-- Chat Header -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4 flex items-center justify-between">
                    <div class="flex items-center flex-1">
                        <i class="fas fa-headset text-2xl mr-3"></i>
                        <div>
                            <h3 class="font-semibold text-sm">Tim Support JNE</h3>
                            <p class="text-xs opacity-75 flex items-center">
                                <span class="inline-block w-2 h-2 bg-green-300 rounded-full mr-2 animate-pulse"></span>
                                Aktif sekarang
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Chat Messages -->
                <div class="bg-gray-50 p-4 h-64 overflow-y-auto" id="chatMessages">
                    <div class="flex mb-4">
                        <div class="bg-green-100 text-gray-800 rounded-lg p-3 max-w-xs text-sm">
                            <p>Halo! 👋 Ada yang bisa kami bantu?</p>
                            <p class="text-xs text-gray-500 mt-1">09:30</p>
                        </div>
                    </div>
                </div>

                <!-- Chat Input -->
                <div class="border-t border-gray-300 p-3 bg-white">
                    <div class="flex gap-2">
                        <input type="text" id="chatInput" placeholder="Pesan..." 
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-200">
                        <button onclick="sendMessage()" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg font-semibold transition">
                            <i class="fas fa-paper-plane text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- Chat Footer Info -->
                <div class="bg-gray-100 p-2 text-center border-t border-gray-300">
                    <p class="text-xs text-gray-600">📞 021-1234-5678</p>
                </div>
            </div>

            <!-- Quick Reply Options -->
            <div class="mt-4 bg-white rounded-lg shadow-lg p-4">
                <p class="text-sm font-semibold text-gray-800 mb-3">Pertanyaan Umum:</p>
                <div class="space-y-2">
                    <button onclick="quickReply('Berapa lama pengiriman?')" class="w-full text-left bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 p-2 rounded-lg transition text-xs font-medium text-gray-700 border border-blue-200">
                        ⏱️ Lama pengiriman?
                    </button>
                    <button onclick="quickReply('Cara melacak paket?')" class="w-full text-left bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 p-2 rounded-lg transition text-xs font-medium text-gray-700 border border-blue-200">
                        🔍 Cara melacak?
                    </button>
                    <button onclick="quickReply('Berapa biaya asuransi?')" class="w-full text-left bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 p-2 rounded-lg transition text-xs font-medium text-gray-700 border border-blue-200">
                        💰 Biaya asuransi?
                    </button>
                    <button onclick="quickReply('Syarat & ketentuan?')" class="w-full text-left bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 p-2 rounded-lg transition text-xs font-medium text-gray-700 border border-blue-200">
                        📋 S&K pengiriman?
                    </button>
                </div>
            </div>
        </aside>
    </div>

    <script>
        function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            
            if (message === '') return;
            
            const chatMessages = document.getElementById('chatMessages');
            
            // Add user message
            const userMessageDiv = document.createElement('div');
            userMessageDiv.className = 'flex justify-end mb-4';
            userMessageDiv.innerHTML = `
                <div class="bg-blue-500 text-white rounded-lg p-3 max-w-xs text-sm">
                    <p>${message}</p>
                    <p class="text-xs opacity-75 mt-1">${new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</p>
                </div>
            `;
            chatMessages.appendChild(userMessageDiv);
            
            // Clear input
            input.value = '';
            
            // Auto scroll to bottom
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            // Get intelligent response based on message content
            let botResponse = getIntelligentResponse(message);
            
            // Simulate bot response after 1 second
            setTimeout(() => {
                const botMessageDiv = document.createElement('div');
                botMessageDiv.className = 'flex mb-4';
                botMessageDiv.innerHTML = `
                    <div class="bg-green-100 text-gray-800 rounded-lg p-3 max-w-xs text-sm">
                        <p>${botResponse}</p>
                        <p class="text-xs text-gray-500 mt-1">${new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</p>
                    </div>
                `;
                chatMessages.appendChild(botMessageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 1000);
        }

        function getIntelligentResponse(message) {
            const msg = message.toLowerCase();
            
            // Tracking/Lacak response
            if (msg.includes('lacak') || msg.includes('track') || msg.includes('nomor paket') || msg.includes('cara lacak') || msg.includes('melacak')) {
                return '📍 Untuk melacak paket Anda:\n\n1. Klik menu "Lacak Paket"\n2. Masukkan nomor paket Anda\n3. Klik tombol "Cari"\n\nAnda akan melihat riwayat perjalanan paket secara real-time. Ada pertanyaan lagi?';
            }
            
            // Duration/Pengiriman response
            if (msg.includes('berapa lama') || msg.includes('durasi') || msg.includes('lama pengiriman') || msg.includes('waktu pengiriman') || msg.includes('estimasi')) {
                return '⏱️ Estimasi Waktu Pengiriman:\n\n• Jabodetabek: 1-2 hari kerja\n• Jawa: 2-4 hari kerja\n• Sumatera: 3-5 hari kerja\n• Sulawesi: 4-6 hari kerja\n• Papua: 5-7 hari kerja\n\nWaktu dihitung dari persetujuan pengiriman. Butuh informasi lebih lanjut?';
            }
            
            // Insurance/Asuransi response
            if (msg.includes('asuransi') || msg.includes('asuransi') || msg.includes('perlindungan') || msg.includes('proteksi') || msg.includes('ganti rugi') || msg.includes('klaim')) {
                return '🛡️ Perlindungan Asuransi:\n\n✓ Semua paket memiliki asuransi dasar\n✓ Perlindungan hingga Rp 1.000.000\n✓ Asuransi tambahan dapat dipilih sesuai nilai paket\n\nUntuk klaim, silakan hubungi kami dengan bukti pengiriman. Kami siap membantu!';
            }
            
            // Price/Tarif response
            if (msg.includes('tarif') || msg.includes('harga') || msg.includes('biaya') || msg.includes('berapa') || msg.includes('biaya pengiriman') || msg.includes('cek tarif')) {
                return '💰 Cek Tarif Pengiriman:\n\n1. Klik menu "Cek Tarif"\n2. Pilih kota asal dan tujuan\n3. Masukkan berat paket\n4. Sistem akan menampilkan tarif yang berlaku\n\nTarif kami sangat kompetitif. Ingin tahu lebih lanjut?';
            }
            
            // Contact/Kontak response
            if (msg.includes('kontak') || msg.includes('hubungi') || msg.includes('telepon') || msg.includes('email') || msg.includes('alamat')) {
                return '📞 Hubungi Kami:\n\n☎️ Telepon: 1-500-JNE (1-500-563)\n📧 Email: support@jnetracking.id\n💬 Live Chat: Tersedia di dashboard\n📍 Kantor: Jl. Gatot Subroto No. 52, Jakarta\n\nJam Layanan: Senin-Jumat (08:00-20:00), Sabtu (08:00-17:00), Minggu (09:00-17:00)';
            }
            
            // Default response
            return 'Terima kasih atas pertanyaannya! 😊\n\nUntuk informasi lebih lengkap, Anda dapat:\n• Klik tombol "Lama pengiriman?", "Cara lacak?", "Biaya asuransi?", atau "S&K pengiriman?"\n• Atau ketik pertanyaan Anda secara detail\n\nTim support kami siap membantu!';
        }

        function quickReply(message) {
            const input = document.getElementById('chatInput');
            input.value = message;
            input.focus();
            // Auto send after a short delay
            setTimeout(() => {
                sendMessage();
            }, 300);
        }

        // Allow sending message with Enter key
        document.getElementById('chatInput')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    </script>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-8 text-center">
            <p>&copy; 2026 JNE Tracking System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
