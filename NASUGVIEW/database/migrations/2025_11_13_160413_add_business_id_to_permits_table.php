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
        Schema::table('permits', function (Blueprint $table) {
            // Add business_id column as foreign key
            $table->unsignedBigInteger('business_id')->nullable()->after('signup_id');
            
            // Add foreign key constraint
            $table->foreign('business_id')
                  ->references('business_id')->on('businessowneraccount')
                  ->onDelete('cascade');
            
            // Add index for better performance
            $table->index('business_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permits', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['business_id']);
            
            // Drop the column
            $table->dropColumn('business_id');
        });
    }
};
