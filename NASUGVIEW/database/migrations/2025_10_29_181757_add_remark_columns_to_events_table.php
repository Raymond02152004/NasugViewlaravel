<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('events', function (Blueprint $table) {
      $table->enum('remark', ['None', 'Postponed', 'Canceled'])->default('None')->after('status');
      $table->text('remark_reason')->nullable()->after('remark');
      $table->timestamp('remark_set_at')->nullable()->after('remark_reason');
    });
  }

  public function down(): void
  {
    Schema::table('events', function (Blueprint $table) {
      $table->dropColumn(['remark', 'remark_reason', 'remark_set_at']);
    });
  }
};
