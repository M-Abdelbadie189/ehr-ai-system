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
        Schema::create('drug_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->foreignId('drug_id')
                ->constrained('drugs')
                ->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->string('status')->default('pending'); // pending, fulfilled, cancelled
            $table->integer('priority')->default(0); // Lower number = higher priority (FIFO)
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Index for FIFO queries
            $table->index(['drug_id', 'status', 'priority', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drug_reservations');
    }
};
