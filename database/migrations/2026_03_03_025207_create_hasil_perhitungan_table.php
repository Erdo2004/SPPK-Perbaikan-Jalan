<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hasil_perhitungan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('alternatif_id'); // foreign key ke data_jalan
            $table->date('periode');
            $table->double('nilai_preferensi');
            $table->integer('peringkat');
            $table->string('metode');
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('hasil_perhitungan');
    }
};