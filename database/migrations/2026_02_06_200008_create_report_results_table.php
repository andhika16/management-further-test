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
        Schema::create('report_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('production_reports')->onDelete('cascade');
            
            // Result identification - maps to right side of form
            $table->string('result_type'); // e.g., 'batter_setelah_batter', 'produk_setelah_product', etc.
            $table->string('result_name');
            
            // Value
            $table->decimal('value', 10, 2)->nullable();
            $table->string('unit')->nullable();
            
            // Time tracking
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->time('waktu_kirim')->nullable();
            $table->time('waktu_terima')->nullable();
            
            // Personnel tracking
            $table->string('paringas')->nullable();
            $table->string('checker')->nullable();
            
            // Additional data
            $table->json('additional_data')->nullable();
            
            $table->timestamps();
            
            $table->index(['report_id', 'result_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_results');
    }
};
