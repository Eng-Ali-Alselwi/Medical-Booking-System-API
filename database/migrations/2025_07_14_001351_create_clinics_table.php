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
        Schema::create("clinics", function (Blueprint $table) {
            $table->id();
            $table->foreignId("doctor_id")->constrained()->onDelete("cascade");
            $table->string("name");
            $table->text("address");
            $table->string("phone");
            $table->string("logo")->nullable(); // Changed from 'image' to 'logo'
            $table->string("bank_account")->nullable();
            $table->text("description")->nullable();
            $table->foreignId("department_id")->constrained()->onDelete("cascade");
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(["doctor_id", "department_id"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("clinics");
    }
};


