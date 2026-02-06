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
        Schema::create('report_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('production_reports')->onDelete('cascade');
            $table->foreignId('material_id')->nullable()->constrained('materials')->onDelete('set null');
            $table->string('category_code'); // Denormalized for faster queries
            $table->string('material_code')->nullable();
            $table->string('material_name')->nullable();
            
            // Quantity and measurement
            $table->decimal('quantity', 10, 2)->nullable();
            $table->string('unit')->nullable();
            
            // Time tracking (optional/dynamic as per user requirement)
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->time('waktu_kirim')->nullable();
            $table->time('waktu_terima')->nullable();
            
            // Personnel tracking
            $table->string('paringas')->nullable();
            $table->string('checker')->nullable();
            
            // Additional dynamic data
            $table->json('additional_data')->nullable();
            
            $table->timestamps();
            
            // Index for efficient querying
            $table->index(['report_id', 'category_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_materials');
    }
};
