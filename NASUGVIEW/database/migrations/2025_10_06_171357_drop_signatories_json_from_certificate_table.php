<?php
// database/migrations/2025_10_06_000200_add_signatories_json_to_certificate_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('certificate')) {
            Schema::table('certificate', function (Blueprint $table) {
                if (!Schema::hasColumn('certificate', 'signatories_json')) {
                    $table->longText('signatories_json')->nullable()->after('logo_right');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('certificate')) {
            Schema::table('certificate', function (Blueprint $table) {
                if (Schema::hasColumn('certificate', 'signatories_json')) {
                    $table->dropColumn('signatories_json');
                }
            });
        }
    }
};
