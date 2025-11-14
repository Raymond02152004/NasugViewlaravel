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
            // Add signup_id foreign key column (match signup table data type)
            $table->unsignedBigInteger('signup_id')->nullable()->after('business_id');
            
            // Add foreign key constraint
            $table->foreign('signup_id')
                  ->references('signup_id')->on('signup')
                  ->onDelete('cascade');
                  
            // Add index for performance
            $table->index('signup_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('businessowneraccount', function (Blueprint $table) {
            // Drop foreign key and index first
            $table->dropForeign(['signup_id']);
            $table->dropIndex(['signup_id']);
            
            // Drop the column
            $table->dropColumn('signup_id');
        });
    }
};
