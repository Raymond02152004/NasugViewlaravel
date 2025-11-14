<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
  public function up(): void
  {
    // 1) Create table ONLY if it doesn't exist
    if (!Schema::hasTable('login')) {
      Schema::create('login', function (Blueprint $table) {
        $table->bigIncrements('login_id');        // PK
        $table->unsignedBigInteger('signup_id');  // FK to signup

        // $table->timestamps(); // uncomment if you want timestamps

        $table->foreign('signup_id')
          ->references('signup_id')->on('signup') // NOTE: palitan sa 'signups' kung plural ang table mo
          ->cascadeOnUpdate()
          ->cascadeOnDelete();
      });

      return; // done
    }

    // 2) If table already exists, make sure required columns/FK exist (idempotent/safe)
    //    Add missing columns WITHOUT dropping data
    if (!Schema::hasColumn('login', 'login_id')) {
      Schema::table('login', function (Blueprint $table) {
        // MySQL can't add AI PK easily if there is existing PK, but we try the common case:
        $table->bigIncrements('login_id')->first();
      });
    }
    if (!Schema::hasColumn('login', 'signup_id')) {
      Schema::table('login', function (Blueprint $table) {
        $table->unsignedBigInteger('signup_id')->after('login_id');
      });
    }

    // 3) Ensure foreign key exists; if missing, add it using raw SQL (Laravel can't "hasForeign" easily)
    // Try to detect any FK from login.signup_id -> signup.signup_id
    $fk = collect(DB::select("
      SELECT rc.CONSTRAINT_NAME
      FROM information_schema.KEY_COLUMN_USAGE kcu
      JOIN information_schema.REFERENTIAL_CONSTRAINTS rc
        ON rc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME
       AND rc.CONSTRAINT_SCHEMA = kcu.CONSTRAINT_SCHEMA
      WHERE kcu.TABLE_SCHEMA = DATABASE()
        AND kcu.TABLE_NAME = 'login'
        AND kcu.COLUMN_NAME = 'signup_id'
    "))->first();

    if (!$fk) {
      // add index first (MySQL requirement before FK)
      Schema::table('login', function (Blueprint $table) {
        $table->index('signup_id', 'login_signup_id_idx');
      });

      DB::statement("
        ALTER TABLE `login`
        ADD CONSTRAINT `login_signup_id_foreign`
        FOREIGN KEY (`signup_id`) REFERENCES `signup`(`signup_id`)
        ON UPDATE CASCADE ON DELETE CASCADE
      ");
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('login');
  }
};
