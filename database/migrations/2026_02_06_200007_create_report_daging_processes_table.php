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
        Schema::create('report_daging_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('production_reports')->onDelete('cascade');
            
            // Chillroom data
            $table->string('chillroom')->nullable();
            $table->datetime('tgl_daging_masuk')->nullable();
            $table->datetime('tgl_daging_keluar')->nullable();
            
            // Laska Autogrind data
            $table->string('laska_ukuran_hole_plate')->nullable();
            $table->decimal('laska_jumlah_digiling', 10, 2)->nullable();
            
            // Bowl Cutter data
            $table->decimal('bowl_cutter_minyak', 10, 2)->nullable();
            $table->decimal('bowl_cutter_es', 10, 2)->nullable();
            $table->string('bowl_cutter_preforn')->nullable();
            $table->decimal('bowl_cutter_daging_digiling', 10, 2)->nullable();
            
            // Time tracking
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            
            // Additional dynamic data
            $table->json('additional_data')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_daging_processes');
    }
};
