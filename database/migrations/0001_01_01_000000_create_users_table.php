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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->unique();
            $table->string('username', 10)->unique();
            $table->string('role_id', 10);
            $table->string('status', 8);
            $table->string('email', 45)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 100);
            $table->rememberToken();
            $table->string('language', 8)->nullable();
            $table->string('vatnr', 20)->nullable();
            $table->string('cuinr', 20)->nullable();
            $table->string('norcnr', 20)->nullable();
            $table->string('country', 45)->nullable();
            $table->string('city', 45)->nullable();
            $table->string('zip', 15)->nullable();
            $table->string('county', 45)->nullable();
            $table->string('address', 150)->nullable();
            $table->string('phonenumber', 19)->nullable();
            $table->string('bank_name', 45)->nullable();
            $table->string('bank_account', 45)->nullable();
            $table->string('website', 150)->nullable();
            $table->string('created_by', 4);
            $table->string('updated_by', 4);
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('users')->insert(
            array(
                [
                'role_id' => 'Admin',
                'name' => 'Admin',
                'username' => 'admin',
                'status' => 'Active',
                'email' => 'admin@admin.com',
                'password' => '$2y$12$4JqIW4q8DFoEoBVyAFo2jO2RcojWK4gfR93NeInXmatXRl2k9Yp4K', //admin123456
                'language' => 'en',
                'created_by' => '1',
                'updated_by' => '1',
                ]
            )
        );

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 45)->primary();
            $table->string('token', 100);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id', 100)->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
