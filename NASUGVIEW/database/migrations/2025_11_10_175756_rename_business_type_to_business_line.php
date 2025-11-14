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
        Schema::table('businessowneraccount', function (Blueprint $table) {
            // Rename business_type column to business_line
            $table->renameColumn('business_type', 'business_line');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('businessowneraccount', function (Blueprint $table) {
            // Rename business_line back to business_type
            $table->renameColumn('business_line', 'business_type');
        });
    }
};
