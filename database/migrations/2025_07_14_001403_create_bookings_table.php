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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('clinic_id')->constrained()->onDelete('cascade');
            $table->date('booking_date');
            $table->dateTime('examination_date')->nullable();
            $table->dateTime('payment_date')->nullable();
            $table->enum('payment_type', ['local', 'remote'])->default('local');
            $table->boolean('is_confirmed')->default(false);
            $table->enum('status', ['pending', 'confirmed', 'rejected', 'canceled', 'treated'])->default('pending');
            $table->boolean('is_treated')->default(false);
            $table->timestamp('canceled_by_doctor')->nullable();
            $table->string('depositor_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('retriever_name')->nullable();
            $table->string('retriever_account')->nullable();
            $table->string('patient_name')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['doctor_id', 'patient_id', 'booking_date']);
            $table->index(['examination_date', 'is_confirmed']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

