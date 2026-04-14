<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('donatur_id')->constrained('donatur')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('kode_rekening', 80);
            $table->enum('jenis_transaksi', ['tunai', 'transfer', 'qris']);
            $table->enum('jenis_donasi', ['zakat', 'infak', 'sedekah', 'wakaf', 'program']);
            $table->decimal('total', 15, 2);
            $table->string('bukti_donasi')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('validasi', ['pending', 'valid', 'ditolak'])->default('pending');
            $table->foreignId('validated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('validated_at')->nullable();
            $table->text('catatan_validasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi');
    }
};
