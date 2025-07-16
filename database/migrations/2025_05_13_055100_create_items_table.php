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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 45);
            $table->string('serial', 45);            
            $table->string('vendor_id', 4);
            $table->string('location_id', 4);
            $table->string('unitmeasure_id', 4);
            $table->decimal('price', 10, 2);
            $table->decimal('tax_id', 5, 2);
            $table->string('qty', 10);
            $table->decimal('stock_alert', 10, 2)->nullable();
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
        Schema::dropIfExists('items');
    }
};
