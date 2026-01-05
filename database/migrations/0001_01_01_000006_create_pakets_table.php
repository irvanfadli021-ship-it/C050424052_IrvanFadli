<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_paket')->unique();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('kurir_id')->constrained('kurirs')->onDelete('cascade');
            $table->foreignId('cabang_id')->constrained('cabangs')->onDelete('cascade');
            $table->decimal('berat', 8, 2);
            $table->decimal('panjang', 8, 2);
            $table->decimal('lebar', 8, 2);
            $table->decimal('tinggi', 8, 2);
            $table->text('isi_paket');
            $table->decimal('nilai_paket', 12, 2);
            $table->text('alamat_tujuan');
            $table->string('kota_tujuan');
            $table->string('provinsi_tujuan');
            $table->string('status')->default('pending');
            $table->dateTime('tanggal_pengiriman')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};
