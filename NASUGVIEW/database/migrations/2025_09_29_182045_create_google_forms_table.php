<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
  public function up(): void
  {
    if (!Schema::hasTable('google_forms')) {
      Schema::create('google_forms', function (Blueprint $table) {
        $table->bigIncrements('google_form_id');
        $table->unsignedBigInteger('signup_id');
        $table->string('form_id', 128)->unique();
        $table->string('title');
        $table->string('edit_url', 512)->nullable();
        $table->string('responder_url', 512)->nullable();
        $table->timestamps();

        $table->foreign('signup_id')
          ->references('signup_id')->on('signups') // use 'signup' if that’s your actual table
          ->onDelete('cascade');

        $table->index('signup_id');
      });

      return;
    }

    // Optional: safety adjustments if table already exists (no data loss)
    if (!Schema::hasColumn('google_forms', 'form_id')) {
      Schema::table('google_forms', function (Blueprint $table) {
        $table->string('form_id', 128)->after('signup_id');
      });
    }

    // Ensure unique on form_id
    $hasUnique = collect(DB::select("
      SELECT 1
      FROM information_schema.STATISTICS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'google_forms'
        AND INDEX_NAME = 'google_forms_form_id_unique'
    "))->isNotEmpty();

    if (!$hasUnique) {
      try {
        DB::statement("ALTER TABLE `google_forms` ADD UNIQUE KEY `google_forms_form_id_unique` (`form_id`)");
      } catch (\Throwable $e) {
        // ignore if duplicates exist; we can clean data then re-add
      }
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('google_forms');
  }
};
