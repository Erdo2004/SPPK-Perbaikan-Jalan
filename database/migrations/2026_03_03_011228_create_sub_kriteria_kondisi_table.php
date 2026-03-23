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
        Schema::create('sub_kriteria_kondisi', function (Blueprint $table) {
            $table->id();
            $table->string('kriteria');          // nama subkriteria
            $table->decimal('bobot', 5, 2);      // bobot dengan 2 angka desimal
            $table->timestamps();                 // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_kriteria_kondisi');
    }
};