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
        // Drop FK and column in registrations if present, then drop google_forms table
        if (Schema::hasTable('registrations') && Schema::hasColumn('registrations', 'google_form_id')) {
            Schema::table('registrations', function (Blueprint $table) {
                // Drop foreign key if exists
                try { $table->dropForeign(['google_form_id']); } catch (\Throwable $e) {}
                // Drop index if exists
                try { $table->dropIndex(['google_form_id']); } catch (\Throwable $e) {}
                $table->dropColumn('google_form_id');
            });
        }

        Schema::dropIfExists('google_forms');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate google_forms table (minimal) and restore column in registrations
        if (!Schema::hasTable('google_forms')) {
            Schema::create('google_forms', function (Blueprint $table) {
                $table->bigIncrements('google_form_id');
                $table->unsignedBigInteger('signup_id')->nullable();
                $table->unsignedBigInteger('event_id')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('registrations') && !Schema::hasColumn('registrations', 'google_form_id')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->unsignedBigInteger('google_form_id')->nullable()->after('signup_id');
                try { $table->foreign('google_form_id')->references('google_form_id')->on('google_forms')->onDelete('set null'); } catch (\Throwable $e) {}
                $table->index('google_form_id');
            });
        }
    }
};
