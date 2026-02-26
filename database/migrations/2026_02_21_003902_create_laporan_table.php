<?php
// database/migrations/[timestamp]_create_laporans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jalan');
            $table->decimal('panjang', 10, 2);
            $table->integer('lhr');
            $table->enum('jenis_kerusakan', ['sedang', 'rusak', 'rusak_parah']);
            $table->enum('jenis_perkerasan', ['hotmix', 'lapen', 'beton', 'kerikil', 'tanah']);
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->string('koordinat')->nullable();
            $table->enum('status', ['pending', 'diproses', 'selesai', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->foreignId('user_id')->constrained();
            $table->timestamp('tanggal_laporan')->useCurrent();
            $table->timestamp('tanggal_proses')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();
            
            // Index
            $table->index('status');
            $table->index('jenis_kerusakan');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};