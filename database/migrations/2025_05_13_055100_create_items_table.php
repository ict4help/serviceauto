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
            $table->unsignedInteger('vendor_id');
            $table->unsignedInteger('location_id');
            $table->unsignedInteger('unitmeasure_id');
            $table->decimal('price', 10, 2);
            $table->decimal('tax_id', 5, 2);
            $table->unsignedInteger('qty');
            $table->unsignedInteger('stock_alert');
            $table->string('status', 8);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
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
