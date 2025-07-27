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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('timezone', 45);
            $table->string('sitename', 45);
            $table->string('sitepath', 100);
            $table->string('licenseserverpath', 100);
            $table->string('show_site_logo', 3);
            $table->string('show_invoice_note', 3);
            $table->string('show_company_term', 3);
            $table->string('show_company_note', 3);
            $table->string('show_link', 3);
            $table->string('license', 45);
            $table->string('calendartimegrid', 45);
            $table->string('cronjobartisancommand', 3);
            $table->string('classcontainer', 45);
            $table->string('registerstatus', 3);
            $table->string('appversion', 45);
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('settings')->insert(
            array(
                [
                'timezone' => 'UTC',
                'sitename' => 'ServiceAuto',
                'sitepath' => 'http://localhost',
                'licenseserverpath' => 'https://pms.allinsidemarket.eu',
                'show_site_logo' => 'YES',
                'show_invoice_note' => 'YES',
                'show_company_term' => 'YES',
                'show_company_note' => 'YES',
                'show_link' => 'YES',
                'license' => '0',
                'calendartimegrid' => 'timeGridWeek',
                'cronjobartisancommand' => 'NO',
                'classcontainer' => 'container-fluid',
                'registerstatus' => 'NO',
                'appversion' => '2.1.0',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
