<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cabang;
use App\Models\Customer;
use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Tracking;
use App\Models\Tarif;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Users
        User::factory()->create([
            'name' => 'Admin JNE',
            'email' => 'admin@jne.com',
        ]);

        // Seed Cabangs
        Cabang::create([
            'kode_cabang' => 'JKT001',
            'nama_cabang' => 'JNE Jakarta Pusat',
            'alamat' => 'Jl. Gatot Subroto No. 123',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
            'telepon' => '021-1234567',
        ]);

        Cabang::create([
            'kode_cabang' => 'SBY001',
            'nama_cabang' => 'JNE Surabaya',
            'alamat' => 'Jl. Ahmad Yani No. 456',
            'kota' => 'Surabaya',
            'provinsi' => 'Jawa Timur',
            'telepon' => '031-7654321',
        ]);

        Cabang::create([
            'kode_cabang' => 'BDG001',
            'nama_cabang' => 'JNE Bandung',
            'alamat' => 'Jl. Merdeka No. 789',
            'kota' => 'Bandung',
            'provinsi' => 'Jawa Barat',
            'telepon' => '022-9876543',
        ]);

        // Seed Customers
        Customer::create([
            'nama_customer' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 100',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
            'kode_pos' => '12910',
        ]);

        Customer::create([
            'nama_customer' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'telepon' => '081234567891',
            'alamat' => 'Jl. Diponegoro No. 200',
            'kota' => 'Surabaya',
            'provinsi' => 'Jawa Timur',
            'kode_pos' => '60123',
        ]);

        Customer::create([
            'nama_customer' => 'Ahmad Hidayat',
            'email' => 'ahmad@example.com',
            'telepon' => '081234567892',
            'alamat' => 'Jl. Braga No. 300',
            'kota' => 'Bandung',
            'provinsi' => 'Jawa Barat',
            'kode_pos' => '40123',
        ]);

        // Seed Kurirs
        Kurir::create([
            'nama_kurir' => 'Rudi Hermawan',
            'nomoridentitas' => '3201234567890001',
            'telepon' => '082234567890',
            'cabang_id' => 1,
        ]);

        Kurir::create([
            'nama_kurir' => 'Dwi Santoso',
            'nomoridentitas' => '3201234567890002',
            'telepon' => '082234567891',
            'cabang_id' => 1,
        ]);

        Kurir::create([
            'nama_kurir' => 'Eka Wijaya',
            'nomoridentitas' => '3212345678901001',
            'telepon' => '082234567892',
            'cabang_id' => 2,
        ]);

        Kurir::create([
            'nama_kurir' => 'Fajar Rahman',
            'nomoridentitas' => '3204234567890001',
            'telepon' => '082234567893',
            'cabang_id' => 3,
        ]);

        // Seed Tarifs
        Tarif::create([
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Surabaya',
            'tarif_reguler' => 45000,
            'tarif_express' => 75000,
            'estimasi_reguler' => 3,
            'estimasi_express' => 1,
        ]);

        Tarif::create([
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Bandung',
            'tarif_reguler' => 25000,
            'tarif_express' => 50000,
            'estimasi_reguler' => 2,
            'estimasi_express' => 1,
        ]);

        Tarif::create([
            'kota_asal' => 'Surabaya',
            'kota_tujuan' => 'Bandung',
            'tarif_reguler' => 50000,
            'tarif_express' => 80000,
            'estimasi_reguler' => 3,
            'estimasi_express' => 2,
        ]);

        Tarif::create([
            'kota_asal' => 'Bandung',
            'kota_tujuan' => 'Jakarta',
            'tarif_reguler' => 25000,
            'tarif_express' => 50000,
            'estimasi_reguler' => 2,
            'estimasi_express' => 1,
        ]);

        Tarif::create([
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Medan',
            'tarif_reguler' => 85000,
            'tarif_express' => 150000,
            'estimasi_reguler' => 5,
            'estimasi_express' => 2,
        ]);

        Tarif::create([
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Bali',
            'tarif_reguler' => 65000,
            'tarif_express' => 120000,
            'estimasi_reguler' => 4,
            'estimasi_express' => 2,
        ]);

        // Seed Pakets
        Paket::create([
            'nomor_paket' => 'JNE2024001',
            'customer_id' => 1,
            'kurir_id' => 1,
            'cabang_id' => 1,
            'berat' => 2.5,
            'panjang' => 20,
            'lebar' => 15,
            'tinggi' => 10,
            'isi_paket' => 'Elektronik - Powerbank',
            'nilai_paket' => 150000,
            'alamat_tujuan' => 'Jl. Merdeka Barat No. 50, Kelurahan Senen',
            'kota_tujuan' => 'Jakarta',
            'provinsi_tujuan' => 'DKI Jakarta',
            'status' => 'selesai',
            'tanggal_pengiriman' => now()->subDays(3),
        ]);

        Paket::create([
            'nomor_paket' => 'JNE2024002',
            'customer_id' => 2,
            'kurir_id' => 3,
            'cabang_id' => 2,
            'berat' => 1.0,
            'panjang' => 15,
            'lebar' => 10,
            'tinggi' => 8,
            'isi_paket' => 'Pakaian - Kaos T-shirt',
            'nilai_paket' => 75000,
            'alamat_tujuan' => 'Jl. Darmo No. 123, Kelurahan Wonokromo',
            'kota_tujuan' => 'Surabaya',
            'provinsi_tujuan' => 'Jawa Timur',
            'status' => 'dikirim',
            'tanggal_pengiriman' => now()->subDays(1),
        ]);

        Paket::create([
            'nomor_paket' => 'JNE2024003',
            'customer_id' => 3,
            'kurir_id' => 4,
            'cabang_id' => 3,
            'berat' => 3.0,
            'panjang' => 25,
            'lebar' => 20,
            'tinggi' => 15,
            'isi_paket' => 'Buku - Koleksi 5 judul',
            'nilai_paket' => 120000,
            'alamat_tujuan' => 'Jl. Ciwidey No. 456, Kelurahan Panjatan',
            'kota_tujuan' => 'Bandung',
            'provinsi_tujuan' => 'Jawa Barat',
            'status' => 'pending',
            'tanggal_pengiriman' => now()->addDays(2),
        ]);

        // Seed Trackings
        Tracking::create([
            'paket_id' => 1,
            'status' => 'Paket diterima',
            'keterangan' => 'Paket dari Jakarta Pusat diterima di gudang distribusi',
            'lokasi' => 'Gudang Jakarta Pusat',
            'waktu_update' => now()->subDays(3)->setHour(9)->setMinute(30),
        ]);

        Tracking::create([
            'paket_id' => 1,
            'status' => 'Dalam pengiriman',
            'keterangan' => 'Paket berangkat menuju kurir',
            'lokasi' => 'Jakarta Pusat',
            'waktu_update' => now()->subDays(3)->setHour(14)->setMinute(45),
        ]);

        Tracking::create([
            'paket_id' => 1,
            'status' => 'Tiba di tujuan',
            'keterangan' => 'Paket telah tiba di lokasi tujuan',
            'lokasi' => 'Jakarta - Senen',
            'waktu_update' => now()->subDays(3)->setHour(18)->setMinute(20),
        ]);

        Paket::create([
            'nomor_paket' => 'JNE2025001',
            'customer_id' => 1,
            'kurir_id' => 1,
            'cabang_id' => 1,
            'berat' => 3.5,
            'panjang' => 25,
            'lebar' => 20,
            'tinggi' => 15,
            'isi_paket' => 'Buku dan Alat Tulis',
            'nilai_paket' => 250000,
            'alamat_tujuan' => 'Jl. Ahmad Yani No. 123, Kelurahan Rajabasa, Kota Surabaya',
            'kota_tujuan' => 'Surabaya',
            'provinsi_tujuan' => 'Jawa Timur',
            'status' => 'dikirim',
            'tanggal_pengiriman' => now()->subDays(1),
        ]);

        Tracking::create([
            'paket_id' => 1,
            'status' => 'Paket diterima',
            'keterangan' => 'Paket telah diterima di branch Jakarta Pusat',
            'lokasi' => 'Jakarta - Pusat',
            'waktu_update' => now()->subDays(1)->setHour(8)->setMinute(0),
        ]);

        Tracking::create([
            'paket_id' => 1,
            'status' => 'Dalam pengiriman',
            'keterangan' => 'Paket dalam perjalanan menuju Surabaya',
            'lokasi' => 'Jakarta - Tangerang',
            'waktu_update' => now()->subDays(1)->setHour(14)->setMinute(30),
        ]);

        Tracking::create([
            'paket_id' => 1,
            'status' => 'Dalam pengiriman',
            'keterangan' => 'Paket sedang dalam proses pengiriman',
            'lokasi' => 'Surabaya - Kenjeran',
            'waktu_update' => now()->setHour(10)->setMinute(15),
        ]);


        Tracking::create([
            'paket_id' => 2,
            'status' => 'Paket diterima',
            'keterangan' => 'Paket diterima di branch Surabaya',
            'lokasi' => 'Gudang Surabaya',
            'waktu_update' => now()->subDays(1)->setHour(8)->setMinute(0),
        ]);

        Tracking::create([
            'paket_id' => 2,
            'status' => 'Dalam pengiriman',
            'keterangan' => 'Paket dalam perjalanan menuju alamat tujuan',
            'lokasi' => 'Surabaya - Wonokromo',
            'waktu_update' => now()->subDays(1)->setHour(16)->setMinute(30),
        ]);

        Tracking::create([
            'paket_id' => 3,
            'status' => 'Paket diterima',
            'keterangan' => 'Paket diterima di branch Bandung',
            'lokasi' => 'Gudang Bandung',
            'waktu_update' => now()->setHour(9)->setMinute(0),
        ]);

        Tracking::create([
            'paket_id' => 3,
            'status' => 'Proses pengiriman',
            'keterangan' => 'Paket sedang diproses untuk pengiriman',
            'lokasi' => 'Bandung - Panjatan',
            'waktu_update' => now()->setHour(14)->setMinute(0),
        ]);
    }
}
