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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45);
            $table->string('user_id', 4);
            $table->string('vatnr', 20);
            $table->string('cuinr', 20);
            $table->string('norcnr', 20);
            $table->string('country', 45);
            $table->string('city', 45);
            $table->string('zip', 15);
            $table->string('county', 45);
            $table->string('address', 150);
            $table->string('phonenumber', 19);
            $table->string('email', 45);
            $table->string('bank_name', 45);
            $table->string('bank_account', 45);
            $table->string('website', 150);
            $table->string('status', 8);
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
        Schema::dropIfExists('clients');
    }
};
