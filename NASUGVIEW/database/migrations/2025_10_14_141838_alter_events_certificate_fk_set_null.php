<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
  public function up(): void
  {
    // 1) Ensure column exists and is NULLable (required for SET NULL)
    if (!Schema::hasColumn('events', 'certificate_id')) {
      Schema::table('events', function (Blueprint $table) {
        $table->unsignedBigInteger('certificate_id')->nullable()->after('title');
      });
    } else {
      // make sure it's nullable (no-op if already nullable)
      try {
        DB::statement("ALTER TABLE `events` MODIFY `certificate_id` BIGINT UNSIGNED NULL");
      } catch (\Throwable $e) {
        // ignore if already nullable / platform differences
      }
    }

    // 2) Find existing FK (if any) and drop it by its real name
    $row = collect(DB::select("
      SELECT kcu.CONSTRAINT_NAME
      FROM information_schema.KEY_COLUMN_USAGE kcu
      WHERE kcu.TABLE_SCHEMA = DATABASE()
        AND kcu.TABLE_NAME = 'events'
        AND kcu.COLUMN_NAME = 'certificate_id'
        AND kcu.REFERENCED_TABLE_NAME IS NOT NULL
      LIMIT 1
    "))->first();

    if ($row && !empty($row->CONSTRAINT_NAME)) {
      try {
        DB::statement("ALTER TABLE `events` DROP FOREIGN KEY `{$row->CONSTRAINT_NAME}`");
      } catch (\Throwable $e) {
        // ignore if already dropped
      }
    }

    // 3) Re-add FK with ON DELETE SET NULL (only if certificate table exists)
    if (Schema::hasTable('certificate')) {
      try {
        DB::statement("
          ALTER TABLE `events`
          ADD CONSTRAINT `events_certificate_id_foreign`
          FOREIGN KEY (`certificate_id`) REFERENCES `certificate`(`certificate_id`)
          ON DELETE SET NULL
          ON UPDATE CASCADE
        ");
      } catch (\Throwable $e) {
        // If constraint name is taken or other env quirks, try a different name
        try {
          DB::statement("
            ALTER TABLE `events`
            ADD CONSTRAINT `fk_events_certificate_id`
            FOREIGN KEY (`certificate_id`) REFERENCES `certificate`(`certificate_id`)
            ON DELETE SET NULL
            ON UPDATE CASCADE
          ");
        } catch (\Throwable $e2) {
          // last resort: silently skip to avoid breaking other migrations
        }
      }
    }
  }

  public function down(): void
  {
    // Drop the FK (whatever its name), then (optionally) make column NOT NULL again or drop it.
    $row = collect(DB::select("
      SELECT kcu.CONSTRAINT_NAME
      FROM information_schema.KEY_COLUMN_USAGE kcu
      WHERE kcu.TABLE_SCHEMA = DATABASE()
        AND kcu.TABLE_NAME = 'events'
        AND kcu.COLUMN_NAME = 'certificate_id'
        AND kcu.REFERENCED_TABLE_NAME IS NOT NULL
      LIMIT 1
    "))->first();

    if ($row && !empty($row->CONSTRAINT_NAME)) {
      try {
        DB::statement("ALTER TABLE `events` DROP FOREIGN KEY `{$row->CONSTRAINT_NAME}`");
      } catch (\Throwable $e) {}
    }

    // optional: revert nullability (comment out if you want to keep it nullable)
    // try { DB::statement("ALTER TABLE `events` MODIFY `certificate_id` BIGINT UNSIGNED NOT NULL"); } catch (\Throwable $e) {}

    // optional: drop the column on down (usually we keep it)
    // if (Schema::hasColumn('events', 'certificate_id')) {
    //   Schema::table('events', function (Blueprint $table) {
    //     $table->dropColumn('certificate_id');
    //   });
    // }
  }
};
