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
        Schema::table('google_forms', function (Blueprint $table) {
            // Drop title column if it exists
            if (Schema::hasColumn('google_forms', 'title')) {
                $table->dropColumn('title');
            }
            
            // Check if event_id column exists, if not create it
            if (!Schema::hasColumn('google_forms', 'event_id')) {
                $table->unsignedBigInteger('event_id')->nullable()->after('signup_id');
            } else {
                // Modify existing event_id to match events table structure
                $table->unsignedBigInteger('event_id')->nullable()->change();
            }
            
            // Add foreign key constraint if it doesn't exist
            $table->foreign('event_id')
                  ->references('event_id')->on('events')
                  ->onDelete('cascade');
                  
            $table->index('event_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('google_forms', function (Blueprint $table) {
            // Drop foreign key and index first
            $table->dropForeign(['event_id']);
            $table->dropIndex(['event_id']);
            
            // Add back title column
            $table->string('title')->nullable()->after('form_id');
        });
    }
};
