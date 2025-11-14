<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('events', function (Blueprint $table) {
      $table->dateTime('start_at')->nullable()->change();
      $table->dateTime('end_at')->nullable()->change();
    });
  }

  public function down(): void
  {
    Schema::table('events', function (Blueprint $table) {
      // Revert if you really need to; beware of existing NULLs
      $table->dateTime('start_at')->nullable(false)->change();
      $table->dateTime('end_at')->nullable(false)->change();
    });
  }
};
