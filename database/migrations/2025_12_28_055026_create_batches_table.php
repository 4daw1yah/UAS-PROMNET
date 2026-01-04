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
            Schema::create('batches', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                // Ubah dari unsignedBigInteger ke string agar NISN bisa panjang dan banyak angka
                $table->string('course_id'); 
                $table->year('start_date'); // Ubah ke year agar hanya menyimpan tahun (2026)
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
