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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('company_id', 4);
            $table->string('client_id', 4);
            $table->string('vehicle_id', 8);
            $table->string('mechanic_id', 4);
            $table->string('appointment_date', 19);
            $table->string('appointment_time', 5);
            $table->string('appointment_time_end', 5);
            $table->text('note');
            $table->string('status', 8);
            // $table->enum('status', ['pending', 'approved', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
