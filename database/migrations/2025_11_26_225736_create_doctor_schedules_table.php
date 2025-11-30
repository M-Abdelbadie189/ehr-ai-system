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
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->date('date'); // تاريخ اليوم
            $table->integer('max_appointments')->default(10); // عدد المواعيد المتاحة في اليوم
            $table->time('start_time')->default('09:00:00'); // وقت بداية العمل
            $table->time('end_time')->default('17:00:00'); // وقت نهاية العمل
            $table->integer('appointment_duration')->default(30); // مدة الموعد بالدقائق
            $table->boolean('is_available')->default(true); // هل اليوم متاح للحجز
            $table->timestamps();
            
            // Unique constraint: doctor can have only one schedule per date
            $table->unique(['doctor_id', 'date']);
            // Index for quick lookups
            $table->index(['doctor_id', 'date', 'is_available']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
    }
};
