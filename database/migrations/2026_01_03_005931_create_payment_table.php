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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            
            // REVISI: Pakai foreignId supaya tipe datanya (Big Integer) 
            // sama dengan kolom ID di tabel enrollments.
            $table->foreignId('enrollment_id')
                ->constrained('enrollments')
                ->onDelete('cascade');
                
            $table->date('paid_date');
            $table->double('amount');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
