<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
  public function up(): void
  {
    // Create only if the table does not exist
    if (!Schema::hasTable('google_oauth_tokens')) {
      Schema::create('google_oauth_tokens', function (Blueprint $table) {
        $table->bigIncrements('google_oauth_token_id');
        $table->unsignedBigInteger('signup_id')->unique(); // unique = one token per user
        $table->longText('access_token');
        $table->string('refresh_token')->nullable();
        $table->timestamp('expires_at')->nullable();
        $table->string('scopes')->nullable();
        $table->timestamps();

        $table->foreign('signup_id')
          ->references('signup_id')->on('signups') // <-- use 'signup' if that’s your actual table
          ->onDelete('cascade');
      });

      return; // done
    }

    // If table already exists, do safe "adjustments" only if missing
    // (no data loss)
    if (!Schema::hasColumn('google_oauth_tokens', 'google_oauth_token_id')) {
      Schema::table('google_oauth_tokens', function (Blueprint $table) {
        $table->bigIncrements('google_oauth_token_id')->first();
      });
    }
    if (!Schema::hasColumn('google_oauth_tokens', 'signup_id')) {
      Schema::table('google_oauth_tokens', function (Blueprint $table) {
        $table->unsignedBigInteger('signup_id')->after('google_oauth_token_id');
      });
    }
    if (!Schema::hasColumn('google_oauth_tokens', 'access_token')) {
      Schema::table('google_oauth_tokens', function (Blueprint $table) {
        $table->longText('access_token')->after('signup_id');
      });
    }
    if (!Schema::hasColumn('google_oauth_tokens', 'refresh_token')) {
      Schema::table('google_oauth_tokens', function (Blueprint $table) {
        $table->string('refresh_token')->nullable()->after('access_token');
      });
    }
    if (!Schema::hasColumn('google_oauth_tokens', 'expires_at')) {
      Schema::table('google_oauth_tokens', function (Blueprint $table) {
        $table->timestamp('expires_at')->nullable()->after('refresh_token');
      });
    }
    if (!Schema::hasColumn('google_oauth_tokens', 'scopes')) {
      Schema::table('google_oauth_tokens', function (Blueprint $table) {
        $table->string('scopes')->nullable()->after('expires_at');
      });
    }
    if (!Schema::hasColumn('google_oauth_tokens', 'created_at') || !Schema::hasColumn('google_oauth_tokens', 'updated_at')) {
      Schema::table('google_oauth_tokens', function (Blueprint $table) {
        $table->timestamps();
      });
    }

    // Ensure unique constraint on signup_id exists
    $hasUnique = collect(DB::select("
      SELECT 1
      FROM information_schema.STATISTICS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = 'google_oauth_tokens'
        AND COLUMN_NAME = 'signup_id'
        AND NON_UNIQUE = 0
    "))->isNotEmpty();

    if (!$hasUnique) {
      DB::statement("ALTER TABLE `google_oauth_tokens` ADD UNIQUE KEY `google_oauth_tokens_signup_id_unique` (`signup_id`)");
    }

    // Ensure FK exists (Laravel has no hasForeign, so check via information_schema)
    $fk = collect(DB::select("
      SELECT rc.CONSTRAINT_NAME
      FROM information_schema.KEY_COLUMN_USAGE kcu
      JOIN information_schema.REFERENTIAL_CONSTRAINTS rc
        ON rc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME
       AND rc.CONSTRAINT_SCHEMA = kcu.CONSTRAINT_SCHEMA
      WHERE kcu.TABLE_SCHEMA = DATABASE()
        AND kcu.TABLE_NAME = 'google_oauth_tokens'
        AND kcu.COLUMN_NAME = 'signup_id'
    "))->first();

    if (!$fk) {
      // add index first if needed (unique above already did)
      DB::statement("
        ALTER TABLE `google_oauth_tokens`
        ADD CONSTRAINT `google_oauth_tokens_signup_id_foreign`
        FOREIGN KEY (`signup_id`) REFERENCES `signups`(`signup_id`)
        ON DELETE CASCADE
      ");
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('google_oauth_tokens');
  }
};
