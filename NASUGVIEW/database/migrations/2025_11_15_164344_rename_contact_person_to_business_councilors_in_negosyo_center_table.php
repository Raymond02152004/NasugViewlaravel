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
        Schema::table('negosyo_center', function (Blueprint $table) {
            $table->renameColumn('contact_person', 'business_councilors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('negosyo_center', function (Blueprint $table) {
            $table->renameColumn('business_councilors', 'contact_person');
        });
    }
};
