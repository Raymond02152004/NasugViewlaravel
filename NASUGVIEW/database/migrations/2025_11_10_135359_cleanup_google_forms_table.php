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
            // Drop columns that are no longer needed
            if (Schema::hasColumn('google_forms', 'form_id')) {
                $table->dropIndex(['form_id']); // Drop unique constraint first
                $table->dropColumn('form_id');
            }
            
            if (Schema::hasColumn('google_forms', 'edit_url')) {
                $table->dropColumn('edit_url');
            }
            
            if (Schema::hasColumn('google_forms', 'responder_url')) {
                $table->dropColumn('responder_url');
            }
            
            if (Schema::hasColumn('google_forms', 'title')) {
                $table->dropColumn('title');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('google_forms', function (Blueprint $table) {
            // Add back the dropped columns
            $table->string('form_id', 128)->nullable()->unique();
            $table->string('edit_url', 512)->nullable();
            $table->string('responder_url', 512)->nullable();
            $table->string('title')->nullable();
        });
    }
};
