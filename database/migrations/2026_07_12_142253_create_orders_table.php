<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('service_id')->constrained('services');
            $table->enum('jenis_layanan', ['kiloan', 'satuan']);
            $table->decimal('berat_input', 10, 2)->nullable();
            $table->decimal('berat_aktual', 10, 2)->nullable();
            $table->integer('jumlah')->nullable();
            $table->text('catatan')->nullable();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->enum('status', ['baru', 'sedang_dicuci', 'siap', 'selesai'])->default('baru');
            $table->enum('status_pembayaran', ['lunas', 'belum'])->default('belum');
            $table->dateTime('estimasi_selesai');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
