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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('company_id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('service_id');
            $table->string('invoice_number', 10)->unique();
            $table->string('status', 15);
            $table->decimal('paid', 15, 2);
            $table->decimal('total', 15, 2);
            $table->string('invoicedate', 19);
            $table->string('duedate', 19);
            $table->unsignedInteger('typecode');
            $table->unsignedInteger('descriptioncode');
            $table->text('note');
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
        Schema::dropIfExists('invoices');
    }
};
