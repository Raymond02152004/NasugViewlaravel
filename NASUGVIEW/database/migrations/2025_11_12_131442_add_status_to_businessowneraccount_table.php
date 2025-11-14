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
            // Add status column with enum values
            $table->enum('status', ['pending', 'verified', 'rejected'])
                  ->default('pending')
                  ->after('email');
            
            // Add index for filtering by status
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('businessowneraccount', function (Blueprint $table) {
            // Drop index and column
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
