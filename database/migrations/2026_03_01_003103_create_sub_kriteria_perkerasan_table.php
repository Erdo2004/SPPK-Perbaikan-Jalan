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
        Schema::create('sub_kriteria_perkerasan', function (Blueprint $table) {
            $table->id(); // kolom id (auto-increment)
            $table->string('Kriteria'); // kolom Kriteria (string)
            $table->decimal('bobot', 5, 2); // kolom bobot (desimal, total 5 digit, 2 di belakang koma)
            $table->timestamps(); // optional: menambah kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_kriteria_perkerasan');
    }
};